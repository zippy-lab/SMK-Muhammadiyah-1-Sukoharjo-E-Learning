<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ParentPortalController extends Controller
{
    /**
     * Resolve authenticated parent, linked students, active child, and homeroom teacher.
     */
    protected function resolveContext(Request $request): array
    {
        $user = Auth::user();
        $parentName = $user ? $user->name : 'Bambang Pratama';
        $initials = collect(explode(' ', trim($parentName)))
            ->filter()
            ->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))
            ->take(2)
            ->implode('') ?: 'WM';
        $todayDate = Carbon::today()->toDateString();

        $linkedStudents = collect();
        if ($user && Schema::hasTable('parent_student')) {
            $linkedStudents = DB::table('parent_student as ps')
                ->join('users as s', 's.id', '=', 'ps.student_id')
                ->leftJoin('student_profiles as sp', 'sp.user_id', '=', 's.id')
                ->leftJoin('student_enrollments as se', function ($j) {
                    $j->on('se.student_user_id', '=', 's.id')->where('se.status', '=', 'active');
                })
                ->leftJoin('class_groups as cg', 'cg.id', '=', 'se.class_group_id')
                ->where('ps.parent_id', $user->id)
                ->select(
                    's.id',
                    's.name',
                    'sp.national_student_number as nisn',
                    'sp.birth_date',
                    'sp.gender',
                    'cg.id as class_group_id',
                    'cg.name as class_name'
                )
                ->orderBy('s.name')
                ->get();
        }

        // Global Multi-Child Switcher via query param or session
        $requestedChildId = (int) $request->query('anak', 0);
        if ($requestedChildId > 0 && $linkedStudents->contains('id', $requestedChildId)) {
            session(['wali_active_student_id' => $requestedChildId]);
        }

        $sessionChildId = (int) session('wali_active_student_id', 0);
        $activeStudent = $linkedStudents->firstWhere('id', $requestedChildId)
            ?? $linkedStudents->firstWhere('id', $sessionChildId)
            ?? $linkedStudents->first();

        $hasLinkedStudent = $activeStudent !== null;
        $activeStudentId = $activeStudent->id ?? null;
        $studentName = $hasLinkedStudent ? ($activeStudent->name ?? '-') : 'Belum Ada Anak Tertaut';
        $studentClass = $hasLinkedStudent ? ($activeStudent->class_name ?? 'Belum ada kelas') : '-';
        $studentClassId = $activeStudent->class_group_id ?? null;
        $studentNisn = $hasLinkedStudent ? ($activeStudent->nisn ?? '-') : '-';
        $studentBirth = ($hasLinkedStudent && !empty($activeStudent->birth_date))
            ? Carbon::parse($activeStudent->birth_date)->translatedFormat('d F Y')
            : '-';
        $studentGenderRaw = strtoupper(trim((string) ($activeStudent->gender ?? '')));
        $studentGender = !$hasLinkedStudent
            ? '-'
            : (($studentGenderRaw === 'P' || str_contains(strtolower($studentGenderRaw), 'perempuan'))
                ? 'Perempuan'
                : 'Laki-laki');
        $studentInitials = $hasLinkedStudent
            ? (collect(explode(' ', trim($studentName)))->filter()->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->implode('') ?: 'SW')
            : '-';

        // Wali Kelas aktif
        $homeroomTeacherName = 'Belum Ditentukan';
        $homeroomTeacherEmail = null;
        if ($studentClassId && Schema::hasTable('class_group_homeroom_assignments')) {
            $homeroomRow = DB::table('class_group_homeroom_assignments as ha')
                ->join('users as t', 't.id', '=', 'ha.teacher_user_id')
                ->where('ha.class_group_id', $studentClassId)
                ->where(function ($q) use ($todayDate) {
                    $q->whereNull('ha.ends_on')->orWhere('ha.ends_on', '>=', $todayDate);
                })
                ->orderByDesc('ha.starts_on')
                ->select('t.name', 't.email')
                ->first();
            if ($homeroomRow && !empty($homeroomRow->name)) {
                $homeroomTeacherName = $homeroomRow->name;
                $homeroomTeacherEmail = $homeroomRow->email ?? null;
            }
        }

        return [
            'user' => $user,
            'hasLinkedStudent' => $hasLinkedStudent,
            'parentName' => $parentName,
            'initials' => $initials,
            'todayDate' => $todayDate,
            'linkedStudents' => $linkedStudents,
            'childCount' => $linkedStudents->count(),
            'activeStudentId' => $activeStudentId,
            'studentName' => $studentName,
            'studentClass' => $studentClass,
            'studentClassId' => $studentClassId,
            'studentNisn' => $studentNisn,
            'studentBirth' => $studentBirth,
            'studentGender' => $studentGender,
            'studentInitials' => $studentInitials,
            'homeroomTeacherName' => $homeroomTeacherName,
            'homeroomTeacherEmail' => $homeroomTeacherEmail,
        ];
    }

    /**
     * Fetch published announcements matching parent role and active student's class.
     */
    protected function fetchMatchingAnnouncements(?int $studentClassId): Collection
    {
        if (!Schema::hasTable('school_announcements')) {
            return collect();
        }

        $now = Carbon::now();
        $rows = DB::table('school_announcements')
            ->where('status', 'published')
            ->where(function ($q) use ($now) {
                $q->whereNull('published_at')->orWhere('published_at', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', $now);
            })
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->get();

        return $rows->filter(function ($ann) use ($studentClassId) {
            $roles = json_decode((string) $ann->target_roles, true);
            if (!is_array($roles)) {
                $roles = array_filter(array_map('trim', explode(',', (string) $ann->target_roles)));
            }
            $rolesLower = array_map(fn($r) => strtolower((string) $r), $roles);
            $roleMatch = empty($rolesLower) || count(array_intersect($rolesLower, ['semua', 'wali_murid', 'wali murid', 'wali'])) > 0;

            $classIds = json_decode((string) $ann->target_class_ids, true);
            $classMatch = !is_array($classIds) || empty($classIds)
                || ($studentClassId && in_array((int) $studentClassId, array_map('intval', $classIds), true));

            return $roleMatch && $classMatch;
        })->values();
    }

    public function dashboard(Request $request): View
    {
        $ctx = $this->resolveContext($request);
        $activeStudentId = $ctx['activeStudentId'];
        $studentClassId = $ctx['studentClassId'];
        $studentClass = $ctx['studentClass'];
        $todayDate = $ctx['todayDate'];

        // Attendance summary & today status
        $todayAttendanceStatus = 'Belum Presensi';
        $todayAttendanceBadgeClass = 'bg-slate-100 text-slate-600 border-slate-200';
        $todayAttendanceDotClass = 'bg-slate-400';
        $todaySubjectStatuses = [];
        $attendanceRateDisplay = '0%';

        if ($activeStudentId && Schema::hasTable('student_attendances')) {
            $allAttendances = DB::table('student_attendances')
                ->where('student_user_id', $activeStudentId)
                ->select('attendance_date', 'subject_id', 'status')
                ->get();

            if ($allAttendances->isNotEmpty()) {
                $presentCount = $allAttendances->filter(function ($a) {
                    $st = strtolower(trim((string) $a->status));
                    return in_array($st, ['hadir', 'present', 'h'], true);
                })->count();
                $attendanceRateDisplay = round(($presentCount / $allAttendances->count()) * 100) . '%';
            }

            $todayAttendances = $allAttendances->filter(fn($a) => (string) $a->attendance_date === $todayDate);
            foreach ($todayAttendances as $att) {
                if (!empty($att->subject_id)) {
                    $todaySubjectStatuses[(int) $att->subject_id] = strtolower(trim((string) $att->status));
                }
            }

            if ($todayAttendances->isNotEmpty()) {
                $statuses = $todayAttendances->map(fn($a) => strtolower(trim((string) $a->status)));
                if ($statuses->contains(fn($s) => in_array($s, ['hadir', 'present', 'h'], true))) {
                    $todayAttendanceStatus = 'Hadir Hari Ini';
                    $todayAttendanceBadgeClass = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                    $todayAttendanceDotClass = 'bg-emerald-500';
                } elseif ($statuses->contains(fn($s) => in_array($s, ['izin', 'sakit', 'excused', 'i', 's'], true))) {
                    $todayAttendanceStatus = 'Izin';
                    $todayAttendanceBadgeClass = 'bg-amber-50 text-amber-700 border-amber-200';
                    $todayAttendanceDotClass = 'bg-amber-500';
                }
            }
        }

        // Today's Schedule
        $dayMap = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];
        $todayDayName = $dayMap[Carbon::now()->dayOfWeekIso] ?? 'Senin';
        $todayDateFormatted = Carbon::now()->locale('id')->translatedFormat('l, d M Y');
        $todaySchedules = collect();

        if ($studentClassId && Schema::hasTable('class_schedules')) {
            $todaySchedules = DB::table('class_schedules as cs')
                ->leftJoin('subjects as sub', 'sub.id', '=', 'cs.subject_id')
                ->leftJoin('users as guru', 'guru.id', '=', 'cs.teacher_id')
                ->where('cs.class_id', $studentClassId)
                ->where('cs.day_of_week', $todayDayName)
                ->select('cs.id', 'cs.subject_id', 'cs.start_time', 'cs.end_time', 'sub.name as subject_name', 'guru.name as teacher_name')
                ->orderBy('cs.start_time')
                ->get();
        }

        // Recent grades & assignments
        $scoreValues = collect();
        $recentActivities = collect();

        if ($activeStudentId && Schema::hasTable('quiz_attempts')) {
            $quizRows = DB::table('quiz_attempts')
                ->where('student_user_id', $activeStudentId)
                ->orderByDesc('created_at')
                ->limit(6)
                ->get();

            foreach ($quizRows as $q) {
                $val = $q->teacher_score ?? $q->score;
                if ($val !== null) {
                    $scoreValues->push((float) $val);
                }
                $recentActivities->push((object) [
                    'type' => 'Kuis',
                    'title' => $q->quiz_title ?: 'Kuis Pembelajaran',
                    'subtitle' => $q->course_title ?: 'Evaluasi Kuis',
                    'score' => $val !== null ? number_format((float) $val, 0) : null,
                    'status_label' => $val !== null ? (($q->passed ?? true) ? 'Tuntas' : 'Perlu Perbaikan') : 'Menunggu Nilai',
                    'status_class' => $val !== null ? (($q->passed ?? true) ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700') : 'bg-slate-100 text-slate-600',
                    'date' => $q->created_at,
                ]);
            }
        }

        if ($activeStudentId && Schema::hasTable('assignment_submissions')) {
            $subRows = DB::table('assignment_submissions as sub')
                ->join('assignments as a', 'a.id', '=', 'sub.assignment_id')
                ->where('sub.student_user_id', $activeStudentId)
                ->orderByDesc('sub.updated_at')
                ->limit(6)
                ->select('a.title', 'a.due_date', 'sub.score', 'sub.status', 'sub.submitted_at', 'sub.updated_at')
                ->get();

            foreach ($subRows as $sRow) {
                if ($sRow->score !== null) {
                    $scoreValues->push((float) $sRow->score);
                }
                $recentActivities->push((object) [
                    'type' => 'Tugas',
                    'title' => $sRow->title ?: 'Tugas Siswa',
                    'subtitle' => !empty($sRow->due_date) ? 'Tenggat ' . Carbon::parse($sRow->due_date)->translatedFormat('d M Y') : 'Tugas Kelas',
                    'score' => $sRow->score !== null ? number_format((float) $sRow->score, 0) : null,
                    'status_label' => $sRow->score !== null ? 'Dinilai' : 'Dikumpulkan',
                    'status_class' => $sRow->score !== null ? 'bg-blue-50 text-blue-700' : 'bg-indigo-50 text-indigo-700',
                    'date' => $sRow->submitted_at ?? $sRow->updated_at,
                ]);
            }
        }

        if (Schema::hasTable('assignments') && $studentClass) {
            $submittedIds = $activeStudentId && Schema::hasTable('assignment_submissions')
                ? DB::table('assignment_submissions')->where('student_user_id', $activeStudentId)->pluck('assignment_id')->all()
                : [];

            $upcomingAssignments = DB::table('assignments')
                ->where('status', 'published')
                ->whereNotIn('id', $submittedIds)
                ->orderBy('due_date')
                ->limit(8)
                ->get()
                ->filter(function ($a) use ($studentClass) {
                    $classes = array_map('trim', explode(',', (string) $a->class_names));
                    return empty($a->class_names) || in_array($studentClass, $classes, true);
                });

            foreach ($upcomingAssignments->take(3) as $ua) {
                $recentActivities->push((object) [
                    'type' => 'Tenggat',
                    'title' => $ua->title,
                    'subtitle' => !empty($ua->due_date) ? 'Batas: ' . Carbon::parse($ua->due_date)->translatedFormat('d M Y') : 'Tugas Aktif',
                    'score' => null,
                    'status_label' => 'Belum Dikumpulkan',
                    'status_class' => 'bg-amber-50 text-amber-700',
                    'date' => $ua->due_date ?? $ua->created_at,
                ]);
            }
        }

        $recentActivities = $recentActivities->sortByDesc('date')->take(4)->values();
        $averageScoreDisplay = $scoreValues->isNotEmpty() ? number_format($scoreValues->avg(), 1, ',', '.') : '-';

        $allMatchingAnnouncements = $this->fetchMatchingAnnouncements($studentClassId);
        $latestAnnouncements = $allMatchingAnnouncements->take(3);

        return view('pages.parent.home-dashboard', array_merge($ctx, [
            'todayAttendanceStatus' => $todayAttendanceStatus,
            'todayAttendanceBadgeClass' => $todayAttendanceBadgeClass,
            'todayAttendanceDotClass' => $todayAttendanceDotClass,
            'todaySubjectStatuses' => $todaySubjectStatuses,
            'attendanceRateDisplay' => $attendanceRateDisplay,
            'todayDayName' => $todayDayName,
            'todayDateFormatted' => $todayDateFormatted,
            'todaySchedules' => $todaySchedules,
            'recentActivities' => $recentActivities,
            'averageScoreDisplay' => $averageScoreDisplay,
            'latestAnnouncements' => $latestAnnouncements,
            'allMatchingAnnouncements' => $allMatchingAnnouncements,
        ]));
    }

    public function grades(Request $request): View
    {
        $ctx = $this->resolveContext($request);
        $activeStudentId = $ctx['activeStudentId'];

        $quizAttempts = collect();
        if ($activeStudentId && Schema::hasTable('quiz_attempts')) {
            $quizAttempts = DB::table('quiz_attempts')
                ->where('student_user_id', $activeStudentId)
                ->orderByDesc('created_at')
                ->get();
        }

        $assignmentSubmissions = collect();
        if ($activeStudentId && Schema::hasTable('assignment_submissions')) {
            $assignmentSubmissions = DB::table('assignment_submissions as sub')
                ->join('assignments as a', 'a.id', '=', 'sub.assignment_id')
                ->where('sub.student_user_id', $activeStudentId)
                ->orderByDesc('sub.updated_at')
                ->select(
                    'sub.id',
                    'a.title',
                    'a.course_slug',
                    'a.due_date',
                    'sub.score',
                    'sub.status',
                    'sub.teacher_feedback',
                    'sub.submitted_at',
                    'sub.updated_at'
                )
                ->get();
        }

        $learningProgress = collect();
        if ($activeStudentId && Schema::hasTable('student_learning_progress')) {
            $learningProgress = DB::table('student_learning_progress')
                ->where('student_user_id', $activeStudentId)
                ->orderByDesc('updated_at')
                ->get();
        }

        // Peta slug -> nama mapel agar konsisten di seluruh tab
        $slugToTitle = [];
        foreach ($learningProgress as $lp) {
            if (!empty($lp->course_slug) && !empty($lp->course_title)) {
                $slugToTitle[$lp->course_slug] = $lp->course_title;
            }
        }
        foreach ($quizAttempts as $qa) {
            if (!empty($qa->course_slug) && !empty($qa->course_title)) {
                $slugToTitle[$qa->course_slug] = $qa->course_title;
            }
        }

        $resolveSubject = function (?string $slug, ?string $title = null) use ($slugToTitle): string {
            if (!empty($title)) {
                return trim($title);
            }
            if (!empty($slug) && isset($slugToTitle[$slug])) {
                return trim($slugToTitle[$slug]);
            }
            if (!empty($slug)) {
                return Str::of($slug)->replace(['-', '_'], ' ')->title()->toString();
            }
            return 'Mata Pelajaran';
        };

        // 1. Kelompokkan Riwayat Kuis per kuis (1 baris per kuis, nilai terbaik + jumlah percobaan)
        $groupedQuizzes = $quizAttempts->groupBy(function ($q) use ($resolveSubject) {
            $subj = $resolveSubject($q->course_slug ?? null, $q->course_title ?? null);
            $quizKey = !empty($q->quiz_lesson_id) ? ('id:' . $q->quiz_lesson_id) : ('title:' . Str::lower(trim((string) ($q->quiz_title ?? 'kuis'))));
            return $subj . '|' . $quizKey;
        })->map(function ($group) use ($resolveSubject) {
            $latest = $group->first();
            $subj = $resolveSubject($latest->course_slug ?? null, $latest->course_title ?? null);
            $kkm = (float) ($latest->passing_score ?? 75);

            $scored = $group->filter(fn($item) => ($item->teacher_score ?? $item->score) !== null);
            $bestItem = $scored->sortByDesc(fn($item) => (float) ($item->teacher_score ?? $item->score))->first() ?? $latest;
            $bestScore = $bestItem->teacher_score ?? $bestItem->score;
            $bestScoreNum = $bestScore !== null ? round((float) $bestScore, 1) : null;

            $isPassed = $bestScoreNum !== null ? ($bestScoreNum >= $kkm) : null;

            return [
                'subject' => $subj,
                'title' => $latest->quiz_title ?: 'Kuis Pembelajaran',
                'attempts_count' => $group->count(),
                'score' => $bestScoreNum,
                'kkm' => (int) $kkm,
                'status' => $isPassed === true ? 'Tuntas' : ($isPassed === false ? 'Remedial' : 'Menunggu Nilai'),
                'date_label' => !empty($latest->created_at) ? Carbon::parse($latest->created_at)->translatedFormat('d M Y') : '-',
            ];
        })->values();

        // 2. Map Riwayat Tugas dengan teks ramah bahasa Indonesia (Mapel • Status)
        $taskItems = $assignmentSubmissions->map(function ($sub) use ($resolveSubject) {
            $subj = $resolveSubject($sub->course_slug ?? null);
            $rawStatus = strtolower(trim((string) ($sub->status ?? '')));
            $hasScore = $sub->score !== null;

            if ($hasScore) {
                $friendlyStatus = 'Dinilai';
                $badgeTone = 'graded';
            } elseif (in_array($rawStatus, ['submitted', 'pending', 'menunggu', ''], true)) {
                $friendlyStatus = 'Menunggu Penilaian';
                $badgeTone = 'pending';
            } elseif ($rawStatus === 'late') {
                $friendlyStatus = 'Terlambat • Menunggu Penilaian';
                $badgeTone = 'late';
            } else {
                $friendlyStatus = Str::title($rawStatus);
                $badgeTone = 'pending';
            }

            return [
                'subject' => $subj,
                'title' => $sub->title ?: 'Tugas Siswa',
                'subtitle' => $subj . ' • ' . $friendlyStatus,
                'friendly_status' => $friendlyStatus,
                'badge_tone' => $badgeTone,
                'score' => $hasScore ? round((float) $sub->score, 1) : null,
                'feedback' => $sub->teacher_feedback ?: null,
                'date_label' => !empty($sub->submitted_at ?? $sub->updated_at)
                    ? Carbon::parse($sub->submitted_at ?? $sub->updated_at)->translatedFormat('d M Y')
                    : '-',
            ];
        })->values();

        // 3. Ringkasan 1 baris per Mata Pelajaran
        $subjectMap = [];
        $ensureSubject = function (string $name) use (&$subjectMap) {
            if (!isset($subjectMap[$name])) {
                $subjectMap[$name] = [
                    'subject' => $name,
                    'progress_pct' => null,
                    'quiz_scores' => [],
                    'task_scores' => [],
                    'kkm' => 75.0,
                ];
            }
        };

        foreach ($learningProgress as $lp) {
            $subj = $resolveSubject($lp->course_slug ?? null, $lp->course_title ?? null);
            $ensureSubject($subj);
            $pct = max(0, min(100, (int) ($lp->progress_pct ?? 0)));
            $subjectMap[$subj]['progress_pct'] = max($subjectMap[$subj]['progress_pct'] ?? 0, $pct);
        }

        foreach ($groupedQuizzes as $gq) {
            $ensureSubject($gq['subject']);
            $subjectMap[$gq['subject']]['kkm'] = (float) $gq['kkm'];
            if ($gq['score'] !== null) {
                $subjectMap[$gq['subject']]['quiz_scores'][] = (float) $gq['score'];
            }
        }

        foreach ($taskItems as $ti) {
            $ensureSubject($ti['subject']);
            if ($ti['score'] !== null) {
                $subjectMap[$ti['subject']]['task_scores'][] = (float) $ti['score'];
            }
        }

        $subjectSummaries = collect($subjectMap)->map(function ($item) {
            $quizAvg = count($item['quiz_scores']) > 0 ? round(array_sum($item['quiz_scores']) / count($item['quiz_scores']), 1) : null;
            $taskAvg = count($item['task_scores']) > 0 ? round(array_sum($item['task_scores']) / count($item['task_scores']), 1) : null;
            $allScores = array_merge($item['quiz_scores'], $item['task_scores']);
            $overallAvg = count($allScores) > 0 ? round(array_sum($allScores) / count($allScores), 1) : null;

            $status = 'Belum Dinilai';
            if ($overallAvg !== null) {
                $status = $overallAvg >= $item['kkm'] ? 'Tuntas' : 'Remedial';
            }

            return [
                'subject' => $item['subject'],
                'progress_pct' => $item['progress_pct'],
                'quiz_avg' => $quizAvg,
                'task_avg' => $taskAvg,
                'kkm' => (int) $item['kkm'],
                'status' => $status,
            ];
        })->sortBy('subject')->values();

        $subjectOptions = $subjectSummaries->pluck('subject')->unique()->values();

        return view('pages.parent.grades', array_merge($ctx, [
            'subjectSummaries' => $subjectSummaries,
            'groupedQuizzes' => $groupedQuizzes,
            'taskItems' => $taskItems,
            'subjectOptions' => $subjectOptions,
        ]));
    }

    public function attendanceSchedule(Request $request): View
    {
        $ctx = $this->resolveContext($request);
        $activeStudentId = $ctx['activeStudentId'];
        $studentClassId = $ctx['studentClassId'];

        $selectedMonth = (string) $request->query('bulan', Carbon::now()->format('Y-m'));
        if (!preg_match('/^\d{4}-\d{2}$/', $selectedMonth)) {
            $selectedMonth = Carbon::now()->format('Y-m');
        }

        // Jadwal Mingguan
        $daysOrder = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $weeklySchedules = collect();
        $approvedReschedules = collect();

        if ($studentClassId && Schema::hasTable('class_schedules')) {
            $weeklySchedules = DB::table('class_schedules as cs')
                ->leftJoin('subjects as sub', 'sub.id', '=', 'cs.subject_id')
                ->leftJoin('users as guru', 'guru.id', '=', 'cs.teacher_id')
                ->where('cs.class_id', $studentClassId)
                ->select('cs.*', 'sub.name as subject_name', 'guru.name as teacher_name')
                ->orderBy('cs.start_time')
                ->get()
                ->groupBy('day_of_week');

            if (Schema::hasTable('schedule_reschedule_requests')) {
                $approvedReschedules = DB::table('schedule_reschedule_requests as sr')
                    ->leftJoin('subjects as sub', 'sub.id', '=', 'sr.subject_id')
                    ->leftJoin('users as guru', 'guru.id', '=', 'sr.teacher_id')
                    ->where('sr.class_id', $studentClassId)
                    ->where('sr.status', 'approved')
                    ->where('sr.replacement_date', '>=', Carbon::today()->toDateString())
                    ->orderBy('sr.replacement_date')
                    ->select('sr.*', 'sub.name as subject_name', 'guru.name as teacher_name')
                    ->get()
                    ->keyBy('class_schedule_id');
            }
        }

        // Rekap Presensi (Harian & Per Mapel)
        $attendanceItems = collect();
        if ($activeStudentId && Schema::hasTable('student_attendances')) {
            $rawAttendances = DB::table('student_attendances as sa')
                ->leftJoin('subjects as sub', 'sub.id', '=', 'sa.subject_id')
                ->leftJoin('users as rec_guru', 'rec_guru.id', '=', 'sa.recorded_by')
                ->where('sa.student_user_id', $activeStudentId)
                ->orderByDesc('sa.attendance_date')
                ->orderByDesc('sa.id')
                ->select('sa.*', 'sub.name as subject_name', 'rec_guru.name as teacher_name')
                ->get();

            $attendanceItems = $rawAttendances->map(function ($rec) {
                $st = strtolower(trim((string) $rec->status));
                if (in_array($st, ['hadir', 'present', 'h'], true)) {
                    $statusKey = 'hadir';
                    $statusLabel = 'Hadir';
                } elseif (in_array($st, ['izin', 'excused', 'i'], true)) {
                    $statusKey = 'izin';
                    $statusLabel = 'Izin';
                } elseif (in_array($st, ['sakit', 'sick', 's'], true)) {
                    $statusKey = 'sakit';
                    $statusLabel = 'Sakit';
                } elseif (in_array($st, ['bolos', 'b'], true)) {
                    $statusKey = 'bolos';
                    $statusLabel = 'Bolos';
                } else {
                    $statusKey = 'alpha';
                    $statusLabel = 'Alpha';
                }

                $cDate = Carbon::parse($rec->attendance_date)->locale('id');
                return [
                    'date' => $cDate->format('Y-m-d'),
                    'month' => $cDate->format('Y-m'),
                    'month_label' => $cDate->translatedFormat('F Y'),
                    'date_label' => $cDate->translatedFormat('l, d F Y'),
                    'subject' => $rec->subject_name ?: ($rec->session_label ?: 'Presensi Harian'),
                    'session_label' => $rec->session_label ?: 'Presensi Harian',
                    'teacher' => $rec->teacher_name ?: 'Guru / Wali Kelas',
                    'status' => $statusLabel,
                    'status_key' => $statusKey,
                    'note' => (string) ($rec->note ?? ''),
                ];
            })->values();
        }

        $attendanceMonths = $attendanceItems
            ->map(fn($item) => ['value' => $item['month'], 'label' => $item['month_label']])
            ->unique('value')
            ->values();

        $attendanceSubjects = $attendanceItems
            ->pluck('subject')
            ->unique()
            ->sort()
            ->values();

        return view('pages.parent.attendance-schedule', array_merge($ctx, [
            'daysOrder' => $daysOrder,
            'weeklySchedules' => $weeklySchedules,
            'approvedReschedules' => $approvedReschedules,
            'selectedMonth' => $request->query('bulan', ''),
            'attendanceItems' => $attendanceItems,
            'attendanceMonths' => $attendanceMonths,
            'attendanceSubjects' => $attendanceSubjects,
        ]));
    }

    public function announcements(Request $request): View
    {
        $ctx = $this->resolveContext($request);
        $selectedCategory = (string) $request->query('kategori', 'Semua');
        $allowedCategories = ['Semua', 'Akademik', 'Kegiatan Sekolah', 'Administrasi', 'Penting'];
        if (!in_array($selectedCategory, $allowedCategories, true)) {
            $selectedCategory = 'Semua';
        }

        $announcements = $this->fetchMatchingAnnouncements($ctx['studentClassId']);
        if ($selectedCategory !== 'Semua') {
            $announcements = $announcements->where('category', $selectedCategory)->values();
        }

        return view('pages.parent.announcements', array_merge($ctx, [
            'announcements' => $announcements,
            'selectedCategory' => $selectedCategory,
            'allowedCategories' => $allowedCategories,
        ]));
    }

    public function help(Request $request): View
    {
        $ctx = $this->resolveContext($request);
        $tickets = collect();

        if ($ctx['user'] && Schema::hasTable('support_tickets')) {
            $tickets = DB::table('support_tickets')
                ->where('user_id', $ctx['user']->id)
                ->orderByDesc('created_at')
                ->limit(10)
                ->get();
        }

        return view('pages.parent.help', array_merge($ctx, [
            'tickets' => $tickets,
        ]));
    }

    public function storeHelpTicket(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => 'required|string|max:100',
            'subject' => 'required|string|max:180',
            'message' => 'required|string|max:2000',
        ], [
            'category.required' => 'Pilih kategori bantuan.',
            'subject.required' => 'Judul pesan wajib diisi.',
            'message.required' => 'Isi pesan bantuan wajib diisi.',
        ]);

        $user = Auth::user();
        if ($user && Schema::hasTable('support_tickets')) {
            DB::table('support_tickets')->insert([
                'ticket_code' => 'WM-' . strtoupper(Str::random(6)),
                'user_id' => $user->id,
                'reporter_role' => 'wali_murid',
                'verified_via' => 'portal_wali',
                'category' => $validated['category'],
                'subject' => $validated['subject'],
                'message' => $validated['message'],
                'status' => 'open',
                'ip_address' => $request->ip(),
                'user_agent' => (string) $request->userAgent(),
                'is_spam' => false,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }

        return redirect()->route('wali.bantuan')->with('success', 'Pesan bantuan berhasil dikirim ke Admin Sekolah.');
    }
}
