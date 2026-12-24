<!DOCTYPE html>
<html lang="id" class="bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        window.addEventListener('error', function(event) {
            console.error('Captured Global Error:', event);
            var errDiv = document.getElementById('debug-error-box');
            if (!errDiv) {
                errDiv = document.createElement('div');
                errDiv.id = 'debug-error-box';
                errDiv.style.cssText = 'position:fixed;top:10px;left:10px;right:10px;z-index:999999;background:#fee2e2;border:2px solid #ef4444;color:#991b1b;padding:16px;border-radius:12px;font-family:monospace;font-size:13px;white-space:pre-wrap;box-shadow:0 10px 15px -3px rgba(0,0,0,0.1);max-height:80vh;overflow:auto;';
                document.body.prepend(errDiv);
            }
            errDiv.innerHTML = '<h3 style="margin:0 0 8px 0;font-weight:bold;color:#b91c1c;">⚠️ Terdeteksi Error JavaScript / Kompilasi:</h3>' + 
                '<div><strong>Pesan:</strong> ' + (event.message || event.error) + '</div>' +
                (event.filename ? '<div><strong>File:</strong> ' + event.filename + ':' + event.lineno + ':' + event.colno + '</div>' : '') +
                (event.error && event.error.stack ? '<pre style="margin-top:8px;font-size:11px;background:#fef2f2;padding:8px;border-radius:6px;overflow:auto;">' + event.error.stack + '</pre>' : '');
        });
    </script>
    <title>SMK Mutuharjo Teacher Portal</title>
    <script>
        @php
            $__tUser = Auth::user();
            $__tGenderRaw = strtoupper(trim((string) ($__tUser ? ($__tUser->gender ?? 'L') : 'L')));
            $__tIsFemale = ($__tGenderRaw === 'P' || str_contains(strtolower($__tGenderRaw), 'perempuan') || str_contains(strtolower($__tGenderRaw), 'wanita'));
        @endphp
        window.__AUTH_TEACHER__ = {
            name: {!! json_encode($__tUser ? $__tUser->name : 'Bpk. Budi Santoso, S.Kom.') !!},
            username: {!! json_encode($__tUser ? ($__tUser->username ?? 'guru') : 'guru') !!},
            gender: {!! json_encode($__tIsFemale ? 'P' : 'L') !!},
            isFemale: {!! json_encode($__tIsFemale) !!},
            avatarStorageKey: {!! json_encode($__tUser ? ('smk_mutuharjo_avatar_v2_user_' . $__tUser->id) : 'smk_mutuharjo_avatar_v2') !!}
        };
        @php
            $dbStudents = [];
            try {
                $dbStudents = \Illuminate\Support\Facades\DB::table('student_profiles as sp')
                    ->join('users as u', 'u.id', '=', 'sp.user_id')
                    ->leftJoin('student_enrollments as se', function ($join) {
                        $join->on('se.student_user_id', '=', 'u.id')->where('se.status', '=', 'active');
                    })
                    ->leftJoin('class_groups as cg', 'cg.id', '=', 'se.class_group_id')
                    ->whereNull('u.deleted_at')
                    ->select('u.id as user_id', 'u.name', 'u.username', 'sp.student_number as nis', 'cg.name as class_name')
                    ->orderBy('u.name')
                    ->get()
                    ->toArray();
                $dbAssignmentsForTeacher = \Illuminate\Support\Facades\DB::table('assignments')
                    ->orderByDesc('id')
                    ->get()
                    ->map(function ($a) {
                        $subs = \Illuminate\Support\Facades\DB::table('submissions')
                            ->where('assignment_id', $a->id)
                            ->orderByDesc('submitted_at')
                            ->get()
                            ->map(function ($s) use ($a) {
                                $files = [];
                                $gdriveLink = '';
                                $subStatus = ($s->graded_at !== null || $s->score !== null)
                                    ? (((int) ($s->score ?? 100) >= 75) ? 'approved' : 'rejected')
                                    : 'submitted';

                                $reviewChecklist = null;
                                $projectLink = '';
                                if (\Illuminate\Support\Facades\Schema::hasTable('assignment_submissions')) {
                                    $as = \Illuminate\Support\Facades\DB::table('assignment_submissions')
                                        ->where('assignment_id', $a->id)
                                        ->where('student_user_id', $s->student_user_id)
                                        ->first();
                                    if ($as) {
                                        $subStatus = $as->status ?: $subStatus;
                                        $gdriveLink = $as->gdrive_link ?: '';
                                        $projectLink = $as->project_link ?? '';
                                        if (!empty($as->review_checklist_json)) {
                                            $decodedChk = json_decode($as->review_checklist_json, true);
                                            if (is_array($decodedChk)) $reviewChecklist = $decodedChk;
                                        }
                                        if (\Illuminate\Support\Facades\Schema::hasTable('assignment_submission_files')) {
                                            $files = \Illuminate\Support\Facades\DB::table('assignment_submission_files')
                                                ->where('assignment_submission_id', $as->id)
                                                ->orderBy('id')
                                                ->get()
                                                ->map(fn ($f) => [
                                                    'id' => (int) $f->id,
                                                    'originalName' => $f->original_name,
                                                    'fileSize' => (int) $f->file_size,
                                                    'downloadUrl' => route('tugas.file.serve', ['fileId' => $f->id], false),
                                                ])
                                                ->values()
                                                ->toArray();
                                        }
                                    }
                                }
                                if ($reviewChecklist === null && !empty($s->review_checklist_json)) {
                                    $decodedLegacy = json_decode($s->review_checklist_json, true);
                                    if (is_array($decodedLegacy)) $reviewChecklist = $decodedLegacy;
                                }

                                return [
                                    'id' => $s->id,
                                    'studentUserId' => $s->student_user_id,
                                    'studentName' => $s->student_name,
                                    'className' => $s->class_name,
                                    'submittedAt' => $s->submitted_at ? \Carbon\Carbon::parse($s->submitted_at)->format('d M Y, H:i') : '-',
                                    'isLate' => (bool) (($as->is_late ?? false) || $s->is_late),
                                    'lateMinutes' => (int) ($as->late_minutes ?? 0),
                                    'fileName' => $s->file_name,
                                    'fileUrl' => $s->file_url,
                                    'files' => $files,
                                    'gdriveLink' => $gdriveLink,
                                    'projectLink' => $projectLink,
                                    'submissionStatus' => $subStatus,
                                    'reviewChecklist' => $reviewChecklist,
                                    'answerText' => $s->answer_text ?: '-',
                                    'score' => $s->score,
                                    'teacherFeedback' => $s->teacher_feedback ?: '',
                                    'gradedAt' => $s->graded_at ? \Carbon\Carbon::parse($s->graded_at)->format('d M Y, H:i') : null,
                                ];
                            })
                            ->values()
                            ->toArray();

                        $classes = array_values(array_filter(array_map('trim', explode(',', (string) ($a->class_names ?? '')))));
                        $decodedInstructions = !empty($a->instructions_json) ? (json_decode($a->instructions_json, true) ?: null) : null;
                        $submittedCount = count($subs);
                        $onTimeCount = collect($subs)->filter(fn ($sub) => empty($sub['isLate']))->count();
                        $onTimeRate = $submittedCount > 0 ? (int) round(($onTimeCount / $submittedCount) * 100) : 100;
                        return [
                            'id' => $a->id,
                            'title' => $a->title,
                            'description' => $a->description ?: '',
                            'classes' => !empty($classes) ? $classes : ['X RPL 1'],
                            'dueDate' => $a->due_date ? \Carbon\Carbon::parse($a->due_date)->format('d M Y, H:i') : '-',
                            'dueDateIso' => $a->due_date ? \Carbon\Carbon::parse($a->due_date)->format('Y-m-d\TH:i') : '',
                            'allowLateSubmission' => isset($a->allow_late_submission) ? (bool) $a->allow_late_submission : true,
                            'instructions' => $decodedInstructions ?: [
                                'pengantar' => '',
                                'ketentuan' => '',
                                'kriteria' => '',
                                'tips' => '',
                                'referensi' => '',
                                'penilaian' => '',
                                'lainnya' => '',
                            ],
                            'onTimeRate' => $onTimeRate,
                            'totalStudents' => $submittedCount,
                            'status' => $a->status ?: 'published',
                            'answerKey' => $a->answer_key ?: '',
                            'submissions' => $subs,
                        ];
                    })
                    ->values()
                    ->toArray();
                $dbQuizAttempts = [];
                if (\Illuminate\Support\Facades\Schema::hasTable('quiz_attempts')) {
                    $dbQuizAttempts = \Illuminate\Support\Facades\DB::table('quiz_attempts')
                        ->orderByDesc('created_at')
                        ->get()
                        ->map(function ($qa) {
                            $items = [];
                            if (!empty($qa->items_json)) {
                                $decoded = json_decode($qa->items_json, true);
                                if (is_array($decoded)) {
                                    $items = $decoded;
                                }
                            }
                            return [
                                'id' => (int) $qa->id,
                                'studentUserId' => $qa->student_user_id ? (int) $qa->student_user_id : null,
                                'studentName' => $qa->student_name ?: 'Siswa',
                                'className' => $qa->class_name ?: 'X RPL 1',
                                'courseSlug' => $qa->course_slug ?: 'umum',
                                'courseTitle' => $qa->course_title ?: 'Pembelajaran',
                                'moduleTitle' => $qa->module_title ?: 'Modul Pembelajaran',
                                'quizLessonId' => $qa->quiz_lesson_id,
                                'quizTitle' => $qa->quiz_title ?: 'Kuis Evaluasi',
                                'isFinalExam' => (bool) $qa->is_final_exam,
                                'score' => (int) $qa->score,
                                'passingScore' => (int) ($qa->passing_score ?? 75),
                                'passed' => (bool) $qa->passed,
                                'correctCount' => (int) $qa->correct_count,
                                'totalQuestions' => (int) $qa->total_questions,
                                'items' => $items,
                                'teacherScore' => $qa->teacher_score !== null ? (int) $qa->teacher_score : null,
                                'teacherNote' => $qa->teacher_note ?? '',
                                'gradedAt' => $qa->graded_at ? \Carbon\Carbon::parse($qa->graded_at)->format('d M Y, H:i') : null,
                                'submittedAt' => $qa->created_at ? \Carbon\Carbon::parse($qa->created_at)->format('d M Y, H:i') : '-',
                            ];
                        })
                        ->values()
                        ->toArray();
                }

                $dbQuizEssayAnswers = [];
                if (\Illuminate\Support\Facades\Schema::hasTable('quiz_answers')) {
                    $dbQuizEssayAnswers = \Illuminate\Support\Facades\DB::table('quiz_answers as ans')
                        ->leftJoin('quiz_questions as qq', 'qq.id', '=', 'ans.quiz_question_id')
                        ->orderByDesc('ans.created_at')
                        ->select(
                            'ans.*',
                            'qq.quiz_title as question_quiz_title',
                            'qq.question_text as question_text',
                            'qq.answer_key as question_answer_key',
                            'qq.max_score as question_max_score',
                            'qq.similarity_threshold as question_similarity_threshold',
                            'qq.ai_detector_enabled as question_ai_detector_enabled',
                            'qq.ai_action as question_ai_action'
                        )
                        ->get()
                        ->map(function ($row) {
                            return [
                                'id' => (int) $row->id,
                                'studentName' => $row->student_name ?: 'Siswa',
                                'className' => $row->class_name ?: 'X RPL 1',
                                'quizTitle' => $row->question_quiz_title ?: 'Kuis Uraian',
                                'questionText' => $row->question_text ?: '-',
                                'answerKey' => $row->question_answer_key ?: '',
                                'maxScore' => (int) ($row->question_max_score ?? 20),
                                'similarityThreshold' => (int) ($row->question_similarity_threshold ?? 70),
                                'aiDetectorEnabled' => (bool) ($row->question_ai_detector_enabled ?? true),
                                'aiAction' => $row->question_ai_action ?: 'warn_review',
                                'answerText' => $row->answer_text ?: '',
                                'similarityPercentage' => (int) ($row->similarity_percentage ?? 0),
                                'isAiGenerated' => (bool) ($row->is_ai_generated ?? false),
                                'aiConfidence' => (int) ($row->ai_confidence ?? 0),
                                'aiReason' => $row->ai_reason ?: '',
                                'pasteCount' => (int) ($row->paste_count ?? 0),
                                'typingDurationSeconds' => $row->typing_duration_seconds !== null ? (int) $row->typing_duration_seconds : null,
                                'autoScore' => (int) ($row->auto_score ?? 0),
                                'finalScore' => $row->final_score !== null ? (int) $row->final_score : null,
                                'teacherNote' => $row->teacher_note ?? '',
                                'submittedAt' => $row->created_at ? \Carbon\Carbon::parse($row->created_at)->format('d M Y, H:i') : '-',
                            ];
                        })
                        ->values()
                        ->toArray();
                }
            } catch (\Throwable $e) {
                $dbStudents = [];
                $dbAssignmentsForTeacher = [];
                $dbQuizAttempts = [];
                $dbQuizEssayAnswers = [];
            }

            $dbQuizzesMap = [];
            try {
                if (\Illuminate\Support\Facades\Schema::hasTable('quizzes')) {
                    $dbQuizzesMap = \App\Domain\Learning\Models\Quiz::with('questions')
                        ->get()
                        ->mapWithKeys(function ($qz) {
                            $key = $qz->lesson_key ?: ('quiz_' . $qz->id);
                            return [
                                $key => [
                                    'id' => $qz->id,
                                    'lessonKey' => $qz->lesson_key,
                                    'title' => $qz->title,
                                    'duration' => $qz->duration,
                                    'durationMinutes' => $qz->duration_minutes,
                                    'kkm' => $qz->kkm,
                                    'shuffleQuestions' => (bool) $qz->shuffle_questions,
                                    'allowRetake' => (bool) ($qz->allow_retake ?? false),
                                    'maxAttempts' => $qz->max_attempts,
                                    'gradingMethod' => $qz->grading_method ?: 'highest',
                                    'questions' => $qz->questions->map(function ($qq) {
                                        return [
                                            'id' => $qq->id,
                                            'question_text' => $qq->question_text,
                                            'question_type' => $qq->question_type ?: 'multiple_choice',
                                            'options' => is_array($qq->options_json) ? $qq->options_json : ['', '', '', ''],
                                            'correct_answer' => $qq->correct_answer ?: 'A',
                                            'answer_key' => $qq->answer_key ?: '',
                                            'points' => (int) ($qq->points ?? $qq->max_score ?? 10),
                                            'similarity_threshold' => (int) ($qq->similarity_threshold ?? 70),
                                            'ai_detector_enabled' => $qq->ai_detector_enabled !== null ? (bool) $qq->ai_detector_enabled : true,
                                            'ai_action' => $qq->ai_action ?: 'warn_review',
                                            'image_url' => $qq->image_url ?: '',
                                        ];
                                    })->values()->toArray(),
                                ],
                            ];
                        })
                        ->toArray();
                }
            } catch (\Throwable $e) {
                $dbQuizzesMap = [];
            }

            $trashRetentionDays = 7;
            try {
                if (\Illuminate\Support\Facades\Auth::check() && \Illuminate\Support\Facades\Schema::hasTable('teacher_profiles') && \Illuminate\Support\Facades\Schema::hasColumn('teacher_profiles', 'trash_retention_days')) {
                    $retVal = \Illuminate\Support\Facades\DB::table('teacher_profiles')->where('user_id', \Illuminate\Support\Facades\Auth::id())->value('trash_retention_days');
                    if ($retVal && in_array((int) $retVal, [3, 7, 14, 30], true)) {
                        $trashRetentionDays = (int) $retVal;
                    }
                }
                if (\Illuminate\Support\Facades\Schema::hasTable('teacher_courses')) {
                    \App\Domain\Learning\Models\TeacherCourse::purgeExpiredForTeacher(\Illuminate\Support\Facades\Auth::id(), $trashRetentionDays);
                }
            } catch (\Throwable $e) {}

            $dbTeacherSchedules = [];
            try {
                if (\Illuminate\Support\Facades\Auth::check() && \Illuminate\Support\Facades\Schema::hasTable('class_schedules')) {
                    $teacherId = \Illuminate\Support\Facades\Auth::id();
                    $palette = [
                        ['borderColor' => 'border-l-blue-600', 'badgeBg' => 'bg-blue-600 text-white'],
                        ['borderColor' => 'border-l-indigo-600', 'badgeBg' => 'bg-indigo-600 text-white'],
                        ['borderColor' => 'border-l-emerald-600', 'badgeBg' => 'bg-emerald-700 text-white'],
                        ['borderColor' => 'border-l-sky-600', 'badgeBg' => 'bg-sky-600 text-white'],
                        ['borderColor' => 'border-l-amber-600', 'badgeBg' => 'bg-amber-600 text-white'],
                        ['borderColor' => 'border-l-violet-600', 'badgeBg' => 'bg-violet-600 text-white'],
                    ];
                    $rows = \Illuminate\Support\Facades\DB::table('class_schedules as cs')
                        ->leftJoin('class_groups as cg', 'cg.id', '=', 'cs.class_id')
                        ->leftJoin('subjects as s', 's.id', '=', 'cs.subject_id')
                        ->where('cs.teacher_id', $teacherId)
                        ->select(
                            'cs.id',
                            'cs.class_id',
                            'cg.name as class_name',
                            'cg.code as class_code',
                            'cg.capacity as class_capacity',
                            'cs.subject_id',
                            's.name as subject_name',
                            's.category as subject_category',
                            'cs.day_of_week',
                            'cs.start_time',
                            'cs.end_time'
                        )
                        ->orderByRaw("FIELD(cs.day_of_week, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')")
                        ->orderBy('cs.start_time')
                        ->get();

                    $dayCounters = [];
                    $dbTeacherSchedules = $rows->values()->map(function ($sc, $idx) use ($palette, &$dayCounters) {
                        $day = $sc->day_of_week ?: 'Senin';
                        $dayCounters[$day] = ($dayCounters[$day] ?? 0) + 1;
                        $start = substr((string) $sc->start_time, 0, 5);
                        $end = substr((string) $sc->end_time, 0, 5);
                        $diffMinutes = max(45, (int) round((strtotime($sc->end_time) - strtotime($sc->start_time)) / 60));
                        $jp = max(1, (int) round($diffMinutes / 45));
                        $color = $palette[$idx % count($palette)];
                        $className = $sc->class_name ?: ($sc->class_code ?: '-');
                        $subjectName = $sc->subject_name ?: 'Mata Pelajaran';

                        return [
                            'id' => (int) $sc->id,
                            'classId' => $sc->class_id ? (int) $sc->class_id : null,
                            'subjectId' => $sc->subject_id ? (int) $sc->subject_id : null,
                            'day' => $day,
                            'sessionName' => 'Sesi ' . $dayCounters[$day],
                            'time' => $start . ' - ' . $end . ' WIB',
                            'duration' => $jp . ' Jam Pelajaran (' . $jp . ' JP)',
                            'tagType' => 'Jadwal Pelajaran',
                            'borderColor' => $color['borderColor'],
                            'badgeBg' => $color['badgeBg'],
                            'classCode' => $className,
                            'major' => $subjectName,
                            'subjectCategory' => $sc->subject_category ?: 'Mata Pelajaran',
                            'subjectName' => $subjectName,
                            'room' => 'Ruang Kelas ' . $className,
                            'students' => ($sc->class_capacity ? ($sc->class_capacity . ' Kapasitas') : 'Kelas Terdaftar'),
                            'currentModule' => 'Sesuai Jadwal Pelajaran Sekolah',
                            'status' => 'active',
                            'primaryBtnText' => 'Presensi Siswa',
                            'secondaryBtnText' => 'Ajukan Jadwal Pengganti',
                        ];
                    })->toArray();
                }
            } catch (\Throwable $e) {
                $dbTeacherSchedules = [];
            }
            $dbHomeroomData = \App\Http\Controllers\Teacher\TeacherHomeroomController::getHomeroomData(\Illuminate\Support\Facades\Auth::id());
            $dbTeacherGradeRecap = \App\Http\Controllers\Teacher\TeacherGradeRecapController::getTeacherGradeRecapData(\Illuminate\Support\Facades\Auth::id());
            $dbTeacherScheduleDates = \App\Services\TeacherScheduleDateService::getScheduleDatesForTeacher(\Illuminate\Support\Facades\Auth::id());
        @endphp
        window.__DB_STUDENTS__ = {!! json_encode($dbStudents) !!};
        window.__DB_TEACHER_ASSIGNMENTS__ = {!! json_encode($dbAssignmentsForTeacher ?? []) !!};
        window.__DB_QUIZ_ATTEMPTS__ = {!! json_encode($dbQuizAttempts ?? []) !!};
        window.__DB_QUIZ_ESSAY_ANSWERS__ = {!! json_encode($dbQuizEssayAnswers ?? []) !!};
        window.__DB_QUIZZES__ = {!! json_encode($dbQuizzesMap ?? []) !!};
        window.__DB_TEACHER_SCHEDULES__ = {!! json_encode($dbTeacherSchedules ?? []) !!};
        window.__DB_TEACHER_SCHEDULE_DATES__ = {!! json_encode($dbTeacherScheduleDates ?? []) !!};
        window.__DB_HOMEROOM_DATA__ = {!! json_encode($dbHomeroomData ?? ['isHomeroomTeacher' => false, 'classes' => []]) !!};
        window.__DB_TEACHER_GRADE_RECAP__ = {!! json_encode($dbTeacherGradeRecap ?? ['kkm' => 75, 'cards' => []]) !!};
        window.__INITIAL_TEACHER_VIEW__ = {!! json_encode($initialView ?? null) !!};
        window.__INITIAL_TEACHER_CLASS_SUBJECT_ID__ = {!! json_encode($initialClassSubjectId ?? null) !!};
        window.__TEACHER_TRASH_RETENTION_DAYS__ = {{ (int) ($trashRetentionDays ?? 7) }};
    </script>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <style>
        .teacher-modal-scroll {
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }
        .teacher-modal-scroll::-webkit-scrollbar {
            width: 5px;
        }
        .teacher-modal-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        .teacher-modal-scroll::-webkit-scrollbar-thumb {
            background-color: #cbd5e1;
            border-radius: 9999px;
        }
        .teacher-modal-scroll::-webkit-scrollbar-button {
            display: none;
        }
    </style>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- React, ReactDOM, Babel (Zero External Library Dependencies) -->
    <script crossorigin="anonymous" src="https://unpkg.com/react@18/umd/react.development.js"></script>
    <script crossorigin="anonymous" src="https://unpkg.com/react-dom@18/umd/react-dom.development.js"></script>
    <script crossorigin="anonymous" src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
    @include('partials.animations')
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-800">
    <div id="root"></div>

    <script type="text/babel" src="/js/teacher-portal-shared.jsx?v={{ time() }}"></script>
    <script type="text/babel" src="/js/teacher-portal-app.jsx?v={{ time() }}"></script>
</body>
</html>
