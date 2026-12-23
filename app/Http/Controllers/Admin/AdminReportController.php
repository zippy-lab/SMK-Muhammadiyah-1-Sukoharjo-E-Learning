<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use ZipArchive;

class AdminReportController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $academicYear = $request->query('academic_year')
            ?: (DB::table('academic_years')->where('is_current', 1)->value('name') ?? '2026/2027');
        $semester = $request->query('semester', 'Gasal');
        $classId = $request->query('class_id') ? (int) $request->query('class_id') : null;
        $subjectId = $request->query('subject_id') ? (int) $request->query('subject_id') : null;
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        $classes = DB::table('class_groups')
            ->leftJoin('concentrations', 'concentrations.id', '=', 'class_groups.concentration_id')
            ->select('class_groups.id', 'class_groups.name', 'concentrations.code as concentration_code')
            ->orderBy('class_groups.name')
            ->get();

        $subjects = DB::table('subjects')->where('is_active', 1)->orderBy('name')->get(['id', 'code', 'name']);

        $selectedClass = $classId ? $classes->firstWhere('id', $classId) : $classes->first();
        $selectedSubject = $subjectId ? $subjects->firstWhere('id', $subjectId) : $subjects->first();

        $studentProfiles = Schema::hasTable('student_profiles')
            ? DB::table('student_profiles')->get()->keyBy('user_id')
            : collect();
        $teacherProfiles = Schema::hasTable('teacher_profiles')
            ? DB::table('teacher_profiles')->get()->keyBy('user_id')
            : collect();

        $enrollments = Schema::hasTable('student_enrollments')
            ? DB::table('student_enrollments')
                ->join('users', 'users.id', '=', 'student_enrollments.student_user_id')
                ->where('student_enrollments.status', 'active')
                ->select('student_enrollments.class_group_id', 'users.id', 'users.name', 'users.username')
                ->orderBy('users.name')
                ->get()
            : collect();
        $enrollByClass = $enrollments->groupBy('class_group_id');

        $homerooms = Schema::hasTable('class_group_homeroom_assignments')
            ? DB::table('class_group_homeroom_assignments')
                ->whereNull('ends_on')
                ->join('users', 'users.id', '=', 'class_group_homeroom_assignments.teacher_user_id')
                ->select('class_group_homeroom_assignments.class_group_id', 'users.name as teacher_name')
                ->get()
                ->keyBy('class_group_id')
            : collect();

        // Schedule teacher & sessions count for Tab 1
        $scheduleQuery = Schema::hasTable('class_schedules') ? DB::table('class_schedules') : null;
        $selectedTeacherName = 'Belum diatur';
        $totalClassSubjectSessions = 0;
        if ($scheduleQuery && $selectedClass && $selectedSubject) {
            $scRow = DB::table('class_schedules')
                ->leftJoin('users', 'users.id', '=', 'class_schedules.teacher_id')
                ->where('class_schedules.class_id', $selectedClass->id)
                ->where('class_schedules.subject_id', $selectedSubject->id)
                ->select('users.name as teacher_name')
                ->first();
            if ($scRow && $scRow->teacher_name) {
                $selectedTeacherName = $scRow->teacher_name;
            }
            $totalClassSubjectSessions = DB::table('class_schedules')
                ->where('class_id', $selectedClass->id)
                ->where('subject_id', $selectedSubject->id)
                ->count();
        }

        // Tab 1: Attendance per subject & class from student_attendances
        $attendancesQuery = Schema::hasTable('student_attendances')
            ? DB::table('student_attendances')
                ->when($dateFrom, fn ($q) => $q->where('attendance_date', '>=', $dateFrom))
                ->when($dateTo, fn ($q) => $q->where('attendance_date', '<=', $dateTo))
            : null;
        $allAttendances = $attendancesQuery ? $attendancesQuery->get() : collect();
        $attendancesByClass = $allAttendances->groupBy('class_group_id');

        $targetClassStudents = $selectedClass ? ($enrollByClass->get($selectedClass->id) ?? collect()) : collect();
        $classAttendanceRecords = $selectedClass ? ($attendancesByClass->get($selectedClass->id) ?? collect()) : collect();
        if ($subjectId && $selectedSubject) {
            $classAttendanceRecords = $classAttendanceRecords->where('subject_id', $selectedSubject->id);
        }
        $attendanceByStudent = $classAttendanceRecords->groupBy('student_user_id');

        $attendanceRows = $targetClassStudents->values()->map(function ($st, $idx) use ($studentProfiles, $totalClassSubjectSessions, $attendanceByStudent) {
            $sp = $studentProfiles->get($st->id);
            $recs = $attendanceByStudent->get($st->id) ?? collect();
            $hadir = $recs->where('status', 'hadir')->count();
            $sakit = $recs->where('status', 'sakit')->count();
            $izin = $recs->where('status', 'izin')->count();
            $alpa = $recs->where('status', 'alpa')->count();
            $recordedTotal = $recs->count();
            $percent = $recordedTotal > 0 ? round(($hadir / $recordedTotal) * 100, 1) : 0;
            $statusLabel = $recordedTotal === 0
                ? 'Belum Diisi'
                : ($percent >= 75 ? 'Memenuhi Syarat' : 'Perlu Pembinaan');

            return [
                'no' => $idx + 1,
                'student_id' => (int) $st->id,
                'nisn' => $sp?->national_student_number ?: ($sp?->student_number ?: '-'),
                'name' => $st->name,
                'total_sessions' => $recordedTotal > 0 ? $recordedTotal : $totalClassSubjectSessions,
                'hadir' => $hadir,
                'sakit' => $sakit,
                'izin' => $izin,
                'alpa' => $alpa,
                'percent' => $percent,
                'status_label' => $statusLabel,
            ];
        })->values();

        // Tab 2: Teacher KBM & Activity
        $teacherIds = DB::table('role_user')
            ->join('roles', 'roles.id', '=', 'role_user.role_id')
            ->whereIn('roles.name', ['Guru', 'Wali Kelas', 'teacher', 'homeroom_teacher', 'guru', 'wali_kelas'])
            ->pluck('role_user.user_id')->unique()->values();
        $teachers = User::whereIn('id', $teacherIds)->where('is_active', 1)->orderBy('name')->get(['id', 'name', 'username']);

        $coursesByTeacher = Schema::hasTable('teacher_courses')
            ? DB::table('teacher_courses')->whereNull('deleted_at')->get()->groupBy('teacher_user_id')
            : collect();
        $assignmentsAll = Schema::hasTable('assignments') ? DB::table('assignments')->get() : collect();
        $assignByTeacher = $assignmentsAll->groupBy('created_by');
        $assignSubsAll = Schema::hasTable('assignment_submissions') ? DB::table('assignment_submissions')->get() : collect();
        $schedulesAll = Schema::hasTable('class_schedules') ? DB::table('class_schedules')->get() : collect();

        $teacherActivityRows = $teachers->map(function ($t) use ($teacherProfiles, $coursesByTeacher, $assignByTeacher, $assignSubsAll, $schedulesAll) {
            $tp = $teacherProfiles->get($t->id);
            $tSchedules = $schedulesAll->where('teacher_id', $t->id);
            $tCourses = $coursesByTeacher->get($t->id) ?? collect();
            $tAssigns = $assignByTeacher->get($t->id) ?? collect();
            $tAssignIds = $tAssigns->pluck('id')->all();
            $ungraded = !empty($tAssignIds)
                ? $assignSubsAll->whereIn('assignment_id', $tAssignIds)->filter(fn ($s) => $s->score === null && $s->status !== 'accepted')->count()
                : 0;
            $classCount = $tSchedules->pluck('class_id')->filter()->unique()->count();
            $totalOutput = $tSchedules->count() + $tCourses->count() + $tAssigns->count();

            return [
                'id' => (int) $t->id,
                'name' => $t->name,
                'nip' => $tp?->employee_number ?? ($tp?->nip ?? ($tp?->nuptk ?? '-')),
                'class_count' => $classCount,
                'sessions_filled' => $tSchedules->count(),
                'materials_published' => $tCourses->where('status', 'Terbit')->count() ?: $tCourses->count(),
                'tasks_created' => $tAssigns->count(),
                'ungraded' => $ungraded,
                'status' => $totalOutput > 0 ? 'Aktif' : 'Belum Ada Aktivitas',
            ];
        })->values();

        $kkmDefault = Schema::hasTable('school_settings')
            ? (int) (DB::table('school_settings')->where('key', 'kkm_default')->value('value') ?? 75)
            : 75;

        // Tab 3: Grades & Ketuntasan Siswa
        $quizAttempts = Schema::hasTable('quiz_attempts') ? DB::table('quiz_attempts')->get() : collect();
        $gradeRows = $targetClassStudents->values()->map(function ($st, $idx) use ($studentProfiles, $assignSubsAll, $quizAttempts, $kkmDefault) {
            $sp = $studentProfiles->get($st->id);
            $stAssignScores = $assignSubsAll->where('student_user_id', $st->id)->pluck('score')->filter(fn ($v) => $v !== null);
            $stQuizScores = $quizAttempts->where('student_user_id', $st->id)->map(fn ($q) => $q->teacher_score ?? $q->score)->filter(fn ($v) => $v !== null);

            $avgAssign = $stAssignScores->count() > 0 ? round($stAssignScores->avg(), 1) : 0;
            $avgQuiz = $stQuizScores->count() > 0 ? round($stQuizScores->avg(), 1) : 0;

            $parts = [];
            if ($stAssignScores->count() > 0) $parts[] = $avgAssign;
            if ($stQuizScores->count() > 0) $parts[] = $avgQuiz;
            $final = count($parts) > 0 ? round(array_sum($parts) / count($parts), 1) : 0;

            return [
                'no' => $idx + 1,
                'nisn' => $sp?->national_student_number ?: ($sp?->student_number ?: '-'),
                'name' => $st->name,
                'avg_assignment' => $avgAssign,
                'avg_quiz' => $avgQuiz,
                'final_score' => $final,
                'status_label' => $final === 0.0 && count($parts) === 0 ? 'Belum Ada Nilai' : ($final >= $kkmDefault ? 'Tuntas' : 'Perlu Remedial'),
            ];
        })->values();

        // Tab 4: Class Participation & Submissions
        $classParticipationRows = $classes->map(function ($c) use ($homerooms, $enrollByClass, $assignSubsAll, $assignmentsAll) {
            $hr = $homerooms->get($c->id);
            $stList = $enrollByClass->get($c->id) ?? collect();
            $stIds = $stList->pluck('id')->all();
            $clsSubs = $assignSubsAll->whereIn('student_user_id', $stIds);

            $onTime = 0;
            $late = 0;
            $assignById = $assignmentsAll->keyBy('id');
            foreach ($clsSubs as $sb) {
                $asg = $assignById->get($sb->assignment_id);
                if ($asg && $asg->due_date && $sb->submitted_at && \Carbon\Carbon::parse($sb->submitted_at)->gt(\Carbon\Carbon::parse($asg->due_date))) {
                    $late++;
                } else {
                    $onTime++;
                }
            }
            $expected = $stList->count() * max(0, $assignmentsAll->count());
            $missing = max(0, $expected - $clsSubs->count());

            $clsAttendances = $attendancesByClass->get($c->id) ?? collect();
            $clsAvgAtt = $clsAttendances->count() > 0
                ? round(($clsAttendances->where('status', 'hadir')->count() / $clsAttendances->count()) * 100, 1)
                : 0;

            return [
                'id' => (int) $c->id,
                'name' => $c->name,
                'homeroom_teacher' => $hr?->teacher_name ?? 'Belum diatur',
                'student_count' => $stList->count(),
                'avg_attendance' => $clsAvgAtt,
                'on_time' => $onTime,
                'late' => $late,
                'missing' => $missing,
            ];
        })->values();

        // Tab 5: Administration & Support Tickets
        $tickets = Schema::hasTable('support_tickets') ? DB::table('support_tickets')->get() : collect();
        $ticketStats = $tickets->groupBy('category')->map(function ($group, $cat) {
            $resolved = $group->where('status', 'Selesai');
            $respHours = $resolved->filter(fn ($t) => $t->replied_at && $t->created_at)->map(function ($t) {
                return \Carbon\Carbon::parse($t->created_at)->diffInMinutes(\Carbon\Carbon::parse($t->replied_at)) / 60;
            });
            return [
                'category' => $cat,
                'total' => $group->count(),
                'resolved' => $resolved->count(),
                'pending' => $group->where('is_spam', false)->where('status', 'Diproses')->count(),
                'spam' => $group->where('is_spam', true)->count(),
                'avg_response_hours' => $respHours->count() > 0 ? round($respHours->avg(), 1) : 0,
            ];
        })->values();

        // Executive KPIs
        $totalMaterialsPublished = Schema::hasTable('teacher_courses')
            ? DB::table('teacher_courses')->whereNull('deleted_at')->count()
            : 0;
        $totalExpectedAll = max(1, $enrollments->count() * max(1, $assignmentsAll->count()));
        $avgSubmissionRate = $assignmentsAll->count() > 0
            ? round(min(100, ($assignSubsAll->count() / $totalExpectedAll) * 100), 1)
            : 0;

        $scoredGrades = $gradeRows->pluck('final_score')->filter(fn ($v) => $v > 0);
        $avgGradeAll = $scoredGrades->count() > 0 ? round($scoredGrades->avg(), 1) : 0;

        $avgAttendanceAll = $allAttendances->count() > 0
            ? round(($allAttendances->where('status', 'hadir')->count() / $allAttendances->count()) * 100, 1)
            : 0;

        return response()->json([
            'success' => true,
            'meta' => [
                'academic_year' => $academicYear,
                'semester' => $semester,
                'selected_class_id' => $selectedClass?->id,
                'selected_class_name' => $selectedClass?->name ?? '-',
                'selected_subject_id' => $selectedSubject?->id,
                'selected_subject_name' => $selectedSubject?->name ?? '-',
                'teacher_name' => $selectedTeacherName,
                'total_sessions' => $totalClassSubjectSessions,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
            ],
            'summary' => [
                'avg_attendance' => $avgAttendanceAll,
                'total_sessions_materials' => $schedulesAll->count() + $totalMaterialsPublished,
                'avg_submission_rate' => $avgSubmissionRate,
                'avg_grade' => $avgGradeAll,
            ],
            'filters' => [
                'classes' => $classes,
                'subjects' => $subjects,
            ],
            'tabs' => [
                'attendance' => $attendanceRows,
                'teacher_activity' => $teacherActivityRows,
                'grades' => $gradeRows,
                'class_participation' => $classParticipationRows,
                'tickets' => $ticketStats,
            ],
        ]);
    }

    public function exportXlsx(Request $request)
    {
        $tab = $request->query('tab', 'attendance');
        $data = $this->index($request)->getData(true);
        $meta = $data['meta'];

        $title = 'Laporan & Rekap SMK Muhammadiyah 1 Sukoharjo';
        $headers = [];
        $rows = [];

        if ($tab === 'attendance') {
            $title = "Rekap Presensi - {$meta['selected_class_name']} - {$meta['selected_subject_name']}";
            $headers = ['No', 'NISN', 'Nama Siswa', 'Total Pertemuan', 'Hadir (H)', 'Sakit (S)', 'Izin (I)', 'Alpa (A)', 'Kehadiran (%)', 'Status'];
            foreach ($data['tabs']['attendance'] as $r) {
                $rows[] = [$r['no'], $r['nisn'], $r['name'], $r['total_sessions'], $r['hadir'], $r['sakit'], $r['izin'], $r['alpa'], $r['percent'] . '%', $r['status_label']];
            }
        } elseif ($tab === 'teacher_activity') {
            $title = 'Rekap KBM & Keaktifan Guru';
            $headers = ['Nama Guru', 'NIP', 'Kelas Diajar', 'Pertemuan/Jadwal', 'Materi Terbit', 'Tugas Dibuat', 'Belum Dikoreksi', 'Status'];
            foreach ($data['tabs']['teacher_activity'] as $r) {
                $rows[] = [$r['name'], $r['nip'], $r['class_count'], $r['sessions_filled'], $r['materials_published'], $r['tasks_created'], $r['ungraded'], $r['status']];
            }
        } elseif ($tab === 'grades') {
            $title = "Rekap Nilai & Ketuntasan - {$meta['selected_class_name']}";
            $headers = ['No', 'NISN', 'Nama Siswa', 'Rata-Rata Tugas', 'Rata-Rata Kuis', 'Nilai Akhir', 'Status'];
            foreach ($data['tabs']['grades'] as $r) {
                $rows[] = [$r['no'], $r['nisn'], $r['name'], $r['avg_assignment'], $r['avg_quiz'], $r['final_score'], $r['status_label']];
            }
        } elseif ($tab === 'class_participation') {
            $title = 'Rekap Partisipasi & Pengumpulan Tugas per Kelas';
            $headers = ['Nama Kelas', 'Wali Kelas', 'Jumlah Siswa', 'Rata-Rata Kehadiran', 'Tepat Waktu', 'Terlambat', 'Belum Mengumpulkan'];
            foreach ($data['tabs']['class_participation'] as $r) {
                $rows[] = [$r['name'], $r['homeroom_teacher'], $r['student_count'], $r['avg_attendance'] . '%', $r['on_time'], $r['late'], $r['missing']];
            }
        } else {
            $title = 'Rekap Administrasi & Tiket Bantuan';
            $headers = ['Kategori', 'Total Tiket', 'Selesai', 'Diproses', 'Spam', 'Rata-Rata Respons (Jam)'];
            foreach ($data['tabs']['tickets'] as $r) {
                $rows[] = [$r['category'], $r['total'], $r['resolved'], $r['pending'], $r['spam'], $r['avg_response_hours']];
            }
        }

        $esc = fn (string $t) => htmlspecialchars($t, ENT_XML1 | ENT_COMPAT, 'UTF-8');
        $colLetter = fn (int $i) => chr(65 + $i);
        $xmlRows = [];
        $xmlRows[] = '<row r="1" ht="28" customHeight="1"><c r="A1" t="inlineStr" s="1"><is><t>' . $esc('SMK MUHAMMADIYAH 1 SUKOHARJO — ' . $title) . '</t></is></c></row>';
        $xmlRows[] = '<row r="2" ht="20" customHeight="1"><c r="A2" t="inlineStr" s="0"><is><t>' . $esc("Tahun Ajaran {$meta['academic_year']} • Semester {$meta['semester']}") . '</t></is></c></row>';

        $hCells = [];
        foreach ($headers as $i => $h) {
            $hCells[] = '<c r="' . $colLetter($i) . '4" t="inlineStr" s="1"><is><t>' . $esc($h) . '</t></is></c>';
        }
        $xmlRows[] = '<row r="4" ht="26" customHeight="1">' . implode('', $hCells) . '</row>';

        foreach ($rows as $idx => $rowVals) {
            $rNum = $idx + 5;
            $cells = [];
            foreach ($rowVals as $cIdx => $val) {
                $cells[] = '<c r="' . $colLetter($cIdx) . $rNum . '" t="inlineStr" s="2"><is><t>' . $esc((string) $val) . '</t></is></c>';
            }
            $xmlRows[] = '<row r="' . $rNum . '" ht="22" customHeight="1">' . implode('', $cells) . '</row>';
        }

        $colsXml = '<cols>';
        foreach ($headers as $i => $_) {
            $w = $i === 2 || $i === 0 ? 28 : 16;
            $colsXml .= '<col min="' . ($i + 1) . '" max="' . ($i + 1) . '" width="' . $w . '" customWidth="1"/>';
        }
        $colsXml .= '</cols>';
        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">' . $colsXml . '<sheetData>' . implode('', $xmlRows) . '</sheetData></worksheet>';
        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><fonts count="2"><font><sz val="10"/><name val="Calibri"/></font><font><b/><sz val="10"/><name val="Calibri"/><color rgb="FFFFFFFF"/></font></fonts><fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF2563EB"/></patternFill></fill></fills><borders count="2"><border><left/><right/><top/><bottom/></border><border><left style="thin"><color rgb="FFCBD5E1"/></left><right style="thin"><color rgb="FFCBD5E1"/></right><top style="thin"><color rgb="FFCBD5E1"/></top><bottom style="thin"><color rgb="FFCBD5E1"/></bottom></border></borders><cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="3"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf><xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf></cellXfs></styleSheet>';

        $tmpDir = storage_path('app/private');
        if (!is_dir($tmpDir)) @mkdir($tmpDir, 0775, true);
        $tmpFile = $tmpDir . DIRECTORY_SEPARATOR . 'report_' . bin2hex(random_bytes(8)) . '.xlsx';
        $zip = new ZipArchive();
        $zip->open($tmpFile, ZipArchive::OVERWRITE | ZipArchive::CREATE);
        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>');
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Laporan" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>');
        $zip->addFromString('xl/styles.xml', $stylesXml);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        $zip->close();
        $bin = (string) file_get_contents($tmpFile);
        @unlink($tmpFile);

        return response($bin, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . Str::slug($title) . '.xlsx"',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}
