<?php

namespace App\Http\Controllers\Teacher;

use App\Domain\Learning\Models\Assignment;
use App\Domain\Learning\Models\Submission;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    /**
     * Hitung persentase kecocokan jawaban siswa terhadap kunci jawaban guru (0-100).
     */
    public static function calculateSimilarity(?string $studentAnswer, ?string $answerKey): int
    {
        $normStudent = self::normalizeText($studentAnswer ?? '');
        $normKey = self::normalizeText($answerKey ?? '');

        if ($normKey === '' || $normStudent === '') {
            return 0;
        }

        // 1. Kecocokan kata kunci utama
        $keyWords = array_values(array_unique(array_filter(
            explode(' ', $normKey),
            fn (string $w) => mb_strlen($w) >= 2
        )));

        $keywordScore = 0.0;
        if (count($keyWords) > 0) {
            $matched = 0;
            foreach ($keyWords as $word) {
                if (str_contains($normStudent, $word)) {
                    $matched++;
                }
            }
            $keywordScore = ($matched / count($keyWords)) * 100;
        }

        // 2. Kecocokan teks keseluruhan (similar_text)
        $textPercent = 0.0;
        similar_text($normStudent, $normKey, $textPercent);

        $combined = (int) round(($keywordScore * 0.65) + ($textPercent * 0.35));

        return max(0, min(100, $combined));
    }

    private static function normalizeText(string $text): string
    {
        $lower = mb_strtolower($text, 'UTF-8');
        $clean = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $lower) ?? $lower;
        return trim(preg_replace('/\s+/', ' ', $clean) ?? $clean);
    }

    /**
     * API Smart Asisten: cek kecocokan teks jawaban siswa dengan kunci jawaban.
     */
    public function analyzeSimilarity(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'student_answer' => 'nullable|string',
            'answer_key' => 'nullable|string',
        ]);

        $percentage = self::calculateSimilarity(
            $validated['student_answer'] ?? '',
            $validated['answer_key'] ?? ''
        );

        $label = $percentage >= 80
            ? 'Sangat Cocok'
            : ($percentage >= 50 ? 'Cukup Cocok' : 'Perlu Ditinjau');

        return response()->json([
            'success' => true,
            'similarity_percentage' => $percentage,
            'label' => $label,
        ]);
    }

    /**
     * Simpan tugas baru beserta kunci jawaban opsional.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'class_names' => 'nullable|string|max:255',
            'due_date' => 'nullable|date',
            'answer_key' => 'nullable|string',
            'status' => 'nullable|string|in:published,draft',
            'allow_late_submission' => 'nullable|boolean',
            'instructions' => 'nullable|array',
            'instructions.pengantar' => 'required|string|min:3',
            'instructions.ketentuan' => 'required|string|min:3',
            'instructions.kriteria' => 'nullable|string',
            'instructions.tips' => 'nullable|string',
            'instructions.referensi' => 'nullable|string',
            'instructions.penilaian' => 'nullable|string',
            'instructions.lainnya' => 'nullable|string',
        ], [
            'title.required' => 'Judul tugas wajib diisi.',
            'instructions.pengantar.required' => 'Instruksi Tugas (Pengantar) wajib diisi sebagai panduan siswa.',
            'instructions.ketentuan.required' => 'Instruksi Tugas (Ketentuan Tugas) wajib diisi sebagai panduan siswa.',
        ]);

        $assignment = Assignment::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'class_names' => $validated['class_names'] ?? null,
            'due_date' => $validated['due_date'] ?? null,
            'answer_key' => $validated['answer_key'] ?? null,
            'instructions_json' => $validated['instructions'] ?? null,
            'allow_late_submission' => $validated['allow_late_submission'] ?? true,
            'status' => $validated['status'] ?? 'published',
            'created_by' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tugas berhasil disimpan.',
            'assignment' => $assignment,
        ]);
    }

    /**
     * Perbarui tugas & kunci jawaban.
     */
    public function update(Request $request, int $assignment): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'class_names' => 'nullable|string|max:255',
            'due_date' => 'nullable|date',
            'answer_key' => 'nullable|string',
            'status' => 'nullable|string|in:published,draft',
            'allow_late_submission' => 'nullable|boolean',
            'instructions' => 'nullable|array',
            'instructions.pengantar' => 'required|string|min:3',
            'instructions.ketentuan' => 'required|string|min:3',
            'instructions.kriteria' => 'nullable|string',
            'instructions.tips' => 'nullable|string',
            'instructions.referensi' => 'nullable|string',
            'instructions.penilaian' => 'nullable|string',
            'instructions.lainnya' => 'nullable|string',
        ], [
            'title.required' => 'Judul tugas wajib diisi.',
            'instructions.pengantar.required' => 'Instruksi Tugas (Pengantar) wajib diisi sebagai panduan siswa.',
            'instructions.ketentuan.required' => 'Instruksi Tugas (Ketentuan Tugas) wajib diisi sebagai panduan siswa.',
        ]);

        $model = Assignment::find($assignment);
        if ($model) {
            $model->update([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'class_names' => $validated['class_names'] ?? null,
                'due_date' => $validated['due_date'] ?? null,
                'answer_key' => $validated['answer_key'] ?? null,
                'instructions_json' => $validated['instructions'] ?? $model->instructions_json,
                'allow_late_submission' => $validated['allow_late_submission'] ?? ($model->allow_late_submission ?? true),
                'status' => $validated['status'] ?? $model->status,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Tugas berhasil diperbarui.',
            'assignment' => $model,
        ]);
    }

    /**
     * Simpan nilai & catatan guru untuk pengumpulan tugas siswa.
     */
    public function gradeSubmission(Request $request, int $submission): JsonResponse
    {
        $decision = (string) ($request->input('decision') ?: $request->input('review_status') ?: 'approved');
        if (!in_array($decision, ['approved', 'rejected'], true)) {
            $decision = 'approved';
        }

        if ($decision === 'rejected') {
            $validated = $request->validate([
                'teacher_feedback' => 'required|string|min:5|max:2000',
                'similarity_percentage' => 'nullable|integer|min:0|max:100',
            ], [
                'teacher_feedback.required' => 'Catatan revisi / alasan penolakan wajib diisi.',
                'teacher_feedback.min' => 'Catatan revisi / alasan penolakan minimal 5 karakter.',
            ]);
            $scoreVal = null;
            $checklistJson = null;
        } else {
            $validated = $request->validate([
                'score' => 'required|integer|min:0|max:100',
                'similarity_percentage' => 'nullable|integer|min:0|max:100',
                'teacher_feedback' => 'nullable|string|max:2000',
                'checklist' => 'nullable|array',
            ], [
                'score.required' => 'Nilai wajib diisi saat menerima tugas.',
            ]);
            $scoreVal = (int) $validated['score'];
            $checklistJson = isset($validated['checklist'])
                ? json_encode(array_values(array_map('boolval', $validated['checklist'])))
                : null;
        }

        $now = now();
        $model = Submission::find($submission);
        if ($model) {
            $subUpdate = [
                'score' => $scoreVal,
                'similarity_percentage' => $validated['similarity_percentage'] ?? $model->similarity_percentage,
                'teacher_feedback' => $validated['teacher_feedback'] ?? null,
                'graded_at' => $now,
            ];
            if (\Illuminate\Support\Facades\Schema::hasColumn('submissions', 'review_checklist_json')) {
                $subUpdate['review_checklist_json'] = $checklistJson;
            }
            $model->update($subUpdate);

            if (\Illuminate\Support\Facades\Schema::hasTable('assignment_submissions')) {
                $asUpdate = [
                    'status' => $decision,
                    'score' => $scoreVal,
                    'teacher_feedback' => $validated['teacher_feedback'] ?? null,
                    'reviewed_at' => $now,
                    'updated_at' => $now,
                ];
                if (\Illuminate\Support\Facades\Schema::hasColumn('assignment_submissions', 'review_checklist_json')) {
                    $asUpdate['review_checklist_json'] = $checklistJson;
                }
                \Illuminate\Support\Facades\DB::table('assignment_submissions')
                    ->where('assignment_id', $model->assignment_id)
                    ->where('student_user_id', $model->student_user_id)
                    ->update($asUpdate);
            }
        }

        return response()->json([
            'success' => true,
            'message' => $decision === 'approved'
                ? 'Tugas diterima & nilai berhasil disimpan!'
                : 'Tugas ditandai perlu revisi dan catatan dikirim ke siswa.',
            'data' => [
                'id' => $submission,
                'decision' => $decision,
                'score' => $scoreVal,
                'review_status' => $decision,
                'checklist' => $checklistJson ? json_decode($checklistJson, true) : null,
                'similarity_percentage' => $validated['similarity_percentage'] ?? null,
                'teacher_feedback' => $validated['teacher_feedback'] ?? null,
                'graded_at' => $now->toDateTimeString(),
            ],
        ]);
    }
}
