<!DOCTYPE html>
<html lang="id" class="bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        window.addEventListener('error', function(event) {
            var errDiv = document.getElementById('debug-error-box');
            if (!errDiv && document.body) {
                errDiv = document.createElement('div');
                errDiv.id = 'debug-error-box';
                errDiv.style.cssText = 'position:fixed;top:10px;left:10px;right:10px;z-index:999999;background:#fee2e2;border:2px solid #ef4444;color:#991b1b;padding:16px;border-radius:12px;font-family:monospace;font-size:13px;white-space:pre-wrap;max-height:80vh;overflow:auto;';
                document.body.prepend(errDiv);
            }
            if (errDiv) {
                errDiv.textContent = 'Error JS: ' + (event.message || event.error) +
                    (event.filename ? '\nFile: ' + event.filename + ':' + event.lineno + ':' + event.colno : '') +
                    (event.error && event.error.stack ? '\n' + event.error.stack : '');
            }
        });
    </script>
    <title>Evaluasi & Kuis Siswa - SMK Mutuharjo E-Learning</title>

    <!-- Google Fonts: Inter, Plus Jakarta Sans, Lora (Serif), Lexend (Accessible) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Lexend:wght@400;500;600;700&family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Inter"', '"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- React 18, ReactDOM, Babel (Zero External CDN Icons / 100% Raw Inline SVGs) -->
    <script crossorigin="anonymous" src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
    <script crossorigin="anonymous" src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
    <script crossorigin="anonymous" src="https://unpkg.com/@babel/standalone/babel.min.js"></script>

    <script>
        window.__CURRENT_COURSE__ = @json($course ?? null);
        @php
            $authStudent = [
                'id' => Auth::check() ? Auth::id() : null,
                'name' => Auth::check() ? Auth::user()->name : 'Siswa',
                'username' => Auth::check() ? (Auth::user()->username ?? 'siswa') : 'siswa',
                'className' => null,
            ];
            $dbAssignments = [];
            $dbSubmissions = [];
            try {
                if (Auth::check()) {
                    $enroll = \Illuminate\Support\Facades\DB::table('student_enrollments as se')
                        ->join('class_groups as cg', 'cg.id', '=', 'se.class_group_id')
                        ->where('se.student_user_id', Auth::id())
                        ->where('se.status', 'active')
                        ->select('cg.name')
                        ->first();
                    if ($enroll) {
                        $authStudent['className'] = $enroll->name;
                    }
                    if (\Illuminate\Support\Facades\Schema::hasTable('assignment_submissions')) {
                        $newSubs = \Illuminate\Support\Facades\DB::table('assignment_submissions')
                            ->where('student_user_id', Auth::id())
                            ->get();
                        $filesBySub = [];
                        if ($newSubs->isNotEmpty() && \Illuminate\Support\Facades\Schema::hasTable('assignment_submission_files')) {
                            $subIds = $newSubs->pluck('id')->all();
                            foreach (\Illuminate\Support\Facades\DB::table('assignment_submission_files')->whereIn('assignment_submission_id', $subIds)->orderBy('id')->get() as $f) {
                                $filesBySub[$f->assignment_submission_id][] = [
                                    'id' => (int) $f->id,
                                    'original_name' => $f->original_name,
                                    'file_size' => (int) $f->file_size,
                                    'mime_type' => $f->mime_type,
                                    'download_url' => route('tugas.file.serve', ['fileId' => $f->id], false),
                                ];
                            }
                        }
                        $mappedNew = $newSubs->map(function ($s) use ($filesBySub) {
                            return [
                                'id' => (int) $s->id,
                                'assignment_id' => (int) $s->assignment_id,
                                'status' => $s->status ?: 'draft',
                                'gdrive_link' => $s->gdrive_link ?? '',
                                'project_link' => $s->project_link ?? '',
                                'student_note' => $s->student_note ?? '',
                                'teacher_feedback' => $s->teacher_feedback ?? '',
                                'score' => $s->score !== null ? (int) $s->score : null,
                                'checklist' => !empty($s->review_checklist_json) ? (json_decode($s->review_checklist_json, true) ?: null) : null,
                                'submitted_at' => $s->submitted_at ? \Carbon\Carbon::parse($s->submitted_at)->format('d M Y, H:i') : null,
                                'reviewed_at' => $s->reviewed_at ? \Carbon\Carbon::parse($s->reviewed_at)->format('d M Y, H:i') : null,
                                'files' => $filesBySub[$s->id] ?? [],
                            ];
                        })->keyBy('assignment_id');
                    } else {
                        $mappedNew = collect();
                    }

                    $legacySubs = \Illuminate\Support\Facades\DB::table('submissions')
                        ->where('student_user_id', Auth::id())
                        ->get();
                    foreach ($legacySubs as $ls) {
                        if (!$mappedNew->has($ls->assignment_id)) {
                            $isGraded = $ls->graded_at !== null || $ls->score !== null;
                            $isApp = $isGraded && ((int) ($ls->score ?? 100) >= 75);
                            $mappedNew->put($ls->assignment_id, [
                                'id' => (int) $ls->id,
                                'assignment_id' => (int) $ls->assignment_id,
                                'status' => $isGraded ? ($isApp ? 'approved' : 'rejected') : 'submitted',
                                'gdrive_link' => '',
                                'project_link' => '',
                                'student_note' => $ls->answer_text !== '-' ? ($ls->answer_text ?? '') : '',
                                'teacher_feedback' => $ls->teacher_feedback ?? '',
                                'score' => $ls->score !== null ? (int) $ls->score : null,
                                'checklist' => !empty($ls->review_checklist_json) ? (json_decode($ls->review_checklist_json, true) ?: null) : null,
                                'submitted_at' => $ls->submitted_at ? \Carbon\Carbon::parse($ls->submitted_at)->format('d M Y, H:i') : null,
                                'reviewed_at' => $ls->graded_at ? \Carbon\Carbon::parse($ls->graded_at)->format('d M Y, H:i') : null,
                                'files' => $ls->file_name ? [[
                                    'id' => 0,
                                    'original_name' => $ls->file_name,
                                    'file_size' => 0,
                                    'mime_type' => '',
                                    'download_url' => $ls->file_url ?: '#',
                                ]] : [],
                            ]);
                        }
                    }
                    $dbSubmissions = $mappedNew->values()->toArray();
                }
                $courseSlugVal = is_array($course ?? null) ? ($course['slug'] ?? ($kuis ?? '')) : ($kuis ?? '');
                $assignmentsQuery = \Illuminate\Support\Facades\DB::table('assignments')
                    ->where('status', '!=', 'draft');
                if (\Illuminate\Support\Facades\Schema::hasColumn('assignments', 'course_slug')) {
                    $assignmentsQuery->where('course_slug', $courseSlugVal);
                }
                $dbAssignments = $assignmentsQuery
                    ->orderBy('id')
                    ->get()
                    ->toArray();
                $dbCourseProgress = null;
                if (Auth::check() && \Illuminate\Support\Facades\Schema::hasTable('student_learning_progress')) {
                    if ($courseSlugVal !== '') {
                        $progRow = \Illuminate\Support\Facades\DB::table('student_learning_progress')
                            ->where('student_user_id', Auth::id())
                            ->where('course_slug', $courseSlugVal)
                            ->first();
                        if ($progRow) {
                            $dbCourseProgress = [
                                'slug' => $progRow->course_slug,
                                'lastLessonId' => $progRow->last_lesson_id,
                                'lessonProgress' => !empty($progRow->lesson_progress_json)
                                    ? (json_decode($progRow->lesson_progress_json, true) ?: [])
                                    : [],
                            ];
                        }
                    }
                }
                $dbQuizzes = [];
                if (\Illuminate\Support\Facades\Schema::hasTable('quizzes') && \Illuminate\Support\Facades\Schema::hasTable('quiz_questions')) {
                    $quizRows = \App\Domain\Learning\Models\Quiz::with('questions')->get();
                    foreach ($quizRows as $qz) {
                        $qKey = $qz->lesson_key ?: ('quiz_' . $qz->id);
                        $dbQuizzes[$qKey] = [
                            'id' => $qz->id,
                            'lessonKey' => $qKey,
                            'courseSlug' => $qz->course_slug,
                            'title' => $qz->title,
                            'duration' => $qz->duration,
                            'durationMinutes' => (int) ($qz->duration_minutes ?? 20),
                            'kkm' => (int) ($qz->kkm ?? 75),
                            'shuffleQuestions' => (bool) ($qz->shuffle_questions ?? false),
                            'allowRetake' => (bool) ($qz->allow_retake ?? false),
                            'maxAttempts' => $qz->max_attempts,
                            'gradingMethod' => $qz->grading_method ?: 'highest',
                            'questions' => $qz->questions->map(function ($qq) {
                                return [
                                    'id' => $qq->id,
                                    'question_text' => $qq->question_text,
                                    'question_type' => $qq->question_type ?: 'multiple_choice',
                                    'options' => is_array($qq->options_json) ? $qq->options_json : [],
                                    'correct_answer' => $qq->correct_answer,
                                    'answer_key' => $qq->answer_key,
                                    'points' => (int) ($qq->points ?? 10),
                                    'similarity_threshold' => (int) ($qq->similarity_threshold ?? 70),
                                    'ai_detector_enabled' => $qq->ai_detector_enabled !== null ? (bool) $qq->ai_detector_enabled : true,
                                    'ai_action' => $qq->ai_action ?: 'warn_review',
                                    'image_url' => $qq->image_url,
                                ];
                            })->values()->all(),
                        ];
                    }
                }
                $dbQuizAttempts = [];
                if (Auth::check() && \Illuminate\Support\Facades\Schema::hasTable('quiz_attempts')) {
                    $attemptRows = \App\Domain\Learning\Models\QuizAttempt::where('user_id', Auth::id())
                        ->orderBy('attempt_number')
                        ->get();
                    foreach ($attemptRows as $att) {
                        $aKey = $att->lesson_key ?: ($att->quiz_id ? ('quiz_' . $att->quiz_id) : 'default');
                        $dbQuizAttempts[$aKey][] = [
                            'id' => $att->id,
                            'quiz_id' => $att->quiz_id,
                            'attempt_number' => (int) $att->attempt_number,
                            'score' => (int) $att->score,
                            'submitted_at' => optional($att->submitted_at)->toIso8601String(),
                        ];
                    }
                }
            } catch (\Throwable $e) {}
        @endphp
        window.__AUTH_STUDENT__ = {!! json_encode($authStudent) !!};
        window.__DB_ASSIGNMENTS__ = {!! json_encode($dbAssignments) !!};
        window.__DB_SUBMISSIONS__ = {!! json_encode($dbSubmissions) !!};
        window.__DB_COURSE_PROGRESS__ = {!! json_encode($dbCourseProgress) !!};
        window.__DB_QUIZZES__ = {!! json_encode($dbQuizzes ?? []) !!};
        window.__DB_QUIZ_ATTEMPTS__ = {!! json_encode($dbQuizAttempts ?? []) !!};
        window.__AUTH_AVATAR__ = {
            gender: {!! json_encode(
                (Auth::check() && (
                    Auth::user()->gender === 'P' ||
                    optional(Auth::user()->studentProfile)->gender === 'P' ||
                    optional(Auth::user()->teacherProfile)->gender === 'P'
                )) ? 'cewe' : 'cowo'
            ) !!},
            storageKey: {!! json_encode(Auth::check() ? ('smk_mutuharjo_avatar_v2_user_' . Auth::id()) : 'smk_mutuharjo_avatar_v2') !!}
        };
    </script>
    @include('partials.animations')
    <style>
        .cmd-palette-scroll {
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }
        .cmd-palette-scroll.cmd-dark {
            scrollbar-color: #334155 transparent;
        }
        .cmd-palette-scroll::-webkit-scrollbar {
            width: 6px;
        }
        .cmd-palette-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        .cmd-palette-scroll::-webkit-scrollbar-thumb {
            background-color: #cbd5e1;
            border-radius: 9999px;
        }
        .cmd-palette-scroll.cmd-dark::-webkit-scrollbar-thumb {
            background-color: #334155;
        }
        .cmd-palette-scroll::-webkit-scrollbar-button {
            display: none;
        }
        .study-prose {
            max-width: 100%;
            width: 100%;
            color: inherit;
            font-size: inherit;
            line-height: 1.8;
            letter-spacing: -0.005em;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .study-prose p,
        .study-prose li,
        .study-prose [class*="text-sm"],
        .study-prose [class*="text-xs"] {
            font-size: inherit !important;
            line-height: 1.8 !important;
        }
        .study-prose > * + * {
            margin-top: 1.15em;
        }
        .study-prose h2 {
            font-size: 1.4em;
            font-weight: 700;
            line-height: 1.32;
            margin-top: 1.65em;
            margin-bottom: 0.55em;
            letter-spacing: -0.02em;
        }
        .study-prose h3, .study-prose h4 {
            color: #0f172a;
            font-size: 1.18em;
            font-weight: 700;
            line-height: 1.38;
            margin-top: 1.45em;
            margin-bottom: 0.5em;
            letter-spacing: -0.015em;
        }
        .study-prose code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.88em !important;
            padding: 0.15em 0.42em;
            border-radius: 0.375rem;
            background-color: #f1f5f9;
            color: #2563eb;
        }
        .study-prose.prose-invert code {
            background-color: #242b3b !important;
            color: #60a5fa !important;
        }
        .study-prose.prose-invert {
            color: #e2e8f0;
        }
        .study-prose.prose-invert h2,
        .study-prose.prose-invert h3,
        .study-prose.prose-invert h4,
        .study-prose.prose-invert strong,
        .study-prose.prose-invert b {
            color: #f8fafc !important;
        }
        .study-prose.prose-invert p,
        .study-prose.prose-invert li,
        .study-prose.prose-invert .text-slate-500,
        .study-prose.prose-invert .text-slate-600,
        .study-prose.prose-invert .text-slate-700,
        .study-prose.prose-invert .text-slate-800,
        .study-prose.prose-invert .text-slate-900,
        .study-prose.prose-invert .text-gray-500,
        .study-prose.prose-invert .text-gray-600,
        .study-prose.prose-invert .text-gray-700,
        .study-prose.prose-invert .text-gray-800,
        .study-prose.prose-invert .text-gray-900 {
            color: #d8dee9 !important;
        }
        .study-prose.prose-invert [class*="bg-white"],
        .study-prose.prose-invert [class*="bg-slate-50"],
        .study-prose.prose-invert [class*="bg-slate-100"],
        .study-prose.prose-invert [class*="bg-gray-50"],
        .study-prose.prose-invert [class*="bg-gray-100"] {
            background-color: #232734 !important;
            border-color: #323848 !important;
        }
        .study-prose.prose-invert [class*="bg-blue-50"],
        .study-prose.prose-invert [class*="bg-blue-100"],
        .study-prose.prose-invert [class*="bg-sky-50"],
        .study-prose.prose-invert [class*="bg-indigo-50"] {
            background-color: rgba(59, 130, 246, 0.14) !important;
            border-color: rgba(59, 130, 246, 0.35) !important;
        }
        .study-prose.prose-invert [class*="text-blue-600"],
        .study-prose.prose-invert [class*="text-blue-700"],
        .study-prose.prose-invert [class*="text-blue-800"],
        .study-prose.prose-invert [class*="text-blue-900"],
        .study-prose.prose-invert [class*="text-sky-700"],
        .study-prose.prose-invert [class*="text-sky-800"] {
            color: #93c5fd !important;
        }
        .study-prose.prose-invert [class*="bg-emerald-50"] {
            background-color: rgba(16, 185, 129, 0.14) !important;
            border-color: rgba(16, 185, 129, 0.35) !important;
        }
        .study-prose.prose-invert [class*="text-emerald-700"],
        .study-prose.prose-invert [class*="text-emerald-800"] {
            color: #6ee7b7 !important;
        }
        .study-prose.prose-invert [class*="bg-amber-50"] {
            background-color: rgba(245, 158, 11, 0.14) !important;
            border-color: rgba(245, 158, 11, 0.35) !important;
        }
        .study-prose.prose-invert [class*="text-amber-700"],
        .study-prose.prose-invert [class*="text-amber-800"] {
            color: #fcd34d !important;
        }
        .study-prose.prose-invert [class*="border-slate-200"],
        .study-prose.prose-invert [class*="border-slate-300"],
        .study-prose.prose-invert [class*="border-gray-200"],
        .study-prose.prose-invert [class*="border-blue-200"] {
            border-color: #323848 !important;
        }
        .study-prose.prose-invert table {
            border-color: #323848;
        }
        .study-prose.prose-invert th,
        .study-prose.prose-invert td {
            border-bottom-color: #323848;
            color: #e2e8f0;
        }
        .study-prose.prose-invert th {
            background-color: #232734;
            color: #f8fafc;
        }
        .study-prose ul, .study-prose ol {
            padding-left: 1.45rem;
            margin-top: 0.85rem;
            margin-bottom: 0.85rem;
        }
        .study-prose ul {
            list-style-type: disc;
        }
        .study-prose ul ul {
            list-style-type: circle;
            margin-top: 0.45rem;
            margin-bottom: 0.45rem;
        }
        .study-prose ol {
            list-style-type: decimal;
        }
        .study-prose li + li {
            margin-top: 0.45rem;
        }
        .study-prose table {
            display: table;
            width: 100%;
            max-width: 100%;
            border-collapse: collapse;
            margin: 1.35rem 0;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            overflow: hidden;
        }
        .study-prose th, .study-prose td {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            font-size: 0.92em;
        }
        .study-prose th {
            background-color: #f8fafc;
            color: #0f172a;
            font-weight: 700;
        }
        .study-prose pre, .study-prose code {
            max-width: 100%;
            overflow-x: auto;
        }
    </style>
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-800">
    <div id="root"></div>

@verbatim
    <script type="text/babel">
        const { useState, useEffect, useRef } = React;

        // 100% RAW INLINE SVGs
        const Icons = {
            Toga: ({ className = "w-5 h-5 text-white" }) => (
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                    <path d="M6 12v5c3 3 9 3 12 0v-5" />
                </svg>
            ),
            ArrowLeft: ({ className = "w-4 h-4" }) => (
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
            ),
            ArrowRight: ({ className = "w-4 h-4" }) => (
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            ),
            Check: ({ className = "w-4 h-4 text-emerald-600" }) => (
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round" className={className}>
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            ),
            Lock: ({ className = "w-3.5 h-3.5 text-slate-400" }) => (
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
                    <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                </svg>
            ),
            Timer: ({ className = "w-4 h-4 text-blue-600" }) => (
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
            ),
            RotateCcw: ({ className = "w-4 h-4" }) => (
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
                    <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path>
                    <path d="M3 3v5h5"></path>
                </svg>
            ),
            BookOpen: ({ className = "w-4 h-4" }) => (
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" className={className}>
                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                </svg>
            )
        };

        function StudentEvaluationPortal() {
            const courseData = window.__CURRENT_COURSE__ || null;

            // Build modules list and auto-append PENUTUP (Rangkuman Kelas + Ujian Akhir) from teacher's content
            const rawModules = (courseData && Array.isArray(courseData.modules)) ? courseData.modules : [];
            const hasPenutup = rawModules.some(m => String(m?.title || '').trim().toUpperCase() === 'PENUTUP');

            const stripHtmlText = (html) => String(html || '')
                .replace(/<style[\s\S]*?<\/style>/gi, ' ')
                .replace(/<[^>]+>/g, ' ')
                .replace(/\s+/g, ' ')
                .trim();

            const escapeHtml = (str) => String(str || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');

            const buildPenutupModule = () => {
                if (!rawModules.length || hasPenutup) return null;
                const summarySections = [];
                const combinedQuestions = [];
                const seenQuestions = new Set();

                const pushUniqueQuestion = (q) => {
                    if (!q || !q.question) return;
                    const key = String(q.question).trim().toLowerCase();
                    if (!seenQuestions.has(key)) {
                        seenQuestions.add(key);
                        combinedQuestions.push(q);
                    }
                };

                const buildLessonSummaryBlock = (lesson) => {
                    const htmlStr = String(lesson.content || '').trim();
                    const blocks = [];
                    const visuals = [];

                    if (htmlStr && typeof DOMParser !== 'undefined') {
                        try {
                            const doc = new DOMParser().parseFromString(htmlStr, 'text/html');

                            // Pertahankan tabel, figure, dan gambar yang ada di materi
                            doc.body.querySelectorAll('table').forEach((tbl) => {
                                visuals.push(`<div class="my-4 overflow-x-auto">${tbl.outerHTML}</div>`);
                            });
                            doc.body.querySelectorAll('figure').forEach((fig) => {
                                visuals.push(`<div class="my-4">${fig.outerHTML}</div>`);
                            });
                            doc.body.querySelectorAll('img').forEach((img) => {
                                if (!img.closest('figure')) {
                                    visuals.push(`<div class="my-4">${img.outerHTML}</div>`);
                                }
                            });

                            // Ambil 1-2 paragraf ringkas yang enak dibaca dari isi materi
                            const paras = Array.from(doc.body.querySelectorAll('p'))
                                .map((p) => (p.textContent || '').replace(/\s+/g, ' ').trim())
                                .filter((t) => t.length > 20);

                            if (paras.length > 0) {
                                paras.slice(0, 2).forEach((pTxt) => {
                                    const clipped = pTxt.length > 320
                                        ? `${pTxt.slice(0, pTxt.lastIndexOf(' ', 320) > 160 ? pTxt.lastIndexOf(' ', 320) : 320).trim()}...`
                                        : pTxt;
                                    blocks.push(`<p>${escapeHtml(clipped)}</p>`);
                                });
                            }

                            // Jika materi berbentuk daftar poin (ul/ol), sertakan poin-poin intinya
                            const listEls = Array.from(doc.body.querySelectorAll('ul > li, ol > li'))
                                .map((li) => (li.textContent || '').replace(/\s+/g, ' ').trim())
                                .filter(Boolean);
                            if (listEls.length > 0 && blocks.length < 2) {
                                const liHtml = listEls.slice(0, 5).map((txt) => {
                                    const shortTxt = txt.length > 200 ? `${txt.slice(0, 197).trim()}...` : txt;
                                    return `<li>${escapeHtml(shortTxt)}</li>`;
                                }).join('');
                                blocks.push(`<ul>${liHtml}</ul>`);
                            }
                        } catch (e) {}
                    }

                    if (blocks.length === 0) {
                        const fallback = stripHtmlText(htmlStr).replace(/\s+/g, ' ').trim() || String(lesson.summary || '').trim();
                        if (fallback) {
                            const clipped = fallback.length > 320
                                ? `${fallback.slice(0, fallback.lastIndexOf(' ', 320) > 160 ? fallback.lastIndexOf(' ', 320) : 320).trim()}...`
                                : fallback;
                            blocks.push(`<p>${escapeHtml(clipped)}</p>`);
                        }
                    }

                    if (blocks.length === 0 && visuals.length === 0) return '';
                    return `
                        <h3 class="mt-8 mb-3">${escapeHtml(lesson.title)}</h3>
                        ${blocks.join('')}
                        ${visuals.join('')}
                    `;
                };

                rawModules.forEach((m) => {
                    const materiItems = (m.lessons || []).filter(l => l.type !== 'kuis' && l.type !== 'tugas' && l.type !== 'submission');
                    if (materiItems.length > 0) {
                        const topicBlocks = materiItems.map(buildLessonSummaryBlock).filter(Boolean).join('');
                        if (topicBlocks) {
                            summarySections.push(`
                                <h2 class="mt-10 mb-2">Rangkuman ${escapeHtml(m.title)}</h2>
                                <p>Kita telah belajar banyak hal dalam materi ${escapeHtml(m.title)}. Kami siapkan rangkuman materi terhadap hal yang telah Anda pelajari selama ini. Harapannya, Anda dapat mengingat kembali setiap materi yang disampaikan.</p>
                                ${topicBlocks}
                            `);
                        }
                    }
                    (m.lessons || []).forEach((l) => {
                        if (l.type === 'kuis' && Array.isArray(l.questions)) {
                            l.questions.forEach(pushUniqueQuestion);
                        }
                    });
                });

                if (courseData?.quiz?.questions && Array.isArray(courseData.quiz.questions)) {
                    courseData.quiz.questions.forEach(pushUniqueQuestion);
                }

                const rangkumanHtml = `
                    <p>Selamat! Anda sudah melewati dan mempelajari seluruh materi dan kuis di kelas <strong>${escapeHtml(courseData?.title || 'Pembelajaran')}</strong>. Kami yakin, proses ini tidaklah mudah. Penuh tantangan yang dihadapi untuk sampai di titik ini. Dalam rangka menguatkan kembali materi yang telah dipelajari, kami siapkan rangkuman dari seluruh materi. Harapannya, Anda dapat mengingat kembali setiap materi dan sebagai persiapan menghadapi Ujian Akhir juga.</p>
                    ${summarySections.join('')}
                    <div class="mt-6 rounded-xl border border-blue-200 bg-blue-50/70 p-4">
                        <p class="font-bold text-blue-800">Siap Menghadapi Ujian Akhir?</p>
                        <p class="mt-1">Pastikan Anda telah memahami setiap poin rangkuman di atas sebelum melanjutkan ke <strong>Ujian Akhir</strong> yang menggabungkan seluruh evaluasi kuis pada kelas ini.</p>
                    </div>
                `;

                const slugBase = courseData?.slug || 'course';
                return {
                    id: `${slugBase}-penutup`,
                    title: 'PENUTUP',
                    lessons: [
                        {
                            id: `${slugBase}-penutup-rangkuman`,
                            title: 'Rangkuman Kelas',
                            type: 'materi',
                            status: 'terkunci',
                            content: rangkumanHtml,
                        },
                        {
                            id: `${slugBase}-penutup-ujian-akhir`,
                            title: 'Ujian Akhir',
                            type: 'kuis',
                            isFinalExam: true,
                            status: 'terkunci',
                            questions: combinedQuestions,
                        },
                    ],
                };
            };

            const autoPenutup = buildPenutupModule();
            const dbAssignments = Array.isArray(window.__DB_ASSIGNMENTS__) ? window.__DB_ASSIGNMENTS__ : [];
            const dbSubmissions = Array.isArray(window.__DB_SUBMISSIONS__) ? window.__DB_SUBMISSIONS__ : [];
            const hasExplicitSubmissionLesson = rawModules.some(m => (m.lessons || []).some(l => l.type === 'tugas' || l.type === 'submission'));
            const dbAssignmentModule = (!hasExplicitSubmissionLesson && dbAssignments.length > 0)
                ? {
                    id: `${courseData?.slug || 'course'}-proyek-akhir`,
                    title: 'Proyek Akhir',
                    lessons: dbAssignments.map((a) => {
                        const sub = dbSubmissions.find((s) => Number(s.assignment_id) === Number(a.id)) || null;
                        return {
                            id: `tugas-${a.id}`,
                            assignmentId: a.id,
                            title: a.title,
                            type: 'tugas',
                            status: 'terkunci',
                            description: a.description || 'Kerjakan tugas proyek sesuai instruksi yang diberikan oleh guru pengampu.',
                            dueDate: a.due_date || null,
                            submission: sub,
                        };
                    })
                }
                : null;
            const defaultModules = [
                ...rawModules,
                ...(autoPenutup ? [autoPenutup] : []),
                ...(dbAssignmentModule ? [dbAssignmentModule] : [])
            ];
            const defaultLessons = [];
            defaultModules.forEach((m, mIdx) => {
                (m.lessons || []).forEach((l, lIdx) => {
                    defaultLessons.push({
                        ...l,
                        moduleTitle: m.title,
                        moduleIdx: mIdx,
                        lessonIdx: lIdx
                    });
                });
            });

            // Initial selected lesson (restore last opened lesson on refresh, or pick first active)
            const activeLessonKey = `smk_mutuharjo_active_lesson_${courseData?.slug || 'default'}`;
            const activeScreenKey = `smk_mutuharjo_active_screen_${courseData?.slug || 'default'}`;
            const initialLesson = (() => {
                try {
                    const savedId = localStorage.getItem(activeLessonKey);
                    if (savedId) {
                        const matched = defaultLessons.find(l => String(l.id) === String(savedId));
                        if (matched) return matched;
                    }
                } catch (e) {}
                return defaultLessons.find(l => l.status === 'aktif' && l.type !== 'kuis') 
                    || defaultLessons.find(l => l.type !== 'kuis') 
                    || (defaultLessons.length > 0 ? defaultLessons[0] : null);
            })();

            const [selectedLesson, setSelectedLesson] = useState(initialLesson);
            useEffect(() => {
                if (selectedLesson?.id) {
                    try { localStorage.setItem(activeLessonKey, String(selectedLesson.id)); } catch (e) {}
                }
            }, [selectedLesson?.id, activeLessonKey]);
            const [mobileModulesOpen, setMobileModulesOpen] = useState(false);
            const [sidebarOpen, setSidebarOpen] = useState(true);
            const [sidebarTab, setSidebarTab] = useState('modules'); // 'modules' | 'notes'
            const [expandedModules, setExpandedModules] = useState(() => {
                const initMap = {};
                if (initialLesson && initialLesson.moduleIdx !== undefined) {
                    initMap[initialLesson.moduleIdx] = true;
                } else {
                    initMap[0] = true;
                }
                return initMap;
            });
            useEffect(() => {
                if (!selectedLesson) return;
                const foundIdx = defaultModules.findIndex(m => (m.lessons || []).some(l => l.id === selectedLesson.id));
                if (foundIdx >= 0) {
                    setExpandedModules(prev => (prev[foundIdx] ? prev : { ...prev, [foundIdx]: true }));
                }
            }, [selectedLesson?.id]);
            const toggleModuleAccordion = (mIdx) => {
                setExpandedModules(prev => ({ ...prev, [mIdx]: !prev[mIdx] }));
            };
            const [searchModalOpen, setSearchModalOpen] = useState(false);
            const [moduleSearch, setModuleSearch] = useState('');
            const [searchActiveIndex, setSearchActiveIndex] = useState(0);
            useEffect(() => {
                setSearchActiveIndex(0);
            }, [moduleSearch, searchModalOpen]);
            const [settingsOpen, setSettingsOpen] = useState(false);
            const [isFullscreen, setIsFullscreen] = useState(false);

            const notesKey = `smk_mutuharjo_notes_${courseData?.slug || 'default'}`;
            const [studyNotes, setStudyNotes] = useState(() => {
                try { return localStorage.getItem(notesKey) || ''; } catch (e) { return ''; }
            });
            useEffect(() => {
                try { localStorage.setItem(notesKey, studyNotes); } catch (e) {}
            }, [studyNotes, notesKey]);

            const prefsKey = 'smk_mutuharjo_reading_prefs_v2';
            const [readingPrefs, setReadingPrefs] = useState(() => {
                const defaults = { disableNotes: false, theme: 'light', fontFamily: 'default', fontSize: 'medium', readingWidth: 'medium' };
                try {
                    const saved = JSON.parse(localStorage.getItem(prefsKey) || 'null');
                    if (saved) return { ...defaults, ...saved };
                    const legacy = JSON.parse(localStorage.getItem('smk_mutuharjo_reading_prefs') || 'null');
                    return legacy ? { ...defaults, theme: legacy.theme || 'light', disableNotes: Boolean(legacy.disableNotes), readingWidth: legacy.readingWidth || 'medium' } : defaults;
                } catch (e) { return defaults; }
            });
            useEffect(() => {
                try { localStorage.setItem(prefsKey, JSON.stringify(readingPrefs)); } catch (e) {}
            }, [readingPrefs]);

            useEffect(() => {
                const onKeyDown = (e) => {
                    if ((e.ctrlKey || e.metaKey) && e.key === '/') {
                        e.preventDefault();
                        setSearchModalOpen(prev => !prev);
                    } else if (e.key === 'Escape') {
                        setSearchModalOpen(false);
                        setSettingsOpen(false);
                    }
                };
                const onFsChange = () => setIsFullscreen(Boolean(document.fullscreenElement));
                window.addEventListener('keydown', onKeyDown);
                document.addEventListener('fullscreenchange', onFsChange);
                return () => {
                    window.removeEventListener('keydown', onKeyDown);
                    document.removeEventListener('fullscreenchange', onFsChange);
                };
            }, []);

            const toggleFullscreen = () => {
                if (!document.fullscreenElement) {
                    document.documentElement.requestFullscreen?.().catch(() => {});
                } else {
                    document.exitFullscreen?.().catch(() => {});
                }
            };

            const progressStorageKey = `smk_mutuharjo_lesson_progress_${courseData?.slug || 'default'}`;
            const [lessonProgress, setLessonProgress] = useState(() => {
                const init = {};
                defaultLessons.forEach(l => {
                    if (l.type === 'tugas' || l.type === 'submission') {
                        const subStatusInit = l.submission?.status;
                        const isApprovedInit = Boolean(
                            l.submission && (
                                subStatusInit === 'approved' ||
                                l.submission.graded_at ||
                                (l.submission.reviewed_at && subStatusInit !== 'rejected')
                            )
                        );
                        if (isApprovedInit) init[l.id] = 100;
                        else if (subStatusInit === 'rejected') init[l.id] = 0;
                        else if (l.submission && l.submission.submitted_at) init[l.id] = 50;
                        else init[l.id] = 0;
                    } else if (l.status === 'selesai') {
                        init[l.id] = 100;
                    } else {
                        init[l.id] = 0;
                    }
                });
                try {
                    const saved = JSON.parse(localStorage.getItem(progressStorageKey) || 'null');
                    if (saved && typeof saved === 'object') {
                        Object.keys(saved).forEach(k => {
                            const lessonObj = defaultLessons.find(l => l.id === k);
                            if (lessonObj && (lessonObj.type === 'tugas' || lessonObj.type === 'submission')) return;
                            init[k] = Math.max(init[k] || 0, Number(saved[k]) || 0);
                        });
                    }
                    const dbProgMap = window.__DB_COURSE_PROGRESS__?.lessonProgress;
                    if (dbProgMap && typeof dbProgMap === 'object') {
                        Object.keys(dbProgMap).forEach(k => {
                            const lessonObj = defaultLessons.find(l => l.id === k);
                            if (lessonObj && (lessonObj.type === 'tugas' || lessonObj.type === 'submission')) return;
                            init[k] = Math.max(init[k] || 0, Number(dbProgMap[k]) || 0);
                        });
                    }
                } catch (e) {}
                return init;
            });
            useEffect(() => {
                try { localStorage.setItem(progressStorageKey, JSON.stringify(lessonProgress)); } catch (e) {}
                if (courseData?.slug) {
                    try {
                        const doneCount = defaultLessons.filter(l => (lessonProgress[l.id] || 0) >= 100).length;
                        const totalCount = Math.max(1, defaultLessons.length);
                        const pctVal = Math.round((doneCount / totalCount) * 100);
                        const histMap = JSON.parse(localStorage.getItem('smk_mutuharjo_learning_history_v1') || '{}') || {};
                        histMap[courseData.slug] = {
                            slug: courseData.slug,
                            title: courseData.title || courseData.slug,
                            teacher: courseData.teacher || '',
                            category: courseData.category || 'Pembelajaran',
                            completedCount: doneCount,
                            totalModules: totalCount,
                            progressPct: pctVal,
                            lastLessonTitle: selectedLesson?.title || '',
                            lastModuleTitle: selectedLesson?.moduleTitle || '',
                            lastOpenedAt: Date.now()
                        };
                        localStorage.setItem('smk_mutuharjo_learning_history_v1', JSON.stringify(histMap));
                        const syncTimer = setTimeout(() => {
                            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                            fetch('/siswa/riwayat-belajar/sinkron', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken,
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({
                                    ...histMap[courseData.slug],
                                    lastLessonId: selectedLesson?.id ? String(selectedLesson.id) : null,
                                    lessonProgress: lessonProgress
                                })
                            })
                                .then(r => r.ok ? r.json() : null)
                                .then(data => {
                                    if (data?.certificate_notification && !document.getElementById('certIssuedToast')) {
                                        const el = document.createElement('div');
                                        el.id = 'certIssuedToast';
                                        el.className = 'fixed bottom-5 right-5 z-50 max-w-sm bg-emerald-600 text-white px-4 py-3.5 rounded-2xl shadow-xl border border-emerald-500 text-xs flex flex-col gap-2';
                                        const msgP = document.createElement('p');
                                        msgP.className = 'font-semibold leading-snug';
                                        msgP.textContent = data.certificate_notification;
                                        const linkA = document.createElement('a');
                                        linkA.href = `/siswa/sertifikat/${encodeURIComponent(courseData.slug)}`;
                                        linkA.className = 'inline-flex items-center justify-center px-3 py-1.5 rounded-xl bg-white text-emerald-700 font-bold hover:bg-emerald-50 transition w-max';
                                        linkA.textContent = 'Lihat Sertifikat →';
                                        el.appendChild(msgP);
                                        el.appendChild(linkA);
                                        document.body.appendChild(el);
                                        setTimeout(() => el.remove(), 8000);
                                    }
                                })
                                .catch(() => {});
                        }, 600);
                        return () => clearTimeout(syncTimer);
                    } catch (e) {}
                }
            }, [lessonProgress, progressStorageKey, selectedLesson?.id]);

            const readingMainRef = useRef(null);
            const updateScrollProgress = () => {
                const el = readingMainRef.current;
                if (!el || !selectedLesson || selectedLesson.type === 'kuis' || selectedLesson.type === 'tugas' || selectedLesson.type === 'submission') return;
                const docEl = document.documentElement;
                const maxScroll = Math.max(0, docEl.scrollHeight - window.innerHeight);
                let pct = 0;
                if (maxScroll <= 24) {
                    pct = 100;
                } else if (window.scrollY + window.innerHeight >= docEl.scrollHeight - 24) {
                    pct = 100;
                } else if (window.scrollY > 8) {
                    pct = Math.max(10, Math.min(95, Math.round((window.scrollY / maxScroll) * 100)));
                }
                if (pct > 0) {
                    setLessonProgress(prev => {
                        const curr = prev[selectedLesson.id] || 0;
                        if (pct <= curr) return prev;
                        return { ...prev, [selectedLesson.id]: pct };
                    });
                }
            };

            const isDark = readingPrefs.theme === 'dark';

            const isLessonLocked = (lesson) => {
                if (!lesson || lesson.status !== 'terkunci') return false;
                const idx = defaultLessons.findIndex(l => l.id === lesson.id);
                if (idx <= 0) return false;
                const prevLesson = defaultLessons[idx - 1];
                return (lessonProgress[prevLesson.id] || 0) < 100;
            };

            const renderLessonStatusIcon = (lesson) => {
                const isLocked = isLessonLocked(lesson);
                const pct = lessonProgress[lesson.id] || (lesson.status === 'selesai' ? 100 : 0);

                if (isLocked) {
                    return (
                        <span className={`w-5 h-5 rounded-full border flex items-center justify-center shrink-0 ${
                            isDark ? 'border-slate-600 bg-slate-800/80 text-slate-300' : 'border-slate-400/70 bg-slate-100 text-slate-600'
                        }`}>
                            <Icons.Lock className="w-3 h-3" />
                        </span>
                    );
                }
                if (pct >= 100) {
                    return (
                        <span className={`w-5 h-5 rounded-full border-2 flex items-center justify-center shrink-0 ${
                            isDark ? 'border-blue-500 bg-blue-500/15 text-blue-400' : 'border-blue-600 bg-blue-50 text-blue-600'
                        }`}>
                            <svg className="w-3 h-3" fill="none" stroke="currentColor" strokeWidth="3" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                    );
                }
                if (pct > 0) {
                    const r = 8;
                    const c = 2 * Math.PI * r;
                    const dashOffset = c - (c * pct) / 100;
                    return (
                        <span className="w-5 h-5 relative flex items-center justify-center shrink-0" title={`Proses membaca ${pct}%`}>
                            <svg className="w-5 h-5 -rotate-90" viewBox="0 0 20 20">
                                <circle cx="10" cy="10" r={r} fill="none" stroke={isDark ? '#334155' : '#cbd5e1'} strokeWidth="2.2" />
                                <circle cx="10" cy="10" r={r} fill="none" stroke={isDark ? '#3b82f6' : '#2563eb'} strokeWidth="2.2" strokeDasharray={c} strokeDashoffset={dashOffset} strokeLinecap="round" />
                            </svg>
                            <span className={`w-1.5 h-1.5 rounded-full absolute ${isDark ? 'bg-blue-400' : 'bg-blue-600'}`}></span>
                        </span>
                    );
                }
                return (
                    <span className={`w-5 h-5 rounded-full border-2 shrink-0 ${
                        isDark ? 'border-slate-600 bg-transparent' : 'border-slate-300 bg-white'
                    }`}></span>
                );
            };

            const completedCount = defaultLessons.filter(l => (lessonProgress[l.id] || 0) >= 100).length;
            const totalModulesCount = Math.max(1, defaultLessons.length);
            const progressPct = Math.round((completedCount / totalModulesCount) * 100);
            const isCourseCompleted = progressPct >= 100;

            const [currentScreen, setCurrentScreen] = useState(() => {
                try {
                    const params = new URLSearchParams(window.location.search);
                    const wantsSummary = params.get('view') === 'summary';
                    if (wantsSummary && isCourseCompleted) {
                        return 'summary';
                    }
                    const savedScreen = localStorage.getItem(activeScreenKey);
                    if (savedScreen === 'study' || savedScreen === 'task_instructions' || savedScreen === 'submission_review') {
                        return savedScreen;
                    }
                } catch (e) {}
                return 'study';
            }); // 'summary' | 'study' | 'quiz' | 'result' | 'task_instructions' | 'submission_review'
            useEffect(() => {
                if (currentScreen === 'summary' && !isCourseCompleted) {
                    setCurrentScreen('study');
                    return;
                }
                if (currentScreen === 'study' || currentScreen === 'task_instructions' || currentScreen === 'submission_review') {
                    try { localStorage.setItem(activeScreenKey, currentScreen); } catch (e) {}
                }
            }, [currentScreen, activeScreenKey, isCourseCompleted]);
            const [instructionTab, setInstructionTab] = useState('pengantar');
            const [submissionInstructionsOpen, setSubmissionInstructionsOpen] = useState(false);
            const [reviewAccordionOpen, setReviewAccordionOpen] = useState(true);
            const [moduleFeedbackChoice, setModuleFeedbackChoice] = useState(null); // 'puas' | 'tidak_puas' | null
            const [moduleFeedbackSent, setModuleFeedbackSent] = useState(false);
            const [localSubmissions, setLocalSubmissions] = useState({});
            const [submissionUploadNote, setSubmissionUploadNote] = useState('');
            const [submissionUploadLink, setSubmissionUploadLink] = useState('');
            const [submissionProjectLink, setSubmissionProjectLink] = useState('');
            const [submissionFile, setSubmissionFile] = useState(null);
            const [submissionUploading, setSubmissionUploading] = useState(false);
            const [submissionUploadError, setSubmissionUploadError] = useState('');
            const [submissionDragging, setSubmissionDragging] = useState(false);
            const [submissionConfirmOpen, setSubmissionConfirmOpen] = useState(false);
            const [submissionConfirmSubmitting, setSubmissionConfirmSubmitting] = useState(false);
            const [deletingFileId, setDeletingFileId] = useState(null);
            const submissionFileInputRef = useRef(null);
            const submissionCameraInputRef = useRef(null);
            useEffect(() => {
                if (selectedLesson && (selectedLesson.type === 'tugas' || selectedLesson.type === 'submission')) {
                    const sub = localSubmissions[selectedLesson.id] || selectedLesson.submission || null;
                    setSubmissionUploadLink(sub?.gdrive_link || '');
                    setSubmissionProjectLink(sub?.project_link || '');
                    setSubmissionUploadNote(sub?.student_note || '');
                    setSubmissionUploadError('');
                }
            }, [selectedLesson?.id]);
            useEffect(() => {
                if (currentScreen !== 'study') return;
                if (readingMainRef.current) {
                    readingMainRef.current.scrollTop = 0;
                }
                const t = setTimeout(updateScrollProgress, 120);
                return () => clearTimeout(t);
            }, [selectedLesson?.id, currentScreen]);
            const [currentQuestionIndex, setCurrentQuestionIndex] = useState(0);
            const [confirmStartOpen, setConfirmStartOpen] = useState(false);
            const [quizInfoAlertOpen, setQuizInfoAlertOpen] = useState(false);
            const [tabWarningOpen, setTabWarningOpen] = useState(false);
            const [confirmEndOpen, setConfirmEndOpen] = useState(false);
            const [quizTimeLeft, setQuizTimeLeft] = useState(300);

            const firstQuizId = defaultLessons.find(l => l.type === 'kuis')?.id;
            const legacyHistoryKey = `smk_mutuharjo_quiz_history_${courseData?.slug || 'default'}`;
            const legacyCooldownKey = `smk_mutuharjo_quiz_cooldown_${courseData?.slug || 'default'}`;

            const readQuizHistoryFor = (key, lessonId) => {
                try {
                    const saved = JSON.parse(localStorage.getItem(key) || 'null');
                    if (Array.isArray(saved) && saved.length > 0) return saved;
                    if (lessonId && firstQuizId && lessonId === firstQuizId) {
                        const legacy = JSON.parse(localStorage.getItem(legacyHistoryKey) || 'null');
                        return Array.isArray(legacy) ? legacy : [];
                    }
                    return [];
                } catch (e) { return []; }
            };

            const readCooldownFor = (key, lessonId) => {
                try {
                    const saved = Number(localStorage.getItem(key) || 0);
                    if (saved > Date.now()) return saved;
                    if (lessonId && firstQuizId && lessonId === firstQuizId) {
                        const legacy = Number(localStorage.getItem(legacyCooldownKey) || 0);
                        return legacy > Date.now() ? legacy : 0;
                    }
                    return 0;
                } catch (e) { return 0; }
            };

            const historyKey = `smk_mutuharjo_quiz_history_${courseData?.slug || 'default'}_${selectedLesson?.id || 'quiz'}`;
            const [quizHistory, setQuizHistory] = useState(() => readQuizHistoryFor(historyKey, selectedLesson?.id));
            useEffect(() => {
                setQuizHistory(readQuizHistoryFor(historyKey, selectedLesson?.id));
            }, [historyKey, selectedLesson?.id]);

            // Auto-sinkronisasi riwayat kuis lama dari localStorage ke database (sekali per attempt)
            useEffect(() => {
                const slug = courseData?.slug;
                if (!slug) return;
                const syncRegistryKey = 'smk_mutuharjo_quiz_db_synced_v1';
                let syncedMap = {};
                try { syncedMap = JSON.parse(localStorage.getItem(syncRegistryKey) || '{}') || {}; } catch (e) { syncedMap = {}; }
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const quizLessons = defaultLessons.filter(l => l.type === 'kuis');

                quizLessons.forEach((ql) => {
                    const key = `smk_mutuharjo_quiz_history_${slug}_${ql.id}`;
                    const list = readQuizHistoryFor(key, ql.id);
                    if (!Array.isArray(list) || list.length === 0) return;

                    list.forEach((att) => {
                        const sig = `${slug}__${ql.id}__${att.id || att.date}__${att.score}`;
                        if (syncedMap[sig]) return;
                        syncedMap[sig] = true;
                        try { localStorage.setItem(syncRegistryKey, JSON.stringify(syncedMap)); } catch (e) {}

                        const items = Array.isArray(att.items) ? att.items : [];
                        const correctCnt = items.filter(it => it.isCorrect).length;
                        const totalQ = Number(att.total || items.length || 0);
                        fetch('/siswa/kuis/kumpulkan', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                course_slug: slug,
                                course_title: courseData?.title || 'Pembelajaran',
                                module_title: ql.moduleTitle || 'Modul Pembelajaran',
                                quiz_lesson_id: String(ql.id),
                                quiz_title: ql.title || 'Kuis Evaluasi',
                                is_final_exam: Boolean(ql.isFinalExam),
                                score: Number(att.score || 0),
                                passing_score: 75,
                                passed: Boolean(att.passed ?? (Number(att.score || 0) >= 75)),
                                correct_count: correctCnt,
                                total_questions: totalQ,
                                submitted_at_ms: (typeof att.id === 'number' && att.id > 1000000000000) ? att.id : null,
                                items: items
                            })
                        }).catch(() => {});
                    });
                });
            }, [courseData?.slug]);

            useEffect(() => {
                const timer = setTimeout(() => {
                    if (window.__GLOBAL_LENIS__ && typeof window.__GLOBAL_LENIS__.resize === 'function') {
                        window.__GLOBAL_LENIS__.resize();
                    }
                    updateScrollProgress();
                }, 80);
                const onWinScroll = () => updateScrollProgress();
                window.addEventListener('scroll', onWinScroll, { passive: true });
                return () => {
                    clearTimeout(timer);
                    window.removeEventListener('scroll', onWinScroll);
                };
            }, [selectedLesson?.id, currentScreen, quizHistory.length, submissionInstructionsOpen]);
            const [activeResultAttempt, setActiveResultAttempt] = useState(null);

            const cooldownKey = `smk_mutuharjo_quiz_cooldown_${courseData?.slug || 'default'}_${selectedLesson?.id || 'quiz'}`;
            const [cooldownUntil, setCooldownUntil] = useState(() => readCooldownFor(cooldownKey, selectedLesson?.id));
            useEffect(() => {
                setCooldownUntil(readCooldownFor(cooldownKey, selectedLesson?.id));
            }, [cooldownKey, selectedLesson?.id]);
            const [cooldownSeconds, setCooldownSeconds] = useState(() => (cooldownUntil > Date.now() ? Math.ceil((cooldownUntil - Date.now()) / 1000) : 0));

            useEffect(() => {
                if (!cooldownUntil || cooldownUntil <= Date.now()) {
                    setCooldownSeconds(0);
                    return;
                }
                const updateCd = () => {
                    const rem = Math.max(0, Math.ceil((cooldownUntil - Date.now()) / 1000));
                    setCooldownSeconds(rem);
                    if (rem <= 0) {
                        setCooldownUntil(0);
                        try { localStorage.removeItem(cooldownKey); } catch (e) {}
                    }
                };
                updateCd();
                const t = setInterval(updateCd, 1000);
                return () => clearInterval(t);
            }, [cooldownUntil, cooldownKey]);

            const authAvatar = window.__AUTH_AVATAR__ || { gender: 'cowo', storageKey: 'smk_mutuharjo_avatar_v2' };
            const isFemaleAvatar = authAvatar.gender === 'cewe';
            const [savedAvatar] = useState(() => {
                try {
                    return JSON.parse(localStorage.getItem(authAvatar.storageKey) || 'null') || {};
                } catch (e) {
                    return {};
                }
            });
            const avatarHairMap = isFemaleAvatar ? {
                'hijab-1': '/assets/avatars/cewe/hijab/Figur dasar bersyal dengan bendera-4.png',
                'hijab-2': '/assets/avatars/cewe/hijab/Figur Crisscross terisolasi dengan bendera dan saku-2.png',
                'hijab-3': '/assets/avatars/cewe/hijab/Figur Turki bersyal dengan bendera-1.png',
                'hijab-4': '/assets/avatars/cewe/hijab/Figur Loose bersyal dengan saku tersembunyi-3.png',
            } : {
                'belah-samping': '/assets/avatars/cowo/rambut/rambut-belah-samping.png',
                'belah-tengah': '/assets/avatars/cowo/rambut/rambut-belah-tengah.png',
                'keriting': '/assets/avatars/cowo/rambut/rambut-keriting.png',
                'poni-pendek': '/assets/avatars/cowo/rambut/rambut-poni-pendek.png',
            };
            const avatarExprMap = isFemaleAvatar ? {
                'senyum': '/assets/avatars/cewe/ekspresi/ekspresi-siswi-senyum.png',
                'tertawa': '/assets/avatars/cewe/ekspresi/ekspresi-siswi-tertawa.png',
                'kaget': '/assets/avatars/cewe/ekspresi/ekspresi-siswi-kaget.png',
                'khawatir': '/assets/avatars/cewe/ekspresi/ekspresi-siswi-khawatir.png',
            } : {
                'senyum': '/assets/avatars/cowo/ekspresi/ekspresi-senyum.png',
                'tertawa': '/assets/avatars/cowo/ekspresi/ekspresi-tertawa.png',
                'kaget': '/assets/avatars/cowo/ekspresi/ekspresi-kaget.png',
                'khawatir': '/assets/avatars/cowo/ekspresi/ekspresi-khawatir.png',
            };
            const avatarGlassesMap = isFemaleAvatar ? {
                'oval-rosegold': '/assets/avatars/cewe/kacamata/Bingkai kacamata oval rose gold transparan-1.png',
                'bulat-lilac': '/assets/avatars/cewe/kacamata/Kacamata bulat lilac transparan-2.png',
                'cateye-plum': '/assets/avatars/cewe/kacamata/Kacamata cat-eye plum gelap transparan-3.png',
                'pink-transparan': '/assets/avatars/cewe/kacamata/Bingkai kacamata merah muda transparan-4.png',
            } : {
                'bulat-hitam': '/assets/avatars/cowo/kacamata/kacamata-bulat-hitam.png',
                'kotak-abu': '/assets/avatars/cowo/kacamata/kacamata-kotak-abu.png',
                'kotak-amber': '/assets/avatars/cowo/kacamata/kacamata-kotak-amber.png',
                'oval-biru': '/assets/avatars/cowo/kacamata/kacamata-oval-biru.png',
            };
            const avatarBaseSrc = isFemaleAvatar ? '/assets/avatars/cewe/base.png' : '/assets/avatars/cowo/base.png';
            const avatarExprSrc = avatarExprMap[savedAvatar.expr] || avatarExprMap['senyum'];
            const avatarHairSrc = avatarHairMap[savedAvatar.hair] || (isFemaleAvatar ? avatarHairMap['hijab-1'] : avatarHairMap['belah-samping']);
            const avatarHairStyle = isFemaleAvatar
                ? { width: '68%', left: '16.35%', top: '1%', maxWidth: 'none', height: 'auto' }
                : { width: '52%', left: savedAvatar.hair === 'keriting' ? '25.5%' : '24%', top: '-12.5%' };
            const avatarExprStyle = isFemaleAvatar
                ? { width: '26.5%', left: '36.8%', top: '14.2%' }
                : { width: '28%', left: '35.5%', top: '14%' };
            const avatarGlassesStyle = isFemaleAvatar
                ? { width: '30.5%', left: '34.85%', top: '10.6%' }
                : { width: '35%', left: '31.2%', top: '10.2%' };
            const avatarGlassesSrc = (savedAvatar.glasses && savedAvatar.glasses !== 'none') ? avatarGlassesMap[savedAvatar.glasses] : null;

            // Dynamic questions data from DB teacher-created quiz, selected quiz lesson, courseData, or fallback
            const [quizShuffleSeed, setQuizShuffleSeed] = useState(0);
            const [dbQuizAttemptsMap, setDbQuizAttemptsMap] = useState(() => window.__DB_QUIZ_ATTEMPTS__ || {});
            const dbQuizzesMap = window.__DB_QUIZZES__ || {};
            const dbQuiz = (selectedLesson && selectedLesson.type === 'kuis')
                ? (dbQuizzesMap[selectedLesson.id] || Object.values(dbQuizzesMap).find(q => q && q.title && selectedLesson.title && q.title.trim().toLowerCase() === selectedLesson.title.trim().toLowerCase()))
                : null;
            const currentQuizAttemptKey = dbQuiz?.lessonKey || selectedLesson?.id || 'default';
            const currentDbAttempts = Array.isArray(dbQuizAttemptsMap[currentQuizAttemptKey]) ? dbQuizAttemptsMap[currentQuizAttemptKey] : [];
            const allowRetake = dbQuiz ? Boolean(dbQuiz.allowRetake) : true;
            const effectiveMaxAttempts = dbQuiz ? (allowRetake ? (dbQuiz.maxAttempts === null ? null : Number(dbQuiz.maxAttempts || 1)) : 1) : null;
            const attemptsUsed = currentDbAttempts.length;
            const gradingMethod = dbQuiz?.gradingMethod || 'highest';
            const isSingleAttemptLocked = Boolean(dbQuiz && !allowRetake && attemptsUsed >= 1);
            const isRetakeExhausted = Boolean(dbQuiz && allowRetake && effectiveMaxAttempts !== null && attemptsUsed >= effectiveMaxAttempts);
            const dbQuizQuestions = (dbQuiz && Array.isArray(dbQuiz.questions) && dbQuiz.questions.length > 0)
                ? dbQuiz.questions.map((q, idx) => {
                    const isEssay = q.question_type === 'essay';
                    const opts = Array.isArray(q.options) ? q.options.filter(o => String(o || '').trim() !== '') : [];
                    const corrIdx = !isEssay && typeof q.correct_answer === 'string'
                        ? ['A', 'B', 'C', 'D', 'E'].indexOf(q.correct_answer.toUpperCase())
                        : -1;
                    const correctAnsText = corrIdx >= 0 && opts[corrIdx] !== undefined ? opts[corrIdx] : (q.correct_answer || '');
                    return {
                        id: q.id || (idx + 1),
                        type: isEssay ? 'essay' : 'mcq',
                        question: q.question_text || '',
                        imageUrl: q.image_url || '',
                        options: opts,
                        correctAnswer: correctAnsText,
                        maxScore: Number(q.points || 10),
                        similarityThreshold: Number(q.similarity_threshold ?? 70),
                        aiDetectorEnabled: q.ai_detector_enabled !== undefined ? Boolean(q.ai_detector_enabled) : true,
                        aiAction: q.ai_action || 'warn_review',
                        answerKey: q.answer_key || '',
                        explanation: q.answer_key || '',
                    };
                })
                : null;
            const orderedDbQuizQuestions = React.useMemo(() => {
                if (!dbQuizQuestions) return null;
                if (!dbQuiz?.shuffleQuestions || quizShuffleSeed === 0) return dbQuizQuestions;
                const copy = [...dbQuizQuestions];
                for (let i = copy.length - 1; i > 0; i--) {
                    const j = Math.floor(Math.random() * (i + 1));
                    [copy[i], copy[j]] = [copy[j], copy[i]];
                }
                return copy;
            }, [selectedLesson?.id, quizShuffleSeed, dbQuiz?.id]);

            const quizData = (courseData && courseData.quiz) ? courseData.quiz : null;
            const lessonQuizQuestions = (selectedLesson && selectedLesson.type === 'kuis' && Array.isArray(selectedLesson.questions) && selectedLesson.questions.length > 0)
                ? selectedLesson.questions
                : null;
            const baseQuestions = orderedDbQuizQuestions
                ? orderedDbQuizQuestions
                : lessonQuizQuestions
                ? lessonQuizQuestions
                : (quizData && quizData.questions && quizData.questions.length > 0)
                ? quizData.questions
                : [
                    {
                        id: 1,
                        num: 1,
                        type: 'mcq',
                        question: "Jika p benar dan q salah, nilai kebenaran p & q (konjungsi) adalah...",
                        options: ["Benar", "Salah", "Ragu-ragu", "Tidak dapat ditentukan"],
                        correctAnswer: "Salah",
                        explanation: "Konjungsi (p & q) hanya bernilai benar jika kedua pernyataan p dan q benar."
                    }
                ];

            const hasEssay = baseQuestions.some(q => q.type === 'essay');
            const rawQuestions = orderedDbQuizQuestions
                ? baseQuestions
                : hasEssay
                ? baseQuestions
                : [
                    ...baseQuestions,
                    {
                        id: 99,
                        type: 'essay',
                        question: "Jelaskan perbedaan fungsi Primary Key dan Foreign Key dalam perancangan basis data relasional!",
                        maxScore: 20,
                        answerKey: "Primary Key mengidentifikasi setiap baris secara unik dalam satu tabel dan tidak boleh bernilai NULL, sedangkan Foreign Key menghubungkan satu tabel dengan Primary Key pada tabel lain untuk menjaga integritas referensial.",
                        explanation: "Primary Key berfungsi sebagai identitas unik baris, sedangkan Foreign Key menjadi penghubung relasi antar tabel."
                    }
                ];

            // Initialize user answers & hidden monitoring metadata for essay questions
            const [answers, setAnswers] = useState({});
            const [essayMeta, setEssayMeta] = useState({});

            const questionsData = rawQuestions.map((q, idx) => {
                const userAns = answers[idx] !== undefined ? answers[idx] : null;
                const isEssay = q.type === 'essay';
                const isCorrect = isEssay
                    ? Boolean(userAns && userAns.trim().length >= 10)
                    : (userAns ? (userAns.trim().toLowerCase() === (q.correctAnswer || '').trim().toLowerCase()) : false);
                return {
                    ...q,
                    num: idx + 1,
                    userAnswer: userAns,
                    isCorrect: isCorrect
                };
            });

            // Calculate quiz score
            const correctCount = questionsData.filter(q => q.isCorrect).length;
            const wrongCount = questionsData.length - correctCount;
            const calculatedScore = questionsData.length > 0 ? Math.round((correctCount / questionsData.length) * 100) : 0;
            const passingScore = (dbQuiz && Number(dbQuiz.kkm) > 0)
                ? Number(dbQuiz.kkm)
                : ((quizData && quizData.passingScore) ? quizData.passingScore : 75);
            const isPassed = calculatedScore >= passingScore;
            const allAnswered = questionsData.every((_, idx) => answers[idx] !== undefined && String(answers[idx]).trim() !== '');

            const formatTimerMMSS = (secs) => {
                const m = String(Math.floor(secs / 60)).padStart(2, '0');
                const s = String(secs % 60).padStart(2, '0');
                return `${m}m:${s}s`;
            };

            const quizDurationMinutes = (dbQuiz && Number(dbQuiz.durationMinutes) > 0)
                ? Number(dbQuiz.durationMinutes)
                : ((selectedLesson?.isFinalExam && questionsData.length > 6) ? 10 : 5);

            const startExamFlow = () => {
                setConfirmStartOpen(false);
                setAnswers({});
                setEssayMeta({});
                setQuizShuffleSeed(s => s + 1);
                setCurrentQuestionIndex(0);
                setQuizTimeLeft(quizDurationMinutes * 60);
                setQuizInfoAlertOpen(true);
                setTabWarningOpen(false);
                setConfirmEndOpen(false);
                setCurrentScreen('quiz');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            };

            const finishExamFlow = () => {
                const now = new Date();
                const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                const dd = String(now.getDate()).padStart(2, '0');
                const hh = String(now.getHours()).padStart(2, '0');
                const mm = String(now.getMinutes()).padStart(2, '0');
                const ss = String(now.getSeconds()).padStart(2, '0');
                const shortDate = `${dd} ${months[now.getMonth()]} ${now.getFullYear()} ${hh}:${mm}`;
                const fullDate = `${dd} ${months[now.getMonth()]} ${now.getFullYear()} pukul ${hh}:${mm}:${ss}`;

                const attempt = {
                    id: Date.now(),
                    date: shortDate,
                    fullDate: fullDate,
                    score: calculatedScore,
                    passed: isPassed,
                    total: questionsData.length,
                    items: questionsData.map(q => ({
                        num: q.num,
                        type: q.type,
                        question: q.question,
                        options: q.options || [],
                        userAnswer: q.userAnswer,
                        correctAnswer: q.correctAnswer,
                        isCorrect: q.isCorrect,
                    })),
                };

                const nextHist = [attempt, ...quizHistory];
                setQuizHistory(nextHist);
                try { localStorage.setItem(historyKey, JSON.stringify(nextHist)); } catch (e) {}

                const quizLesson = (selectedLesson && selectedLesson.type === 'kuis') ? selectedLesson : defaultLessons.find(l => l.type === 'kuis');
                if (quizLesson) {
                    setLessonProgress(prev => ({
                        ...prev,
                        [quizLesson.id]: isPassed ? 100 : Math.max(prev[quizLesson.id] || 0, 50),
                    }));
                }

                // Simpan hasil kuis ke database agar dapat dilihat & dinilai guru pada menu Penilaian Kuis
                try {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                    fetch('/siswa/kuis/kumpulkan', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            course_slug: courseData?.slug || 'umum',
                            course_title: courseData?.title || 'Pembelajaran',
                            module_title: quizLesson?.moduleTitle || 'Modul Pembelajaran',
                            quiz_lesson_id: quizLesson?.id ? String(quizLesson.id) : null,
                            quiz_title: quizLesson?.title || quizData?.title || 'Kuis Evaluasi',
                            is_final_exam: Boolean(quizLesson?.isFinalExam),
                            score: calculatedScore,
                            passing_score: passingScore,
                            passed: isPassed,
                            correct_count: correctCount,
                            total_questions: questionsData.length,
                            submitted_at_ms: attempt.id,
                            items: attempt.items
                        })
                    }).catch(() => {});

                    fetch('/siswa/kuis/attempt/simpan', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            quiz_id: dbQuiz?.id || null,
                            lesson_key: currentQuizAttemptKey,
                            score: calculatedScore,
                            answers: answers
                        })
                    })
                    .then(r => r.json())
                    .then(json => {
                        if (json && json.success && Array.isArray(json.attempts)) {
                            setDbQuizAttemptsMap(prev => ({
                                ...prev,
                                [currentQuizAttemptKey]: json.attempts
                            }));
                        }
                    })
                    .catch(() => {});
                } catch (e) {}

                const nextCd = Date.now() + 60000;
                setCooldownUntil(nextCd);
                try { localStorage.setItem(cooldownKey, String(nextCd)); } catch (e) {}

                setConfirmEndOpen(false);
                setTabWarningOpen(false);
                setQuizInfoAlertOpen(false);
                setActiveResultAttempt(attempt);
                setCurrentScreen('result');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            };

            // Exam countdown timer + focus-loss detection
            useEffect(() => {
                if (currentScreen !== 'quiz') return;
                const timer = setInterval(() => {
                    setQuizTimeLeft(prev => {
                        if (prev <= 1) {
                            clearInterval(timer);
                            finishExamFlow();
                            return 0;
                        }
                        return prev - 1;
                    });
                }, 1000);

                const handleVisibility = () => {
                    if (document.hidden && currentScreen === 'quiz' && !confirmEndOpen) {
                        setTabWarningOpen(true);
                    }
                };
                const handleBlur = () => {
                    if (currentScreen === 'quiz' && !confirmEndOpen && !quizInfoAlertOpen) {
                        setTabWarningOpen(true);
                    }
                };
                document.addEventListener('visibilitychange', handleVisibility);
                window.addEventListener('blur', handleBlur);
                return () => {
                    clearInterval(timer);
                    document.removeEventListener('visibilitychange', handleVisibility);
                    window.removeEventListener('blur', handleBlur);
                };
            }, [currentScreen, confirmEndOpen, quizInfoAlertOpen]);

            const currentQ = questionsData[currentQuestionIndex];

            const handleOptionSelect = (optionText) => {
                setAnswers(prev => ({
                    ...prev,
                    [currentQuestionIndex]: optionText
                }));
            };

            const handleEssayPaste = (idx) => {
                setEssayMeta(prev => {
                    const current = prev[idx] || { paste_count: 0, is_instant_fill: false, lastChangeTime: 0, lastLength: 0 };
                    return {
                        ...prev,
                        [idx]: {
                            ...current,
                            paste_count: (current.paste_count || 0) + 1
                        }
                    };
                });
            };

            const handleEssayChange = (idx, newText) => {
                const now = Date.now();
                setEssayMeta(prev => {
                    const current = prev[idx] || { paste_count: 0, is_instant_fill: false, firstChangeTime: now, lastChangeTime: now, lastLength: 0, typing_duration_seconds: 0 };
                    const firstTime = current.firstChangeTime || now;
                    const deltaLen = newText.length - (current.lastLength || 0);
                    const deltaTime = now - (current.lastChangeTime || now);
                    const durationSecs = Math.max(0, Math.round((now - firstTime) / 1000));
                    const detectedInstant = current.is_instant_fill || (deltaLen > 80 && deltaTime < 2000) || (newText.trim().length >= 80 && durationSecs < 3);
                    return {
                        ...prev,
                        [idx]: {
                            ...current,
                            firstChangeTime: firstTime,
                            is_instant_fill: detectedInstant,
                            lastChangeTime: now,
                            lastLength: newText.length,
                            typing_duration_seconds: durationSecs
                        }
                    };
                });
                setAnswers(prev => ({
                    ...prev,
                    [idx]: newText
                }));
            };

            const submitEssayAnswers = async () => {
                const essayPayload = questionsData
                    .map((q, idx) => ({ q, idx }))
                    .filter(({ q }) => q.type === 'essay')
                    .map(({ q, idx }) => {
                        const meta = essayMeta[idx] || { paste_count: 0, is_instant_fill: false, typing_duration_seconds: 0 };
                        const typingDurationSeconds = meta.firstChangeTime
                            ? Math.max(meta.typing_duration_seconds || 0, Math.round(((meta.lastChangeTime || Date.now()) - meta.firstChangeTime) / 1000))
                            : (meta.typing_duration_seconds || 0);
                        return {
                            question_id: q.id || null,
                            question_text: q.question,
                            answer_key: q.answerKey || '',
                            max_score: q.maxScore || 20,
                            similarity_threshold: q.similarityThreshold ?? 70,
                            ai_detector_enabled: q.aiDetectorEnabled !== false,
                            ai_action: q.aiAction || 'warn_review',
                            answer_text: answers[idx] || '',
                            paste_count: meta.paste_count || 0,
                            is_instant_fill: Boolean(meta.is_instant_fill),
                            typing_duration_seconds: typingDurationSeconds
                        };
                    });

                if (essayPayload.length > 0) {
                    try {
                        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                        await fetch('/siswa/kuis/uraian/kumpulkan', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ answers: essayPayload })
                        });
                    } catch (err) {
                        // Tetap lanjut ke layar hasil jika offline/fallback
                    }
                }

                setCurrentScreen('result');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            };

            const handleNextQuestion = () => {
                if (currentQuestionIndex < questionsData.length - 1) {
                    setCurrentQuestionIndex(prev => prev + 1);
                } else {
                    submitEssayAnswers();
                }
            };

            const handlePrevQuestion = () => {
                if (currentQuestionIndex > 0) {
                    setCurrentQuestionIndex(prev => prev - 1);
                }
            };

            return (
                <div className={`min-h-screen font-sans antialiased flex flex-col selection:bg-blue-100 ${
                    isDark ? 'bg-[#1c1e26] text-slate-100 selection:bg-blue-500/30' : readingPrefs.theme === 'warm' ? 'bg-[#f5ecd7] text-stone-800' : 'bg-white text-slate-800'
                }`}>
                    
                    {/* ================= CLASSROOM HEADER (ONLY ON STUDY SCREEN) ================= */}
                    {currentScreen === 'study' && (
                    <header className={`h-14 border-b px-3 sm:px-5 flex justify-between items-center sticky top-0 z-40 shrink-0 ${
                        isDark ? 'bg-[#151821]/95 border-[#272b36] text-slate-100' : readingPrefs.theme === 'warm' ? 'bg-[#f5ecd7]/95 border-amber-200/80 text-stone-800' : 'bg-white/95 border-slate-200 text-slate-800'
                    } backdrop-blur-sm`}>
                        <div className="flex items-center gap-2.5">
                            <button
                                type="button"
                                onClick={() => setMobileModulesOpen(!mobileModulesOpen)}
                                className={`lg:hidden p-2 rounded-lg border cursor-pointer ${
                                    isDark ? 'border-[#2c3140] text-slate-300 hover:bg-[#222632]' : 'border-slate-200 text-slate-600 hover:bg-slate-100'
                                }`}
                                title="Daftar Modul"
                            >
                                <svg className="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </button>
                            <button
                                type="button"
                                onClick={() => {
                                    try {
                                        const params = new URLSearchParams(window.location.search);
                                        if (isCourseCompleted && (params.get('view') === 'summary' || sessionStorage.getItem('smk_from_summary_' + (courseData?.slug || 'default')) === '1')) {
                                            setCurrentScreen('summary');
                                            try { window.history.replaceState({}, '', window.location.pathname + '?view=summary'); } catch (err) {}
                                            window.scrollTo({ top: 0, behavior: 'smooth' });
                                            return;
                                        }
                                        if (window.history.length > 1 && document.referrer && document.referrer.startsWith(window.location.origin) && document.referrer !== window.location.href) {
                                            window.history.back();
                                            return;
                                        }
                                    } catch (e) {}
                                    window.location.href = '/profil#riwayat';
                                }}
                                title="Kembali ke halaman sebelumnya"
                                className={`inline-flex items-center gap-2 px-2.5 py-1.5 rounded-lg text-xs sm:text-sm font-bold transition cursor-pointer min-w-0 ${
                                    isDark ? 'text-slate-100 hover:bg-[#222632]' : 'text-slate-800 hover:bg-slate-100'
                                }`}
                            >
                                <Icons.ArrowLeft className="w-4 h-4 shrink-0" />
                                <span className="truncate max-w-[220px] sm:max-w-md">{courseData?.title || 'Pembelajaran'}</span>
                            </button>
                        </div>

                        <div className="flex items-center gap-2 sm:gap-2.5 relative">
                            {/* Search Shortcut Pill */}
                            <button
                                type="button"
                                onClick={() => setSearchModalOpen(true)}
                                className={`inline-flex items-center gap-2 px-2.5 py-1.5 rounded-lg border text-xs font-medium transition cursor-pointer ${
                                    isDark ? 'border-[#2c3140] bg-[#1b1f2a] text-slate-300 hover:border-slate-600' : 'border-slate-200 bg-slate-50 text-slate-500 hover:bg-slate-100'
                                }`}
                                title="Cari Modul (Ctrl + /)"
                            >
                                <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                                <span className={`hidden sm:inline text-[10px] font-bold px-1.5 py-0.5 rounded border ${
                                    isDark ? 'bg-[#151821] border-[#2e3442] text-slate-400' : 'bg-white/80 border-slate-200 text-slate-500'
                                }`}>CTRL /</span>
                            </button>

                            {/* Quick Theme Toggle (Dark / Light) */}
                            <button
                                type="button"
                                onClick={() => setReadingPrefs(p => ({ ...p, theme: isDark ? 'light' : 'dark' }))}
                                className={`hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border text-xs font-semibold transition cursor-pointer ${
                                    isDark
                                        ? 'border-[#2c3140] bg-[#1b1f2a] text-amber-300 hover:border-slate-500'
                                        : 'border-slate-200 bg-white/80 text-slate-600 hover:bg-slate-100'
                                }`}
                                title={isDark ? 'Ganti ke Mode Terang' : 'Ganti ke Mode Gelap'}
                            >
                                {isDark ? (
                                    <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="4" />
                                        <path strokeLinecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41" />
                                    </svg>
                                ) : (
                                    <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" />
                                    </svg>
                                )}
                                <span>{isDark ? 'Terang' : 'Gelap'}</span>
                            </button>

                            {/* Synced Student Avatar */}
                            <a
                                href="/profil"
                                title="Buka Profil Siswa"
                                aria-label="Buka Profil Siswa"
                                className="flex items-center justify-center rounded-full p-0.5 hover:ring-2 hover:ring-blue-200 transition cursor-pointer"
                            >
                                <div className="w-8 h-8 rounded-full overflow-hidden border-2 border-white shadow-xs bg-[#cbe5fd] ring-1 ring-slate-200 shrink-0 relative">
                                    <div className="relative w-full h-full pointer-events-none select-none" style={isFemaleAvatar ? { transform: 'scale(1.95)', transformOrigin: '50% 0%' } : { transform: 'scale(1.68)', transformOrigin: '50% 2%' }}>
                                        {!isFemaleAvatar && <img src={avatarBaseSrc} alt="Avatar" className="relative z-10 w-full h-full object-contain" />}
                                        <img src={avatarExprSrc} alt="Ekspresi" className={isFemaleAvatar ? 'absolute z-30 object-contain' : 'absolute z-20 object-contain'} style={avatarExprStyle} />
                                        <img src={avatarHairSrc} alt="Rambut" className={isFemaleAvatar ? 'absolute z-20 object-contain' : 'absolute z-30 object-contain'} style={avatarHairStyle} />
                                        {avatarGlassesSrc && (
                                            <img src={avatarGlassesSrc} alt="Kacamata" className="absolute z-40 object-contain" style={avatarGlassesStyle} />
                                        )}
                                    </div>
                                </div>
                            </a>

                            {/* Adaptive Reading Settings Gear */}
                            <button
                                type="button"
                                onClick={() => setSettingsOpen(!settingsOpen)}
                                title="Pengaturan Tampilan Bacaan"
                                className={`p-2 rounded-lg border transition cursor-pointer ${
                                    settingsOpen
                                        ? 'border-emerald-400 bg-emerald-50 text-emerald-700'
                                        : readingPrefs.theme === 'dark'
                                        ? 'border-slate-700 text-slate-300 hover:bg-slate-800'
                                        : 'border-transparent text-slate-600 hover:bg-slate-100'
                                }`}
                            >
                                <svg className="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </button>

                            {/* Adaptive Reading Popover */}
                            {settingsOpen && (
                                <div className={`absolute right-0 top-12 w-80 sm:w-[376px] rounded-2xl shadow-2xl border p-5 z-50 space-y-5 max-h-[82vh] overflow-y-auto ${
                                    isDark
                                        ? 'bg-[#0b1322] border-[#1e293b] text-slate-100'
                                        : 'bg-white border-slate-200 text-slate-800'
                                }`}>
                                    <div className="flex items-center justify-between">
                                        <h4 className={`text-base font-extrabold tracking-tight ${isDark ? 'text-white' : 'text-slate-900'}`}>Adaptive Reading</h4>
                                        <button
                                            type="button"
                                            onClick={() => setSettingsOpen(false)}
                                            className={`p-1 rounded-lg cursor-pointer ${isDark ? 'text-slate-400 hover:text-white hover:bg-white/10' : 'text-slate-400 hover:text-slate-700 hover:bg-slate-100'}`}
                                            title="Tutup"
                                        >
                                            <svg className="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>

                                    {/* Tema */}
                                    <div>
                                        <p className={`text-xs font-bold mb-2.5 ${isDark ? 'text-slate-200' : 'text-slate-700'}`}>Tema</p>
                                        <div className="grid grid-cols-3 gap-2.5">
                                            {[
                                                { id: 'light', label: 'Light', previewCls: 'bg-white text-slate-800 border border-slate-200' },
                                                { id: 'warm', label: 'Warm', previewCls: 'bg-[#ebe3d0] text-stone-800 border border-amber-200/70' },
                                                { id: 'dark', label: 'Dark', previewCls: 'bg-[#0f172a] text-slate-100 border border-slate-700' },
                                            ].map(t => {
                                                const active = readingPrefs.theme === t.id;
                                                return (
                                                    <button
                                                        key={t.id}
                                                        type="button"
                                                        onClick={() => setReadingPrefs(p => ({ ...p, theme: t.id }))}
                                                        className={`rounded-xl border p-2 flex flex-col items-center justify-between gap-2 relative transition cursor-pointer ${
                                                            active
                                                                ? isDark ? 'border-emerald-500 bg-[#0f1c32]' : 'border-emerald-500 bg-emerald-50/30'
                                                                : isDark ? 'border-[#1e293b] bg-[#0f172a] hover:border-slate-600' : 'border-slate-200 bg-slate-50/60 hover:bg-slate-100/70'
                                                        }`}
                                                    >
                                                        {active && (
                                                            <span className="absolute top-1.5 left-1.5 text-emerald-500">
                                                                <svg className="w-3 h-3" fill="none" stroke="currentColor" strokeWidth="3" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" /></svg>
                                                            </span>
                                                        )}
                                                        <div className={`w-full h-12 rounded-lg flex items-center justify-center text-[10px] font-semibold text-center leading-tight px-1 ${t.previewCls}`}>
                                                            <span>Belajar dengan<br />Mutuharjo</span>
                                                        </div>
                                                        <span className={`text-[11px] font-semibold ${isDark ? 'text-slate-200' : 'text-slate-700'}`}>{t.label}</span>
                                                    </button>
                                                );
                                            })}
                                        </div>
                                    </div>

                                    {/* Jenis Font */}
                                    <div>
                                        <p className={`text-xs font-bold mb-2.5 ${isDark ? 'text-slate-200' : 'text-slate-700'}`}>Jenis Font</p>
                                        <div className="grid grid-cols-3 gap-2.5">
                                            {[
                                                { id: 'default', label: 'Default', style: { fontFamily: '"Inter", sans-serif' } },
                                                { id: 'serif', label: 'Serif', style: { fontFamily: 'Georgia, serif' } },
                                                { id: 'dyslexic', label: 'Open Dyslexic', style: { fontFamily: '"Lexend", sans-serif', letterSpacing: '0.03em' } },
                                            ].map(f => {
                                                const active = readingPrefs.fontFamily === f.id;
                                                return (
                                                    <button
                                                        key={f.id}
                                                        type="button"
                                                        onClick={() => setReadingPrefs(p => ({ ...p, fontFamily: f.id }))}
                                                        className={`rounded-xl border py-3 px-1.5 flex flex-col items-center justify-center gap-1.5 relative transition cursor-pointer ${
                                                            active
                                                                ? isDark ? 'border-emerald-500 bg-[#0f1c32] text-white' : 'border-emerald-500 bg-emerald-50/40 text-slate-900'
                                                                : isDark ? 'border-[#1e293b] bg-[#0f172a] text-slate-300 hover:border-slate-600' : 'border-slate-200 text-slate-600 hover:bg-slate-50'
                                                        }`}
                                                    >
                                                        {active && (
                                                            <span className="absolute top-1.5 left-1.5 text-emerald-500">
                                                                <svg className="w-3 h-3" fill="none" stroke="currentColor" strokeWidth="3" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" /></svg>
                                                            </span>
                                                        )}
                                                        <span className="text-lg font-bold leading-none" style={f.style}>Aa</span>
                                                        <span className="text-[11px] font-semibold leading-tight text-center">{f.label}</span>
                                                    </button>
                                                );
                                            })}
                                        </div>
                                    </div>

                                    {/* Ukuran Font */}
                                    <div>
                                        <p className={`text-xs font-bold mb-2.5 ${isDark ? 'text-slate-200' : 'text-slate-700'}`}>Ukuran Font</p>
                                        <div className="grid grid-cols-3 gap-2.5">
                                            {[
                                                { id: 'large', label: 'Large' },
                                                { id: 'medium', label: 'Regular' },
                                                { id: 'small', label: 'Small' },
                                            ].map(s => {
                                                const active = readingPrefs.fontSize === s.id;
                                                return (
                                                    <button
                                                        key={s.id}
                                                        type="button"
                                                        onClick={() => setReadingPrefs(p => ({ ...p, fontSize: s.id }))}
                                                        className={`h-11 rounded-xl border text-xs font-semibold flex items-center justify-center relative transition cursor-pointer ${
                                                            active
                                                                ? isDark ? 'border-emerald-500 bg-[#0f1c32] text-white' : 'border-emerald-500 bg-emerald-50/40 text-slate-900'
                                                                : isDark ? 'border-[#1e293b] bg-[#0f172a] text-slate-300 hover:border-slate-600' : 'border-slate-200 text-slate-600 hover:bg-slate-50'
                                                        }`}
                                                    >
                                                        {active && (
                                                            <span className="absolute top-1.5 left-1.5 text-emerald-500">
                                                                <svg className="w-3 h-3" fill="none" stroke="currentColor" strokeWidth="3" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" /></svg>
                                                            </span>
                                                        )}
                                                        <span>{s.label}</span>
                                                    </button>
                                                );
                                            })}
                                        </div>
                                    </div>

                                    {/* Lebar Bacaan */}
                                    <div>
                                        <p className={`text-xs font-bold mb-2.5 ${isDark ? 'text-slate-200' : 'text-slate-700'}`}>Lebar Bacaan</p>
                                        <div className="grid grid-cols-2 gap-2.5">
                                            {[
                                                { id: 'medium', label: 'Medium-width' },
                                                { id: 'full', label: 'Full-width' },
                                            ].map(w => {
                                                const active = readingPrefs.readingWidth === w.id;
                                                return (
                                                    <button
                                                        key={w.id}
                                                        type="button"
                                                        onClick={() => setReadingPrefs(p => ({ ...p, readingWidth: w.id }))}
                                                        className={`py-3 px-2 rounded-xl border text-xs font-semibold flex flex-col items-center gap-1.5 relative transition cursor-pointer ${
                                                            active
                                                                ? isDark ? 'border-emerald-500 bg-[#0f1c32] text-white' : 'border-emerald-500 bg-emerald-50/40 text-slate-900'
                                                                : isDark ? 'border-[#1e293b] bg-[#0f172a] text-slate-300 hover:border-slate-600' : 'border-slate-200 text-slate-600 hover:bg-slate-50'
                                                        }`}
                                                    >
                                                        {active && (
                                                            <span className="absolute top-1.5 left-1.5 text-emerald-500">
                                                                <svg className="w-3 h-3" fill="none" stroke="currentColor" strokeWidth="3" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" /></svg>
                                                            </span>
                                                        )}
                                                        {w.id === 'medium' ? (
                                                            <svg className="w-4 h-4 opacity-80" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                                                <path strokeLinecap="round" d="M4 6h16M4 12h16M4 18h16" />
                                                            </svg>
                                                        ) : (
                                                            <svg className="w-4 h-4 opacity-80" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                                                <path strokeLinecap="round" strokeLinejoin="round" d="M7 16l-4-4m0 0l4-4m-4 4h18m0 0l-4-4m4 4l-4 4" />
                                                            </svg>
                                                        )}
                                                        <span>{w.label}</span>
                                                    </button>
                                                );
                                            })}
                                        </div>
                                    </div>

                                    {/* Nonaktifkan Catatan Belajar */}
                                    <label className={`pt-3 border-t flex items-center justify-between gap-3 cursor-pointer ${isDark ? 'border-[#1e293b]' : 'border-slate-100'}`}>
                                        <span className={`text-xs font-semibold ${isDark ? 'text-slate-300' : 'text-slate-600'}`}>Nonaktifkan catatan belajar</span>
                                        <input
                                            type="checkbox"
                                            checked={readingPrefs.disableNotes}
                                            onChange={(e) => {
                                                const val = e.target.checked;
                                                setReadingPrefs(p => ({ ...p, disableNotes: val }));
                                                if (val && sidebarTab === 'notes') setSidebarTab('modules');
                                            }}
                                            className="w-4 h-4 accent-emerald-500 rounded cursor-pointer"
                                        />
                                    </label>
                                </div>
                            )}
                        </div>
                    </header>
                    )}

                    {/* QUICK MODULE SEARCH MODAL (COMMAND PALETTE) */}
                    {searchModalOpen && (() => {
                        const filteredSearchLessons = defaultLessons.filter(l =>
                            !moduleSearch ||
                            l.title.toLowerCase().includes(moduleSearch.toLowerCase()) ||
                            (l.moduleTitle || '').toLowerCase().includes(moduleSearch.toLowerCase())
                        );
                        const safeActiveIdx = filteredSearchLessons.length > 0
                            ? Math.min(searchActiveIndex, filteredSearchLessons.length - 1)
                            : 0;

                        const handleSearchInputKeyDown = (e) => {
                            if (e.key === 'ArrowDown') {
                                e.preventDefault();
                                if (filteredSearchLessons.length > 0) {
                                    setSearchActiveIndex((prev) => (prev + 1) % filteredSearchLessons.length);
                                }
                            } else if (e.key === 'ArrowUp') {
                                e.preventDefault();
                                if (filteredSearchLessons.length > 0) {
                                    setSearchActiveIndex((prev) => (prev - 1 + filteredSearchLessons.length) % filteredSearchLessons.length);
                                }
                            } else if (e.key === 'Enter') {
                                e.preventDefault();
                                const chosen = filteredSearchLessons[safeActiveIdx];
                                if (chosen && !isLessonLocked(chosen)) {
                                    setSelectedLesson(chosen);
                                    setCurrentScreen('study');
                                    setSearchModalOpen(false);
                                }
                            }
                        };

                        const renderLessonSearchIcon = (l) => {
                            if (l.type === 'kuis') {
                                return (
                                    <svg className="w-5 h-5 shrink-0 opacity-75" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                );
                            }
                            if (l.type === 'tugas' || l.type === 'submission') {
                                return (
                                    <svg className="w-5 h-5 shrink-0 opacity-75" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                    </svg>
                                );
                            }
                            if (String(l.id || '').includes('rangkuman') || String(l.title || '').toLowerCase().includes('rangkuman')) {
                                return (
                                    <svg className="w-5 h-5 shrink-0 opacity-75" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9" />
                                    </svg>
                                );
                            }
                            return (
                                <svg className="w-5 h-5 shrink-0 opacity-75" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            );
                        };

                        return (
                            <div
                                onClick={(e) => { if (e.target === e.currentTarget) setSearchModalOpen(false); }}
                                className="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-xs flex items-start justify-center"
                            >
                                <div className={`w-full max-w-2xl mx-4 mt-16 rounded-2xl shadow-2xl border overflow-hidden ${
                                    isDark
                                        ? 'bg-[#161a24] border-slate-800 text-slate-100'
                                        : readingPrefs.theme === 'warm'
                                        ? 'bg-[#fbf4e4] border-amber-200/80 text-stone-800'
                                        : 'bg-white border-slate-200 text-slate-800'
                                }`}>
                                    {/* Search Header Bar */}
                                    <div className={`px-5 py-4 border-b flex items-center gap-3.5 ${
                                        isDark ? 'border-slate-800' : readingPrefs.theme === 'warm' ? 'border-amber-200/70' : 'border-slate-100'
                                    }`}>
                                        <svg className="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                        <input
                                            type="text"
                                            value={moduleSearch}
                                            onChange={(e) => setModuleSearch(e.target.value)}
                                            onKeyDown={handleSearchInputKeyDown}
                                            placeholder="Cari materi atau modul pembelajaran..."
                                            autoFocus
                                            className={`w-full text-base bg-transparent focus:outline-none ${
                                                isDark ? 'text-slate-100 placeholder:text-slate-500' : 'text-slate-800 placeholder:text-slate-400'
                                            }`}
                                        />
                                        <button
                                            type="button"
                                            onClick={() => setSearchModalOpen(false)}
                                            aria-label="Tutup pencarian"
                                            className={`w-9 h-9 rounded-xl flex items-center justify-center shrink-0 cursor-pointer transition ${
                                                isDark
                                                    ? 'text-slate-400 hover:bg-slate-800 hover:text-slate-200'
                                                    : 'text-slate-400 hover:text-slate-600 hover:bg-slate-100'
                                            }`}
                                        >
                                            <svg className="w-5 h-5" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>

                                    {/* Scrollable Results List */}
                                    <div className={`max-h-[65vh] overflow-y-auto p-3 space-y-1 cmd-palette-scroll ${isDark ? 'cmd-dark' : ''}`}>
                                        {filteredSearchLessons.length === 0 ? (
                                            <div className={`py-10 text-center text-sm ${isDark ? 'text-slate-400' : 'text-slate-500'}`}>
                                                Tidak ada materi yang cocok dengan &ldquo;{moduleSearch}&rdquo;.
                                            </div>
                                        ) : (
                                            filteredSearchLessons.map((l, idx) => {
                                                const locked = isLessonLocked(l);
                                                const isActive = idx === safeActiveIdx;
                                                return (
                                                    <button
                                                        key={l.id || idx}
                                                        type="button"
                                                        onMouseEnter={() => setSearchActiveIndex(idx)}
                                                        onClick={() => {
                                                            if (!locked) {
                                                                setSelectedLesson(l);
                                                                setCurrentScreen('study');
                                                                setSearchModalOpen(false);
                                                            }
                                                        }}
                                                        disabled={locked}
                                                        className={`w-full text-left px-4 py-3.5 rounded-xl flex items-center justify-between gap-4 text-[15px] font-medium disabled:opacity-45 cursor-pointer transition ${
                                                            isActive
                                                                ? (isDark ? 'bg-slate-800 text-white' : 'bg-blue-50 text-blue-700')
                                                                : (isDark ? 'text-slate-300 hover:bg-slate-800 hover:text-white' : 'text-slate-800 hover:bg-blue-50 hover:text-blue-700')
                                                        }`}
                                                    >
                                                        <span className="flex items-center gap-3 min-w-0">
                                                            {renderLessonSearchIcon(l)}
                                                            <span className="truncate">{l.title}</span>
                                                        </span>
                                                        <span className={`text-xs shrink-0 ${
                                                            isActive
                                                                ? (isDark ? 'text-slate-300' : 'text-blue-500')
                                                                : 'text-slate-400'
                                                        }`}>
                                                            {l.moduleTitle}
                                                        </span>
                                                    </button>
                                                );
                                            })
                                        )}
                                    </div>

                                    {/* Footer Keyboard Hints */}
                                    <div className={`px-5 py-3 border-t flex items-center justify-between gap-3 text-xs ${
                                        isDark ? 'border-slate-800 bg-[#12151e] text-slate-400' : readingPrefs.theme === 'warm' ? 'border-amber-200/70 bg-[#f5ecd7] text-stone-600' : 'border-slate-100 bg-slate-50/80 text-slate-500'
                                    }`}>
                                        <div className="flex items-center gap-3 flex-wrap">
                                            <span className="inline-flex items-center gap-1.5">
                                                <kbd className={`px-1.5 py-0.5 rounded border text-[10px] font-bold ${isDark ? 'border-slate-700 bg-slate-800 text-slate-300' : 'border-slate-200 bg-white text-slate-600'}`}>↑↓</kbd>
                                                <span>Navigasi</span>
                                            </span>
                                            <span className="inline-flex items-center gap-1.5">
                                                <kbd className={`px-1.5 py-0.5 rounded border text-[10px] font-bold ${isDark ? 'border-slate-700 bg-slate-800 text-slate-300' : 'border-slate-200 bg-white text-slate-600'}`}>↵</kbd>
                                                <span>Buka</span>
                                            </span>
                                            <span className="inline-flex items-center gap-1.5">
                                                <kbd className={`px-1.5 py-0.5 rounded border text-[10px] font-bold ${isDark ? 'border-slate-700 bg-slate-800 text-slate-300' : 'border-slate-200 bg-white text-slate-600'}`}>ESC</kbd>
                                                <span>Tutup</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        );
                    })()}

                    {/* ================= SCREEN 0: RINGKASAN PEMBELAJARAN SELESAI ('summary') ================= */}
                    {currentScreen === 'summary' && isCourseCompleted ? (() => {
                        const slug = courseData?.slug || 'default';
                        const examHistoryRows = defaultLessons
                            .filter(l => l.type === 'kuis')
                            .flatMap((ql) => {
                                const key = `smk_mutuharjo_quiz_history_${slug}_${ql.id}`;
                                const attempts = readQuizHistoryFor(key, ql.id);
                                if (Array.isArray(attempts) && attempts.length > 0) {
                                    const latest = attempts[0];
                                    const rawScore = latest?.score ?? latest?.pct ?? latest?.percentage ?? latest?.grade ?? 100;
                                    const scoreNum = Math.round(Number(rawScore) || 0);
                                    return [{
                                        id: ql.id,
                                        lesson: ql,
                                        title: ql.isFinalExam ? 'Ujian Akhir' : (ql.title || 'Kuis Pembelajaran'),
                                        date: latest?.fullDate || latest?.dateLabel || latest?.date || latest?.finishedAt || 'Selesai',
                                        score: scoreNum,
                                        latestAttempt: latest,
                                    }];
                                }
                                if ((lessonProgress[ql.id] || 0) >= 100) {
                                    return [{
                                        id: ql.id,
                                        lesson: ql,
                                        title: ql.isFinalExam ? 'Ujian Akhir' : (ql.title || 'Kuis Pembelajaran'),
                                        date: 'Tuntas',
                                        score: 100,
                                        latestAttempt: null,
                                    }];
                                }
                                return [];
                            });

                        const submissionLessons = defaultLessons.filter(l => l.type === 'tugas' || l.type === 'submission');
                        const courseAssignIds = new Set(
                            (Array.isArray(window.__DB_ASSIGNMENTS__) ? window.__DB_ASSIGNMENTS__ : [])
                                .filter(a => !a?.course_slug || a.course_slug === slug)
                                .map(a => Number(a.id))
                        );

                        const dbSubRows = (Array.isArray(dbSubmissions) ? dbSubmissions : [])
                            .filter((s) => {
                                if (!s || !s.status || s.status === 'draft') return false;
                                if (courseAssignIds.size > 0 && !courseAssignIds.has(Number(s.assignment_id))) return false;
                                const st = String(s.status || '').toLowerCase();
                                const isAccepted = st === 'approved' || st === 'diterima' || st === 'graded' || st === 'dinilai';
                                const isRejected = st === 'rejected' || st === 'ditolak' || st === 'revision' || st === 'revisi';
                                return isAccepted || isRejected;
                            })
                            .map((s) => {
                                const st = String(s.status || '').toLowerCase();
                                const isAccepted = st === 'approved' || st === 'diterima' || st === 'graded' || st === 'dinilai';
                                const matchedAssign = Array.isArray(window.__DB_ASSIGNMENTS__)
                                    ? window.__DB_ASSIGNMENTS__.find(a => Number(a.id) === Number(s.assignment_id))
                                    : null;
                                const files = Array.isArray(s.files) ? s.files : [];
                                return {
                                    id: `db-${s.id}`,
                                    title: matchedAssign?.title || s.title || 'Tugas Pembelajaran',
                                    date: s.reviewed_at || s.submitted_at || 'Selesai',
                                    badgeText: isAccepted ? 'Diterima' : 'Ditolak',
                                    badgeCls: isAccepted
                                        ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                                        : 'bg-rose-50 text-rose-700 border border-rose-200',
                                    files,
                                    gdrive_link: s.gdrive_link || '',
                                    project_link: s.project_link || '',
                                    teacher_feedback: s.teacher_feedback || '',
                                };
                            });

                        const fallbackSubRows = dbSubRows.length > 0
                            ? dbSubRows
                            : submissionLessons.map((sl) => ({
                                id: `ls-${sl.id}`,
                                title: sl.title || 'Tugas Pembelajaran',
                                date: 'Selesai',
                                badgeText: 'Diterima',
                                badgeCls: 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                files: [],
                                gdrive_link: '',
                                project_link: '',
                                teacher_feedback: '',
                            }));

                        const courseTitle = courseData?.title || 'Pembelajaran';
                        const courseDesc = courseData?.description
                            || `Kamu telah menyelesaikan seluruh materi dan evaluasi pada pembelajaran ${courseTitle}. Buka kembali materi kapan saja atau lihat sertifikat kelulusanmu.`;
                        const teacherName = courseData?.teacher || 'Guru Pengampu';
                        const classLabel = window.__AUTH_STUDENT__?.className || 'Kelas Aktif';

                        return (
                            <div className="min-h-screen bg-[#F8FAFC] text-slate-900">
                                {/* Clean Breadcrumb Header */}
                                <div className="max-w-6xl mx-auto px-6 pt-6 pb-2">
                                    <nav className="flex items-center gap-2 text-sm text-slate-500 min-w-0">
                                        <a
                                            href="/profil#riwayat"
                                            className="inline-flex items-center gap-1.5 font-medium text-slate-600 hover:text-blue-600 transition shrink-0"
                                        >
                                            <svg className="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" d="M15 19l-7-7 7-7" />
                                            </svg>
                                            <span>Kelas Saya</span>
                                        </a>
                                        <span className="text-slate-300">&gt;</span>
                                        <span className="font-semibold text-slate-900 truncate">{courseTitle}</span>
                                    </nav>
                                </div>

                                <main className="max-w-6xl mx-auto px-6 py-4 pb-10">
                                    {/* Hero Summary Card */}
                                    <section className="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-7 flex flex-col md:flex-row justify-between items-center gap-8">
                                        <div className="flex-1 min-w-0">
                                            <div className="flex flex-wrap items-center gap-2 mb-3">
                                                <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200/80 text-xs font-semibold">
                                                    <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" strokeWidth="2.4" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                    <span>Pembelajaran Tuntas</span>
                                                </span>
                                                <span className="px-3 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200/80 text-xs font-semibold">
                                                    {courseData?.category || 'Mata Pelajaran'}
                                                </span>
                                            </div>

                                            <h1 className="text-3xl font-bold text-slate-900 tracking-tight leading-tight">
                                                {courseTitle}
                                            </h1>
                                            <p className="text-slate-600 text-base leading-relaxed mt-2 line-clamp-2 max-w-2xl">
                                                {courseDesc}
                                            </p>

                                            <div className="flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-slate-600 mt-4">
                                                <span className="inline-flex items-center gap-1.5">
                                                    <svg className="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                    </svg>
                                                    <span>{completedCount} / {totalModulesCount} Materi</span>
                                                </span>
                                                <span className="inline-flex items-center gap-1.5">
                                                    <svg className="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    <span>Progres {progressPct}%</span>
                                                </span>
                                                <span className="inline-flex items-center gap-1.5">
                                                    <svg className="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                    </svg>
                                                    <span>{teacherName}</span>
                                                </span>
                                                <span className="inline-flex items-center gap-1.5">
                                                    <svg className="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5" />
                                                    </svg>
                                                    <span>{classLabel}</span>
                                                </span>
                                            </div>

                                            <div className="mt-6 flex flex-wrap items-center gap-3">
                                                <button
                                                    type="button"
                                                    onClick={() => {
                                                        setCurrentScreen('study');
                                                        try {
                                                            localStorage.setItem(activeScreenKey, 'study');
                                                            sessionStorage.setItem('smk_from_summary_' + slug, '1');
                                                            if (window.location.search.includes('view=summary')) {
                                                                window.history.replaceState({}, '', window.location.pathname);
                                                            }
                                                        } catch (e) {}
                                                        window.scrollTo({ top: 0, behavior: 'smooth' });
                                                    }}
                                                    className="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-xl text-sm transition cursor-pointer shadow-xs"
                                                >
                                                    Belajar lagi
                                                </button>
                                                <a
                                                    href={`/siswa/sertifikat/${encodeURIComponent(slug)}?from=riwayat`}
                                                    className="bg-white hover:bg-slate-50 text-slate-800 border border-slate-300 font-semibold px-5 py-2.5 rounded-xl text-sm transition inline-flex items-center gap-2"
                                                >
                                                    <svg className="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" d="M12 15l-3.5 2 1-4L6 10l4.1-.3L12 6l1.9 3.7L18 10l-3.5 3 1 4L12 15z" />
                                                        <path strokeLinecap="round" strokeLinejoin="round" d="M9 17.5V22l3-1.5 3 1.5v-4.5" />
                                                    </svg>
                                                    <span>Lihat Sertifikat</span>
                                                </a>
                                            </div>
                                        </div>

                                        {/* Right Illustration Container */}
                                        <div className="shrink-0 w-72 h-52 rounded-2xl bg-gradient-to-br from-blue-50 via-sky-50 to-indigo-50 border border-blue-100/80 flex items-center justify-center p-4">
                                            <img
                                                src="/images/owl-hero-jump.png"
                                                alt="Maskot SMK Mutuharjo"
                                                className="max-w-full max-h-full object-contain drop-shadow-[0_12px_18px_rgba(37,99,235,0.18)] select-none pointer-events-none"
                                            />
                                        </div>
                                    </section>

                                    {/* Bottom 2-Column History Cards */}
                                    <div className="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
                                        {/* Left: Riwayat Tugas (Diterima & Ditolak beserta file tugas) */}
                                        <section className="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col">
                                            <div className="bg-slate-50/90 px-6 py-4 border-b border-slate-200/70 flex items-center gap-2.5">
                                                <svg className="w-5 h-5 text-blue-600 shrink-0" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                                    <path strokeLinecap="round" strokeLinejoin="round" d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z" />
                                                </svg>
                                                <h2 className="text-base font-bold text-slate-900">Riwayat Tugas</h2>
                                            </div>
                                            <div className="flex-1">
                                                {fallbackSubRows.length > 0 ? (
                                                    <div className="divide-y divide-slate-100 px-6">
                                                        {fallbackSubRows.map((row) => (
                                                            <div key={row.id} className="py-4 flex items-start gap-4">
                                                                <span className={`shrink-0 mt-0.5 min-w-[88px] text-center px-3 py-1 rounded-full text-xs font-semibold ${row.badgeCls}`}>
                                                                    {row.badgeText}
                                                                </span>
                                                                <div className="min-w-0 flex-1 space-y-1.5">
                                                                    <div>
                                                                        <p className="text-sm font-semibold text-slate-900 leading-snug">{row.title}</p>
                                                                        <p className="text-xs text-slate-500 mt-0.5">{row.date}</p>
                                                                    </div>
                                                                    {(row.files.length > 0 || row.gdrive_link || row.project_link) && (
                                                                        <div className="flex flex-wrap items-center gap-1.5 pt-0.5">
                                                                            {row.files.map((f, fIdx) => (
                                                                                <a
                                                                                    key={`${row.id}-f-${f.id || fIdx}`}
                                                                                    href={f.download_url || '#'}
                                                                                    target="_blank"
                                                                                    rel="noopener noreferrer"
                                                                                    className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200/80 text-[11px] font-semibold transition max-w-full"
                                                                                >
                                                                                    <svg className="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                                                                        <path strokeLinecap="round" strokeLinejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                                                                    </svg>
                                                                                    <span className="truncate max-w-[200px]">{f.original_name || 'File Tugas'}</span>
                                                                                </a>
                                                                            ))}
                                                                            {row.gdrive_link && (
                                                                                <a
                                                                                    href={row.gdrive_link}
                                                                                    target="_blank"
                                                                                    rel="noopener noreferrer"
                                                                                    className="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-semibold transition"
                                                                                >
                                                                                    <span>Link Drive Tugas</span>
                                                                                </a>
                                                                            )}
                                                                            {row.project_link && (
                                                                                <a
                                                                                    href={row.project_link}
                                                                                    target="_blank"
                                                                                    rel="noopener noreferrer"
                                                                                    className="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-semibold transition"
                                                                                >
                                                                                    <span>Link Proyek</span>
                                                                                </a>
                                                                            )}
                                                                        </div>
                                                                    )}
                                                                </div>
                                                            </div>
                                                        ))}
                                                    </div>
                                                ) : (
                                                    <div className="py-12 px-6 text-center text-sm text-slate-400">
                                                        Belum ada tugas yang diterima atau ditolak pada mata pelajaran ini.
                                                    </div>
                                                )}
                                            </div>
                                        </section>

                                        {/* Right: Riwayat Kuis (Klik item untuk melihat hasil kuis) */}
                                        <section className="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col">
                                            <div className="bg-slate-50/90 px-6 py-4 border-b border-slate-200/70 flex items-center gap-2.5">
                                                <svg className="w-5 h-5 text-blue-600 shrink-0" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                                    <path strokeLinecap="round" strokeLinejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                                <h2 className="text-base font-bold text-slate-900">Riwayat Kuis</h2>
                                            </div>
                                            <div className="flex-1">
                                                {examHistoryRows.length > 0 ? (
                                                    <div>
                                                        <div className="px-6 pt-4">
                                                            <div className="flex items-center justify-between text-xs font-semibold text-slate-500 pb-3 border-b border-slate-200/80">
                                                                <span>Kuis</span>
                                                                <span>Nilai</span>
                                                            </div>
                                                        </div>
                                                        <div className="divide-y divide-slate-100">
                                                            {examHistoryRows.map((ex) => (
                                                                <button
                                                                    key={ex.id}
                                                                    type="button"
                                                                    onClick={() => {
                                                                        if (ex.lesson) setSelectedLesson(ex.lesson);
                                                                        if (ex.latestAttempt) {
                                                                            setActiveResultAttempt(ex.latestAttempt);
                                                                            setCurrentScreen('result');
                                                                        } else {
                                                                            setCurrentScreen('study');
                                                                        }
                                                                        window.scrollTo({ top: 0, behavior: 'smooth' });
                                                                    }}
                                                                    className="w-full px-6 py-4 flex items-center justify-between gap-4 text-left hover:bg-blue-50/50 transition cursor-pointer group"
                                                                >
                                                                    <div className="min-w-0">
                                                                        <p className="text-sm font-semibold text-slate-900 group-hover:text-blue-700 leading-snug transition-colors">{ex.title}</p>
                                                                        <p className="text-xs text-slate-500 mt-0.5">{ex.date}</p>
                                                                    </div>
                                                                    <div className="flex items-center gap-2 shrink-0">
                                                                        <span className={`font-bold text-base tabular-nums ${
                                                                            ex.score >= 75 ? 'text-emerald-600' : 'text-amber-600'
                                                                        }`}>
                                                                            {ex.score}%
                                                                        </span>
                                                                        <svg className="w-4 h-4 text-slate-300 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                                                            <path strokeLinecap="round" strokeLinejoin="round" d="M9 5l7 7-7 7" />
                                                                        </svg>
                                                                    </div>
                                                                </button>
                                                            ))}
                                                        </div>
                                                    </div>
                                                ) : (
                                                    <div className="py-12 px-6 text-center text-sm text-slate-400">
                                                        Belum ada riwayat kuis yang diselesaikan pada mata pelajaran ini.
                                                    </div>
                                                )}
                                            </div>
                                        </section>
                                    </div>
                                </main>
                            </div>
                        );
                    })() : currentScreen === 'study' ? (
                        <div className="flex-1 flex flex-col min-h-0">
                            <div className="flex-1 flex min-h-0 relative">
                                {/* Mobile Backdrop */}
                                {mobileModulesOpen && (
                                    <div onClick={() => setMobileModulesOpen(false)} className="fixed inset-0 bg-slate-900/40 z-30 lg:hidden"></div>
                                )}

                                {/* LEFT SIDEBAR (Collapsible Desktop Rail + Mobile Drawer) */}
                                <aside
                                    data-lenis-prevent="true"
                                    className={`${
                                    mobileModulesOpen ? 'fixed inset-y-14 left-0 z-40 flex w-72 shadow-2xl' : 'hidden lg:flex lg:sticky lg:top-14 lg:h-[calc(100vh-7rem)]'
                                } ${
                                    sidebarOpen ? 'lg:w-72' : 'lg:w-12'
                                } shrink-0 border-r flex-col transition-all duration-200 ${
                                    isDark ? 'bg-[#151821] border-[#272b36]' : readingPrefs.theme === 'warm' ? 'bg-[#f8f1df] border-amber-200/80' : 'bg-white border-slate-200'
                                }`}>
                                    {sidebarOpen ? (
                                        <div className="flex flex-col h-full min-h-0">
                                            {/* Sidebar Top Header */}
                                            <div className={`px-4 py-3 flex items-center justify-between border-b ${
                                                isDark ? 'border-[#272b36]' : 'border-slate-100/80'
                                            }`}>
                                                <span className="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">MODUL</span>
                                                <button
                                                    type="button"
                                                    onClick={() => { setSidebarOpen(false); setMobileModulesOpen(false); }}
                                                    title="Tutup Sidebar"
                                                    className={`p-1.5 rounded-lg cursor-pointer ${
                                                        isDark ? 'text-slate-400 hover:text-slate-200 hover:bg-[#222632]' : 'text-slate-400 hover:text-slate-700 hover:bg-slate-100'
                                                    }`}
                                                >
                                                    <svg className="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
                                                    </svg>
                                                </button>
                                            </div>

                                            {/* Kelas Aktif Progress Card */}
                                            <div className={`p-3.5 border-b ${isDark ? 'border-[#272b36]' : 'border-slate-100/80'}`}>
                                                <div className={`rounded-xl p-3 border ${
                                                    isDark ? 'bg-[#1e222d] border-[#2c3140]' : 'bg-slate-50 border-slate-200/80'
                                                }`}>
                                                    <span className="text-[9.5px] font-extrabold uppercase tracking-wider text-slate-400 block mb-1">KELAS AKTIF</span>
                                                    <h2 className={`text-xs font-extrabold leading-snug mb-2.5 line-clamp-2 ${isDark ? 'text-slate-100' : ''}`}>
                                                        {courseData?.title || 'Matematika Terapan & Logika'}
                                                    </h2>
                                                    <div className={`w-full h-1.5 rounded-full overflow-hidden mb-1.5 ${isDark ? 'bg-[#2c3140]' : 'bg-slate-200'}`}>
                                                        <div className="h-full rounded-full bg-blue-600 transition-all duration-500" style={{ width: `${progressPct}%` }}></div>
                                                    </div>
                                                    <div className={`flex items-center justify-between text-[10px] font-semibold tabular-nums ${isDark ? 'text-slate-400' : 'text-slate-500'}`}>
                                                        <span>{completedCount} / {defaultLessons.length} modul</span>
                                                        <span>{progressPct}%</span>
                                                    </div>
                                                </div>
                                            </div>

                                            {/* Tabs: Daftar Modul | Catatan Belajar */}
                                            {!readingPrefs.disableNotes && (
                                                <div className={`grid grid-cols-2 border-b text-xs font-bold shrink-0 ${isDark ? 'border-[#272b36]' : 'border-slate-200/80'}`}>
                                                    <button
                                                        type="button"
                                                        onClick={() => setSidebarTab('modules')}
                                                        className={`py-2.5 border-b-2 transition cursor-pointer ${
                                                            sidebarTab === 'modules'
                                                                ? isDark ? 'border-blue-500 text-white' : 'border-blue-600 text-slate-900'
                                                                : isDark ? 'border-transparent text-slate-400 hover:text-slate-200' : 'border-transparent text-slate-400 hover:text-slate-600'
                                                        }`}
                                                    >
                                                        Daftar Modul
                                                    </button>
                                                    <button
                                                        type="button"
                                                        onClick={() => setSidebarTab('notes')}
                                                        className={`py-2.5 border-b-2 transition cursor-pointer ${
                                                            sidebarTab === 'notes'
                                                                ? isDark ? 'border-blue-500 text-white' : 'border-blue-600 text-slate-900'
                                                                : isDark ? 'border-transparent text-slate-400 hover:text-slate-200' : 'border-transparent text-slate-400 hover:text-slate-600'
                                                        }`}
                                                    >
                                                        Catatan Belajar
                                                    </button>
                                                </div>
                                            )}

                                            {/* Sidebar Body */}
                                            <div data-lenis-prevent="true" className="flex-1 min-h-0 overflow-y-auto p-3 pb-6 space-y-4 [&::-webkit-scrollbar]:w-1.5 [&::-webkit-scrollbar-track]:bg-transparent [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-thumb]:bg-slate-400/50">
                                                {sidebarTab === 'notes' && !readingPrefs.disableNotes ? (
                                                    <div className="space-y-2.5 h-full flex flex-col">
                                                        <p className={`text-[11px] font-bold ${isDark ? 'text-slate-400' : 'text-slate-500'}`}>Catatan Pribadi ({courseData?.title || 'Kelas'})</p>
                                                        <textarea
                                                            value={studyNotes}
                                                            onChange={(e) => setStudyNotes(e.target.value)}
                                                            placeholder="Tulis ringkasan materi, rumus, atau poin penting di sini..."
                                                            className={`w-full flex-1 min-h-[240px] rounded-xl border p-3 text-xs focus:outline-none focus:border-blue-500 resize-none ${
                                                                isDark ? 'border-[#2c3140] bg-[#1c202a] text-slate-200 placeholder:text-slate-500' : 'border-slate-200 bg-slate-50/60 text-slate-800'
                                                            }`}
                                                        ></textarea>
                                                        <p className="text-[10px] text-slate-400">Tersimpan otomatis di browser.</p>
                                                    </div>
                                                ) : (
                                                    defaultModules.map((module, mIdx) => {
                                                        const moduleLessons = module.lessons || [];
                                                        const moduleDoneCount = moduleLessons.filter(l => (lessonProgress[l.id] || 0) >= 100).length;
                                                        const isModuleDone = moduleLessons.length > 0 && moduleDoneCount === moduleLessons.length;
                                                        const isExpanded = Boolean(expandedModules[mIdx]);
                                                        return (
                                                        <div key={module.id || mIdx} className={mIdx > 0 ? `pt-2.5 border-t ${isDark ? 'border-[#272b36]' : 'border-slate-100'}` : ''}>
                                                            <button
                                                                type="button"
                                                                onClick={() => toggleModuleAccordion(mIdx)}
                                                                className={`w-full text-left flex items-start justify-between gap-2 px-2 py-2 rounded-xl transition cursor-pointer ${
                                                                    isDark ? 'hover:bg-[#1f2430]' : 'hover:bg-slate-50'
                                                                }`}
                                                            >
                                                                <div className="flex items-start gap-2.5 min-w-0 flex-1">
                                                                    <svg className={`w-4 h-4 mt-0.5 shrink-0 transition-transform duration-200 ${isExpanded ? 'rotate-180' : ''} ${isDark ? 'text-slate-400' : 'text-slate-500'}`} fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                                                                        <path strokeLinecap="round" strokeLinejoin="round" d="M19 9l-7 7-7-7" />
                                                                    </svg>
                                                                    <div className="min-w-0 flex-1">
                                                                        <h3 className={`text-[12.5px] font-bold leading-snug ${isDark ? 'text-slate-100' : 'text-slate-800'}`}>
                                                                            {module.title}
                                                                        </h3>
                                                                        <span className="text-[11px] font-medium text-slate-400 tabular-nums block mt-0.5">
                                                                            {moduleDoneCount}/{moduleLessons.length} Materi
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                                {isModuleDone && (
                                                                    <span className={`w-4 h-4 mt-0.5 rounded-full border flex items-center justify-center shrink-0 ${
                                                                        isDark ? 'border-blue-500 bg-blue-500/15 text-blue-400' : 'border-blue-600 bg-blue-50 text-blue-600'
                                                                    }`} title="Modul selesai">
                                                                        <svg className="w-2.5 h-2.5" fill="none" stroke="currentColor" strokeWidth="3" viewBox="0 0 24 24">
                                                                            <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
                                                                        </svg>
                                                                    </span>
                                                                )}
                                                            </button>
                                                            {isExpanded && (
                                                            <div className="space-y-1 mt-1.5 pl-1">
                                                                {moduleLessons.map((lesson, lIdx) => {
                                                                    const isSelected = selectedLesson && selectedLesson.id === lesson.id;
                                                                    const isLocked = isLessonLocked(lesson);

                                                                    return (
                                                                        <button
                                                                            key={lesson.id || lIdx}
                                                                            type="button"
                                                                            disabled={isLocked}
                                                                            onClick={() => {
                                                                                if (!isLocked) {
                                                                                    setSelectedLesson({ ...lesson, moduleTitle: module.title });
                                                                                    setMobileModulesOpen(false);
                                                                                }
                                                                            }}
                                                                            className={`w-full text-left flex items-center gap-2.5 px-2.5 py-2.5 rounded-xl text-[13px] transition ${
                                                                                isLocked
                                                                                    ? isDark ? 'opacity-70 text-slate-400 cursor-not-allowed' : 'opacity-75 text-slate-500 cursor-not-allowed'
                                                                                    : isSelected
                                                                                    ? isDark
                                                                                        ? 'bg-[#252a36] font-bold text-white border border-white/10 cursor-pointer'
                                                                                        : 'bg-slate-100 font-bold text-slate-900 cursor-pointer'
                                                                                    : isDark
                                                                                    ? 'text-slate-300 hover:bg-[#1f2430] font-medium cursor-pointer'
                                                                                    : 'hover:bg-slate-50 font-medium cursor-pointer'
                                                                            }`}
                                                                        >
                                                                            {renderLessonStatusIcon(lesson)}
                                                                            <div className="min-w-0 flex-1">
                                                                                <p className="truncate leading-snug">{lesson.title}</p>
                                                                                <span className="text-[11px] text-slate-400 tabular-nums">{mIdx + 1}.{lIdx + 1}</span>
                                                                            </div>
                                                                        </button>
                                                                    );
                                                                })}
                                                            </div>
                                                            )}
                                                        </div>
                                                        );
                                                    })
                                                )}
                                            </div>
                                        </div>
                                    ) : (
                                        /* Collapsed Icon-Only Rail */
                                        <div className="flex flex-col items-center py-3 gap-2 overflow-y-auto h-full">
                                            <button
                                                type="button"
                                                onClick={() => setSidebarOpen(true)}
                                                title="Buka Daftar Modul"
                                                className={`p-2 rounded-lg cursor-pointer mb-1 ${
                                                    isDark ? 'text-slate-400 hover:text-slate-200 hover:bg-[#222632]' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-100'
                                                }`}
                                            >
                                                <svg className="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                                    <path strokeLinecap="round" strokeLinejoin="round" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
                                                </svg>
                                            </button>
                                            {defaultLessons.map((lesson, idx) => {
                                                const isSelected = selectedLesson && selectedLesson.id === lesson.id;
                                                const isLocked = isLessonLocked(lesson);
                                                return (
                                                    <button
                                                        key={lesson.id || idx}
                                                        type="button"
                                                        disabled={isLocked}
                                                        title={lesson.title}
                                                        onClick={() => {
                                                            if (!isLocked) {
                                                                setSelectedLesson(lesson);
                                                            }
                                                        }}
                                                        className={`w-7 h-7 rounded-lg flex items-center justify-center transition ${
                                                            isSelected
                                                                ? isDark ? 'bg-[#252a36] ring-1 ring-blue-500' : 'bg-blue-50 ring-1 ring-blue-400'
                                                                : isDark ? 'hover:bg-[#1f2430]' : 'hover:bg-slate-100'
                                                        } ${isLocked ? 'cursor-not-allowed' : 'cursor-pointer'}`}
                                                    >
                                                        {renderLessonStatusIcon(lesson)}
                                                    </button>
                                                );
                                            })}
                                        </div>
                                    )}
                                </aside>

                                {/* RIGHT ADAPTIVE READING SURFACE */}
                                <main ref={readingMainRef} className="flex-1 px-5 sm:px-10 lg:px-14 py-8 sm:py-10 pb-20 min-w-0">
                                    <div
                                        className={`mx-auto transition-all duration-200 ${
                                            readingPrefs.readingWidth === 'full' ? 'max-w-none' : 'max-w-3xl'
                                        }`}
                                        style={{
                                            fontSize: readingPrefs.fontSize === 'large'
                                                ? '21px'
                                                : readingPrefs.fontSize === 'small'
                                                ? '14px'
                                                : '17px',
                                            fontFamily: readingPrefs.fontFamily === 'serif'
                                                ? '"Lora", Georgia, Cambria, serif'
                                                : readingPrefs.fontFamily === 'dyslexic'
                                                ? '"Lexend", "Inter", sans-serif'
                                                : '"Inter", "Plus Jakarta Sans", system-ui, sans-serif',
                                            letterSpacing: readingPrefs.fontFamily === 'dyslexic' ? '0.025em' : undefined,
                                            wordSpacing: readingPrefs.fontFamily === 'dyslexic' ? '0.06em' : undefined,
                                        }}
                                    >
                                        {!selectedLesson ? (
                                            <div className={`rounded-3xl border p-8 sm:p-12 text-center space-y-4 ${isDark ? 'bg-[#1a1f2b] border-[#2d3446] text-slate-200' : 'bg-white border-slate-200/80 text-slate-800 shadow-xs'}`}>
                                                <div className={`w-16 h-16 rounded-2xl mx-auto flex items-center justify-center ${isDark ? 'bg-slate-800 text-slate-400' : 'bg-slate-100 text-slate-400'}`}>
                                                    <svg className="w-8 h-8" fill="none" stroke="currentColor" strokeWidth="1.8" viewBox="0 0 24 24">
                                                        <path strokeLinecap="round" strokeLinejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                    </svg>
                                                </div>
                                                <div className="space-y-1.5 max-w-md mx-auto">
                                                    <h1 className="text-xl font-extrabold tracking-tight">Belum Ada Materi Pembelajaran</h1>
                                                    <p className={`text-sm leading-relaxed ${isDark ? 'text-slate-400' : 'text-slate-500'}`}>
                                                        Guru pengampu belum menerbitkan modul atau materi untuk mata pelajaran <strong>{courseData?.title || 'ini'}</strong>. Silakan periksa kembali secara berkala.
                                                    </p>
                                                </div>
                                                <div className="pt-2">
                                                    <a
                                                        href="/siswa/beranda"
                                                        className="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-xs transition"
                                                    >
                                                        <span>Kembali ke Beranda Kelas</span>
                                                    </a>
                                                </div>
                                            </div>
                                        ) : selectedLesson?.type === 'kuis' ? (
                                            <div className="space-y-8">
                                                <div>
                                                    <h1 className="text-[1.75em] font-extrabold tracking-tight mb-5">
                                                        {selectedLesson?.isFinalExam ? 'Aturan Ujian Akhir' : 'Aturan'}
                                                    </h1>
                                                    <div className="space-y-4 leading-relaxed opacity-90">
                                                        <p>
                                                            {selectedLesson?.isFinalExam ? (
                                                                <>Ujian Akhir ini merupakan evaluasi gabungan dari seluruh kuis pada kelas <strong>{courseData?.title || 'Pembelajaran'}</strong>.</>
                                                            ) : (
                                                                <>Kuis ini bertujuan untuk menguji pengetahuan Anda tentang materi <strong>{courseData?.title || 'Pembelajaran'}</strong>.</>
                                                            )}
                                                        </p>
                                                        <p>
                                                            Terdapat {questionsData.length} pertanyaan yang harus dikerjakan dalam {selectedLesson?.isFinalExam ? 'ujian akhir' : 'kuis'} ini. Beberapa ketentuannya sebagai berikut:
                                                        </p>
                                                        <ul className="list-disc pl-6 space-y-1.5">
                                                            <li>Syarat nilai kelulusan : {passingScore}%</li>
                                                            <li>Durasi ujian : {quizDurationMinutes} menit</li>
                                                        </ul>
                                                        <p>
                                                            Apabila tidak memenuhi syarat kelulusan, maka Anda harus menunggu selama 1 menit untuk mengulang pengerjaan kuis kembali. Manfaatkan waktu tunggu tersebut untuk mempelajari kembali materi sebelumnya, ya.
                                                        </p>
                                                        <p>Selamat Mengerjakan!</p>
                                                    </div>

                                                    {dbQuiz && allowRetake && (
                                                        <div className={`mt-4 rounded-xl border p-3.5 text-xs flex flex-wrap items-center justify-between gap-2 ${
                                                            isDark ? 'border-blue-500/30 bg-blue-500/10 text-blue-200' : 'border-blue-200 bg-blue-50/70 text-blue-800'
                                                        }`}>
                                                            <span>
                                                                Percobaan ke-<strong>{attemptsUsed}</strong> dari <strong>{effectiveMaxAttempts === null ? 'Tidak Terbatas' : effectiveMaxAttempts}</strong>
                                                                {' '}• Metode Penilaian: <strong>{gradingMethod === 'latest' ? 'Nilai Terakhir' : 'Nilai Tertinggi'}</strong>
                                                            </span>
                                                        </div>
                                                    )}

                                                    {isSingleAttemptLocked ? (
                                                        <div className="mt-6 flex flex-wrap items-center justify-between gap-3 p-4 rounded-xl border border-emerald-200 bg-emerald-50/70">
                                                            <span className="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-emerald-100 text-emerald-800 text-xs font-bold">
                                                                ✓ Kuis Selesai • Sudah Dikerjakan (1/1)
                                                            </span>
                                                            {quizHistory.length > 0 && (
                                                                <button
                                                                    type="button"
                                                                    onClick={() => {
                                                                        setActiveResultAttempt(quizHistory[0]);
                                                                        setCurrentScreen('result');
                                                                        window.scrollTo({ top: 0, behavior: 'smooth' });
                                                                    }}
                                                                    className="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition cursor-pointer"
                                                                >
                                                                    Lihat Hasil &amp; Pembahasan
                                                                </button>
                                                            )}
                                                        </div>
                                                    ) : isRetakeExhausted ? (
                                                        <div className="mt-6 flex flex-wrap items-center justify-between gap-3 p-4 rounded-xl border border-slate-200 bg-slate-50">
                                                            <button
                                                                type="button"
                                                                disabled
                                                                className="px-4 py-2 rounded-lg bg-slate-200 text-slate-500 text-xs font-bold cursor-not-allowed"
                                                            >
                                                                Batas Percobaan Habis
                                                            </button>
                                                            {quizHistory.length > 0 && (
                                                                <button
                                                                    type="button"
                                                                    onClick={() => {
                                                                        setActiveResultAttempt(quizHistory[0]);
                                                                        setCurrentScreen('result');
                                                                        window.scrollTo({ top: 0, behavior: 'smooth' });
                                                                    }}
                                                                    className="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition cursor-pointer"
                                                                >
                                                                    Lihat Hasil &amp; Pembahasan
                                                                </button>
                                                            )}
                                                        </div>
                                                    ) : cooldownSeconds > 0 ? (
                                                        <div className={`mt-6 rounded-xl border p-4 text-xs space-y-1.5 ${
                                                            isDark ? 'border-blue-500/30 bg-blue-500/10 text-slate-200' : 'border-blue-200 bg-blue-50/70 text-slate-700'
                                                        }`}>
                                                            <div className={`flex items-center gap-2 font-bold ${isDark ? 'text-slate-100' : 'text-slate-800'}`}>
                                                                <span className={`w-4 h-4 rounded-full border flex items-center justify-center text-[10px] ${
                                                                    isDark ? 'border-blue-400 text-blue-400' : 'border-blue-500 text-blue-600'
                                                                }`}>i</span>
                                                                <span>Perhatian</span>
                                                            </div>
                                                            <p>
                                                                Silakan tunggu untuk mengambil ujian ulang: <strong className={`tabular-nums ${isDark ? 'text-blue-400' : 'text-blue-600'}`}>{cooldownSeconds}s</strong>
                                                            </p>
                                                        </div>
                                                    ) : (
                                                        <div className="mt-6 flex justify-end">
                                                            <button
                                                                type="button"
                                                                onClick={() => setConfirmStartOpen(true)}
                                                                className={`px-5 py-2.5 rounded-lg text-white text-xs font-bold transition shadow-xs cursor-pointer ${
                                                                    isDark ? 'bg-blue-600 hover:bg-blue-500' : 'bg-slate-900 hover:bg-slate-800'
                                                                }`}
                                                            >
                                                                {attemptsUsed > 0 && allowRetake ? 'Kerjakan Ulang Kuis' : 'Mulai'}
                                                            </button>
                                                        </div>
                                                    )}
                                                </div>

                                                {/* Riwayat Pengerjaan Kuis */}
                                                <div>
                                                    <h2 className="text-lg font-extrabold tracking-tight mb-3">Riwayat</h2>
                                                    <div className={`overflow-x-auto border-t ${isDark ? 'border-[#272b36]' : 'border-slate-200/80'}`}>
                                                        <table className="w-full text-left text-xs">
                                                            <thead>
                                                                <tr className={`border-b ${isDark ? 'border-[#272b36] text-slate-400' : 'border-slate-200/80 text-slate-500'}`}>
                                                                    <th className="py-3 pr-4 font-bold">Tanggal</th>
                                                                    <th className="py-3 pr-4 font-bold">Persentase</th>
                                                                    <th className="py-3 pr-4 font-bold">Status</th>
                                                                    <th className="py-3 font-bold">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody className={`divide-y ${isDark ? 'divide-[#252a36]' : 'divide-slate-100'}`}>
                                                                {quizHistory.length === 0 ? (
                                                                    <tr>
                                                                        <td colSpan={4} className="py-5 text-slate-400 text-center">Belum ada riwayat pengerjaan kuis.</td>
                                                                    </tr>
                                                                ) : (
                                                                    quizHistory.map((h) => (
                                                                        <tr key={h.id}>
                                                                            <td className="py-3 pr-4 tabular-nums">{h.date}</td>
                                                                            <td className="py-3 pr-4 tabular-nums font-semibold">{h.score}%</td>
                                                                            <td className="py-3 pr-4">
                                                                                <span className={`px-2 py-0.5 rounded border text-[11px] font-semibold ${
                                                                                    h.passed
                                                                                        ? isDark ? 'border-emerald-500/40 text-emerald-300 bg-emerald-500/10' : 'border-emerald-300 text-emerald-700 bg-emerald-50/50'
                                                                                        : isDark ? 'border-rose-500/40 text-rose-300 bg-rose-500/10' : 'border-rose-300 text-rose-700 bg-rose-50/50'
                                                                                }`}>
                                                                                    {h.passed ? 'Lulus' : 'Tidak Lulus'}
                                                                                </span>
                                                                            </td>
                                                                            <td className="py-3">
                                                                                <button
                                                                                    type="button"
                                                                                    onClick={() => {
                                                                                        setActiveResultAttempt(h);
                                                                                        setCurrentScreen('result');
                                                                                        window.scrollTo({ top: 0, behavior: 'smooth' });
                                                                                    }}
                                                                                    className={`px-3 py-1.5 rounded-lg border text-[11px] font-bold transition cursor-pointer ${
                                                                                        isDark ? 'border-[#2f3545] bg-[#222734] hover:bg-[#2a3040] text-slate-200' : 'border-slate-200 bg-white hover:bg-slate-50 text-slate-700'
                                                                                    }`}
                                                                                >
                                                                                    Lihat Detail
                                                                                </button>
                                                                            </td>
                                                                        </tr>
                                                                    ))
                                                                )}
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        ) : (selectedLesson?.type === 'tugas' || selectedLesson?.type === 'submission') ? (
                                            (() => {
                                                const activeSub = localSubmissions[selectedLesson.id] || selectedLesson.submission || null;
                                                const rawStatus = activeSub?.status || (activeSub?.submitted_at ? ((activeSub?.reviewed_at || activeSub?.graded_at) ? (Number(activeSub?.score ?? 100) >= 75 ? 'approved' : 'rejected') : 'submitted') : 'draft');
                                                const subStatus = ['draft', 'submitted', 'approved', 'rejected'].includes(rawStatus) ? rawStatus : 'draft';
                                                const isLocked = subStatus === 'submitted' || subStatus === 'approved';
                                                const attachedFiles = Array.isArray(activeSub?.files) ? activeSub.files : [];
                                                const assignmentId = selectedLesson.assignmentId || 1;

                                                const cardBg = isDark
                                                    ? 'bg-[#121622] border-[#252b3b] text-slate-100'
                                                    : readingPrefs.theme === 'warm'
                                                    ? 'bg-[#fbf4e4] border-amber-200/80 text-stone-900'
                                                    : 'bg-white border-slate-200 text-slate-900';
                                                const mutedText = isDark ? 'text-slate-400' : 'text-slate-500';
                                                const linkText = isDark ? 'text-slate-200 hover:text-white' : 'text-blue-600 hover:text-blue-700';

                                                const formatBytes = (bytes) => {
                                                    const b = Number(bytes || 0);
                                                    if (!b) return '-';
                                                    if (b < 1024) return `${b} B`;
                                                    if (b < 1024 * 1024) return `${(b / 1024).toFixed(1)} KB`;
                                                    return `${(b / (1024 * 1024)).toFixed(2)} MB`;
                                                };

                                                const getExtBadge = (name) => {
                                                    const ext = String(name || '').split('.').pop()?.toUpperCase() || 'FILE';
                                                    return ext.slice(0, 4);
                                                };

                                                const validateGdriveUrlClient = (url) => {
                                                    const t = String(url || '').trim();
                                                    if (!t) return null;
                                                    try {
                                                        const u = new URL(t);
                                                        const h = u.hostname.toLowerCase();
                                                        if (h !== 'drive.google.com' && h !== 'docs.google.com') {
                                                            return 'Link eksternal hanya diizinkan dari domain drive.google.com atau docs.google.com.';
                                                        }
                                                        return null;
                                                    } catch (e) {
                                                        return 'Format link Google Drive tidak valid. Pastikan diawali https://';
                                                    }
                                                };

                                                const handleAddFilesToDraft = async (fileList) => {
                                                    if (isLocked) return;
                                                    const files = Array.from(fileList || []).filter(Boolean);
                                                    if (files.length === 0) return;

                                                    const allowedExt = ['pdf', 'docx', 'pptx', 'xlsx', 'jpg', 'jpeg', 'png'];
                                                    if (attachedFiles.length + files.length > 5) {
                                                        setSubmissionUploadError(`Maksimal 5 file lampiran per tugas (saat ini sudah ada ${attachedFiles.length} file).`);
                                                        return;
                                                    }
                                                    for (const f of files) {
                                                        const ext = String(f.name || '').split('.').pop()?.toLowerCase() || '';
                                                        if (!allowedExt.includes(ext)) {
                                                            setSubmissionUploadError(`Format "${f.name}" tidak diizinkan. Gunakan PDF, DOCX, PPTX, XLSX, JPG, atau PNG.`);
                                                            return;
                                                        }
                                                        if (f.size > 10 * 1024 * 1024) {
                                                            setSubmissionUploadError(`Ukuran "${f.name}" melebihi batas maksimal 10 MB per file.`);
                                                            return;
                                                        }
                                                    }

                                                    setSubmissionUploadError('');
                                                    setSubmissionUploading(true);
                                                    try {
                                                        const formData = new FormData();
                                                        files.forEach((f) => formData.append('files[]', f));
                                                        if (submissionUploadLink.trim()) formData.append('gdrive_link', submissionUploadLink.trim());
                                                        if (submissionProjectLink.trim()) formData.append('project_link', submissionProjectLink.trim());
                                                        if (submissionUploadNote.trim()) formData.append('student_note', submissionUploadNote.trim());
                                                        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                                                        const res = await fetch(`/siswa/tugas/${assignmentId}/draft-file`, {
                                                            method: 'POST',
                                                            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                                                            body: formData
                                                        });
                                                        const data = await res.json();
                                                        if (!res.ok || !data.ok) {
                                                            throw new Error(data?.message || 'Gagal menambahkan file ke daftar lampiran.');
                                                        }
                                                        setLocalSubmissions((prev) => ({
                                                            ...prev,
                                                            [selectedLesson.id]: data.submission
                                                        }));
                                                    } catch (err) {
                                                        setSubmissionUploadError(err.message || 'Terjadi kesalahan saat mengunggah file.');
                                                    } finally {
                                                        setSubmissionUploading(false);
                                                    }
                                                };

                                                const handleDeleteDraftFile = async (fileId) => {
                                                    if (isLocked || !fileId) return;
                                                    setSubmissionUploadError('');
                                                    setDeletingFileId(fileId);
                                                    try {
                                                        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                                                        const res = await fetch(`/siswa/tugas/${assignmentId}/draft-file/${fileId}`, {
                                                            method: 'DELETE',
                                                            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
                                                        });
                                                        const data = await res.json();
                                                        if (!res.ok || !data.ok) {
                                                            throw new Error(data?.message || 'Gagal menghapus file.');
                                                        }
                                                        setLocalSubmissions((prev) => ({
                                                            ...prev,
                                                            [selectedLesson.id]: data.submission
                                                        }));
                                                    } catch (err) {
                                                        setSubmissionUploadError(err.message || 'Gagal menghapus file.');
                                                    } finally {
                                                        setDeletingFileId(null);
                                                    }
                                                };

                                                const handleOpenConfirmModal = (e) => {
                                                    e.preventDefault();
                                                    if (isLocked) return;
                                                    const linkErr = validateGdriveUrlClient(submissionUploadLink);
                                                    if (linkErr) {
                                                        setSubmissionUploadError(linkErr);
                                                        return;
                                                    }
                                                    if (submissionProjectLink.trim()) {
                                                        try {
                                                            const pu = new URL(submissionProjectLink.trim());
                                                            if (pu.protocol !== 'http:' && pu.protocol !== 'https:') {
                                                                setSubmissionUploadError('Link project harus diawali dengan http:// atau https://');
                                                                return;
                                                            }
                                                        } catch (err) {
                                                            setSubmissionUploadError('Format link project tidak valid. Pastikan diawali https://');
                                                            return;
                                                        }
                                                    }
                                                    if (attachedFiles.length === 0 && !submissionUploadLink.trim() && !submissionProjectLink.trim()) {
                                                        setSubmissionUploadError('Unggah minimal 1 file, tempel link Google Drive, atau masukkan link project terlebih dahulu.');
                                                        return;
                                                    }
                                                    setSubmissionUploadError('');
                                                    setSubmissionConfirmOpen(true);
                                                };

                                                const handleConfirmSubmit = async () => {
                                                    setSubmissionConfirmSubmitting(true);
                                                    setSubmissionUploadError('');
                                                    try {
                                                        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                                                        const res = await fetch(`/siswa/tugas/${assignmentId}/kumpulkan`, {
                                                            method: 'POST',
                                                            headers: {
                                                                'Content-Type': 'application/json',
                                                                'X-CSRF-TOKEN': csrf,
                                                                'Accept': 'application/json'
                                                            },
                                                            body: JSON.stringify({
                                                                gdrive_link: submissionUploadLink.trim() || null,
                                                                project_link: submissionProjectLink.trim() || null,
                                                                student_note: submissionUploadNote.trim() || null
                                                            })
                                                        });
                                                        const data = await res.json();
                                                        if (!res.ok || !data.ok) {
                                                            throw new Error(data?.message || 'Gagal mengonfirmasi pengumpulan tugas.');
                                                        }
                                                        setLocalSubmissions((prev) => ({
                                                            ...prev,
                                                            [selectedLesson.id]: data.submission
                                                        }));
                                                        setLessonProgress((prev) => ({
                                                            ...prev,
                                                            [selectedLesson.id]: 50
                                                        }));
                                                        setSubmissionConfirmOpen(false);
                                                    } catch (err) {
                                                        setSubmissionConfirmOpen(false);
                                                        setSubmissionUploadError(err.message || 'Terjadi kesalahan saat mengumpulkan tugas.');
                                                    } finally {
                                                        setSubmissionConfirmSubmitting(false);
                                                    }
                                                };

                                                return (
                                                    <div className="space-y-6">
                                                        {/* Title */}
                                                        <div>
                                                            <span className={`text-xs font-medium block mb-1 ${mutedText}`}>Tugas</span>
                                                            <h1 className="text-[1.75em] font-extrabold tracking-tight leading-tight">
                                                                Tugas: {selectedLesson.title}
                                                            </h1>
                                                        </div>

                                                        {/* Aktivitas Terbaru (Stepper 4 Status: draft | submitted | approved | rejected) */}
                                                        <div className={`rounded-xl border p-6 ${cardBg}`}>
                                                            <div className="text-center mb-6 space-y-1.5">
                                                                <h2 className="text-xs font-extrabold tracking-tight">Aktivitas Terbaru</h2>
                                                                {subStatus === 'rejected' && (
                                                                    <span className="inline-block px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-700 border border-rose-200 text-[11px] font-extrabold">
                                                                        Perlu Revisi / Ditolak
                                                                    </span>
                                                                )}
                                                            </div>
                                                            <div className="max-w-3xl mx-auto relative grid grid-cols-3 text-xs">
                                                                {/* Garis penghubung Step 1 -> Step 2 (menyatu langsung ke lingkaran) */}
                                                                <div
                                                                    className={`absolute top-3.5 left-[16.6667%] right-[50%] h-[2px] z-0 ${
                                                                        (subStatus === 'submitted' || subStatus === 'approved')
                                                                            ? 'bg-emerald-500/70'
                                                                            : isDark ? 'bg-[#2a3142]' : 'bg-slate-200'
                                                                    }`}
                                                                />
                                                                {/* Garis penghubung Step 2 -> Step 3 (menyatu langsung ke lingkaran) */}
                                                                <div
                                                                    className={`absolute top-3.5 left-[50%] right-[16.6667%] h-[2px] z-0 ${
                                                                        subStatus === 'approved'
                                                                            ? 'bg-emerald-500/70'
                                                                            : isDark ? 'bg-[#2a3142]' : 'bg-slate-200'
                                                                    }`}
                                                                />

                                                                {/* Step 1: Upload */}
                                                                <div className="relative z-10 flex flex-col items-center text-center gap-2 px-1">
                                                                    <span className={`w-7 h-7 rounded-full flex items-center justify-center ring-4 ${
                                                                        isDark ? 'ring-[#121622]' : readingPrefs.theme === 'warm' ? 'ring-[#fbf4e4]' : 'ring-white'
                                                                    } ${
                                                                        (subStatus === 'submitted' || subStatus === 'approved')
                                                                            ? 'bg-emerald-500 text-white'
                                                                            : subStatus === 'rejected'
                                                                            ? 'bg-rose-500 text-white'
                                                                            : 'bg-blue-600 text-white'
                                                                    }`}>
                                                                        {subStatus === 'rejected' ? (
                                                                            <span className="text-xs font-black leading-none">!</span>
                                                                        ) : (
                                                                            <svg className="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                                                                                <path strokeLinecap="round" strokeLinejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                                                            </svg>
                                                                        )}
                                                                    </span>
                                                                    <span className={`font-bold ${
                                                                        subStatus === 'rejected' ? 'text-rose-600' : ''
                                                                    }`}>
                                                                        {subStatus === 'rejected' ? 'Upload (Revisi)' : 'Upload'}
                                                                    </span>
                                                                </div>

                                                                {/* Step 2: Sedang Proses Review / Review selesai */}
                                                                <div className="relative z-10 flex flex-col items-center text-center gap-2 px-1">
                                                                    <span className={`w-7 h-7 rounded-full flex items-center justify-center ring-4 ${
                                                                        isDark ? 'ring-[#121622]' : readingPrefs.theme === 'warm' ? 'ring-[#fbf4e4]' : 'ring-white'
                                                                    } ${
                                                                        subStatus === 'approved'
                                                                            ? 'bg-emerald-500 text-white'
                                                                            : subStatus === 'submitted'
                                                                            ? 'bg-amber-500 text-white'
                                                                            : isDark ? 'bg-[#262c3d] text-slate-400' : 'bg-slate-200 text-slate-500'
                                                                    }`}>
                                                                        <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                                                                            <path strokeLinecap="round" strokeLinejoin="round" d="M12 6v6l4 2" />
                                                                            <circle cx="12" cy="12" r="9" />
                                                                        </svg>
                                                                    </span>
                                                                    <span className={`font-bold ${
                                                                        subStatus === 'approved'
                                                                            ? 'text-emerald-600'
                                                                            : subStatus === 'submitted'
                                                                            ? ''
                                                                            : mutedText
                                                                    }`}>
                                                                        {subStatus === 'approved' ? 'Review selesai' : subStatus === 'submitted' ? 'Sedang Proses Review' : 'Review selesai'}
                                                                    </span>
                                                                </div>

                                                                {/* Step 3: Diterima / Menunggu Hasil */}
                                                                <div className="relative z-10 flex flex-col items-center text-center gap-2 px-1">
                                                                    <span className={`w-7 h-7 rounded-full flex items-center justify-center ring-4 ${
                                                                        isDark ? 'ring-[#121622]' : readingPrefs.theme === 'warm' ? 'ring-[#fbf4e4]' : 'ring-white'
                                                                    } ${
                                                                        subStatus === 'approved'
                                                                            ? 'bg-emerald-500 text-white'
                                                                            : isDark ? 'bg-[#262c3d] text-slate-400' : 'bg-slate-200 text-slate-500'
                                                                    }`}>
                                                                        <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24">
                                                                            <path strokeLinecap="round" strokeLinejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                                                        </svg>
                                                                    </span>
                                                                    <span className={`font-bold ${subStatus === 'approved' ? 'text-emerald-600' : mutedText}`}>
                                                                        {subStatus === 'approved' ? 'Selesai / Diterima' : subStatus === 'submitted' ? 'Menunggu Hasil' : 'Diterima'}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        {/* Instruksi Tugas Card */}
                                                        <div className={`rounded-xl border p-5 flex flex-col justify-between gap-4 ${cardBg}`}>
                                                            <div className="space-y-2.5">
                                                                <svg className={`w-4 h-4 ${mutedText}`} fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                                                    <path strokeLinecap="round" strokeLinejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                                </svg>
                                                                <h3 className="text-sm font-bold">Instruksi Tugas</h3>
                                                                <p className={`text-xs leading-relaxed ${mutedText}`}>
                                                                    Untuk mengerjakan tugas Anda perlu membaca instruksi tugas secara teliti.
                                                                </p>
                                                            </div>
                                                            <div>
                                                                <button
                                                                    type="button"
                                                                    onClick={() => {
                                                                        setInstructionTab('pengantar');
                                                                        setCurrentScreen('task_instructions');
                                                                        window.scrollTo({ top: 0, behavior: 'smooth' });
                                                                    }}
                                                                    className={`text-xs font-bold cursor-pointer ${linkText}`}
                                                                >
                                                                    Selengkapnya
                                                                </button>
                                                            </div>
                                                        </div>

                                                        {/* Kartu Pengumpulan Tugas (4-Status State Machine) */}
                                                        <form onSubmit={handleOpenConfirmModal} className={`rounded-xl border p-5 space-y-4 ${cardBg}`}>
                                                            {/* Banner Status B: submitted */}
                                                            {subStatus === 'submitted' && (
                                                                <div className={`rounded-xl border p-4 text-xs flex items-start gap-3 ${
                                                                    isDark ? 'border-amber-500/30 bg-amber-500/10 text-amber-100' : 'border-amber-200 bg-amber-50/80 text-amber-900'
                                                                }`}>
                                                                    <svg className={`w-5 h-5 shrink-0 mt-0.5 ${isDark ? 'text-amber-400' : 'text-amber-600'}`} fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                                                        <path strokeLinecap="round" strokeLinejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                                                    </svg>
                                                                    <div>
                                                                        <p className="font-bold">Tugas telah dikumpulkan.</p>
                                                                        <p className={`mt-0.5 ${isDark ? 'text-amber-200/90' : 'text-amber-800'}`}>Menunggu pemeriksaan dan respon dari guru.{activeSub?.submitted_at ? ` Dikumpulkan pada ${activeSub.submitted_at}.` : ''}</p>
                                                                    </div>
                                                                </div>
                                                            )}

                                                            {/* Kartu Hasil Review Status C: approved */}
                                                            {subStatus === 'approved' && (
                                                                <div className={`rounded-xl border p-4 text-xs space-y-2 ${
                                                                    isDark ? 'border-emerald-500/30 bg-emerald-500/10 text-emerald-100' : 'border-emerald-200 bg-emerald-50/80 text-emerald-900'
                                                                }`}>
                                                                    <div className="flex items-center justify-between gap-2 flex-wrap">
                                                                        <div className={`flex items-center gap-2 font-extrabold text-sm ${isDark ? 'text-emerald-300' : 'text-emerald-800'}`}>
                                                                            <Icons.Check className={`w-4 h-4 ${isDark ? 'text-emerald-400' : 'text-emerald-600'}`} />
                                                                            <span>Tugas Diterima</span>
                                                                        </div>
                                                                        {activeSub?.score !== null && activeSub?.score !== undefined && (
                                                                            <span className={`px-3 py-1 rounded-lg font-extrabold ${
                                                                                isDark ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' : 'bg-emerald-600 text-white'
                                                                            }`}>
                                                                                Nilai: {activeSub.score}
                                                                            </span>
                                                                        )}
                                                                    </div>
                                                                </div>
                                                            )}

                                                            {/* Kotak Alasan Penolakan Status D: rejected */}
                                                            {subStatus === 'rejected' && (
                                                                <div className={`rounded-xl border p-4 text-xs space-y-1.5 ${
                                                                    isDark ? 'border-rose-500/30 bg-rose-500/10 text-rose-100' : 'border-rose-200 bg-rose-50/90 text-rose-900'
                                                                }`}>
                                                                    <div className={`flex items-center gap-2 font-extrabold ${isDark ? 'text-rose-300' : 'text-rose-700'}`}>
                                                                        <span>⚠</span>
                                                                        <span>Perlu Revisi / Ditolak oleh Guru</span>
                                                                    </div>
                                                                    <p className={`leading-relaxed ${isDark ? 'text-rose-200/90' : 'text-rose-800'}`}>
                                                                        <strong>Alasan / Catatan Guru:</strong> {activeSub?.teacher_feedback || 'Silakan perbaiki lampiran tugas Anda sesuai instruksi lalu kumpulkan ulang.'}
                                                                    </p>
                                                                </div>
                                                            )}

                                                            {/* Dropzone (Hanya aktif di status 'draft' atau 'rejected') */}
                                                            {!isLocked && (
                                                                <>
                                                                    <input
                                                                        ref={submissionFileInputRef}
                                                                        type="file"
                                                                        multiple
                                                                        accept=".pdf,.docx,.pptx,.xlsx,.jpg,.jpeg,.png"
                                                                        className="hidden"
                                                                        onChange={(e) => {
                                                                            if (e.target.files?.length) {
                                                                                handleAddFilesToDraft(e.target.files);
                                                                                e.target.value = '';
                                                                            }
                                                                        }}
                                                                    />
                                                                    <input
                                                                        ref={submissionCameraInputRef}
                                                                        type="file"
                                                                        accept="image/*"
                                                                        capture="environment"
                                                                        className="hidden"
                                                                        onChange={(e) => {
                                                                            if (e.target.files?.length) {
                                                                                handleAddFilesToDraft(e.target.files);
                                                                                e.target.value = '';
                                                                            }
                                                                        }}
                                                                    />

                                                                    <div
                                                                        onClick={() => submissionFileInputRef.current?.click()}
                                                                        onDragOver={(e) => { e.preventDefault(); setSubmissionDragging(true); }}
                                                                        onDragLeave={() => setSubmissionDragging(false)}
                                                                        onDrop={(e) => {
                                                                            e.preventDefault();
                                                                            setSubmissionDragging(false);
                                                                            if (e.dataTransfer?.files?.length) {
                                                                                handleAddFilesToDraft(e.dataTransfer.files);
                                                                            }
                                                                        }}
                                                                        className={`relative border-2 border-dashed rounded-2xl px-6 py-9 text-center cursor-pointer transition-all ${
                                                                            submissionDragging
                                                                                ? 'border-blue-500 bg-blue-500/10'
                                                                                : isDark
                                                                                ? 'border-[#2f3649] hover:border-blue-500/60 bg-[#0d111b]'
                                                                                : 'border-slate-200 hover:border-blue-400 bg-slate-50/40'
                                                                        }`}
                                                                    >
                                                                        <div className="w-12 h-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center mx-auto mb-3">
                                                                            <svg className="w-6 h-6" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                                                                <path strokeLinecap="round" strokeLinejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                                                            </svg>
                                                                        </div>
                                                                        <p className="text-sm font-extrabold">
                                                                            {submissionUploading ? 'Mengunggah file ke daftar lampiran...' : 'Klik untuk mengunggah file'}
                                                                        </p>
                                                                        <p className={`text-xs mt-1 ${mutedText}`}>
                                                                            atau drag & drop beberapa file di sini ({attachedFiles.length}/5 file terlampir)
                                                                        </p>
                                                                        <div className={`inline-flex flex-wrap items-center justify-center gap-2 px-4 py-1.5 rounded-full border text-[11px] mt-4 ${
                                                                            isDark ? 'border-[#2a3142] bg-[#151a28] text-slate-300' : 'border-slate-200 bg-white text-slate-600'
                                                                        }`}>
                                                                            <span>Format diizinkan: <strong>PDF, DOCX, PPTX, XLSX, JPG, PNG</strong></span>
                                                                            <span className="opacity-40">|</span>
                                                                            <span>Ukuran maksimal: <strong>10 MB per file (Maksimal 5 file)</strong></span>
                                                                        </div>

                                                                        <button
                                                                            type="button"
                                                                            onClick={(e) => {
                                                                                e.stopPropagation();
                                                                                submissionCameraInputRef.current?.click();
                                                                            }}
                                                                            className={`mt-4 sm:mt-0 sm:absolute sm:bottom-3 sm:right-3 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border text-[11px] font-bold transition cursor-pointer ${
                                                                                isDark
                                                                                    ? 'border-blue-500/40 bg-blue-500/15 text-blue-300 hover:bg-blue-500/25'
                                                                                    : 'border-blue-200 bg-blue-50/80 text-blue-600 hover:bg-blue-100'
                                                                            }`}
                                                                        >
                                                                            <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                                                                <path strokeLinecap="round" strokeLinejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                                                                <circle cx="12" cy="13" r="3" />
                                                                            </svg>
                                                                            <span>Ambil Foto / Gambar dari Kamera</span>
                                                                        </button>
                                                                    </div>
                                                                </>
                                                            )}

                                                            {/* Daftar File Terlampir */}
                                                            <div className="space-y-2">
                                                                <div className="flex items-center justify-between text-xs font-bold">
                                                                    <span>Daftar File Terlampir ({attachedFiles.length}/5)</span>
                                                                </div>
                                                                {attachedFiles.length === 0 ? (
                                                                    <p className={`text-xs ${mutedText}`}>Belum ada file yang dilampirkan.</p>
                                                                ) : (
                                                                    <div className="space-y-2">
                                                                        {attachedFiles.map((f, idx) => (
                                                                            <div key={f.id || idx} className={`flex items-center justify-between gap-3 p-3 rounded-xl border text-xs ${
                                                                                isDark ? 'bg-[#1a2030] border-[#2e364a]' : 'bg-slate-50/80 border-slate-200'
                                                                            }`}>
                                                                                <div className="flex items-center gap-3 min-w-0">
                                                                                    <span className="px-2 py-1 rounded-lg bg-blue-100 text-blue-700 text-[10px] font-extrabold shrink-0">
                                                                                        {getExtBadge(f.original_name)}
                                                                                    </span>
                                                                                    <div className="min-w-0">
                                                                                        <a
                                                                                            href={f.download_url || '#'}
                                                                                            target="_blank"
                                                                                            rel="noopener noreferrer"
                                                                                            className="font-bold text-blue-600 hover:underline truncate block"
                                                                                        >
                                                                                            {f.original_name}
                                                                                        </a>
                                                                                        <span className={`text-[11px] ${mutedText}`}>{formatBytes(f.file_size)}</span>
                                                                                    </div>
                                                                                </div>
                                                                                {!isLocked && f.id > 0 && (
                                                                                    <button
                                                                                        type="button"
                                                                                        disabled={deletingFileId === f.id}
                                                                                        onClick={() => handleDeleteDraftFile(f.id)}
                                                                                        title="Hapus file"
                                                                                        className="w-7 h-7 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 font-extrabold text-sm flex items-center justify-center shrink-0 cursor-pointer disabled:opacity-50"
                                                                                    >
                                                                                        ×
                                                                                    </button>
                                                                                )}
                                                                            </div>
                                                                        ))}
                                                                    </div>
                                                                )}
                                                            </div>

                                                            {/* Input Link Google Drive Opsional (sembunyikan form input jika sudah diterima) */}
                                                            {subStatus === 'approved' ? (
                                                                submissionUploadLink.trim() !== '' && (
                                                                    <div className={`rounded-xl border px-3.5 py-2.5 text-xs flex items-center justify-between gap-2 ${
                                                                        isDark ? 'bg-[#1a2030] border-[#2e364a] text-slate-200' : 'bg-slate-50 border-slate-200 text-slate-700'
                                                                    }`}>
                                                                        <span className={`font-semibold shrink-0 ${mutedText}`}>Link Google Drive:</span>
                                                                        <a
                                                                            href={submissionUploadLink}
                                                                            target="_blank"
                                                                            rel="noopener noreferrer"
                                                                            className="font-bold text-blue-500 hover:underline truncate"
                                                                        >
                                                                            {submissionUploadLink}
                                                                        </a>
                                                                    </div>
                                                                )
                                                            ) : (
                                                                <div className="space-y-1">
                                                                    <input
                                                                        type="url"
                                                                        readOnly={isLocked}
                                                                        value={submissionUploadLink}
                                                                        onChange={(e) => setSubmissionUploadLink(e.target.value)}
                                                                        placeholder="Tempel link Google Drive di sini (opsional, untuk video / file > 10 MB)..."
                                                                        className={`w-full rounded-xl border px-3.5 py-2 text-xs focus:outline-none ${
                                                                            isDark ? 'bg-[#1a2030] border-[#2e364a] text-white' : 'bg-slate-50 border-slate-200 text-slate-800'
                                                                        } ${isLocked ? 'opacity-75 cursor-not-allowed' : ''}`}
                                                                    />
                                                                    {!isLocked && (
                                                                        <p className={`text-[11px] ${mutedText}`}>
                                                                            Pastikan akses link diubah ke &apos;Siapa saja yang memiliki link (Viewer)&apos;.
                                                                        </p>
                                                                    )}
                                                                </div>
                                                            )}

                                                            {/* Input Link Project (GitHub, Vercel, Figma, Canva, dll.) */}
                                                            {subStatus === 'approved' ? (
                                                                submissionProjectLink.trim() !== '' && (
                                                                    <div className={`rounded-xl border px-3.5 py-2.5 text-xs flex items-center justify-between gap-2 ${
                                                                        isDark ? 'bg-[#1a2030] border-[#2e364a] text-slate-200' : 'bg-slate-50 border-slate-200 text-slate-700'
                                                                    }`}>
                                                                        <span className={`font-semibold shrink-0 ${mutedText}`}>Link Project:</span>
                                                                        <a
                                                                            href={submissionProjectLink}
                                                                            target="_blank"
                                                                            rel="noopener noreferrer"
                                                                            className="font-bold text-blue-500 hover:underline truncate"
                                                                        >
                                                                            {submissionProjectLink}
                                                                        </a>
                                                                    </div>
                                                                )
                                                            ) : (
                                                                <div className="space-y-1">
                                                                    <input
                                                                        type="url"
                                                                        readOnly={isLocked}
                                                                        value={submissionProjectLink}
                                                                        onChange={(e) => setSubmissionProjectLink(e.target.value)}
                                                                        placeholder="Tempel link project di sini (opsional: GitHub, Vercel, Netlify, Figma, Canva)..."
                                                                        className={`w-full rounded-xl border px-3.5 py-2 text-xs focus:outline-none ${
                                                                            isDark ? 'bg-[#1a2030] border-[#2e364a] text-white' : 'bg-slate-50 border-slate-200 text-slate-800'
                                                                        } ${isLocked ? 'opacity-75 cursor-not-allowed' : ''}`}
                                                                    />
                                                                </div>
                                                            )}

                                                            {submissionUploadError && (
                                                                <p className="text-xs font-semibold text-rose-500">{submissionUploadError}</p>
                                                            )}

                                                            {/* Catatan & Tombol Konfirmasi (hanya tampilkan catatan jika ada saat sudah diterima) */}
                                                            {subStatus === 'approved' ? (
                                                                submissionUploadNote.trim() !== '' && (
                                                                    <div className={`rounded-xl border px-3.5 py-2.5 text-xs ${
                                                                        isDark ? 'bg-[#1a2030] border-[#2e364a] text-slate-200' : 'bg-slate-50 border-slate-200 text-slate-700'
                                                                    }`}>
                                                                        <span className={`font-semibold ${mutedText}`}>Catatan Siswa: </span>
                                                                        <span>{submissionUploadNote}</span>
                                                                    </div>
                                                                )
                                                            ) : (
                                                                <div className="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                                                                    <input
                                                                        type="text"
                                                                        readOnly={isLocked}
                                                                        value={submissionUploadNote}
                                                                        onChange={(e) => setSubmissionUploadNote(e.target.value)}
                                                                        placeholder="Catatan pengumpulan (opsional)..."
                                                                        className={`flex-1 rounded-xl border px-3.5 py-2 text-xs focus:outline-none ${
                                                                            isDark ? 'bg-[#1a2030] border-[#2e364a] text-white' : 'bg-slate-50 border-slate-200 text-slate-800'
                                                                        } ${isLocked ? 'opacity-75 cursor-not-allowed' : ''}`}
                                                                    />
                                                                    {!isLocked && (
                                                                        <button
                                                                            type="submit"
                                                                            disabled={submissionUploading || submissionConfirmSubmitting}
                                                                            className="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-xs cursor-pointer disabled:opacity-50"
                                                                        >
                                                                            {subStatus === 'rejected' ? 'Konfirmasi & Kumpulkan Ulang' : 'Konfirmasi & Kumpulkan Tugas'}
                                                                        </button>
                                                                    )}
                                                                </div>
                                                            )}
                                                        </form>

                                                        {/* Modal Konfirmasi Pengumpulan Tugas */}
                                                        {submissionConfirmOpen && (
                                                            <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
                                                                <div className={`rounded-2xl max-w-md w-full p-6 shadow-2xl border space-y-4 ${cardBg}`}>
                                                                    <h3 className="text-base font-extrabold">Konfirmasi Pengumpulan Tugas</h3>
                                                                    <p className={`text-xs leading-relaxed ${mutedText}`}>
                                                                        Setelah dikonfirmasi, tugas akan dikunci dan kamu tidak dapat menambah atau menghapus file hingga guru selesai memeriksa. Yakin kumpulkan?
                                                                    </p>
                                                                    <div className="flex items-center justify-end gap-2 pt-2">
                                                                        <button
                                                                            type="button"
                                                                            disabled={submissionConfirmSubmitting}
                                                                            onClick={() => setSubmissionConfirmOpen(false)}
                                                                            className="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold hover:bg-slate-50 cursor-pointer"
                                                                        >
                                                                            Batal
                                                                        </button>
                                                                        <button
                                                                            type="button"
                                                                            disabled={submissionConfirmSubmitting}
                                                                            onClick={handleConfirmSubmit}
                                                                            className="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold cursor-pointer disabled:opacity-50"
                                                                        >
                                                                            {submissionConfirmSubmitting ? 'Mengirim...' : 'Ya, Kumpulkan Tugas'}
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        )}

                                                        {/* Lihat Detail Review Button */}
                                                        <div className="flex justify-end">
                                                            <button
                                                                type="button"
                                                                onClick={() => {
                                                                    setCurrentScreen('submission_review');
                                                                    window.scrollTo({ top: 0, behavior: 'smooth' });
                                                                }}
                                                                className={`px-4 py-2 rounded-lg border text-xs font-bold transition cursor-pointer ${
                                                                    isDark
                                                                        ? 'border-[#2f3545] bg-[#222734] hover:bg-[#2a3040] text-slate-100'
                                                                        : 'border-slate-200 bg-white hover:bg-slate-50 text-slate-800 shadow-2xs'
                                                                }`}
                                                            >
                                                                Lihat detail review
                                                            </button>
                                                        </div>
                                                    </div>
                                                );
                                            })()
                                        ) : (
                                            <>
                                                <div className="mb-6">
                                                    <span className={`text-xs font-bold block mb-1.5 ${isDark ? 'text-blue-400' : 'text-blue-600'}`}>
                                                        {selectedLesson?.moduleTitle || (defaultModules[0]?.title ?? 'Modul Pembelajaran')}
                                                    </span>
                                                    <h1 className="text-[1.75em] font-extrabold tracking-tight leading-tight">
                                                        {selectedLesson?.title || 'Ringkasan Modul'}
                                                    </h1>
                                                </div>

                                                <div className="min-w-0 leading-relaxed">
                                                    {selectedLesson?.content ? (
                                                        <div
                                                            className={`study-prose ${isDark ? 'prose-invert text-slate-200' : ''}`}
                                                            dangerouslySetInnerHTML={{ __html: selectedLesson.content }}
                                                        />
                                                    ) : (
                                                        <p className="study-prose">
                                                            {selectedLesson?.summary || 'Silakan pilih materi di samping untuk memulai membaca dan memahami modul pelajaran.'}
                                                        </p>
                                                    )}
                                                </div>
                                            </>
                                        )}

                                        {/* Bottom-of-Article Previous / Next Navigation */}
                                        {(() => {
                                            const currIdx = defaultLessons.findIndex(l => l.id === selectedLesson?.id);
                                            const hasPrev = currIdx > 0;
                                            const isLastLesson = currIdx >= 0 && currIdx === defaultLessons.length - 1;
                                            const isCurrentDone = selectedLesson ? (lessonProgress[selectedLesson.id] || 0) >= 100 : false;
                                            const nextL = (currIdx >= 0 && currIdx < defaultLessons.length - 1) ? defaultLessons[currIdx + 1] : null;
                                            const hasNext = Boolean(nextL) && !isLessonLocked(nextL);
                                            return (
                                                <div className={`mt-10 pt-6 border-t flex items-center justify-between gap-3 ${
                                                    isDark ? 'border-[#272b36]' : readingPrefs.theme === 'warm' ? 'border-amber-200/80' : 'border-slate-200'
                                                }`}>
                                                    <button
                                                        type="button"
                                                        disabled={!hasPrev}
                                                        onClick={() => {
                                                            if (hasPrev) {
                                                                setSelectedLesson(defaultLessons[currIdx - 1]);
                                                                window.scrollTo({ top: 0, behavior: 'smooth' });
                                                            }
                                                        }}
                                                        className={`inline-flex items-center gap-2 px-4 py-2.5 rounded-lg border text-xs font-bold transition ${
                                                            hasPrev
                                                                ? isDark
                                                                    ? 'border-[#2f3545] bg-[#222734] hover:bg-[#2a3040] text-slate-200 cursor-pointer'
                                                                    : 'border-slate-200 bg-white/80 hover:bg-white text-slate-700 shadow-2xs cursor-pointer'
                                                                : 'border-transparent opacity-40 cursor-not-allowed'
                                                        }`}
                                                    >
                                                        <Icons.ArrowLeft className="w-3.5 h-3.5" />
                                                        <span>Sebelumnya</span>
                                                    </button>
                                                    {isLastLesson && isCurrentDone ? (
                                                        <a
                                                            href="/siswa/beranda"
                                                            className="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-xs cursor-pointer"
                                                        >
                                                            <span>Kembali ke Beranda Kelas</span>
                                                        </a>
                                                    ) : (
                                                        <button
                                                            type="button"
                                                            disabled={!hasNext}
                                                            onClick={() => {
                                                                if (nextL) {
                                                                    setSelectedLesson(nextL);
                                                                    window.scrollTo({ top: 0, behavior: 'smooth' });
                                                                }
                                                            }}
                                                            className={`inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-white text-xs font-bold transition shadow-xs ${
                                                                isDark ? 'bg-blue-600 hover:bg-blue-500' : 'bg-slate-900 hover:bg-slate-800'
                                                            } ${
                                                                hasNext ? 'cursor-pointer' : 'opacity-40 cursor-not-allowed'
                                                            }`}
                                                        >
                                                            <span>Selanjutnya</span>
                                                            <Icons.ArrowRight className="w-3.5 h-3.5" />
                                                        </button>
                                                    )}
                                                </div>
                                            );
                                        })()}
                                    </div>
                                </main>
                            </div>

                            {/* STICKY CLASSROOM BOTTOM BAR */}
                            <footer className={`h-14 border-t px-4 sm:px-6 flex items-center justify-end gap-3 sticky bottom-0 z-30 shrink-0 ${
                                isDark ? 'bg-[#151821]/95 border-[#272b36] text-slate-300' : readingPrefs.theme === 'warm' ? 'bg-[#f5ecd7]/95 border-amber-200/80 text-stone-800' : 'bg-white/95 border-slate-200 text-slate-700'
                            } backdrop-blur-sm`}>

                                <div className="flex items-center gap-2 sm:gap-4 text-xs font-semibold">
                                    <button
                                        type="button"
                                        onClick={() => setReadingPrefs(p => ({ ...p, readingWidth: p.readingWidth === 'full' ? 'medium' : 'full' }))}
                                        className={`inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg transition cursor-pointer ${
                                            isDark ? 'hover:bg-[#222632]' : 'hover:bg-slate-100/80'
                                        }`}
                                    >
                                        <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" d={readingPrefs.readingWidth === 'full' ? 'M19 9l-7 7-7-7' : 'M5 15l7-7 7 7'} />
                                        </svg>
                                        <span>{readingPrefs.readingWidth === 'full' ? 'Sedang' : 'Lebarkan'}</span>
                                    </button>
                                    <button
                                        type="button"
                                        onClick={toggleFullscreen}
                                        className={`inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg transition cursor-pointer ${
                                            isDark ? 'hover:bg-[#222632]' : 'hover:bg-slate-100/80'
                                        }`}
                                    >
                                        <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" d="M4 8V4h4M20 8V4h-4M4 16v4h4M20 16v4h-4" />
                                        </svg>
                                        <span className="hidden sm:inline">{isFullscreen ? 'Keluar Layar Penuh' : 'Layar Penuh'}</span>
                                    </button>
                                </div>
                            </footer>
                        </div>
                    ) : currentScreen === 'quiz' ? (
                    /* ================= SCREEN 2: FULLSCREEN EXAM MODE ('quiz') ================= */
                    <div className={`min-h-screen flex flex-col ${
                        isDark ? 'bg-[#050a14] text-slate-100' : readingPrefs.theme === 'warm' ? 'bg-[#f5ecd7] text-stone-800' : 'bg-slate-50/50 text-slate-800'
                    }`}>
                        {/* Exam Top Header */}
                        <header className={`h-14 border-b px-5 sm:px-8 flex items-center justify-between sticky top-0 z-30 ${
                            isDark ? 'bg-[#080e1a] border-[#182235]' : 'bg-white border-slate-200'
                        }`}>
                            <span className={`text-sm font-extrabold truncate ${isDark ? 'text-white' : 'text-slate-900'}`}>
                                {selectedLesson?.isFinalExam
                                    ? `Ujian Akhir — ${courseData?.title || 'Evaluasi'}`
                                    : (quizData?.title || `Kuis ${courseData?.title || 'Evaluasi'}`)}
                            </span>
                            <div className={`inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg border text-xs font-bold tabular-nums ${
                                isDark ? 'border-rose-500/25 bg-rose-500/10 text-rose-400' : 'border-rose-200 bg-rose-50/50 text-rose-600'
                            }`}>
                                <Icons.Timer className={`w-3.5 h-3.5 ${isDark ? 'text-rose-400' : 'text-rose-500'}`} />
                                <span>{formatTimerMMSS(quizTimeLeft)}</span>
                            </div>
                        </header>

                        {confirmEndOpen ? (
                            /* Confirmation Overlay Screen */
                            <div className="flex-1 flex flex-col items-center justify-center p-6 text-center">
                                <p className={`text-sm sm:text-base font-medium mb-5 ${isDark ? 'text-slate-200' : 'text-slate-700'}`}>
                                    Apakah Anda yakin ingin mengakhiri ujian ini?
                                </p>
                                <div className="flex items-center gap-3">
                                    <button
                                        type="button"
                                        onClick={() => setConfirmEndOpen(false)}
                                        className={`px-4 py-2 rounded-lg border text-xs font-bold transition cursor-pointer ${
                                            isDark ? 'border-[#27344c] bg-[#0f172a] hover:bg-[#16223b] text-slate-200' : 'border-slate-200 bg-white hover:bg-slate-50 text-slate-700'
                                        }`}
                                    >
                                        Review ujian
                                    </button>
                                    <button
                                        type="button"
                                        onClick={finishExamFlow}
                                        className="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold transition cursor-pointer"
                                    >
                                        Akhiri Ujian
                                    </button>
                                </div>
                            </div>
                        ) : (
                            /* Centered Exam 2-Column Body */
                            <div className="flex-1 w-full max-w-5xl mx-auto px-5 sm:px-8 py-8 sm:py-12 flex flex-col md:flex-row gap-8 md:gap-12 min-h-0">
                                {/* Left Question Number Sidebar */}
                                <aside className="w-full md:w-56 shrink-0">
                                    <h3 className={`text-xs font-extrabold leading-snug mb-3.5 ${isDark ? 'text-slate-200' : 'text-slate-800'}`}>
                                        Soal kategori: {courseData?.title || 'Evaluasi'}
                                    </h3>
                                    <div className="flex flex-wrap gap-2">
                                        {questionsData.map((q, idx) => {
                                            const isCurrent = idx === currentQuestionIndex;
                                            const isAnswered = answers[idx] !== undefined && String(answers[idx]).trim() !== '';
                                            return (
                                                <button
                                                    key={q.id || idx}
                                                    type="button"
                                                    onClick={() => setCurrentQuestionIndex(idx)}
                                                    className={`w-9 h-9 rounded-lg border text-xs font-bold flex items-center justify-center transition cursor-pointer ${
                                                        isCurrent
                                                            ? isDark ? 'bg-[#192844] border-blue-500 text-white' : 'bg-blue-600 border-blue-600 text-white shadow-xs'
                                                            : isAnswered
                                                            ? isDark ? 'bg-blue-500/15 border-blue-500/40 text-blue-300' : 'bg-blue-50 border-blue-300 text-blue-700'
                                                            : isDark ? 'bg-[#0b1322] border-[#1c283f] text-slate-300 hover:border-slate-500' : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50'
                                                    }`}
                                                >
                                                    {q.num}
                                                </button>
                                            );
                                        })}
                                    </div>
                                </aside>

                                {/* Main Question Area */}
                                <main className="flex-1 min-w-0 max-w-2xl">
                                    <p className={`text-base sm:text-[17px] font-semibold leading-relaxed mb-6 ${isDark ? 'text-slate-100' : 'text-slate-900'}`}>
                                        {currentQ.question}
                                    </p>

                                    {currentQ.imageUrl && (
                                        <div className="mb-5">
                                            <img src={currentQ.imageUrl} alt="Lampiran soal" className="max-h-64 rounded-xl border border-slate-200 object-contain" />
                                        </div>
                                    )}

                                    {currentQ.type === 'essay' ? (
                                        <div className="space-y-2 mb-8">
                                            <textarea
                                                rows={6}
                                                value={answers[currentQuestionIndex] || ''}
                                                onPaste={() => handleEssayPaste(currentQuestionIndex)}
                                                onChange={(e) => handleEssayChange(currentQuestionIndex, e.target.value)}
                                                placeholder="Tuliskan jawaban uraian Anda dengan jelas..."
                                                className={`w-full p-4 rounded-xl border text-sm focus:outline-none transition ${
                                                    isDark
                                                        ? 'border-[#1f2c44] bg-[#0b1322] text-slate-100 placeholder:text-slate-500 focus:border-blue-500'
                                                        : 'border-slate-300 bg-white text-slate-800 focus:border-blue-600'
                                                }`}
                                            ></textarea>
                                        </div>
                                    ) : (
                                        <div className="space-y-3 mb-8">
                                            {(currentQ.options || []).map((option, idx) => {
                                                const isSelected = answers[currentQuestionIndex] === option;
                                                return (
                                                    <button
                                                        type="button"
                                                        key={idx}
                                                        onClick={() => handleOptionSelect(option)}
                                                        className={`w-full text-left rounded-xl border px-4 py-3.5 flex items-center gap-3.5 cursor-pointer transition ${
                                                            isSelected
                                                                ? isDark
                                                                    ? 'border-blue-500 bg-blue-500/15 text-white'
                                                                    : 'border-blue-600 bg-blue-50/70 text-slate-900 shadow-2xs'
                                                                : isDark
                                                                ? 'border-[#1d2a40] bg-[#0a1220] hover:border-[#2e4060] text-slate-200'
                                                                : 'border-slate-200 bg-white hover:border-blue-300 hover:bg-slate-50/60 text-slate-700'
                                                        }`}
                                                    >
                                                        <span className={`w-[18px] h-[18px] rounded-full shrink-0 transition ${
                                                            isSelected
                                                                ? 'bg-blue-600 border-2 border-blue-600'
                                                                : isDark
                                                                ? 'border-2 border-slate-600 bg-[#121c2e]'
                                                                : 'border-2 border-slate-300 bg-white'
                                                        }`}></span>
                                                        <span className="text-sm font-medium leading-relaxed">
                                                            {option}
                                                        </span>
                                                    </button>
                                                );
                                            })}
                                        </div>
                                    )}

                                    <div className={`pt-6 border-t flex items-center justify-between gap-4 ${isDark ? 'border-[#182235]' : 'border-slate-200'}`}>
                                        <button
                                            type="button"
                                            disabled={currentQuestionIndex === 0}
                                            onClick={handlePrevQuestion}
                                            className={`inline-flex items-center gap-2 px-4 py-2.5 rounded-lg border text-xs font-bold transition disabled:opacity-40 disabled:pointer-events-none cursor-pointer ${
                                                isDark
                                                    ? 'border-[#1f2c44] bg-[#0b1322] hover:bg-[#132038] text-slate-200'
                                                    : 'border-slate-200 bg-white hover:bg-slate-50 text-slate-700'
                                            }`}
                                        >
                                            <Icons.ArrowLeft className="w-3.5 h-3.5" />
                                            <span>Sebelumnya</span>
                                        </button>

                                        {currentQuestionIndex === questionsData.length - 1 ? (
                                            <div className="relative group">
                                                {!allAnswered && (
                                                    <div className="hidden group-hover:block absolute bottom-full right-0 mb-2 w-44 bg-slate-900 text-white text-[10px] font-medium text-center px-2.5 py-1.5 rounded-lg shadow-lg pointer-events-none">
                                                        Pastikan semua jawaban telah terisi.
                                                    </div>
                                                )}
                                                <button
                                                    type="button"
                                                    disabled={!allAnswered}
                                                    onClick={() => setConfirmEndOpen(true)}
                                                    className={`px-5 py-2.5 rounded-lg text-xs font-bold transition ${
                                                        allAnswered
                                                            ? 'bg-blue-600 hover:bg-blue-500 text-white cursor-pointer shadow-xs'
                                                            : isDark ? 'bg-slate-800 text-slate-500 cursor-not-allowed' : 'bg-slate-300 text-white cursor-not-allowed'
                                                    }`}
                                                >
                                                    Selesaikan
                                                </button>
                                            </div>
                                        ) : (
                                            <button
                                                type="button"
                                                onClick={() => setCurrentQuestionIndex(prev => prev + 1)}
                                                className="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold transition shadow-xs cursor-pointer"
                                            >
                                                <span>Selanjutnya</span>
                                                <Icons.ArrowRight className="w-3.5 h-3.5" />
                                            </button>
                                        )}
                                    </div>
                                </main>
                            </div>
                        )}

                        {/* Information Alert Modal ("Selamat Mengerjakan") */}
                        {quizInfoAlertOpen && (
                            <div className="fixed inset-0 z-50 bg-slate-900/55 flex items-start justify-center pt-10 px-4">
                                <div className="w-full max-w-lg bg-white rounded-xl shadow-2xl border border-slate-200 overflow-hidden">
                                    <div className="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
                                        <span className="text-sm font-bold text-slate-800">Information</span>
                                        <button type="button" onClick={() => setQuizInfoAlertOpen(false)} className="text-slate-400 hover:text-slate-700 p-1 rounded-lg cursor-pointer" title="Tutup">
                                            <svg className="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                        </button>
                                    </div>
                                    <div className="p-5">
                                        <div className="rounded-lg border border-cyan-300 bg-cyan-50/70 px-4 py-3 text-xs font-medium text-emerald-700">
                                            Selamat Mengerjakan
                                        </div>
                                        <div className="mt-4 flex justify-end">
                                            <button
                                                type="button"
                                                onClick={() => setQuizInfoAlertOpen(false)}
                                                className="px-3.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 cursor-pointer"
                                            >
                                                Ok
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        )}

                        {/* Tab-Switch / Focus Loss Warning Modal */}
                        {tabWarningOpen && (
                            <div className="fixed inset-0 z-50 bg-slate-900/60 flex items-center justify-center px-4">
                                <div className="w-full max-w-sm bg-white rounded-2xl shadow-2xl border border-slate-200 p-6 text-center space-y-4">
                                    <div className="w-11 h-11 rounded-full bg-rose-50 border border-rose-200 text-rose-600 flex items-center justify-center mx-auto">
                                        <svg className="w-6 h-6" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                            <circle cx="12" cy="12" r="9" />
                                            <path strokeLinecap="round" strokeLinejoin="round" d="M12 8v4m0 4h.01" />
                                        </svg>
                                    </div>
                                    <h3 className="text-base font-extrabold text-slate-900">Peringatan!</h3>
                                    <p className="text-xs text-slate-600 leading-relaxed">
                                        Hai, sepertinya Anda sempat meninggalkan halaman kuis. Yuk lanjutkan pengerjaannya dan kembali fokus lagi.
                                    </p>
                                    <button
                                        type="button"
                                        onClick={() => setTabWarningOpen(false)}
                                        className="w-full py-2.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition cursor-pointer"
                                    >
                                        Saya Mengerti!
                                    </button>
                                </div>
                            </div>
                        )}
                    </div>
                    ) : currentScreen === 'result' ? (
                    /* ================= SCREEN 3: HASIL EXAM ('result') ================= */
                    (() => {
                        const attempt = activeResultAttempt || {
                            fullDate: '-',
                            total: questionsData.length,
                            score: calculatedScore,
                            passed: isPassed,
                            items: questionsData,
                        };
                        const letters = ['A', 'B', 'C', 'D', 'E'];
                        return (
                            <div className="min-h-screen bg-white text-slate-800 flex flex-col">
                                <header className="h-14 border-b border-slate-200 px-5 sm:px-8 flex items-center justify-between bg-white sticky top-0 z-30">
                                    <span className="text-sm font-extrabold text-slate-900">Hasil Kuis</span>
                                    <button
                                        type="button"
                                        onClick={() => {
                                            const wantsSummary = new URLSearchParams(window.location.search).get('view') === 'summary';
                                            setCurrentScreen((wantsSummary && isCourseCompleted) ? 'summary' : 'study');
                                            window.scrollTo({ top: 0, behavior: 'smooth' });
                                        }}
                                        className="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 cursor-pointer"
                                        title="Tutup"
                                    >
                                        <svg className="w-5 h-5" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </header>

                                <div className="flex-1 flex flex-col md:flex-row min-h-0">
                                    {/* Left Summary Panel */}
                                    <aside className="w-full md:w-72 shrink-0 border-b md:border-b-0 md:border-r border-slate-200 p-6 bg-white space-y-6">
                                        <p className="text-xs text-slate-600">
                                            <strong className="text-slate-900">Tanggal Ujian :</strong> <span className="tabular-nums">{attempt.fullDate}</span>
                                        </p>

                                        <div className="grid grid-cols-2 gap-4 text-center py-2">
                                            <div>
                                                <span className="text-xs font-medium text-slate-500 block mb-1">Total soal</span>
                                                <span className="text-3xl font-bold text-slate-600 tabular-nums">{attempt.total}</span>
                                            </div>
                                            <div>
                                                <span className={`text-xs font-medium block mb-1 ${attempt.passed ? 'text-emerald-600' : 'text-rose-600'}`}>Score</span>
                                                <span className={`text-3xl font-bold tabular-nums ${attempt.passed ? 'text-emerald-500' : 'text-rose-500'}`}>{attempt.score}</span>
                                            </div>
                                        </div>

                                        <p className="text-xs text-slate-600 leading-relaxed">
                                            {attempt.passed
                                                ? 'Selamat! Anda telah lulus dari ujian ini.'
                                                : `Maaf, nilai Anda belum mencapai batas kelulusan (${passingScore}%). Silakan pelajari kembali materi dan coba lagi.`}
                                        </p>
                                    </aside>

                                    {/* Right Question Review List */}
                                    <main className="flex-1 p-6 sm:p-10 max-w-3xl space-y-8">
                                        {(attempt.items || []).map((item, idx) => (
                                            <div key={idx} className="pb-6 border-b border-slate-100 last:border-b-0 space-y-3.5">
                                                <p className="text-xs font-extrabold text-slate-800">
                                                    Kategori : {courseData?.title || 'Evaluasi'}
                                                </p>
                                                <div className="flex items-start justify-between gap-4">
                                                    <p className="text-sm text-slate-800 leading-relaxed">{item.question}</p>
                                                    <span className={`w-8 h-8 rounded-lg border text-xs font-bold flex items-center justify-center shrink-0 ${
                                                        item.isCorrect ? 'border-emerald-300 text-emerald-600 bg-emerald-50/40' : 'border-rose-300 text-rose-600 bg-rose-50/40'
                                                    }`}>
                                                        {item.isCorrect ? '1' : '0'}
                                                    </span>
                                                </div>

                                                {item.type === 'essay' ? (
                                                    <div className="p-3 rounded-lg border border-slate-200 bg-slate-50 text-xs text-slate-700">
                                                        <strong>Jawabanmu:</strong> {item.userAnswer || '-'}
                                                    </div>
                                                ) : (
                                                    <div className="space-y-2.5 pt-1">
                                                        {(item.options || []).map((opt, oIdx) => {
                                                            const isChosen = item.userAnswer === opt;
                                                            const boxCls = isChosen
                                                                ? item.isCorrect
                                                                    ? 'border-emerald-400 text-emerald-700 bg-emerald-50/40'
                                                                    : 'border-rose-400 text-rose-700 bg-rose-50/40'
                                                                : 'border-slate-200 text-slate-700 bg-white';
                                                            return (
                                                                <div key={oIdx} className="flex items-start gap-3">
                                                                    <span className={`w-7 h-7 rounded-lg border text-xs font-bold flex items-center justify-center shrink-0 ${boxCls}`}>
                                                                        {letters[oIdx] || (oIdx + 1)}
                                                                    </span>
                                                                    <span className="text-xs sm:text-sm text-slate-700 pt-1 leading-relaxed">{opt}</span>
                                                                </div>
                                                            );
                                                        })}
                                                    </div>
                                                )}
                                            </div>
                                        ))}
                                    </main>
                                </div>
                            </div>
                        );
                    })()
                    ) : currentScreen === 'task_instructions' ? (
                        (() => {
                            const tabs = [
                                { id: 'pengantar', label: 'Pengantar' },
                                { id: 'ketentuan', label: 'Ketentuan Tugas' },
                                { id: 'kriteria', label: 'Kriteria' },
                                { id: 'tips', label: 'Tips & Trik' },
                                { id: 'referensi', label: 'Referensi' },
                                { id: 'penilaian', label: 'Ketentuan Penilaian' },
                                { id: 'lainnya', label: 'Lainnya' }
                            ];

                            return (
                                <div className="min-h-screen bg-white text-slate-800 flex flex-col">
                                    <header className="h-14 border-b border-slate-200 px-5 sm:px-8 flex items-center justify-between bg-white sticky top-0 z-30">
                                        <span className="text-sm font-extrabold text-slate-900">Instruksi Tugas</span>
                                        <button
                                            type="button"
                                            onClick={() => {
                                                setCurrentScreen('study');
                                                window.scrollTo({ top: 0, behavior: 'smooth' });
                                            }}
                                            className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-700 cursor-pointer"
                                        >
                                            <Icons.ArrowLeft className="w-3.5 h-3.5" />
                                            <span>Kembali</span>
                                        </button>
                                    </header>

                                    <main className="flex-1 max-w-4xl w-full mx-auto px-4 sm:px-8 py-8 space-y-6">
                                        <div>
                                            <span className="text-xs font-medium text-slate-500 block mb-1">Tugas</span>
                                            <h1 className="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                                                Tugas: {selectedLesson?.title || 'Tugas Kelas'}
                                            </h1>
                                        </div>

                                        {/* 7 Tabs */}
                                        <div className="flex items-center gap-2 flex-wrap">
                                            {tabs.map((t) => {
                                                const active = instructionTab === t.id;
                                                return (
                                                    <button
                                                        key={t.id}
                                                        type="button"
                                                        onClick={() => setInstructionTab(t.id)}
                                                        className={`px-3.5 py-2 rounded-lg border text-xs font-bold transition cursor-pointer ${
                                                            active
                                                                ? 'bg-blue-50 border-blue-500 text-blue-700'
                                                                : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50'
                                                        }`}
                                                    >
                                                        {t.label}
                                                    </button>
                                                );
                                            })}
                                        </div>

                                        {/* Tab Content */}
                                        <div className="bg-white rounded-xl border border-slate-200 p-6 sm:p-8 text-xs sm:text-sm text-slate-700 leading-relaxed space-y-5">
                                            {instructionTab === 'pengantar' && (
                                                <div className="space-y-4">
                                                    <h2 className="text-lg font-extrabold text-slate-900">Tujuan Tugas</h2>
                                                    <p>Tugas (Proyek Akhir) ini bertujuan untuk:</p>
                                                    <ol className="list-decimal pl-6 space-y-2">
                                                        <li>Menguji pemahaman Anda dalam menerapkan konsep dan materi dari kelas <strong>{courseData?.title || 'Pembelajaran'}</strong> secara nyata.</li>
                                                        <li>Melatih ketelitian, struktur pengerjaan, serta kemampuan menyusun hasil karya yang siap dinilai oleh guru pengampu.</li>
                                                    </ol>

                                                    <h2 className="text-lg font-extrabold text-slate-900 pt-2">Topik Tugas</h2>
                                                    <p>
                                                        {selectedLesson?.description || 'Kerjakan proyek tugas sesuai panduan yang telah disediakan pada modul ini. Pastikan seluruh fitur dan hasil perhitungan/pengerjaan berjalan dengan benar.'}
                                                    </p>
                                                </div>
                                            )}

                                            {instructionTab === 'ketentuan' && (
                                                <div className="space-y-4">
                                                    <p>
                                                        Selamat! Anda telah mencapai tahap tugas akhir dari kelas <strong>{courseData?.title || 'Pembelajaran'}</strong>. Sebagai ujian praktik, terapkan seluruh pemahaman Anda untuk menyelesaikan tugas berikut.
                                                    </p>
                                                    <p>Perhatikan beberapa panduan berikut agar tugas Anda dapat berjalan dan dinilai dengan baik:</p>
                                                    <ol className="list-decimal pl-6 space-y-2">
                                                        <li><strong>Kerjakan secara mandiri dan terstruktur.</strong> Pastikan seluruh bagian tugas lengkap sesuai topik yang diminta.</li>
                                                        <li><strong>Gunakan format berkas yang rapi.</strong> Sertakan identitas nama dan kelas di dalam dokumen atau kode proyek Anda.</li>
                                                        <li><strong>Pastikan tidak ada error saat dijalankan.</strong> Uji kembali seluruh bagian pekerjaan Anda sebelum mengunggah berkas.</li>
                                                    </ol>
                                                </div>
                                            )}

                                            {instructionTab === 'kriteria' && (
                                                <div className="space-y-4">
                                                    <p>Setiap kriteria dinilai dari 0 hingga 4 poin. Agar dinyatakan Lulus, setiap kriteria harus mencapai minimal 2 poin (level Basic).</p>
                                                    <h2 className="text-lg font-extrabold text-slate-900">Kriteria 1: Kelengkapan &amp; Ketepatan Implementasi</h2>
                                                    <p>Kriteria ini menilai kemampuan Anda menyelesaikan seluruh instruksi tugas dengan hasil yang valid dan sesuai.</p>
                                                    <ul className="list-disc pl-6 space-y-1.5">
                                                        <li><strong>Reject (0 pts):</strong> Berkas tidak dapat dibuka, kosong, atau tidak sesuai topik tugas.</li>
                                                        <li><strong>Basic (2 pts):</strong> Seluruh bagian utama tugas berfungsi dan sesuai instruksi dasar.</li>
                                                        <li><strong>Proficient / Good (3–4 pts):</strong> Implementasi rapi, lengkap, terdokumentasi dengan baik, serta memiliki nilai tambah.</li>
                                                    </ul>
                                                </div>
                                            )}

                                            {instructionTab === 'tips' && (
                                                <div className="space-y-4">
                                                    <p>Tugas ini juga menjadi bagian dari portofolio belajar Anda. Anda didorong untuk merapikan tampilan dan struktur pengerjaan sebaik mungkin.</p>
                                                    <h3 className="text-base font-extrabold text-slate-900">Yang Bebas Anda Ubah</h3>
                                                    <ul className="list-disc pl-6 space-y-1.5">
                                                        <li>Warna, tipografi, ukuran teks, dan tata letak agar mudah dibaca</li>
                                                        <li>Penambahan penjelasan, komentar, atau dokumentasi pendukung</li>
                                                        <li>Kreativitas penyajian hasil agar berbeda dan lebih menarik</li>
                                                    </ul>
                                                    <h3 className="text-base font-extrabold text-slate-900 pt-2">Yang Tidak Boleh Diubah</h3>
                                                    <ul className="list-disc pl-6 space-y-1.5">
                                                        <li>Menghapus elemen wajib yang diminta pada ketentuan tugas</li>
                                                        <li>Mengumpulkan hasil jiplakan tanpa memahami cara kerjanya</li>
                                                    </ul>
                                                </div>
                                            )}

                                            {instructionTab === 'referensi' && (
                                                <div className="space-y-4">
                                                    <p>Berikut beberapa sumber terpercaya untuk membantu pengerjaan dan mencari inspirasi tampilan yang rapi:</p>
                                                    <div className="overflow-x-auto border border-slate-200 rounded-xl">
                                                        <table className="w-full text-left text-xs">
                                                            <thead className="bg-slate-50 border-b border-slate-200 text-slate-700">
                                                                <tr>
                                                                    <th className="p-3 font-bold">Sumber</th>
                                                                    <th className="p-3 font-bold">Fokus</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody className="divide-y divide-slate-100">
                                                                <tr><td className="p-3 font-semibold">Modul Materi Kelas</td><td className="p-3">Panduan konsep dasar dan contoh latihan dari guru pengampu.</td></tr>
                                                                <tr><td className="p-3 font-semibold">MDN Web Docs</td><td className="p-3">Referensi resmi HTML, CSS, dan JavaScript untuk proyek web.</td></tr>
                                                                <tr><td className="p-3 font-semibold">Material Design 3</td><td className="p-3">Panduan standar antarmuka dan palet warna modern.</td></tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            )}

                                            {instructionTab === 'penilaian' && (
                                                <div className="space-y-4">
                                                    <p>Nilai akhir dihitung dari rata-rata poin semua kriteria:</p>
                                                    <div className="p-4 rounded-xl border border-slate-200 bg-slate-50 font-bold text-slate-900">
                                                        Nilai Akhir = Total Poin / Jumlah Kriteria
                                                    </div>
                                                    <div className="overflow-x-auto border border-slate-200 rounded-xl">
                                                        <table className="w-full text-left text-xs">
                                                            <thead className="bg-slate-50 border-b border-slate-200 text-slate-700">
                                                                <tr>
                                                                    <th className="p-3 font-bold">Nilai Akhir</th>
                                                                    <th className="p-3 font-bold">Bintang</th>
                                                                    <th className="p-3 font-bold">Keterangan</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody className="divide-y divide-slate-100">
                                                                <tr><td className="p-3">&lt; 1</td><td className="p-3">Ditolak</td><td className="p-3">Belum memenuhi standar minimum, perlu diperbaiki.</td></tr>
                                                                <tr><td className="p-3">1 – &lt; 2</td><td className="p-3">Bintang 2</td><td className="p-3">Ada usaha, namun beberapa fungsi dasar belum berjalan.</td></tr>
                                                                <tr><td className="p-3">2 – &lt; 3</td><td className="p-3">Bintang 3</td><td className="p-3">Memenuhi seluruh kriteria wajib (Lulus).</td></tr>
                                                                <tr><td className="p-3">3 – 4</td><td className="p-3">Bintang 4–5</td><td className="p-3">Sangat baik, rapi, dan melebihi ekspektasi dasar.</td></tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            )}

                                            {instructionTab === 'lainnya' && (
                                                <div className="space-y-4">
                                                    <h2 className="text-lg font-extrabold text-slate-900">Ketentuan Tugas yang Akan Ditolak</h2>
                                                    <ul className="list-disc pl-6 space-y-1.5">
                                                        <li>Ada kriteria wajib yang tidak terpenuhi.</li>
                                                        <li>Ketentuan berkas tugas tidak terpenuhi atau file rusak.</li>
                                                        <li>Mengirimkan berkas kosong atau tidak relevan dengan tugas.</li>
                                                    </ul>
                                                    <h2 className="text-lg font-extrabold text-slate-900 pt-2">Ketentuan Berkas Tugas</h2>
                                                    <ul className="list-disc pl-6 space-y-1.5">
                                                        <li>Format file yang diizinkan: <strong>PDF, DOCX, PPTX, XLSX, JPG, PNG, ZIP</strong>.</li>
                                                        <li>Ukuran maksimal file adalah <strong>5 MB</strong>.</li>
                                                    </ul>
                                                </div>
                                            )}
                                        </div>
                                    </main>
                                </div>
                            );
                        })()
                    ) : (() => {
                        const student = window.__AUTH_STUDENT__ || { name: 'Siswa', username: 'siswa', className: null };
                        const activeSub = (selectedLesson && (localSubmissions[selectedLesson.id] || selectedLesson.submission)) || null;
                        const subId = activeSub?.id || '-';
                        const sentAt = activeSub?.submitted_at || 'Belum dikirim';
                        const scoreNum = activeSub?.score !== null && activeSub?.score !== undefined ? Number(activeSub.score) : 100;
                        const starsCount = scoreNum >= 90 ? 5 : scoreNum >= 80 ? 4 : scoreNum >= 70 ? 3 : scoreNum >= 60 ? 2 : 1;
                        const hasReviewed = Boolean(activeSub && (activeSub.graded_at || (activeSub.score !== null && activeSub.score !== undefined)));
                        const checklistItems = Array.isArray(selectedLesson?.checklist) && selectedLesson.checklist.length > 0
                            ? selectedLesson.checklist
                            : [
                                'Mengerjakan tugas sesuai instruksi yang diberikan guru',
                                'Struktur proyek atau dokumen tersusun rapi dan lengkap',
                                'Mengumpulkan hasil pekerjaan tepat waktu'
                            ];

                        return (
                            <div className="min-h-screen bg-white text-slate-800 flex flex-col">
                                {/* Top Bar: <- Koridor */}
                                <header className="h-14 border-b border-slate-200 px-5 sm:px-8 flex items-center bg-white sticky top-0 z-30">
                                    <button
                                        type="button"
                                        onClick={() => {
                                            setCurrentScreen('study');
                                            window.scrollTo({ top: 0, behavior: 'smooth' });
                                        }}
                                        className="inline-flex items-center gap-2 text-xs font-bold text-slate-700 hover:text-slate-900 cursor-pointer"
                                    >
                                        <Icons.ArrowLeft className="w-4 h-4" />
                                        <span>Koridor</span>
                                    </button>
                                </header>

                                <main className="flex-1 max-w-4xl w-full mx-auto px-4 sm:px-8 py-8 space-y-6">
                                    {/* Title */}
                                    <div className="flex items-center justify-between gap-4 flex-wrap">
                                        <h1 className="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                                            Tugas: {selectedLesson?.title || 'Tugas Kelas'}
                                        </h1>
                                    </div>

                                    {/* Aktivitas Terbaru Progress */}
                                    <div className="bg-white rounded-xl border border-slate-200 p-6">
                                        <h2 className="text-xs font-bold text-slate-700 text-center mb-5">Aktivitas Terbaru</h2>
                                        <div className="flex items-center justify-between max-w-2xl mx-auto">
                                            <div className="flex flex-col items-center gap-2 shrink-0">
                                                <span className="w-6 h-6 rounded-full bg-emerald-500 text-white flex items-center justify-center">
                                                    <Icons.Check className="w-3.5 h-3.5 text-white" />
                                                </span>
                                                <span className="text-xs font-semibold text-slate-700">Upload</span>
                                            </div>
                                            <div className={`flex-1 h-0.5 mx-3 mb-5 ${hasReviewed ? 'bg-emerald-500' : 'bg-slate-200'}`}></div>
                                            <div className="flex flex-col items-center gap-2 shrink-0">
                                                <span className={`w-6 h-6 rounded-full flex items-center justify-center ${
                                                    hasReviewed ? 'bg-emerald-500 text-white' : 'bg-slate-200 text-slate-400'
                                                }`}>
                                                    <Icons.Check className="w-3.5 h-3.5 text-white" />
                                                </span>
                                                <span className="text-xs font-semibold text-slate-700">Review selesai</span>
                                            </div>
                                            <div className={`flex-1 h-0.5 mx-3 mb-5 ${hasReviewed ? 'bg-emerald-500' : 'bg-slate-200'}`}></div>
                                            <div className="flex flex-col items-center gap-2 shrink-0">
                                                <span className={`w-6 h-6 rounded-full flex items-center justify-center ${
                                                    hasReviewed ? 'bg-emerald-500 text-white' : 'bg-slate-200 text-slate-400'
                                                }`}>
                                                    <Icons.Check className="w-3.5 h-3.5 text-white" />
                                                </span>
                                                <span className="text-xs font-semibold text-slate-700">Diterima</span>
                                            </div>
                                        </div>
                                    </div>

                                    {/* Informasi Tugas */}
                                    <div className="bg-white rounded-xl border border-slate-200 p-6">
                                        <h2 className="text-xs font-bold text-slate-700 mb-4">Informasi Tugas</h2>
                                        <div className="grid grid-cols-1 sm:grid-cols-3 gap-y-3 gap-x-4 text-xs">
                                            <div className="text-slate-400 font-medium">Student Name</div>
                                            <div className="sm:col-span-2 font-semibold text-blue-600">
                                                {student.name} ({student.username})
                                            </div>

                                            <div className="text-slate-400 font-medium">Course</div>
                                            <div className="sm:col-span-2 font-semibold text-blue-600">
                                                {courseData?.title || 'Pembelajaran SMK Mutuharjo'}
                                            </div>

                                            <div className="text-slate-400 font-medium">Tugas</div>
                                            <div className="sm:col-span-2 font-semibold text-blue-600">
                                                Tugas: {selectedLesson?.title || 'Tugas Kelas'}
                                            </div>

                                            <div className="text-slate-400 font-medium">ID Tugas</div>
                                            <div className="sm:col-span-2 font-medium text-slate-700 tabular-nums">{subId}</div>

                                            <div className="text-slate-400 font-medium">Dikirim pada</div>
                                            <div className="sm:col-span-2 font-medium text-slate-700">{sentAt}</div>

                                            <div className="text-slate-400 font-medium">Tipe Enrollment</div>
                                            <div className="sm:col-span-2 font-medium text-slate-700">
                                                {student.className ? `Kelas ${student.className}` : 'Reguler'}
                                            </div>
                                        </div>
                                    </div>

                                    {/* Student's Note */}
                                    <div className="bg-white rounded-xl border border-slate-200 p-6">
                                        <h2 className="text-xs font-bold text-slate-700 mb-2">Student&apos;s Note</h2>
                                        <p className="text-xs text-slate-600 leading-relaxed">
                                            {activeSub?.answer_text || '-'}
                                        </p>
                                    </div>

                                    {/* Hasil Review Accordion */}
                                    <div className="bg-white rounded-xl border border-slate-200 overflow-hidden">
                                        <button
                                            type="button"
                                            onClick={() => setReviewAccordionOpen((v) => !v)}
                                            className="w-full px-6 py-4 flex items-center justify-between text-xs font-bold text-slate-700 border-b border-slate-100 hover:bg-slate-50/70 cursor-pointer"
                                        >
                                            <span>Hasil Review</span>
                                            <svg
                                                className={`w-4 h-4 text-slate-400 transition-transform ${reviewAccordionOpen ? 'rotate-180' : ''}`}
                                                fill="none"
                                                stroke="currentColor"
                                                strokeWidth="2"
                                                viewBox="0 0 24 24"
                                            >
                                                <path strokeLinecap="round" strokeLinejoin="round" d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </button>

                                        {reviewAccordionOpen && (
                                            <div className="p-6 grid grid-cols-1 lg:grid-cols-12 gap-8">
                                                {/* Checklist */}
                                                <div className="lg:col-span-5 space-y-3">
                                                    <h3 className="text-xs font-bold text-slate-700">Checklist</h3>
                                                    <div>
                                                        <span className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-400 text-emerald-700 text-[11px] font-bold">
                                                            <Icons.Check className="w-3 h-3 text-emerald-600" />
                                                            <span>{hasReviewed ? 'Terpenuhi' : 'Menunggu Penilaian'}</span>
                                                        </span>
                                                    </div>
                                                    <div className="space-y-2.5">
                                                        {checklistItems.map((criterion, cIdx) => {
                                                            const savedList = Array.isArray(activeSub?.checklist) ? activeSub.checklist : null;
                                                            const isChecked = savedList ? Boolean(savedList[cIdx]) : hasReviewed;
                                                            return (
                                                                <div key={cIdx} className="p-3.5 rounded-lg border border-slate-200 bg-white flex items-start gap-2.5">
                                                                    <span className={`w-4 h-4 rounded-full flex items-center justify-center shrink-0 mt-0.5 ${
                                                                        isChecked ? 'bg-emerald-500 text-white' : 'bg-slate-200 text-slate-500'
                                                                    }`}>
                                                                        {isChecked
                                                                            ? <Icons.Check className="w-2.5 h-2.5 text-white" />
                                                                            : <span className="text-[10px] font-bold leading-none">-</span>}
                                                                    </span>
                                                                    <span className="text-xs text-slate-700 leading-relaxed">{criterion}</span>
                                                                </div>
                                                            );
                                                        })}
                                                    </div>
                                                </div>

                                                {/* Catatan dari Reviewer */}
                                                <div className="lg:col-span-7 space-y-4 text-xs text-slate-600 leading-relaxed">
                                                    <h3 className="text-xs font-bold text-slate-700">Catatan dari Reviewer</h3>
                                                    <p>Hai <strong className="text-slate-900">{student.name}</strong>,</p>
                                                    {activeSub?.teacher_feedback ? (
                                                        <p className="whitespace-pre-line">{activeSub.teacher_feedback}</p>
                                                    ) : (
                                                        <>
                                                            <p>
                                                                Terima kasih telah mengumpulkan submission Anda. Berikut adalah rangkuman hasil tinjauan terhadap tugas yang telah Anda kirimkan:
                                                            </p>
                                                            <p>
                                                                <strong className="text-slate-800">Pertama:</strong> Selamat karena telah menyelesaikan tugas proyek pada modul ini dengan baik dan mengikuti instruksi yang diberikan.
                                                            </p>
                                                            <p>
                                                                <strong className="text-slate-800">Kedua:</strong> Pastikan Anda terus mengasah pemahaman materi dengan berdiskusi bersama guru maupun teman sekelas di forum diskusi jika ada kendala pada tahap berikutnya.
                                                            </p>
                                                        </>
                                                    )}
                                                </div>
                                            </div>
                                        )}
                                    </div>
                                </main>
                            </div>
                        );
                    })()
                    }

                    {/* START QUIZ CONFIRMATION MODAL */}
                    {confirmStartOpen && (
                        <div onClick={(e) => { if (e.target === e.currentTarget) setConfirmStartOpen(false); }} className="fixed inset-0 z-50 bg-slate-900/55 flex items-center justify-center px-4">
                            <div className="w-full max-w-md bg-white rounded-xl shadow-2xl border border-slate-200 p-6 text-slate-800 space-y-4 relative">
                                <button
                                    type="button"
                                    onClick={() => setConfirmStartOpen(false)}
                                    className="absolute top-3.5 right-3.5 text-slate-400 hover:text-slate-700 p-1 rounded-lg cursor-pointer"
                                    title="Tutup"
                                >
                                    <svg className="w-4 h-4" fill="none" stroke="currentColor" strokeWidth="2.2" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                                <div className="pt-2 text-center space-y-2.5">
                                    <p className="text-sm font-semibold text-slate-800">
                                        Apakah Anda yakin ingin mengambil ujian ini?
                                    </p>
                                    <p className="text-xs text-slate-600 leading-relaxed">
                                        Jika Anda mengambil ujian ini, maka Anda baru dapat mengambilnya lagi <strong>1 menit</strong> setelah ujian berakhir.
                                    </p>
                                </div>
                                <div className="pt-2 flex items-center justify-end gap-2.5">
                                    <button
                                        type="button"
                                        onClick={() => setConfirmStartOpen(false)}
                                        className="px-4 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 cursor-pointer"
                                    >
                                        Batal
                                    </button>
                                    <button
                                        type="button"
                                        onClick={startExamFlow}
                                        className="px-4 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold cursor-pointer"
                                    >
                                        Lanjut
                                    </button>
                                </div>
                            </div>
                        </div>
                    )}


                </div>
            );
        }

        const root = ReactDOM.createRoot(document.getElementById('root'));
        root.render(<StudentEvaluationPortal />);
    </script>
@endverbatim
</body>
</html>
