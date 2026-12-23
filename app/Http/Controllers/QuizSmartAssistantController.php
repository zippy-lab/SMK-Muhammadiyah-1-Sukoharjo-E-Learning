<?php

namespace App\Http\Controllers;

use App\Domain\Learning\Models\QuizAnswer;
use App\Domain\Learning\Models\QuizQuestion;
use App\Services\SmartAssistantService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuizSmartAssistantController extends Controller
{
    public function __construct(private readonly SmartAssistantService $smartAssistant)
    {
    }

    /**
     * Siswa mengumpulkan Quiz Uraian beserta metadata perilaku (paste_count & is_instant_fill).
     */
    public function submitEssayQuiz(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'answers' => 'required|array|min:1',
            'answers.*.question_id' => 'nullable|integer',
            'answers.*.question_text' => 'nullable|string',
            'answers.*.answer_key' => 'nullable|string',
            'answers.*.max_score' => 'nullable|integer|min:1|max:100',
            'answers.*.answer_text' => 'nullable|string',
            'answers.*.paste_count' => 'nullable|integer|min:0',
            'answers.*.is_instant_fill' => 'nullable|boolean',
        ]);

        $user = auth()->user();
        $studentName = $user?->name ?? 'Siswa';
        $className = $this->resolveStudentClassName($user?->id);
        $results = [];

        foreach ($validated['answers'] as $item) {
            $answerText = (string) ($item['answer_text'] ?? '');
            $answerKey = (string) ($item['answer_key'] ?? '');
            $maxScore = (int) ($item['max_score'] ?? 20);
            $pasteCount = (int) ($item['paste_count'] ?? 0);
            $isInstantFill = (bool) ($item['is_instant_fill'] ?? false);
            $typingDurationSeconds = isset($item['typing_duration_seconds']) ? (int) $item['typing_duration_seconds'] : null;
            $similarityThreshold = (int) ($item['similarity_threshold'] ?? 70);
            $aiDetectorEnabled = array_key_exists('ai_detector_enabled', $item) ? (bool) $item['ai_detector_enabled'] : true;
            $aiAction = (string) ($item['ai_action'] ?? 'warn_review');

            $questionModel = isset($item['question_id']) ? QuizQuestion::find($item['question_id']) : null;
            if ($questionModel) {
                $answerKey = $questionModel->answer_key ?: $answerKey;
                $maxScore = $questionModel->max_score ?: $maxScore;
                if ($questionModel->similarity_threshold !== null) {
                    $similarityThreshold = (int) $questionModel->similarity_threshold;
                }
                if ($questionModel->ai_detector_enabled !== null) {
                    $aiDetectorEnabled = (bool) $questionModel->ai_detector_enabled;
                }
                if ($questionModel->ai_action) {
                    $aiAction = (string) $questionModel->ai_action;
                }
            }

            $eval = $this->smartAssistant->evaluateEssayAnswer(
                $answerText,
                $answerKey,
                $maxScore,
                $pasteCount,
                $isInstantFill,
                $similarityThreshold,
                $aiDetectorEnabled,
                $aiAction,
                $typingDurationSeconds
            );

            $saved = QuizAnswer::create([
                'quiz_question_id' => $questionModel?->id,
                'student_user_id' => $user?->id,
                'student_name' => $studentName,
                'class_name' => $className,
                'answer_text' => $answerText,
                'similarity_percentage' => $eval['similarity_percentage'],
                'is_ai_generated' => $eval['is_ai_generated'],
                'ai_confidence' => $eval['ai_confidence'],
                'ai_reason' => $eval['ai_reason'],
                'paste_count' => $pasteCount,
                'is_instant_fill' => $isInstantFill,
                'typing_duration_seconds' => $typingDurationSeconds,
                'auto_score' => $eval['auto_score'],
                'final_score' => $eval['final_score'],
            ]);

            $results[] = [
                'id' => $saved->id,
                ...$eval,
            ];
        }

        return response()->json([
            'success' => true,
            'message' => 'Jawaban Quiz berhasil dikumpulkan dan dianalisis Smart Asisten!',
            'results' => $results,
        ]);
    }

    /**
     * Guru menyimpan/memperbarui soal quiz uraian (beserta answer_key dan max_score).
     */
    public function storeQuestion(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'quiz_title' => 'nullable|string|max:255',
            'question_text' => 'required|string',
            'question_type' => 'required|string|in:mcq,essay',
            'answer_key' => 'required_if:question_type,essay|nullable|string',
            'max_score' => 'required|integer|min:1|max:100',
            'order' => 'nullable|integer|min:1',
        ], [
            'answer_key.required_if' => 'Kunci jawaban wajib diisi untuk soal tipe Uraian.',
        ]);

        $question = QuizQuestion::create([
            'quiz_title' => $validated['quiz_title'] ?? 'Kuis: Dasar Database',
            'question_text' => $validated['question_text'],
            'question_type' => $validated['question_type'],
            'answer_key' => $validated['answer_key'] ?? null,
            'max_score' => $validated['max_score'],
            'order' => $validated['order'] ?? 1,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Soal quiz berhasil disimpan!',
            'question' => $question,
        ]);
    }

    /**
     * Guru menyimpan nilai akhir (atau override) & catatan untuk jawaban uraian siswa.
     */
    public function gradeAnswer(Request $request, int $answer): JsonResponse
    {
        $validated = $request->validate([
            'final_score' => 'required|integer|min:0|max:100',
            'teacher_note' => 'nullable|string|max:2000',
        ]);

        $model = QuizAnswer::find($answer);
        if ($model) {
            $model->update([
                'final_score' => $validated['final_score'],
                'teacher_note' => $validated['teacher_note'] ?? null,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Nilai jawaban quiz berhasil disimpan!',
            'data' => [
                'id' => $answer,
                'final_score' => (int) $validated['final_score'],
                'teacher_note' => $validated['teacher_note'] ?? null,
            ],
        ]);
    }

    /**
     * Siswa mengumpulkan hasil pengerjaan kuis (PG/Evaluasi) beserta asal pembelajaran & modulnya.
     */
    public function submitQuizAttempt(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'course_slug' => 'required|string|max:120',
            'course_title' => 'required|string|max:255',
            'module_title' => 'required|string|max:255',
            'quiz_lesson_id' => 'nullable|string|max:120',
            'quiz_title' => 'required|string|max:255',
            'is_final_exam' => 'nullable|boolean',
            'score' => 'required|integer|min:0|max:100',
            'passing_score' => 'nullable|integer|min:0|max:100',
            'passed' => 'nullable|boolean',
            'correct_count' => 'nullable|integer|min:0',
            'total_questions' => 'nullable|integer|min:0',
            'submitted_at_ms' => 'nullable|integer',
            'items' => 'nullable|array',
        ]);

        $user = auth()->user();
        $studentName = $user?->name ?? 'Siswa';
        $className = $this->resolveStudentClassName($user?->id);
        $passingScore = (int) ($validated['passing_score'] ?? 75);
        $score = (int) $validated['score'];
        $passed = array_key_exists('passed', $validated)
            ? (bool) $validated['passed']
            : ($score >= $passingScore);

        $now = now();
        $submittedAt = !empty($validated['submitted_at_ms'])
            ? \Carbon\Carbon::createFromTimestampMs((int) $validated['submitted_at_ms'])
            : $now;

        if ($user?->id) {
            $existing = DB::table('quiz_attempts')
                ->where('student_user_id', $user->id)
                ->where('course_slug', $validated['course_slug'])
                ->where('quiz_title', $validated['quiz_title'])
                ->where('score', $score)
                ->whereBetween('created_at', [
                    $submittedAt->copy()->subMinutes(2),
                    $submittedAt->copy()->addMinutes(2),
                ])
                ->first();
            if ($existing) {
                return response()->json([
                    'success' => true,
                    'message' => 'Hasil kuis sudah tersinkronisasi.',
                    'id' => $existing->id,
                    'deduplicated' => true,
                ]);
            }
        }

        $id = DB::table('quiz_attempts')->insertGetId([
            'student_user_id' => $user?->id,
            'student_name' => $studentName,
            'class_name' => $className,
            'course_slug' => $validated['course_slug'],
            'course_title' => $validated['course_title'],
            'module_title' => $validated['module_title'],
            'quiz_lesson_id' => $validated['quiz_lesson_id'] ?? null,
            'quiz_title' => $validated['quiz_title'],
            'is_final_exam' => (bool) ($validated['is_final_exam'] ?? false),
            'score' => $score,
            'passing_score' => $passingScore,
            'passed' => $passed,
            'correct_count' => (int) ($validated['correct_count'] ?? 0),
            'total_questions' => (int) ($validated['total_questions'] ?? 0),
            'items_json' => isset($validated['items']) ? json_encode($validated['items'], JSON_UNESCAPED_UNICODE) : null,
            'created_at' => $submittedAt,
            'updated_at' => $now,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Hasil kuis berhasil disimpan ke database.',
            'id' => $id,
        ]);
    }

    /**
     * Guru memperbarui / memvalidasi nilai akhir & catatan untuk hasil kuis siswa.
     */
    public function gradeQuizAttempt(Request $request, int $attempt): JsonResponse
    {
        $validated = $request->validate([
            'teacher_score' => 'required|integer|min:0|max:100',
            'teacher_note' => 'nullable|string|max:2000',
        ]);

        $row = DB::table('quiz_attempts')->where('id', $attempt)->first();
        if (!$row) {
            return response()->json([
                'success' => false,
                'message' => 'Data pengerjaan kuis tidak ditemukan.',
            ], 404);
        }

        $score = (int) $validated['teacher_score'];
        $passingScore = (int) ($row->passing_score ?? 75);
        $now = now();

        DB::table('quiz_attempts')->where('id', $attempt)->update([
            'teacher_score' => $score,
            'teacher_note' => $validated['teacher_note'] ?? null,
            'passed' => $score >= $passingScore,
            'graded_at' => $now,
            'updated_at' => $now,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Nilai kuis siswa berhasil disimpan!',
            'data' => [
                'id' => $attempt,
                'teacher_score' => $score,
                'teacher_note' => $validated['teacher_note'] ?? null,
                'passed' => $score >= $passingScore,
                'graded_at' => $now->format('d M Y, H:i'),
            ],
        ]);
    }

    private function resolveStudentClassName(?int $userId): string
    {
        if (!$userId) {
            return 'X RPL 1';
        }
        $enroll = DB::table('student_enrollments as se')
            ->join('class_groups as cg', 'cg.id', '=', 'se.class_group_id')
            ->where('se.student_user_id', $userId)
            ->where('se.status', 'active')
            ->select('cg.name')
            ->first();

        return ($enroll && $enroll->name) ? $enroll->name : 'X RPL 1';
    }

    /**
     * Mengambil seluruh riwayat & progres belajar siswa dari database agar sinkron lintas browser.
     */
    public function getLearningProgress(): JsonResponse
    {
        $user = auth()->user();
        if (!$user || !\Illuminate\Support\Facades\Schema::hasTable('student_learning_progress')) {
            return response()->json(['success' => true, 'data' => []]);
        }

        $rows = DB::table('student_learning_progress')
            ->where('student_user_id', $user->id)
            ->orderByDesc('last_opened_at')
            ->get()
            ->mapWithKeys(function ($r) {
                $lessonMap = [];
                if (!empty($r->lesson_progress_json)) {
                    $decoded = json_decode($r->lesson_progress_json, true);
                    if (is_array($decoded)) {
                        $lessonMap = $decoded;
                    }
                }
                return [
                    $r->course_slug => [
                        'slug' => $r->course_slug,
                        'title' => $r->course_title,
                        'teacher' => $r->teacher ?? '',
                        'category' => $r->category ?? 'Pembelajaran',
                        'completedCount' => (int) $r->completed_count,
                        'totalModules' => (int) max(1, $r->total_modules),
                        'progressPct' => (int) $r->progress_pct,
                        'lastLessonId' => $r->last_lesson_id,
                        'lastLessonTitle' => $r->last_lesson_title ?? '',
                        'lastModuleTitle' => $r->last_module_title ?? '',
                        'lessonProgress' => $lessonMap,
                        'lastOpenedAt' => $r->last_opened_at ? \Carbon\Carbon::parse($r->last_opened_at)->getTimestampMs() : 0,
                        'lastAccessedAt' => ($r->last_accessed_at ?? $r->last_opened_at) ? \Carbon\Carbon::parse($r->last_accessed_at ?? $r->last_opened_at)->getTimestampMs() : 0,
                        'completedAt' => $r->completed_at ? \Carbon\Carbon::parse($r->completed_at)->getTimestampMs() : 0,
                        'updatedAt' => $r->updated_at ? \Carbon\Carbon::parse($r->updated_at)->getTimestampMs() : 0,
                        'createdAt' => $r->created_at ? \Carbon\Carbon::parse($r->created_at)->getTimestampMs() : 0,
                    ],
                ];
            });

        return response()->json(['success' => true, 'data' => $rows]);
    }

    /**
     * Menyimpan / menyinkronkan riwayat & progres belajar siswa ke database (mendukung batch dari localStorage).
     */
    public function syncLearningProgress(Request $request): JsonResponse
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $payload = $request->validate([
            'courses' => 'nullable|array',
            'courses.*.slug' => 'required_with:courses|string|max:120',
            'courses.*.title' => 'nullable|string|max:255',
            'courses.*.teacher' => 'nullable|string|max:255',
            'courses.*.category' => 'nullable|string|max:100',
            'courses.*.completedCount' => 'nullable|integer|min:0',
            'courses.*.totalModules' => 'nullable|integer|min:1',
            'courses.*.progressPct' => 'nullable|integer|min:0|max:100',
            'courses.*.lastLessonId' => 'nullable|string|max:120',
            'courses.*.lastLessonTitle' => 'nullable|string|max:255',
            'courses.*.lastModuleTitle' => 'nullable|string|max:255',
            'courses.*.lessonProgress' => 'nullable|array',
            'courses.*.lastOpenedAt' => 'nullable|integer',
            'slug' => 'nullable|string|max:120',
            'title' => 'nullable|string|max:255',
            'teacher' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:100',
            'completedCount' => 'nullable|integer|min:0',
            'totalModules' => 'nullable|integer|min:1',
            'progressPct' => 'nullable|integer|min:0|max:100',
            'lastLessonId' => 'nullable|string|max:120',
            'lastLessonTitle' => 'nullable|string|max:255',
            'lastModuleTitle' => 'nullable|string|max:255',
            'lessonProgress' => 'nullable|array',
            'lastOpenedAt' => 'nullable|integer',
        ]);

        $items = [];
        if (!empty($payload['courses']) && is_array($payload['courses'])) {
            $items = $payload['courses'];
        } elseif (!empty($payload['slug'])) {
            $items = [$payload];
        }

        $now = now();
        foreach ($items as $item) {
            $slug = trim((string) ($item['slug'] ?? ''));
            if ($slug === '') continue;

            $existing = DB::table('student_learning_progress')
                ->where('student_user_id', $user->id)
                ->where('course_slug', $slug)
                ->first();

            $existingMap = [];
            if ($existing && !empty($existing->lesson_progress_json)) {
                $decoded = json_decode($existing->lesson_progress_json, true);
                if (is_array($decoded)) $existingMap = $decoded;
            }

            $incomingMap = is_array($item['lessonProgress'] ?? null) ? $item['lessonProgress'] : [];
            $incomingCompleted = max(0, (int) ($item['completedCount'] ?? 0));
            $incomingTotal = max(1, (int) ($item['totalModules'] ?? ($existing->total_modules ?? 1)));
            $incomingPct = (int) ($item['progressPct'] ?? 0);

            $incomingOpened = !empty($item['lastOpenedAt'])
                ? \Carbon\Carbon::createFromTimestampMs((int) $item['lastOpenedAt'])
                : $now;
            $existingOpened = ($existing && $existing->last_opened_at)
                ? \Carbon\Carbon::parse($existing->last_opened_at)
                : null;
            $useIncomingMeta = !$existingOpened || $incomingOpened->gte($existingOpened);

            if ($useIncomingMeta && !empty($incomingMap)) {
                // Gunakan snapshot terbaru dari Ruang Belajar agar status tugas yang masih menunggu review tidak tertimpa 100% lama
                $mergedMap = [];
                foreach ($incomingMap as $k => $v) {
                    $mergedMap[(string) $k] = max(0, min(100, (int) $v));
                }
                $totalModules = max(1, $incomingTotal);
                $completedCount = min($totalModules, $incomingCompleted);
                $progressPct = (int) min(100, round(($completedCount / $totalModules) * 100));
            } elseif ($useIncomingMeta) {
                $mergedMap = $existingMap;
                $totalModules = max(1, $incomingTotal);
                $completedCount = min($totalModules, $incomingCompleted);
                $progressPct = (int) min(100, max(0, round(($completedCount / $totalModules) * 100)));
            } else {
                $mergedMap = $existingMap;
                $totalModules = $existing ? max(1, (int) $existing->total_modules) : $incomingTotal;
                $completedCount = $existing ? min($totalModules, max(0, (int) $existing->completed_count)) : min($totalModules, $incomingCompleted);
                $progressPct = $existing ? (int) min(100, round(($completedCount / $totalModules) * 100)) : (int) min(100, max(0, $incomingPct));
            }

            $existingAccessed = ($existing && !empty($existing->last_accessed_at))
                ? \Carbon\Carbon::parse($existing->last_accessed_at)
                : $existingOpened;
            $nextAccessedAt = ($existingAccessed && $existingAccessed->gt($incomingOpened))
                ? $existingAccessed
                : $incomingOpened;
            $nextCompletedAt = $progressPct >= 100
                ? (($existing && !empty($existing->completed_at)) ? \Carbon\Carbon::parse($existing->completed_at) : $now)
                : null;

            DB::table('student_learning_progress')->updateOrInsert(
                ['student_user_id' => $user->id, 'course_slug' => $slug],
                [
                    'course_title' => ($item['title'] ?? '') !== '' ? $item['title'] : ($existing->course_title ?? $slug),
                    'teacher' => ($item['teacher'] ?? '') !== '' ? $item['teacher'] : ($existing->teacher ?? ''),
                    'category' => ($item['category'] ?? '') !== '' ? $item['category'] : ($existing->category ?? 'Pembelajaran'),
                    'completed_count' => $completedCount,
                    'total_modules' => $totalModules,
                    'progress_pct' => $progressPct,
                    'last_lesson_id' => $useIncomingMeta ? ($item['lastLessonId'] ?? $existing?->last_lesson_id) : $existing?->last_lesson_id,
                    'last_lesson_title' => $useIncomingMeta ? ($item['lastLessonTitle'] ?? $existing?->last_lesson_title) : $existing?->last_lesson_title,
                    'last_module_title' => $useIncomingMeta ? ($item['lastModuleTitle'] ?? $existing?->last_module_title) : $existing?->last_module_title,
                    'lesson_progress_json' => !empty($mergedMap) ? json_encode($mergedMap, JSON_UNESCAPED_UNICODE) : ($existing->lesson_progress_json ?? null),
                    'last_opened_at' => ($existingOpened && $existingOpened->gt($incomingOpened)) ? $existingOpened : $incomingOpened,
                    'last_accessed_at' => ($progressPct >= 100 && $existing && !empty($existing->last_accessed_at)) ? $existing->last_accessed_at : $nextAccessedAt,
                    'completed_at' => $nextCompletedAt,
                    'updated_at' => $now,
                    'created_at' => $existing ? $existing->created_at : $now,
                ]
            );
        }

        return response()->json(['success' => true, 'message' => 'Riwayat belajar berhasil disinkronkan.']);
    }

    /**
     * Guru menyimpan kuis beserta seluruh butir soal (Pilihan Ganda & Esai) ke database.
     */
    public function saveQuizBuilder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'lesson_key' => 'nullable|string|max:120',
            'course_slug' => 'nullable|string|max:120',
            'course_title' => 'nullable|string|max:255',
            'module_title' => 'nullable|string|max:255',
            'title' => 'required|string|max:255',
            'duration' => 'nullable|string|max:60',
            'kkm' => 'required|integer|min:0|max:100',
            'shuffle_questions' => 'nullable|boolean',
            'allow_retake' => 'nullable|boolean',
            'max_attempts' => 'nullable|integer|min:1|max:999',
            'grading_method' => 'nullable|string|in:highest,latest',
            'questions' => 'nullable|array',
            'questions.*.question_text' => 'required_with:questions|string',
            'questions.*.question_type' => 'required_with:questions|string|in:multiple_choice,essay,mcq',
            'questions.*.options' => 'nullable|array',
            'questions.*.correct_answer' => 'nullable|string|max:20',
            'questions.*.answer_key' => 'nullable|string',
            'questions.*.points' => 'nullable|integer|min:1|max:100',
            'questions.*.similarity_threshold' => 'nullable|integer|min:50|max:100',
            'questions.*.ai_detector_enabled' => 'nullable|boolean',
            'questions.*.ai_action' => 'nullable|string|in:warn_review,zero_score',
            'questions.*.image_url' => 'nullable|string|max:2000',
        ]);

        $durationStr = trim((string) ($validated['duration'] ?? '20 Menit')) ?: '20 Menit';
        preg_match('/\d+/', $durationStr, $m);
        $durationMins = isset($m[0]) ? max(1, (int) $m[0]) : 20;

        $allowRetake = (bool) ($validated['allow_retake'] ?? false);
        $rawMaxAttempts = $request->input('max_attempts');
        $maxAttempts = $allowRetake
            ? (($rawMaxAttempts === null || $rawMaxAttempts === '') ? null : max(1, (int) $validated['max_attempts']))
            : 1;
        $gradingMethod = $allowRetake
            ? (($validated['grading_method'] ?? 'highest') === 'latest' ? 'latest' : 'highest')
            : 'highest';

        $lessonKey = trim((string) ($validated['lesson_key'] ?? '')) ?: null;
        $quizAttrs = [
            'course_slug' => $validated['course_slug'] ?? null,
            'course_title' => $validated['course_title'] ?? null,
            'module_title' => $validated['module_title'] ?? null,
            'title' => trim($validated['title']),
            'duration' => $durationStr,
            'duration_minutes' => $durationMins,
            'kkm' => (int) $validated['kkm'],
            'shuffle_questions' => (bool) ($validated['shuffle_questions'] ?? false),
            'allow_retake' => $allowRetake,
            'max_attempts' => $maxAttempts,
            'grading_method' => $gradingMethod,
            'created_by' => auth()->id(),
        ];

        $quiz = $lessonKey
            ? \App\Domain\Learning\Models\Quiz::updateOrCreate(['lesson_key' => $lessonKey], $quizAttrs)
            : \App\Domain\Learning\Models\Quiz::create($quizAttrs);

        if (is_array($validated['questions'] ?? null)) {
            $quiz->questions()->delete();
            foreach ($validated['questions'] as $idx => $qItem) {
                $qType = $qItem['question_type'] === 'mcq' ? 'multiple_choice' : $qItem['question_type'];
                $pts = (int) ($qItem['points'] ?? 10);
                $quiz->questions()->create([
                    'quiz_title' => $quiz->title,
                    'question_text' => trim((string) $qItem['question_text']),
                    'question_type' => $qType,
                    'options_json' => $qType === 'multiple_choice' ? array_values($qItem['options'] ?? []) : null,
                    'correct_answer' => $qType === 'multiple_choice' ? strtoupper((string) ($qItem['correct_answer'] ?? 'A')) : null,
                    'answer_key' => $qType === 'essay' ? ($qItem['answer_key'] ?? null) : null,
                    'max_score' => $pts,
                    'points' => $pts,
                    'similarity_threshold' => $qType === 'essay' ? max(50, min(100, (int) ($qItem['similarity_threshold'] ?? 70))) : 70,
                    'ai_detector_enabled' => $qType === 'essay' ? (array_key_exists('ai_detector_enabled', $qItem) ? (bool) $qItem['ai_detector_enabled'] : true) : true,
                    'ai_action' => $qType === 'essay' ? (in_array(($qItem['ai_action'] ?? 'warn_review'), ['warn_review', 'zero_score'], true) ? $qItem['ai_action'] : 'warn_review') : 'warn_review',
                    'image_url' => $qItem['image_url'] ?? null,
                    'order' => $idx + 1,
                ]);
            }
        }

        $quiz->load('questions');

        return response()->json([
            'success' => true,
            'message' => 'Kuis & butir soal berhasil disimpan ke database!',
            'quiz' => $quiz,
        ]);
    }

    public function recordQuizAttempt(Request $request): JsonResponse
    {
        $userId = auth()->id();
        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'quiz_id' => 'nullable|integer|exists:quizzes,id',
            'lesson_key' => 'nullable|string|max:120',
            'score' => 'required|integer|min:0|max:100',
            'answers' => 'nullable|array',
        ]);

        $quiz = null;
        if (!empty($validated['quiz_id'])) {
            $quiz = \App\Domain\Learning\Models\Quiz::find($validated['quiz_id']);
        } elseif (!empty($validated['lesson_key'])) {
            $quiz = \App\Domain\Learning\Models\Quiz::where('lesson_key', $validated['lesson_key'])->first();
        }

        $lessonKey = trim((string) ($validated['lesson_key'] ?? $quiz?->lesson_key ?? '')) ?: null;
        $existingQuery = \App\Domain\Learning\Models\QuizAttempt::where('user_id', $userId);
        if ($quiz) {
            $existingQuery->where(function ($q) use ($quiz) {
                $q->where('quiz_id', $quiz->id);
                if ($quiz->lesson_key) {
                    $q->orWhere('lesson_key', $quiz->lesson_key);
                }
            });
        } elseif ($lessonKey) {
            $existingQuery->where('lesson_key', $lessonKey);
        } else {
            $existingQuery->whereRaw('1 = 0');
        }

        $existingAttempts = $existingQuery->orderBy('attempt_number')->get();
        $attemptCount = $existingAttempts->count();

        $allowRetake = $quiz ? (bool) $quiz->allow_retake : false;
        $effectiveMax = $allowRetake ? $quiz->max_attempts : 1;

        if ($effectiveMax !== null && $attemptCount >= $effectiveMax) {
            return response()->json([
                'success' => false,
                'message' => 'Batas percobaan pengerjaan kuis telah habis.',
            ], 422);
        }

        $attempt = \App\Domain\Learning\Models\QuizAttempt::create([
            'quiz_id' => $quiz?->id,
            'lesson_key' => $lessonKey,
            'user_id' => $userId,
            'attempt_number' => $attemptCount + 1,
            'score' => (int) $validated['score'],
            'answers' => $validated['answers'] ?? [],
            'submitted_at' => now(),
        ]);

        $allAttempts = $existingAttempts->push($attempt);
        $gradingMethod = $quiz ? ($quiz->grading_method ?: 'highest') : 'highest';
        $finalScore = $gradingMethod === 'latest'
            ? (int) $attempt->score
            : (int) $allAttempts->max('score');

        return response()->json([
            'success' => true,
            'attempt' => [
                'id' => $attempt->id,
                'attempt_number' => $attempt->attempt_number,
                'score' => $attempt->score,
                'submitted_at' => optional($attempt->submitted_at)->toIso8601String(),
            ],
            'attempts' => $allAttempts->map(function ($a) {
                return [
                    'id' => $a->id,
                    'attempt_number' => (int) $a->attempt_number,
                    'score' => (int) $a->score,
                    'submitted_at' => optional($a->submitted_at)->toIso8601String(),
                ];
            })->values()->all(),
            'attempt_count' => $allAttempts->count(),
            'final_score' => $finalScore,
            'grading_method' => $gradingMethod,
        ]);
    }
}
