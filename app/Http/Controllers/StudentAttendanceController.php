<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class StudentAttendanceController extends Controller
{
    public static function getStudentSummary(?int $studentUserId): array
    {
        $settings = Schema::hasTable('school_settings')
            ? DB::table('school_settings')->pluck('value', 'key')->toArray()
            : [];

        $academicYear = $settings['active_academic_year'] ?? '2026/2027';
        $semester = $settings['active_semester'] ?? 'Gasal';
        $minAttendancePercent = max(1, min(100, (int) ($settings['min_attendance_percent'] ?? 75)));
        $semesterLabel = "Semester {$semester} {$academicYear}";

        $empty = [
            'hadir' => 0,
            'izin' => 0,
            'sakit' => 0,
            'alpa' => 0,
            'total' => 0,
            'hadir_rate' => 0.0,
            'from_guru_mapel' => 0,
            'from_wali_kelas' => 0,
            'semester_label' => $semesterLabel,
            'min_attendance_percent' => $minAttendancePercent,
            'meets_exam_requirement' => null,
            'recent_records' => [],
        ];

        if (!$studentUserId || !Schema::hasTable('student_attendances')) {
            return $empty;
        }

        $query = DB::table('student_attendances as sa')
            ->where('sa.student_user_id', $studentUserId);

        // Filter ke tahun ajaran & semester aktif jika kolom terisi
        $hasPeriodMatch = (clone $query)
            ->where(function ($q) use ($academicYear) {
                $q->where('sa.academic_year', $academicYear)->orWhereNull('sa.academic_year');
            })
            ->where(function ($q) use ($semester) {
                $q->where('sa.semester', $semester)->orWhereNull('sa.semester');
            })
            ->exists();

        if ($hasPeriodMatch) {
            $query->where(function ($q) use ($academicYear) {
                $q->where('sa.academic_year', $academicYear)->orWhereNull('sa.academic_year');
            })->where(function ($q) use ($semester) {
                $q->where('sa.semester', $semester)->orWhereNull('sa.semester');
            });
        }

        $rows = (clone $query)
            ->leftJoin('subjects as s', 's.id', '=', 'sa.subject_id')
            ->leftJoin('users as u', 'u.id', '=', 'sa.recorded_by')
            ->select(
                'sa.id',
                'sa.status',
                'sa.source_type',
                'sa.attendance_date',
                'sa.session_label',
                'sa.note',
                's.name as subject_name',
                'u.name as recorder_name'
            )
            ->orderByDesc('sa.attendance_date')
            ->orderByDesc('sa.id')
            ->get();

        if ($rows->isEmpty()) {
            return $empty;
        }

        $hadir = $rows->where('status', 'hadir')->count();
        $izin = $rows->where('status', 'izin')->count();
        $sakit = $rows->where('status', 'sakit')->count();
        $alpa = $rows->where('status', 'alpa')->count();
        $total = $rows->count();
        $hadirRate = $total > 0 ? round(($hadir / $total) * 100, 1) : 0.0;

        $fromGuruMapel = $rows->where('source_type', 'guru_mapel')->count();
        $fromWaliKelas = $rows->where('source_type', 'wali_kelas')->count();

        $recent = $rows->take(5)->map(function ($r) {
            return [
                'id' => (int) $r->id,
                'status' => $r->status,
                'source_type' => $r->source_type,
                'source_label' => $r->source_type === 'wali_kelas' ? 'Wali Kelas' : 'Guru Mapel',
                'subject_name' => $r->subject_name ?: ($r->source_type === 'wali_kelas' ? 'Presensi Harian Kelas' : 'Mata Pelajaran'),
                'recorder_name' => $r->recorder_name ?: ($r->source_type === 'wali_kelas' ? 'Wali Kelas' : 'Guru Pengampu'),
                'attendance_date' => $r->attendance_date,
                'session_label' => $r->session_label,
                'note' => $r->note,
            ];
        })->values()->all();

        return [
            'hadir' => $hadir,
            'izin' => $izin,
            'sakit' => $sakit,
            'alpa' => $alpa,
            'total' => $total,
            'hadir_rate' => $hadirRate,
            'from_guru_mapel' => $fromGuruMapel,
            'from_wali_kelas' => $fromWaliKelas,
            'semester_label' => $semesterLabel,
            'min_attendance_percent' => $minAttendancePercent,
            'meets_exam_requirement' => $hadirRate >= $minAttendancePercent,
            'recent_records' => $recent,
        ];
    }

    public function studentSummaryJson(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => self::getStudentSummary(Auth::id()),
        ]);
    }

    public function getForTeacher(Request $request): JsonResponse
    {
        $date = $request->query('date', now()->toDateString());
        $sourceType = in_array($request->query('source_type'), ['guru_mapel', 'wali_kelas'], true)
            ? $request->query('source_type')
            : 'guru_mapel';
        $classGroupId = $request->query('class_group_id') ? (int) $request->query('class_group_id') : null;
        $subjectId = $request->query('subject_id') ? (int) $request->query('subject_id') : null;

        if (!$classGroupId && $request->filled('class_name')) {
            $classGroupId = DB::table('class_groups')
                ->where('name', trim((string) $request->query('class_name')))
                ->value('id');
        }
        if (!$classGroupId && $sourceType === 'wali_kelas' && Auth::check() && Schema::hasTable('class_group_homeroom_assignments')) {
            $classGroupId = DB::table('class_group_homeroom_assignments')
                ->where('teacher_user_id', Auth::id())
                ->value('class_group_id');
        }
        if (!$classGroupId) {
            $classGroupId = DB::table('class_groups')->orderBy('id')->value('id');
        }

        if (!$subjectId && $sourceType === 'guru_mapel' && $request->filled('subject_name')) {
            $subjectId = DB::table('subjects')
                ->where('name', trim((string) $request->query('subject_name')))
                ->value('id');
        }

        $students = collect();
        if ($classGroupId) {
            $students = DB::table('student_enrollments as se')
                ->join('users as u', 'u.id', '=', 'se.student_user_id')
                ->leftJoin('student_profiles as sp', 'sp.user_id', '=', 'u.id')
                ->where('se.class_group_id', $classGroupId)
                ->where('se.status', 'active')
                ->select('u.id', 'u.name', 'u.username', 'sp.national_student_number as nisn')
                ->orderBy('u.name')
                ->get();
        }

        $existing = collect();
        if (Schema::hasTable('student_attendances') && $classGroupId) {
            $q = DB::table('student_attendances')
                ->where('class_group_id', $classGroupId)
                ->where('source_type', $sourceType)
                ->where('attendance_date', $date);
            if ($sourceType === 'guru_mapel' && $subjectId) {
                $q->where('subject_id', $subjectId);
            }
            $existing = $q->get()->keyBy('student_user_id');
        }

        $rows = $students->map(function ($s) use ($existing) {
            $rec = $existing->get($s->id);
            return [
                'student_user_id' => (int) $s->id,
                'name' => $s->name,
                'username' => $s->username,
                'nisn' => $s->nisn,
                'status' => $rec ? $rec->status : '',
                'note' => $rec ? ($rec->note ?? '') : '',
                'saved' => (bool) $rec,
            ];
        })->values();

        return response()->json([
            'success' => true,
            'class_group_id' => $classGroupId,
            'subject_id' => $subjectId,
            'source_type' => $sourceType,
            'date' => $date,
            'students' => $rows,
        ]);
    }

    public function storeForTeacher(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'source_type' => 'required|in:guru_mapel,wali_kelas',
            'attendance_date' => 'nullable|date',
            'class_group_id' => 'nullable|integer|exists:class_groups,id',
            'class_name' => 'nullable|string|max:100',
            'subject_id' => 'nullable|integer|exists:subjects,id',
            'subject_name' => 'nullable|string|max:150',
            'session_label' => 'nullable|string|max:100',
            'records' => 'required|array|min:1',
            'records.*.student_user_id' => 'required|integer|exists:users,id',
            'records.*.status' => 'required|in:hadir,izin,sakit,alpa',
            'records.*.note' => 'nullable|string|max:255',
        ]);

        $date = $validated['attendance_date'] ?? now()->toDateString();
        $sourceType = $validated['source_type'];
        $classGroupId = $validated['class_group_id'] ?? null;
        if (!$classGroupId && !empty($validated['class_name'])) {
            $classGroupId = DB::table('class_groups')
                ->where('name', trim($validated['class_name']))
                ->value('id');
        }
        if (!$classGroupId && $sourceType === 'wali_kelas' && Auth::check() && Schema::hasTable('class_group_homeroom_assignments')) {
            $classGroupId = DB::table('class_group_homeroom_assignments')
                ->where('teacher_user_id', Auth::id())
                ->value('class_group_id');
        }

        $subjectId = $validated['subject_id'] ?? null;
        if ($sourceType === 'guru_mapel' && !$subjectId && !empty($validated['subject_name'])) {
            $subjectId = DB::table('subjects')
                ->where('name', trim($validated['subject_name']))
                ->value('id');
        }
        if ($sourceType === 'wali_kelas') {
            $subjectId = null;
        }

        $settings = Schema::hasTable('school_settings')
            ? DB::table('school_settings')->pluck('value', 'key')->toArray()
            : [];
        $academicYear = $settings['active_academic_year'] ?? '2026/2027';
        $semester = $settings['active_semester'] ?? 'Gasal';
        $now = now();
        $recordedBy = Auth::id();

        foreach ($validated['records'] as $rec) {
            $match = [
                'student_user_id' => (int) $rec['student_user_id'],
                'source_type' => $sourceType,
                'attendance_date' => $date,
                'subject_id' => $subjectId,
            ];

            $existingId = DB::table('student_attendances')
                ->where('student_user_id', $match['student_user_id'])
                ->where('source_type', $sourceType)
                ->where('attendance_date', $date)
                ->when($subjectId !== null, fn ($q) => $q->where('subject_id', $subjectId), fn ($q) => $q->whereNull('subject_id'))
                ->value('id');

            $payload = [
                'class_group_id' => $classGroupId,
                'subject_id' => $subjectId,
                'source_type' => $sourceType,
                'recorded_by' => $recordedBy,
                'attendance_date' => $date,
                'session_label' => $validated['session_label'] ?? ($sourceType === 'wali_kelas' ? 'Presensi Harian' : 'Pertemuan Mapel'),
                'status' => $rec['status'],
                'note' => $rec['note'] ?? null,
                'academic_year' => $academicYear,
                'semester' => $semester,
                'updated_at' => $now,
            ];

            if ($existingId) {
                DB::table('student_attendances')->where('id', $existingId)->update($payload);
            } else {
                $payload['student_user_id'] = (int) $rec['student_user_id'];
                $payload['created_at'] = $now;
                DB::table('student_attendances')->insert($payload);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Presensi siswa berhasil disimpan ke database.',
            'saved_count' => count($validated['records']),
        ]);
    }
}
