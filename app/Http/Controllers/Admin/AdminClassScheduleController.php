<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AdminClassScheduleController extends Controller
{
    public function index(): JsonResponse
    {
        $academicYear = DB::table('academic_years')->where('is_current', 1)->first()
            ?? DB::table('academic_years')->first();

        $gradeLevels = DB::table('grade_levels')->orderBy('sort_order')->get();
        $concentrations = DB::table('concentrations')->orderBy('code')->get();
        $subjectTeachersMap = Schema::hasTable('subject_teacher')
            ? DB::table('subject_teacher')
                ->join('users', 'users.id', '=', 'subject_teacher.teacher_id')
                ->where('users.is_active', 1)
                ->select('subject_teacher.subject_id', 'users.id', 'users.name', 'users.username')
                ->orderBy('users.name')
                ->get()
                ->groupBy('subject_id')
            : collect();

        $subjects = DB::table('subjects')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get()
            ->map(function ($s) use ($subjectTeachersMap) {
                $linked = ($subjectTeachersMap->get($s->id) ?? collect())->map(fn ($t) => [
                    'id' => (int) $t->id,
                    'name' => $t->name,
                    'username' => $t->username,
                ])->values();
                $s->teacher_ids = $linked->pluck('id')->values()->all();
                $s->teachers = $linked->all();
                return $s;
            })
            ->values();

        // Active teachers
        $teacherIds = DB::table('role_user')
            ->join('roles', 'roles.id', '=', 'role_user.role_id')
            ->whereIn('roles.name', ['Guru', 'Wali Kelas', 'teacher', 'homeroom_teacher', 'guru', 'wali_kelas'])
            ->pluck('role_user.user_id')
            ->unique()
            ->values();
        $teacherProfiles = Schema::hasTable('teacher_profiles')
            ? DB::table('teacher_profiles')->get()->keyBy('user_id')
            : collect();
        $teachers = User::whereIn('id', $teacherIds)
            ->where('is_active', 1)
            ->orderBy('name')
            ->get(['id', 'name', 'username'])
            ->map(function ($t) use ($teacherProfiles) {
                $tp = $teacherProfiles->get($t->id);
                return [
                    'id' => (int) $t->id,
                    'name' => $t->name,
                    'username' => $t->username,
                    'nip' => $tp?->employee_number ?? ($tp?->nip ?? ($tp?->nuptk ?? '-')),
                ];
            })
            ->values();

        // Active students & their current active enrollment + connected parents
        $studentIds = DB::table('role_user')
            ->join('roles', 'roles.id', '=', 'role_user.role_id')
            ->whereIn('roles.name', ['Siswa', 'student', 'siswa'])
            ->pluck('role_user.user_id')
            ->unique()
            ->values();
        $studentProfiles = Schema::hasTable('student_profiles')
            ? DB::table('student_profiles')->get()->keyBy('user_id')
            : collect();
        $activeEnrollments = DB::table('student_enrollments')
            ->where('status', 'active')
            ->get()
            ->keyBy('student_user_id');
        $parentsByStudent = Schema::hasTable('parent_student')
            ? DB::table('parent_student')
                ->join('users', 'users.id', '=', 'parent_student.parent_id')
                ->select('parent_student.student_id', 'users.name as parent_name')
                ->get()
                ->groupBy('student_id')
            : collect();

        $classRows = DB::table('class_groups')
            ->leftJoin('grade_levels', 'grade_levels.id', '=', 'class_groups.grade_level_id')
            ->leftJoin('concentrations', 'concentrations.id', '=', 'class_groups.concentration_id')
            ->leftJoin('academic_years', 'academic_years.id', '=', 'class_groups.academic_year_id')
            ->select(
                'class_groups.*',
                'grade_levels.code as grade_code',
                'grade_levels.name as grade_name',
                'concentrations.code as concentration_code',
                'concentrations.name as concentration_name',
                'academic_years.name as academic_year_name'
            )
            ->orderBy('grade_levels.sort_order')
            ->orderBy('concentrations.code')
            ->orderBy('class_groups.name')
            ->get();
        $classById = $classRows->keyBy('id');

        $allStudents = User::whereIn('id', $studentIds)
            ->orderBy('name')
            ->get(['id', 'name', 'username', 'email', 'is_active'])
            ->map(function ($u) use ($studentProfiles, $activeEnrollments, $classById, $parentsByStudent) {
                $sp = $studentProfiles->get($u->id);
                $enr = $activeEnrollments->get($u->id);
                $cls = $enr ? $classById->get($enr->class_group_id) : null;
                $parents = ($parentsByStudent->get($u->id) ?? collect())->pluck('parent_name')->values();
                return [
                    'id' => (int) $u->id,
                    'name' => $u->name,
                    'username' => $u->username,
                    'email' => $u->email ?: '-',
                    'is_active' => (bool) $u->is_active,
                    'nisn' => $sp?->national_student_number ?: ($sp?->student_number ?: '-'),
                    'class_id' => $enr ? (int) $enr->class_group_id : null,
                    'class_name' => $cls?->name ?? null,
                    'parents' => $parents,
                ];
            })
            ->values();

        // Homeroom teacher assignments
        $homerooms = Schema::hasTable('class_group_homeroom_assignments')
            ? DB::table('class_group_homeroom_assignments')
                ->whereNull('ends_on')
                ->join('users', 'users.id', '=', 'class_group_homeroom_assignments.teacher_user_id')
                ->select('class_group_homeroom_assignments.class_group_id', 'users.id as teacher_id', 'users.name as teacher_name')
                ->get()
                ->keyBy('class_group_id')
            : collect();

        // All schedules (assigned + template slots)
        $schedules = Schema::hasTable('class_schedules')
            ? DB::table('class_schedules')
                ->leftJoin('class_groups', 'class_groups.id', '=', 'class_schedules.class_id')
                ->leftJoin('subjects', 'subjects.id', '=', 'class_schedules.subject_id')
                ->leftJoin('users', 'users.id', '=', 'class_schedules.teacher_id')
                ->select(
                    'class_schedules.id',
                    'class_schedules.class_id',
                    'class_groups.name as class_name',
                    'class_schedules.subject_id',
                    'subjects.name as subject_name',
                    'class_schedules.teacher_id',
                    'users.name as teacher_name',
                    'class_schedules.day_of_week',
                    'class_schedules.start_time',
                    'class_schedules.end_time'
                )
                ->orderByRaw("FIELD(class_schedules.day_of_week, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu')")
                ->orderBy('class_schedules.start_time')
                ->get()
                ->map(fn ($sc) => [
                    'id' => (int) $sc->id,
                    'class_id' => $sc->class_id ? (int) $sc->class_id : null,
                    'class_name' => $sc->class_name,
                    'subject_id' => (int) $sc->subject_id,
                    'subject_name' => $sc->subject_name ?? '-',
                    'teacher_id' => $sc->teacher_id ? (int) $sc->teacher_id : null,
                    'teacher_name' => $sc->teacher_name ?? 'Belum diatur',
                    'day_of_week' => $sc->day_of_week,
                    'start_time' => substr((string) $sc->start_time, 0, 5),
                    'end_time' => substr((string) $sc->end_time, 0, 5),
                ])
                ->values()
            : collect();

        // Timetable master packages (created in Jadwal Pelajaran, NOT auto-synced to classes)
        $subjectsById = $subjects->keyBy('id');
        $teachersById = $teachers->keyBy('id');
        $timetablePackages = collect();
        if (Schema::hasTable('timetable_packages') && Schema::hasTable('timetable_slots')) {
            $allSlots = DB::table('timetable_slots')
                ->orderByRaw("FIELD(day_of_week, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu')")
                ->orderBy('start_period')
                ->get()
                ->groupBy('package_id');

            $appliedByPkg = $classRows
                ->whereNotNull('timetable_package_id')
                ->groupBy('timetable_package_id');

            $timetablePackages = DB::table('timetable_packages')
                ->orderByDesc('id')
                ->get()
                ->map(function ($pkg) use ($allSlots, $subjectsById, $teachersById, $appliedByPkg) {
                    $slots = ($allSlots->get($pkg->id) ?? collect())->map(function ($sl) use ($subjectsById, $teachersById) {
                        $subj = $sl->subject_id ? $subjectsById->get($sl->subject_id) : null;
                        $tch = $sl->teacher_id ? $teachersById->get($sl->teacher_id) : null;
                        return [
                            'id' => (int) $sl->id,
                            'package_id' => (int) $sl->package_id,
                            'day_of_week' => $sl->day_of_week,
                            'start_period' => (int) $sl->start_period,
                            'end_period' => (int) $sl->end_period,
                            'start_time' => substr((string) $sl->start_time, 0, 5),
                            'end_time' => substr((string) $sl->end_time, 0, 5),
                            'subject_id' => $sl->subject_id ? (int) $sl->subject_id : null,
                            'custom_label' => $sl->custom_label,
                            'subject_label' => $subj?->name ?? ($sl->custom_label ?: 'Kegiatan'),
                            'teacher_id' => $sl->teacher_id ? (int) $sl->teacher_id : null,
                            'teacher_name' => $tch['name'] ?? null,
                            'teacher_code' => $sl->teacher_code ?: (!empty($tch['name']) ? strtoupper(Str::substr(preg_replace('/[^A-Za-z]/', '', $tch['name']), 0, 3)) : ''),
                        ];
                    })->values();

                    $applied = ($appliedByPkg->get($pkg->id) ?? collect())
                        ->map(fn ($c) => ['id' => (int) $c->id, 'name' => $c->name])
                        ->values();

                    $rawCols = (!empty($pkg->columns_json)) ? json_decode($pkg->columns_json, true) : null;
                    $cols = (is_array($rawCols) && count($rawCols) > 0) ? $rawCols : $this->defaultColumns();
                    usort($cols, fn ($a, $b) => strcmp($a['start'] ?? '', $b['start'] ?? ''));

                    return [
                        'id' => (int) $pkg->id,
                        'name' => $pkg->name,
                        'semester_label' => $pkg->semester_label,
                        'effective_date' => $pkg->effective_date,
                        'notes' => $pkg->notes,
                        'columns' => array_values($cols),
                        'slot_count' => $slots->count(),
                        'days_filled' => $slots->pluck('day_of_week')->unique()->values(),
                        'applied_classes' => $applied,
                        'slots' => $slots,
                    ];
                })->values();
        }
        $pkgById = $timetablePackages->keyBy('id');

        $classes = $classRows->map(function ($c) use ($homerooms, $allStudents, $schedules, $academicYear, $pkgById, $teacherProfiles) {
            $hr = $homerooms->get($c->id);
            $hrProf = $hr ? $teacherProfiles->get($hr->teacher_id) : null;
            $clsStudents = $allStudents->where('class_id', (int) $c->id)->values();
            $clsSchedules = $schedules->where('class_id', (int) $c->id)->values();
            $appliedPkg = !empty($c->timetable_package_id) ? $pkgById->get((int) $c->timetable_package_id) : null;
            return [
                'id' => (int) $c->id,
                'slug' => Str::slug($c->name),
                'code' => $c->code,
                'name' => $c->name,
                'capacity' => (int) $c->capacity,
                'grade_level_id' => (int) $c->grade_level_id,
                'grade_code' => $c->grade_code ?? 'X',
                'concentration_id' => (int) $c->concentration_id,
                'concentration_code' => $c->concentration_code ?? '-',
                'concentration_name' => $c->concentration_name ?? '-',
                'academic_year' => $c->academic_year_name ?? ($academicYear?->name ?? '2026/2027'),
                'homeroom_teacher_id' => $hr ? (int) $hr->teacher_id : null,
                'homeroom_teacher_name' => $hr ? $hr->teacher_name : null,
                'homeroom_teacher_nip' => $hrProf ? ($hrProf->employee_number ?? ($hrProf->nip ?? ($hrProf->nuptk ?? '-'))) : '-',
                'timetable_package_id' => $appliedPkg ? (int) $appliedPkg['id'] : null,
                'timetable_package_name' => $appliedPkg ? $appliedPkg['name'] : null,
                'timetable_package' => $appliedPkg,
                'student_count' => $clsStudents->count(),
                'schedule_count' => $clsSchedules->count(),
                'students' => $clsStudents,
                'schedules' => $clsSchedules,
            ];
        })->values();

        return response()->json([
            'success' => true,
            'classes' => $classes,
            'teachers' => $teachers,
            'all_students' => $allStudents,
            'subjects' => $subjects,
            'grade_levels' => $gradeLevels,
            'concentrations' => $concentrations,
            'academic_year' => $academicYear?->name ?? '2026/2027',
            'schedules' => $schedules,
            'timetable_packages' => $timetablePackages,
        ]);
    }

    public function storeClass(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'grade_level_id' => 'required|integer|exists:grade_levels,id',
            'concentration_id' => 'required|integer|exists:concentrations,id',
            'name' => 'required|string|max:80',
            'capacity' => 'nullable|integer|min:1|max:60',
            'homeroom_teacher_id' => 'nullable|integer|exists:users,id',
        ]);

        $yearId = DB::table('academic_years')->where('is_current', 1)->value('id')
            ?? DB::table('academic_years')->value('id');
        $code = strtoupper(Str::slug($validated['name']));
        if (DB::table('class_groups')->where('code', $code)->exists()) {
            return response()->json(['success' => false, 'message' => "Kelas '{$validated['name']}' sudah ada."], 422);
        }

        $now = now();
        $classId = DB::table('class_groups')->insertGetId([
            'academic_year_id' => $yearId,
            'grade_level_id' => $validated['grade_level_id'],
            'concentration_id' => $validated['concentration_id'],
            'code' => $code,
            'name' => trim($validated['name']),
            'capacity' => $validated['capacity'] ?? 36,
            'status' => 'active',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        if (!empty($validated['homeroom_teacher_id'])) {
            DB::table('class_group_homeroom_assignments')->insert([
                'class_group_id' => $classId,
                'teacher_user_id' => $validated['homeroom_teacher_id'],
                'assigned_by' => Auth::id(),
                'starts_on' => now()->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        return response()->json(['success' => true, 'message' => "Kelas \"{$validated['name']}\" berhasil ditambahkan."]);
    }

    public function setHomeroomTeacher(Request $request, int $classId): JsonResponse
    {
        $validated = $request->validate([
            'teacher_id' => 'nullable|integer|exists:users,id',
        ]);

        $now = now();
        DB::table('class_group_homeroom_assignments')
            ->where('class_group_id', $classId)
            ->whereNull('ends_on')
            ->update(['ends_on' => $now->toDateString(), 'updated_at' => $now]);

        if (!empty($validated['teacher_id'])) {
            DB::table('class_group_homeroom_assignments')->insert([
                'class_group_id' => $classId,
                'teacher_user_id' => $validated['teacher_id'],
                'assigned_by' => Auth::id(),
                'starts_on' => $now->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Wali kelas berhasil diperbarui.']);
    }

    public function addStudents(Request $request, int $classId): JsonResponse
    {
        $validated = $request->validate([
            'student_ids' => 'required|array|min:1',
            'student_ids.*' => 'integer|exists:users,id',
        ]);

        $yearId = DB::table('academic_years')->where('is_current', 1)->value('id')
            ?? DB::table('academic_years')->value('id');
        $now = now();

        foreach ($validated['student_ids'] as $sid) {
            DB::table('student_enrollments')
                ->where('student_user_id', $sid)
                ->where('academic_year_id', '!=', $yearId)
                ->where('status', 'active')
                ->update(['status' => 'transferred', 'ended_on' => $now->toDateString(), 'updated_at' => $now]);

            $existing = DB::table('student_enrollments')
                ->where('student_user_id', $sid)
                ->where('academic_year_id', $yearId)
                ->first();

            if ($existing) {
                DB::table('student_enrollments')
                    ->where('id', $existing->id)
                    ->update([
                        'class_group_id' => $classId,
                        'status' => 'active',
                        'enrolled_on' => $now->toDateString(),
                        'ended_on' => null,
                        'updated_at' => $now,
                    ]);
            } else {
                DB::table('student_enrollments')->insert([
                    'student_user_id' => $sid,
                    'academic_year_id' => $yearId,
                    'class_group_id' => $classId,
                    'status' => 'active',
                    'enrolled_on' => $now->toDateString(),
                    'ended_on' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        return response()->json(['success' => true, 'message' => count($validated['student_ids']) . ' siswa berhasil ditambahkan ke kelas.']);
    }

    public function removeStudent(Request $request, int $classId): JsonResponse
    {
        $validated = $request->validate([
            'student_id' => 'required|integer|exists:users,id',
        ]);

        DB::table('student_enrollments')
            ->where('class_group_id', $classId)
            ->where('student_user_id', $validated['student_id'])
            ->where('status', 'active')
            ->update(['status' => 'withdrawn', 'ended_on' => now()->toDateString(), 'updated_at' => now()]);

        return response()->json(['success' => true, 'message' => 'Siswa berhasil dikeluarkan dari kelas.']);
    }

    public function storeSchedule(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'class_id' => 'nullable|integer|exists:class_groups,id',
            'subject_id' => 'required|integer|exists:subjects,id',
            'teacher_id' => 'nullable|integer|exists:users,id',
            'day_of_week' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'start_time' => 'required|string|max:10',
            'end_time' => 'required|string|max:10',
        ]);

        $now = now();
        DB::table('class_schedules')->insert([
            'class_id' => $validated['class_id'] ?: null,
            'subject_id' => $validated['subject_id'],
            'teacher_id' => $validated['teacher_id'] ?: null,
            'day_of_week' => $validated['day_of_week'],
            'start_time' => strlen($validated['start_time']) === 5 ? $validated['start_time'] . ':00' : $validated['start_time'],
            'end_time' => strlen($validated['end_time']) === 5 ? $validated['end_time'] . ':00' : $validated['end_time'],
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return response()->json(['success' => true, 'message' => 'Jadwal pelajaran berhasil ditambahkan.']);
    }

    public function assignSchedulesToClass(Request $request, int $classId): JsonResponse
    {
        $validated = $request->validate([
            'schedule_ids' => 'required|array|min:1',
            'schedule_ids.*' => 'integer|exists:class_schedules,id',
        ]);

        $now = now();
        foreach ($validated['schedule_ids'] as $scId) {
            $slot = DB::table('class_schedules')->where('id', $scId)->first();
            if (!$slot) continue;

            if ($slot->class_id === null) {
                DB::table('class_schedules')->where('id', $scId)->update(['class_id' => $classId, 'updated_at' => $now]);
            } elseif ((int) $slot->class_id !== $classId) {
                // Clone template/slot from another class
                DB::table('class_schedules')->insert([
                    'class_id' => $classId,
                    'subject_id' => $slot->subject_id,
                    'teacher_id' => $slot->teacher_id,
                    'day_of_week' => $slot->day_of_week,
                    'start_time' => $slot->start_time,
                    'end_time' => $slot->end_time,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        return response()->json(['success' => true, 'message' => 'Jadwal pelajaran berhasil ditambahkan ke kelas.']);
    }

    public function deleteSchedule(int $scheduleId): JsonResponse
    {
        DB::table('class_schedules')->where('id', $scheduleId)->delete();
        return response()->json(['success' => true, 'message' => 'Jadwal pelajaran berhasil dihapus.']);
    }

    /**
     * Standard school period bell schedule (Jam ke-1 s.d. ke-13).
     * Breaks:
     * - Istirahat 1: 09:40 - 10:00 (after Jam 4)
     * - Istirahat 2 (MBG & Sholat Dhuhur): 11:10 - 12:30 (after Jam 6)
     * - Istirahat 3 (Sholat Ashar): 15:00 - 15:30 (after Jam 10)
     */
    private function periodBellMap(): array
    {
        return [
            1 => ['start' => '07:00', 'end' => '07:40'],
            2 => ['start' => '07:40', 'end' => '08:20'],
            3 => ['start' => '08:20', 'end' => '09:00'],
            4 => ['start' => '09:00', 'end' => '09:40'],
            5 => ['start' => '10:00', 'end' => '10:35'],
            6 => ['start' => '10:35', 'end' => '11:10'],
            7 => ['start' => '12:30', 'end' => '13:05'],
            8 => ['start' => '13:05', 'end' => '13:40'],
            9 => ['start' => '13:40', 'end' => '14:15'],
            10 => ['start' => '14:15', 'end' => '15:00'],
            11 => ['start' => '15:30', 'end' => '15:45'],
            12 => ['start' => '15:45', 'end' => '16:00'],
            13 => ['start' => '16:00', 'end' => '16:30'],
        ];
    }

    private function defaultColumns(): array
    {
        return [
            ['id' => 'p-1', 'type' => 'period', 'label' => '1', 'start' => '07:00', 'end' => '07:40'],
            ['id' => 'p-2', 'type' => 'period', 'label' => '2', 'start' => '07:40', 'end' => '08:20'],
            ['id' => 'p-3', 'type' => 'period', 'label' => '3', 'start' => '08:20', 'end' => '09:00'],
            ['id' => 'p-4', 'type' => 'period', 'label' => '4', 'start' => '09:00', 'end' => '09:40'],
            ['id' => 'b-1', 'type' => 'break', 'label' => 'ISTIRAHAT 1', 'start' => '09:40', 'end' => '10:00'],
            ['id' => 'p-5', 'type' => 'period', 'label' => '5', 'start' => '10:00', 'end' => '10:35'],
            ['id' => 'p-6', 'type' => 'period', 'label' => '6', 'start' => '10:35', 'end' => '11:10'],
            ['id' => 'b-2', 'type' => 'break', 'label' => 'ISTIRAHAT 2 (MBG & SHOLAT DHUHUR)', 'start' => '11:10', 'end' => '12:30'],
            ['id' => 'p-7', 'type' => 'period', 'label' => '7', 'start' => '12:30', 'end' => '13:05'],
            ['id' => 'p-8', 'type' => 'period', 'label' => '8', 'start' => '13:05', 'end' => '13:40'],
            ['id' => 'p-9', 'type' => 'period', 'label' => '9', 'start' => '13:40', 'end' => '14:15'],
            ['id' => 'p-10', 'type' => 'period', 'label' => '10', 'start' => '14:15', 'end' => '15:00'],
            ['id' => 'b-3', 'type' => 'break', 'label' => 'ISTIRAHAT 3 (SHOLAT ASHAR)', 'start' => '15:00', 'end' => '15:30'],
            ['id' => 'p-11', 'type' => 'period', 'label' => '11', 'start' => '15:30', 'end' => '15:45'],
            ['id' => 'p-12', 'type' => 'period', 'label' => '12', 'start' => '15:45', 'end' => '16:00'],
            ['id' => 'p-13', 'type' => 'period', 'label' => '13', 'start' => '16:00', 'end' => '16:30'],
        ];
    }

    private function validatePackagePayload(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:120',
            'semester_label' => 'required|string|max:120',
            'effective_date' => 'nullable|date',
            'notes' => 'nullable|string|max:500',
            'columns' => 'nullable|array|min:1',
            'columns.*.id' => 'nullable|string|max:64',
            'columns.*.type' => 'required|in:period,break',
            'columns.*.label' => 'required|string|max:80',
            'columns.*.start' => 'required|string|max:10',
            'columns.*.end' => 'required|string|max:10',
            'slots' => 'required|array|min:1',
            'slots.*.day_of_week' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat',
            'slots.*.start_period' => 'required|integer|min:1|max:50',
            'slots.*.end_period' => 'required|integer|min:1|max:50',
            'slots.*.start_time' => 'nullable|string|max:10',
            'slots.*.end_time' => 'nullable|string|max:10',
            'slots.*.subject_id' => 'nullable|integer|exists:subjects,id',
            'slots.*.custom_label' => 'nullable|string|max:120',
            'slots.*.teacher_id' => 'nullable|integer|exists:users,id',
            'slots.*.teacher_code' => 'nullable|string|max:32',
        ]);
    }

    private function normalizeColumnsAndSlots(array $validated): array
    {
        $cols = !empty($validated['columns']) ? $validated['columns'] : $this->defaultColumns();
        $cols = array_values(array_map(fn ($c, $i) => [
            'id' => !empty($c['id']) ? (string) $c['id'] : ($c['type'] === 'break' ? 'b-' : 'p-') . ($i + 1),
            'type' => $c['type'],
            'label' => trim((string) $c['label']),
            'start' => substr((string) $c['start'], 0, 5),
            'end' => substr((string) $c['end'], 0, 5),
        ], $cols, array_keys($cols)));
        usort($cols, fn ($a, $b) => strcmp($a['start'], $b['start']));

        $periodCols = array_values(array_filter($cols, fn ($c) => $c['type'] === 'period'));
        $bells = $this->periodBellMap();

        $byDay = [];
        $rows = [];
        foreach ($validated['slots'] as $sl) {
            $sp = (int) $sl['start_period'];
            $ep = (int) $sl['end_period'];
            if ($ep < $sp) {
                throw new \InvalidArgumentException("Pada hari {$sl['day_of_week']}, rentang jam ke-{$sp} s.d. ke-{$ep} tidak valid.");
            }
            if (empty($sl['subject_id']) && empty(trim((string) ($sl['custom_label'] ?? '')))) {
                throw new \InvalidArgumentException("Pada hari {$sl['day_of_week']} (Jam {$sp}-{$ep}), mata pelajaran atau kegiatan wajib diisi.");
            }
            foreach ($byDay[$sl['day_of_week']] ?? [] as $ex) {
                if ($sp <= $ex['ep'] && $ep >= $ex['sp']) {
                    throw new \InvalidArgumentException("Bentrok jam di hari {$sl['day_of_week']}: Jam {$sp}-{$ep} bertabrakan dengan Jam {$ex['sp']}-{$ex['ep']}.");
                }
            }
            $byDay[$sl['day_of_week']][] = ['sp' => $sp, 'ep' => $ep];

            $pStart = $periodCols[$sp - 1]['start'] ?? ($sl['start_time'] ?? ($bells[$sp]['start'] ?? '07:00'));
            $pEnd = $periodCols[$ep - 1]['end'] ?? ($sl['end_time'] ?? ($bells[$ep]['end'] ?? '07:40'));
            $pStart = substr((string) $pStart, 0, 5) . ':00';
            $pEnd = substr((string) $pEnd, 0, 5) . ':00';

            $rows[] = [
                'day_of_week' => $sl['day_of_week'],
                'start_period' => $sp,
                'end_period' => $ep,
                'start_time' => $pStart,
                'end_time' => $pEnd,
                'subject_id' => !empty($sl['subject_id']) ? (int) $sl['subject_id'] : null,
                'custom_label' => !empty($sl['custom_label']) ? trim($sl['custom_label']) : null,
                'teacher_id' => !empty($sl['teacher_id']) ? (int) $sl['teacher_id'] : null,
                'teacher_code' => !empty($sl['teacher_code']) ? strtoupper(trim($sl['teacher_code'])) : null,
            ];
        }

        return ['columns' => $cols, 'rows' => $rows];
    }

    public function storeTimetablePackage(Request $request): JsonResponse
    {
        $validated = $this->validatePackagePayload($request);
        try {
            $normalized = $this->normalizeColumnsAndSlots($validated);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }

        $now = now();
        $packageId = DB::transaction(function () use ($validated, $normalized, $now) {
            $pkgId = DB::table('timetable_packages')->insertGetId([
                'name' => trim($validated['name']),
                'semester_label' => trim($validated['semester_label']),
                'effective_date' => $validated['effective_date'] ?? '2026-08-17',
                'notes' => isset($validated['notes']) ? trim($validated['notes']) : null,
                'columns_json' => json_encode($normalized['columns'], JSON_UNESCAPED_UNICODE),
                'created_by' => Auth::id(),
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $insertRows = array_map(fn ($r) => array_merge($r, [
                'package_id' => $pkgId,
                'created_at' => $now,
                'updated_at' => $now,
            ]), $normalized['rows']);

            DB::table('timetable_slots')->insert($insertRows);
            return $pkgId;
        });

        return response()->json([
            'success' => true,
            'package_id' => $packageId,
            'message' => "Paket jadwal \"{$validated['name']}\" berhasil disimpan & digenerate (belum terpasang ke kelas).",
        ]);
    }

    public function updateTimetablePackage(Request $request, int $packageId): JsonResponse
    {
        $pkg = DB::table('timetable_packages')->where('id', $packageId)->first();
        if (!$pkg) {
            return response()->json(['success' => false, 'message' => 'Paket jadwal tidak ditemukan.'], 404);
        }

        $validated = $this->validatePackagePayload($request);
        try {
            $normalized = $this->normalizeColumnsAndSlots($validated);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }

        $now = now();
        DB::transaction(function () use ($packageId, $validated, $normalized, $now) {
            DB::table('timetable_packages')->where('id', $packageId)->update([
                'name' => trim($validated['name']),
                'semester_label' => trim($validated['semester_label']),
                'effective_date' => $validated['effective_date'] ?? '2026-08-17',
                'notes' => isset($validated['notes']) ? trim($validated['notes']) : null,
                'columns_json' => json_encode($normalized['columns'], JSON_UNESCAPED_UNICODE),
                'updated_at' => $now,
            ]);

            DB::table('timetable_slots')->where('package_id', $packageId)->delete();

            $insertRows = array_map(fn ($r) => array_merge($r, [
                'package_id' => $packageId,
                'created_at' => $now,
                'updated_at' => $now,
            ]), $normalized['rows']);

            DB::table('timetable_slots')->insert($insertRows);

            // Auto-sync class_schedules & teaching_assignments for any class already using this package
            if (Schema::hasColumn('class_groups', 'timetable_package_id')) {
                $linkedClassIds = DB::table('class_groups')
                    ->where('timetable_package_id', $packageId)
                    ->pluck('id');
                foreach ($linkedClassIds as $cid) {
                    $this->syncClassFromPackage((int) $cid, $packageId);
                }
            }
        });

        return response()->json([
            'success' => true,
            'package_id' => $packageId,
            'message' => "Paket jadwal \"{$validated['name']}\" berhasil diperbarui.",
        ]);
    }

    public function updateTimetableSlot(Request $request, int $slotId): JsonResponse
    {
        $slot = DB::table('timetable_slots')->where('id', $slotId)->first();
        if (!$slot) {
            return response()->json(['success' => false, 'message' => 'Slot jadwal tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'subject_id' => 'nullable|integer|exists:subjects,id',
            'custom_label' => 'nullable|string|max:120',
            'teacher_id' => 'nullable|integer|exists:users,id',
            'teacher_code' => 'nullable|string|max:32',
        ]);

        DB::table('timetable_slots')->where('id', $slotId)->update([
            'subject_id' => !empty($validated['subject_id']) ? (int) $validated['subject_id'] : null,
            'custom_label' => !empty($validated['custom_label']) ? trim($validated['custom_label']) : null,
            'teacher_id' => !empty($validated['teacher_id']) ? (int) $validated['teacher_id'] : null,
            'teacher_code' => !empty($validated['teacher_code']) ? strtoupper(trim($validated['teacher_code'])) : null,
            'updated_at' => now(),
        ]);

        // Auto-sync classes using this slot's package
        if (Schema::hasColumn('class_groups', 'timetable_package_id')) {
            $linkedClassIds = DB::table('class_groups')
                ->where('timetable_package_id', $slot->package_id)
                ->pluck('id');
            foreach ($linkedClassIds as $cid) {
                $this->syncClassFromPackage((int) $cid, (int) $slot->package_id);
            }
        }

        return response()->json(['success' => true, 'message' => 'Sesi jadwal berhasil diperbarui & disinkronkan.']);
    }

    public function deleteTimetablePackage(int $packageId): JsonResponse
    {
        if (Schema::hasColumn('class_groups', 'timetable_package_id')) {
            DB::table('class_groups')
                ->where('timetable_package_id', $packageId)
                ->update(['timetable_package_id' => null, 'updated_at' => now()]);
        }

        DB::table('timetable_packages')->where('id', $packageId)->delete();

        return response()->json(['success' => true, 'message' => 'Paket jadwal berhasil dihapus.']);
    }

    private function syncClassFromPackage(int $classId, int $packageId): void
    {
        $slots = DB::table('timetable_slots')->where('package_id', $packageId)->get();
        $now = now();

        if (Schema::hasColumn('class_groups', 'timetable_package_id')) {
            DB::table('class_groups')
                ->where('id', $classId)
                ->update(['timetable_package_id' => $packageId, 'updated_at' => $now]);
        }

        // 1. Sync class_schedules for teacher auto-release (available_from) & student view
        DB::table('class_schedules')->where('class_id', $classId)->delete();
        $fallbackSubjectId = DB::table('subjects')->where('is_active', 1)->value('id')
            ?? DB::table('subjects')->value('id');

        $scheduleRows = [];
        $uniqueAssignments = [];
        foreach ($slots as $sl) {
            $subjectId = $sl->subject_id ?: $fallbackSubjectId;
            if (!$subjectId) continue;
            $scheduleRows[] = [
                'class_id' => $classId,
                'subject_id' => $subjectId,
                'teacher_id' => $sl->teacher_id,
                'day_of_week' => $sl->day_of_week,
                'start_time' => $sl->start_time,
                'end_time' => $sl->end_time,
                'created_at' => $now,
                'updated_at' => $now,
            ];
            if (!empty($sl->teacher_id) && !empty($sl->subject_id)) {
                $pairKey = (int) $sl->teacher_id . ':' . (int) $sl->subject_id;
                $uniqueAssignments[$pairKey] = [
                    'teacher_id' => (int) $sl->teacher_id,
                    'subject_id' => (int) $sl->subject_id,
                ];
            }
        }
        if (!empty($scheduleRows)) {
            DB::table('class_schedules')->insert($scheduleRows);
        }

        // 2. Auto-sync teaching_assignments (Guru <-> Mapel <-> Kelas) from the applied schedule
        if (Schema::hasTable('teaching_assignments')) {
            $academicYear = DB::table('academic_years')->where('is_current', 1)->value('name') ?? '2026/2027';
            $semester = 'Gasal';
            $pkgRow = DB::table('timetable_packages')->where('id', $packageId)->first(['semester_label']);
            if ($pkgRow && stripos((string) $pkgRow->semester_label, 'genap') !== false) {
                $semester = 'Genap';
            }

            DB::table('teaching_assignments')->where('class_id', $classId)->delete();
            $assignRows = [];
            foreach ($uniqueAssignments as $pair) {
                $assignRows[] = [
                    'teacher_id' => $pair['teacher_id'],
                    'subject_id' => $pair['subject_id'],
                    'class_id' => $classId,
                    'academic_year' => $academicYear,
                    'semester' => $semester,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            if (!empty($assignRows)) {
                DB::table('teaching_assignments')->insert($assignRows);
            }
        }
    }

    public function applyPackageToClass(Request $request, int $classId): JsonResponse
    {
        $validated = $request->validate([
            'package_id' => 'required|integer|exists:timetable_packages,id',
        ]);

        $pkg = DB::table('timetable_packages')->where('id', $validated['package_id'])->first();
        DB::transaction(function () use ($classId, $pkg) {
            $this->syncClassFromPackage($classId, (int) $pkg->id);
        });

        \App\Services\UserNotificationService::notifyClassScheduleChanged($classId, (string) $pkg->name);

        return response()->json([
            'success' => true,
            'message' => "Paket jadwal \"{$pkg->name}\" berhasil diterapkan & seluruh guru otomatis terhubung ke kelas ini.",
        ]);
    }

    public function exportTimetablePackageCsv(int $packageId)
    {
        return $this->exportTimetablePackageRowsCsv($packageId);
    }

    private function getActiveTeachersWithCode()
    {
        $teacherIds = DB::table('role_user')
            ->join('roles', 'roles.id', '=', 'role_user.role_id')
            ->whereIn('roles.name', ['Guru', 'Wali Kelas', 'teacher', 'homeroom_teacher', 'guru', 'wali_kelas'])
            ->pluck('role_user.user_id')->unique()->values();

        return DB::table('users as u')
            ->leftJoin('teacher_profiles as tp', 'tp.user_id', '=', 'u.id')
            ->whereIn('u.id', $teacherIds)
            ->where('u.is_active', 1)
            ->select('u.id', 'u.name', 'u.username', 'tp.internal_code')
            ->orderByRaw("CASE WHEN tp.internal_code IS NULL OR tp.internal_code = '' THEN 1 ELSE 0 END")
            ->orderBy('tp.internal_code')
            ->orderBy('u.name')
            ->get();
    }

    private function getTeacherDirectoryForXlsx(): array
    {
        return $this->getActiveTeachersWithCode()->map(function ($t) {
            $code = trim((string) ($t->internal_code ?: $t->username));
            return [
                'code' => $code,
                'name' => (string) $t->name,
            ];
        })->values()->all();
    }

    private function getSubjectDirectoryForXlsx(): array
    {
        if (!Schema::hasTable('subjects')) {
            return [];
        }
        return DB::table('subjects')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get(['code', 'name'])
            ->map(fn ($s) => [
                'code' => (string) $s->code,
                'name' => (string) $s->name,
            ])
            ->values()
            ->all();
    }

    public function downloadTimetableTemplate()
    {
        $teacherDirectory = $this->getTeacherDirectoryForXlsx();
        $subjectDirectory = $this->getSubjectDirectoryForXlsx();

        $sampleRows = [
            [
                'hari' => 'Senin',
                'jam_pelajaran' => '1',
                'waktu' => '07:00 - 07:40',
                'kode_mapel' => 'MTK',
                'kode_guru' => 'GR001',
            ],
            [
                'hari' => 'Senin',
                'jam_pelajaran' => '2',
                'waktu' => '07:40 - 08:20',
                'kode_mapel' => 'MTK',
                'kode_guru' => 'GR001',
            ],
            [
                'hari' => 'Senin',
                'jam_pelajaran' => '3',
                'waktu' => '08:20 - 09:00',
                'kode_mapel' => 'IND',
                'kode_guru' => 'GR002',
            ],
        ];

        $xlsx = (new \App\Services\TimetableXlsxBuilder())->buildTabular(
            $sampleRows,
            'Jadwal Kelas',
            $teacherDirectory,
            $subjectDirectory
        );
        return response($xlsx, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="template-jadwal-pelajaran-smk-mutuharjo.xlsx"',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    public function exportTimetablePackageRowsCsv(int $packageId)
    {
        $pkg = DB::table('timetable_packages')->where('id', $packageId)->first();
        abort_if(!$pkg, 404, 'Paket jadwal tidak ditemukan.');

        $rawCols = (!empty($pkg->columns_json)) ? json_decode($pkg->columns_json, true) : null;
        $cols = (is_array($rawCols) && count($rawCols) > 0) ? $rawCols : $this->defaultColumns();
        usort($cols, fn ($a, $b) => strcmp($a['start'] ?? '', $b['start'] ?? ''));

        $slots = DB::table('timetable_slots')
            ->leftJoin('subjects', 'subjects.id', '=', 'timetable_slots.subject_id')
            ->leftJoin('users', 'users.id', '=', 'timetable_slots.teacher_id')
            ->leftJoin('teacher_profiles as tp', 'tp.user_id', '=', 'timetable_slots.teacher_id')
            ->where('timetable_slots.package_id', $packageId)
            ->select(
                'timetable_slots.*',
                'subjects.code as subject_code',
                'subjects.name as subject_name',
                'users.name as teacher_name',
                'users.username as teacher_username',
                'tp.internal_code as teacher_internal_code'
            )
            ->get();

        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $periodCols = array_values(array_filter($cols, fn ($c) => ($c['type'] ?? '') === 'period'));
        $tabularRows = [];
        foreach ($days as $day) {
            $daySlots = $slots->where('day_of_week', $day);
            foreach ($periodCols as $idx => $pCol) {
                $pNo = $idx + 1;
                $hit = $daySlots->first(fn ($s) => $pNo >= (int) $s->start_period && $pNo <= (int) $s->end_period);
                if (!$hit) {
                    continue;
                }
                $subj = trim((string) ($hit->subject_code ?: ($hit->subject_name ?: ($hit->custom_label ?: ''))));
                $teacherCode = trim((string) ($hit->teacher_internal_code ?: ($hit->teacher_code ?: ($hit->teacher_username ?: $hit->teacher_name ?: ''))));
                $start = substr((string) ($pCol['start'] ?? ''), 0, 5);
                $end = substr((string) ($pCol['end'] ?? ''), 0, 5);
                $tabularRows[] = [
                    'hari' => $day,
                    'jam_pelajaran' => (string) $pNo,
                    'waktu' => ($start && $end) ? "{$start} - {$end}" : '',
                    'kode_mapel' => $subj,
                    'kode_guru' => $teacherCode,
                ];
            }
        }

        $filename = Str::slug($pkg->name ?: 'jadwal-kelas') . '.xlsx';
        $teacherDirectory = $this->getTeacherDirectoryForXlsx();
        $subjectDirectory = $this->getSubjectDirectoryForXlsx();
        $xlsx = (new \App\Services\TimetableXlsxBuilder())->buildTabular(
            $tabularRows,
            'Jadwal Kelas',
            $teacherDirectory,
            $subjectDirectory
        );

        return response($xlsx, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    public function exportAllTimetablesXlsx()
    {
        $packages = DB::table('timetable_packages')
            ->orderBy('name')
            ->get();

        $classesByPkg = DB::table('class_groups')
            ->whereNotNull('timetable_package_id')
            ->select('timetable_package_id', 'name')
            ->orderBy('name')
            ->get()
            ->groupBy('timetable_package_id');

        $allSlots = DB::table('timetable_slots')
            ->leftJoin('subjects', 'subjects.id', '=', 'timetable_slots.subject_id')
            ->leftJoin('users', 'users.id', '=', 'timetable_slots.teacher_id')
            ->leftJoin('teacher_profiles as tp', 'tp.user_id', '=', 'timetable_slots.teacher_id')
            ->select(
                'timetable_slots.*',
                'subjects.code as subject_code',
                'subjects.name as subject_name',
                'users.name as teacher_name',
                'users.username as teacher_username',
                'tp.internal_code as teacher_internal_code'
            )
            ->get()
            ->groupBy('package_id');

        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $rows = [];

        foreach ($packages as $pkg) {
            $rawCols = (!empty($pkg->columns_json)) ? json_decode($pkg->columns_json, true) : null;
            $cols = (is_array($rawCols) && count($rawCols) > 0) ? $rawCols : $this->defaultColumns();
            usort($cols, fn ($a, $b) => strcmp($a['start'] ?? '', $b['start'] ?? ''));

            $periodCols = array_values(array_filter($cols, fn ($c) => ($c['type'] ?? '') === 'period'));
            $slots = $allSlots->get($pkg->id, collect());
            $appliedNames = ($classesByPkg->get($pkg->id, collect()))->pluck('name')->implode(', ');
            if ($appliedNames === '') {
                $appliedNames = 'Belum terpasang';
            }

            $pkgName = trim((string) $pkg->name);
            if ($slots->isEmpty()) {
                $rows[] = [$pkgName, $appliedNames, '-', '-', '-', '(Belum ada sesi jadwal)', '-', '-'];
                continue;
            }

            foreach ($days as $day) {
                $daySlots = $slots->where('day_of_week', $day);
                foreach ($periodCols as $idx => $pCol) {
                    $pNo = $idx + 1;
                    $hit = $daySlots->first(fn ($s) => $pNo >= (int) $s->start_period && $pNo <= (int) $s->end_period);
                    if (!$hit) {
                        continue;
                    }
                    $subj = trim((string) ($hit->subject_name ?: ($hit->custom_label ?: '')));
                    $teacherCode = trim((string) ($hit->teacher_internal_code ?: ($hit->teacher_code ?: ($hit->teacher_username ?: '-'))));
                    $teacherName = trim((string) ($hit->teacher_name ?: '-'));
                    $start = substr((string) ($pCol['start'] ?? ''), 0, 5);
                    $end = substr((string) ($pCol['end'] ?? ''), 0, 5);
                    $rows[] = [
                        $pkgName,
                        $appliedNames,
                        $day,
                        (string) $pNo,
                        $start . ' - ' . $end,
                        $subj !== '' ? $subj : '-',
                        $teacherCode !== '' ? $teacherCode : '-',
                        $teacherName !== '' ? $teacherName : '-',
                    ];
                }
            }
        }

        $headers = [
            'Paket Jadwal',
            'Kelas Terpasang',
            'Hari',
            'Jam Ke',
            'Waktu',
            'Mata Pelajaran',
            'Kode Guru',
            'Nama Guru',
        ];
        $widths = [24, 22, 12, 10, 16, 30, 16, 28];

        $xlsx = \App\Services\SimpleXlsxExporter::build('Jadwal Pelajaran', $headers, $rows, $widths);
        $filename = 'ekspor-semua-jadwal-pelajaran-' . date('Ymd-His') . '.xlsx';

        return response($xlsx, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    private function readSpreadsheetRows(string $path, string $ext): array
    {
        $ext = strtolower($ext);
        if ($ext === 'csv' || $ext === 'txt') {
            $raw = file_get_contents($path);
            $raw = preg_replace('/^\xEF\xBB\xBF/', '', (string) $raw);
            $firstLine = strtok($raw, "\r\n") ?: '';
            $delim = (substr_count($firstLine, ';') > substr_count($firstLine, ',')) ? ';' : ',';
            $rows = [];
            $fh = fopen('php://memory', 'r+');
            fwrite($fh, $raw);
            rewind($fh);
            while (($data = fgetcsv($fh, 0, $delim)) !== false) {
                if (count(array_filter($data, fn ($v) => trim((string) $v) !== '')) === 0) continue;
                $rows[] = array_map(fn ($v) => trim((string) $v), $data);
            }
            fclose($fh);
            return $rows;
        }

        if (class_exists(\PhpOffice\PhpSpreadsheet\IOFactory::class)) {
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($path);
            $sheet = $spreadsheet->getActiveSheet();
            $rows = [];
            foreach ($sheet->toArray(null, true, true, false) as $r) {
                if (count(array_filter($r, fn ($v) => trim((string) $v) !== '')) === 0) continue;
                $rows[] = array_map(fn ($v) => trim((string) $v), $r);
            }
            return $rows;
        }

        // Minimal ZipArchive reader fallback for .xlsx
        if ($ext === 'xlsx' && class_exists(\ZipArchive::class)) {
            $zip = new \ZipArchive();
            if ($zip->open($path) === true) {
                $shared = [];
                $ssXml = $zip->getFromName('xl/sharedStrings.xml');
                if ($ssXml) {
                    $sx = @simplexml_load_string($ssXml);
                    if ($sx) {
                        foreach ($sx->si as $si) {
                            $txt = '';
                            if (isset($si->t)) {
                                $txt = (string) $si->t;
                            } elseif (isset($si->r)) {
                                foreach ($si->r as $r) {
                                    $txt .= (string) $r->t;
                                }
                            }
                            $shared[] = trim($txt);
                        }
                    }
                }
                $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
                $zip->close();
                if ($sheetXml) {
                    $sx = @simplexml_load_string($sheetXml);
                    $rows = [];
                    if ($sx && isset($sx->sheetData->row)) {
                        foreach ($sx->sheetData->row as $row) {
                            $cols = [];
                            foreach ($row->c as $c) {
                                $ref = (string) ($c['r'] ?? '');
                                $letters = preg_replace('/[0-9]/', '', $ref);
                                $colIdx = 0;
                                for ($k = 0; $k < strlen($letters); $k++) {
                                    $colIdx = $colIdx * 26 + (ord(strtoupper($letters[$k])) - 64);
                                }
                                $colIdx = max(0, $colIdx - 1);
                                $type = (string) ($c['t'] ?? '');
                                $val = (string) ($c->v ?? '');
                                if ($type === 's') {
                                    $val = $shared[(int) $val] ?? '';
                                } elseif ($type === 'inlineStr') {
                                    $val = (string) ($c->is->t ?? '');
                                }
                                $cols[$colIdx] = trim($val);
                            }
                            if (!empty($cols)) {
                                $max = max(array_keys($cols));
                                $norm = [];
                                for ($j = 0; $j <= $max; $j++) {
                                    $norm[] = $cols[$j] ?? '';
                                }
                                if (count(array_filter($norm, fn ($v) => $v !== '')) > 0) {
                                    $rows[] = $norm;
                                }
                            }
                        }
                    }
                    return $rows;
                }
            }
        }

        return [];
    }

    public function previewTimetableImport(Request $request): JsonResponse
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt,xlsx,xls|max:5120',
        ]);

        $file = $request->file('file');
        $rows = $this->readSpreadsheetRows($file->getRealPath(), $file->getClientOriginalExtension());
        if (count($rows) < 2) {
            return response()->json(['success' => false, 'message' => 'Berkas kosong atau tidak memiliki baris data.'], 422);
        }

        $headerRaw = array_map(fn ($h) => trim((string) $h), $rows[0]);
        $firstHdr = strtolower($headerRaw[0] ?? '');
        $headerNorm = array_map(fn ($h) => strtolower(trim(str_replace([' ', '-'], '_', preg_replace('/^\xEF\xBB\xBF/', '', (string) $h)))), $headerRaw);

        // 0. NEW FLAT 5-COLUMN TABULAR FORMAT: hari | jam_pelajaran | waktu | kode_mapel | kode_guru
        $hasMapelCol = in_array('kode_mapel', $headerNorm, true) || in_array('mata_pelajaran', $headerNorm, true);
        $hasTabularCols = in_array('hari', $headerNorm, true)
            && in_array('jam_pelajaran', $headerNorm, true)
            && in_array('waktu', $headerNorm, true)
            && $hasMapelCol
            && in_array('kode_guru', $headerNorm, true);

        if ($hasTabularCols) {
            $idxHari = array_search('hari', $headerNorm, true);
            $idxJam = array_search('jam_pelajaran', $headerNorm, true);
            $idxWaktu = array_search('waktu', $headerNorm, true);
            $idxMapel = in_array('kode_mapel', $headerNorm, true)
                ? array_search('kode_mapel', $headerNorm, true)
                : array_search('mata_pelajaran', $headerNorm, true);
            $idxGuru = array_search('kode_guru', $headerNorm, true);

            $parsedRows = [];
            for ($r = 1; $r < count($rows); $r++) {
                $row = $rows[$r];
                if (count(array_filter($row, fn ($v) => trim((string) $v) !== '')) === 0) {
                    continue;
                }
                $parsedRows[] = [
                    'line' => $r + 1,
                    'hari' => trim((string) ($row[$idxHari] ?? '')),
                    'jam_pelajaran' => trim((string) ($row[$idxJam] ?? '')),
                    'waktu' => trim((string) ($row[$idxWaktu] ?? '')),
                    'kode_mapel' => trim((string) ($row[$idxMapel] ?? '')),
                    'kode_guru' => trim((string) ($row[$idxGuru] ?? '')),
                ];
            }

            if (empty($parsedRows)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada baris data jadwal di bawah header.',
                ], 422);
            }

            DB::beginTransaction();
            try {
                $validation = \App\Services\AdminImportValidator::validateTabularTimetableRows($parsedRows);
                if (!empty($validation['errors'])) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'format' => 'tabular',
                        'message' => 'Impor Jadwal Kelas dibatalkan (All-or-Nothing). Perbaiki kesalahan berikut:',
                        'errors' => $validation['errors'],
                        'warnings' => $validation['errors'],
                    ], 422);
                }

                // Build unique period columns from valid rows
                $colByKey = [];
                foreach ($validation['valid_rows'] as $vr) {
                    $pKey = $vr['jam_pelajaran'] . '|' . $vr['start_time'] . '|' . $vr['end_time'];
                    if (!isset($colByKey[$pKey])) {
                        $colByKey[$pKey] = [
                            'id' => 'imp-tab-p-' . $vr['jam_pelajaran'] . '-' . str_replace(':', '', $vr['start_time']),
                            'type' => 'period',
                            'label' => (string) $vr['jam_pelajaran'],
                            'start' => $vr['start_time'],
                            'end' => $vr['end_time'],
                            '_orig_period' => $vr['jam_pelajaran'],
                        ];
                    }
                }
                $columns = array_values($colByKey);
                usort($columns, function ($a, $b) {
                    $cmp = strcmp($a['start'], $b['start']);
                    return $cmp !== 0 ? $cmp : ($a['_orig_period'] <=> $b['_orig_period']);
                });

                $periodIndexByKey = [];
                foreach ($columns as $idx => &$col) {
                    $pKey = $col['_orig_period'] . '|' . $col['start'] . '|' . $col['end'];
                    $periodIndexByKey[$pKey] = $idx + 1;
                    unset($col['_orig_period']);
                }
                unset($col);

                $slots = [];
                foreach ($validation['valid_rows'] as $vr) {
                    $pKey = $vr['jam_pelajaran'] . '|' . $vr['start_time'] . '|' . $vr['end_time'];
                    $mappedPeriod = $periodIndexByKey[$pKey] ?? $vr['jam_pelajaran'];
                    $slots[] = [
                        'uid' => 'imp-tab-' . $vr['line'] . '-' . substr(md5($vr['hari'] . $mappedPeriod . $vr['subject_id']), 0, 5),
                        'day_of_week' => $vr['hari'],
                        'start_period' => $mappedPeriod,
                        'end_period' => $mappedPeriod,
                        'subject_id' => $vr['subject_id'],
                        'custom_label' => '',
                        'subject_label' => $vr['subject_name'],
                        'teacher_id' => $vr['teacher_id'],
                        'teacher_name' => $vr['teacher_name'],
                        'teacher_code' => $vr['teacher_code'],
                    ];
                }

                DB::commit();

                return response()->json([
                    'success' => true,
                    'format' => 'tabular',
                    'columns' => $columns,
                    'slots' => $slots,
                    'summary' => [
                        'period_count' => count($columns),
                        'break_count' => 0,
                        'lesson_count' => count($slots),
                        'warning_count' => 0,
                    ],
                    'warnings' => [],
                ]);
            } catch (\Throwable $e) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Impor Jadwal Kelas dibatalkan karena kesalahan: ' . $e->getMessage(),
                    'errors' => [$e->getMessage()],
                ], 422);
            }
        }

        $subjects = DB::table('subjects')->where('is_active', 1)->get(['id', 'name']);
        $teachers = $this->getActiveTeachersWithCode();
        $validDays = ['senin' => 'Senin', 'selasa' => 'Selasa', 'rabu' => 'Rabu', 'kamis' => 'Kamis', 'jumat' => 'Jumat'];

        // Helper: match teacher strictly by internal_code (case-insensitive, trimmed), with fallback to username
        $matchTeacherByCode = function (string $kodeRaw) use ($teachers) {
            $needle = strtolower(trim($kodeRaw));
            if ($needle === '') {
                return null;
            }
            $byInternal = $teachers->first(fn ($t) => trim((string) ($t->internal_code ?? '')) !== '' && strcasecmp(trim((string) $t->internal_code), $needle) === 0);
            if ($byInternal) {
                return $byInternal;
            }
            return $teachers->first(fn ($t) => trim((string) ($t->username ?? '')) !== '' && strcasecmp(trim((string) $t->username), $needle) === 0);
        };

        // Detect day columns in Row 1 (B1..F1) for TRANSPOSED MATRIX format
        $dayColMap = []; // colIdx => 'Senin'..'Jumat'
        for ($c = 1; $c < count($headerRaw); $c++) {
            $hKey = strtolower(trim((string) ($headerRaw[$c] ?? '')));
            if (isset($validDays[$hKey])) {
                $dayColMap[$c] = $validDays[$hKey];
            }
        }

        // 1. TRANSPOSED MATRIX FORMAT: Row 1 has Senin..Jumat (B1..F1), Column A has Jam 1..N & ISTIRAHAT
        if (count($dayColMap) >= 1 && !in_array($firstHdr, ['hari', 'day'], true)) {
            $columns = [];
            $rawPeriodRows = [];
            $pNo = 0;
            $bNo = 0;
            $warnings = [];

            for ($r = 1; $r < count($rows); $r++) {
                $row = $rows[$r];
                $colA = trim((string) ($row[0] ?? ''));
                $colB = trim((string) ($row[1] ?? ''));
                if ($colA === '') {
                    continue;
                }

                // Extract (HH:MM-HH:MM) or (HH.MM–HH.MM)
                $start = '';
                $end = '';
                $label = $colA;
                if (preg_match('/\(\s*(\d{1,2})[:.](\d{2})\s*[-–—]\s*(\d{1,2})[:.](\d{2})\s*\)/', $colA, $tm)) {
                    $start = str_pad($tm[1], 2, '0', STR_PAD_LEFT) . ':' . $tm[2];
                    $end = str_pad($tm[3], 2, '0', STR_PAD_LEFT) . ':' . $tm[4];
                    $label = trim((string) preg_replace('/\([^)]*\)/', '', $colA));
                }

                $isBreak = (stripos($colA, 'istirahat') !== false || stripos($colA, 'break') !== false || strtoupper($colB) === 'ISTIRAHAT');
                if ($isBreak) {
                    $bNo++;
                    if ($start === '' || $end === '') {
                        $start = sprintf('%02d:00', min(23, 9 + $bNo));
                        $end = sprintf('%02d:20', min(23, 9 + $bNo));
                    }
                    $columns[] = [
                        'id' => 'imp-b-' . $bNo . '-' . str_replace(':', '', $start),
                        'type' => 'break',
                        'label' => $label !== '' ? $label : "ISTIRAHAT {$bNo}",
                        'start' => $start,
                        'end' => $end,
                    ];
                    continue; // Skip break rows from lesson parsing
                }

                $pNo++;
                $cleanLabel = trim((string) preg_replace('/^jam\s+(ke[-\s]*)?/i', '', $label));
                if ($start === '' || $end === '') {
                    $defaults = $this->periodBellMap();
                    $start = $defaults[$pNo]['start'] ?? sprintf('%02d:00', min(23, 6 + $pNo));
                    $end = $defaults[$pNo]['end'] ?? sprintf('%02d:40', min(23, 6 + $pNo));
                }
                $finalLabel = $cleanLabel !== '' ? $cleanLabel : (string) $pNo;
                $columns[] = [
                    'id' => 'imp-p-' . $pNo . '-' . str_replace(':', '', $start),
                    'type' => 'period',
                    'label' => $finalLabel,
                    'start' => $start,
                    'end' => $end,
                ];
                $rawPeriodRows[] = [
                    'rowIdx' => $r,
                    'rowLabel' => $colA,
                    'label' => $finalLabel,
                    'start' => $start,
                    'origPNo' => $pNo,
                    'row' => $row,
                ];
            }

            usort($columns, fn ($a, $b) => strcmp($a['start'], $b['start']));
            $sortedPeriods = array_values(array_filter($columns, fn ($col) => $col['type'] === 'period'));

            $slots = [];
            foreach ($rawPeriodRows as $pRow) {
                $mappedPNo = $pRow['origPNo'];
                foreach ($sortedPeriods as $sIdx => $sp) {
                    if ($sp['label'] === $pRow['label'] && $sp['start'] === $pRow['start']) {
                        $mappedPNo = $sIdx + 1;
                        break;
                    }
                }

                foreach ($dayColMap as $cIdx => $day) {
                    $cellVal = trim((string) ($pRow['row'][$cIdx] ?? ''));
                    $normPlaceholder = strtolower((string) preg_replace('/\s+/', ' ', $cellVal));
                    if (
                        $cellVal === '' ||
                        strtoupper($cellVal) === 'ISTIRAHAT' ||
                        $normPlaceholder === 'mapel | kode guru' ||
                        $normPlaceholder === 'mapel | nama guru'
                    ) {
                        continue;
                    }

                    $parts = explode('|', $cellVal, 2);
                    $mapel = trim($parts[0] ?? '');
                    $kodeRaw = trim($parts[1] ?? '');
                    if ($mapel === '') {
                        continue;
                    }

                    $subjMatch = $subjects->first(fn ($s) => strcasecmp(trim($s->name), $mapel) === 0);
                    $tchMatch = $kodeRaw !== '' ? $matchTeacherByCode($kodeRaw) : null;
                    $excelRowNo = $pRow['rowIdx'] + 1;

                    $isKnownRoutine = $kodeRaw === '' && in_array(strtolower($mapel), ['upacara bendera', 'pembiasaan', 'temu wali', 'kegiatan rutin sekolah'], true);
                    if (!$subjMatch && !$isKnownRoutine) {
                        $warnings[] = \App\Services\AdminImportValidator::formatMatrixError(
                            $day,
                            $pRow['rowLabel'],
                            $excelRowNo,
                            "Mata pelajaran '{$mapel}' tidak ditemukan di data mata pelajaran."
                        );
                    }
                    if ($kodeRaw !== '' && !$tchMatch) {
                        $warnings[] = \App\Services\AdminImportValidator::formatMatrixError(
                            $day,
                            $pRow['rowLabel'],
                            $excelRowNo,
                            "Kode Guru '{$kodeRaw}' tidak ditemukan di data guru."
                        );
                    }

                    $slots[] = [
                        'uid' => 'imp-t-' . $pRow['rowIdx'] . '-' . $cIdx . '-' . substr(md5($day . $mappedPNo . $mapel), 0, 5),
                        'day_of_week' => $day,
                        'start_period' => $mappedPNo,
                        'end_period' => $mappedPNo,
                        'subject_id' => $subjMatch ? (int) $subjMatch->id : null,
                        'custom_label' => $subjMatch ? '' : $mapel,
                        'subject_label' => $subjMatch ? $subjMatch->name : $mapel,
                        'teacher_id' => $tchMatch ? (int) $tchMatch->id : null,
                        'teacher_name' => $tchMatch ? $tchMatch->name : '',
                        'teacher_code' => $tchMatch ? trim((string) ($tchMatch->internal_code ?: $tchMatch->username)) : $kodeRaw,
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'format' => 'matrix',
                'columns' => $columns,
                'slots' => $slots,
                'summary' => [
                    'period_count' => count($sortedPeriods),
                    'break_count' => count($columns) - count($sortedPeriods),
                    'lesson_count' => count($slots),
                    'warning_count' => count($warnings),
                ],
                'warnings' => $warnings,
            ]);
        }

        // 2. LEGACY HORIZONTAL MATRIX FORMAT: Column A header is "Hari" and subsequent columns are time headers
        if (in_array($firstHdr, ['hari', 'day'], true) && count($headerRaw) >= 2) {
            $columns = [];
            $periodColIndices = []; // sheet col idx => 1-based period idx
            $pNo = 0;
            $bNo = 0;
            $warnings = [];

            for ($c = 1; $c < count($headerRaw); $c++) {
                $hdr = trim($headerRaw[$c]);
                if ($hdr === '') continue;

                // Extract (HH:MM-HH:MM) or (HH.MM–HH.MM)
                $start = '';
                $end = '';
                $label = $hdr;
                if (preg_match('/\(\s*(\d{1,2})[:.](\d{2})\s*[-–—]\s*(\d{1,2})[:.](\d{2})\s*\)/', $hdr, $tm)) {
                    $start = str_pad($tm[1], 2, '0', STR_PAD_LEFT) . ':' . $tm[2];
                    $end = str_pad($tm[3], 2, '0', STR_PAD_LEFT) . ':' . $tm[4];
                    $label = trim(preg_replace('/\([^)]*\)/', '', $hdr));
                }

                $isBreak = (stripos($hdr, 'istirahat') !== false || stripos($hdr, 'break') !== false);
                if ($isBreak) {
                    $bNo++;
                    if ($start === '' || $end === '') {
                        $start = sprintf('%02d:00', min(23, 9 + $bNo));
                        $end = sprintf('%02d:20', min(23, 9 + $bNo));
                    }
                    $columns[] = [
                        'id' => 'imp-b-' . $bNo . '-' . str_replace(':', '', $start),
                        'type' => 'break',
                        'label' => $label !== '' ? $label : "ISTIRAHAT {$bNo}",
                        'start' => $start,
                        'end' => $end,
                    ];
                } else {
                    $pNo++;
                    $cleanLabel = trim((string) preg_replace('/^jam\s+(ke[-\s]*)?/i', '', $label));
                    if ($start === '' || $end === '') {
                        $defaults = $this->periodBellMap();
                        $start = $defaults[$pNo]['start'] ?? sprintf('%02d:00', min(23, 6 + $pNo));
                        $end = $defaults[$pNo]['end'] ?? sprintf('%02d:40', min(23, 6 + $pNo));
                    }
                    $columns[] = [
                        'id' => 'imp-p-' . $pNo . '-' . str_replace(':', '', $start),
                        'type' => 'period',
                        'label' => $cleanLabel !== '' ? $cleanLabel : (string) $pNo,
                        'start' => $start,
                        'end' => $end,
                    ];
                    $periodColIndices[$c] = $pNo;
                }
            }

            // Sort columns chronologically and remap period indices
            usort($columns, fn ($a, $b) => strcmp($a['start'], $b['start']));
            $sortedPeriods = array_values(array_filter($columns, fn ($col) => $col['type'] === 'period'));
            $rawOrderToSortedIdx = [];
            foreach ($periodColIndices as $sheetCol => $oldPNo) {
                $origHdr = $headerRaw[$sheetCol];
                $cleanLbl = trim((string) preg_replace('/^jam\s+(ke[-\s]*)?/i', '', trim((string) preg_replace('/\([^)]*\)/', '', $origHdr))));
                foreach ($sortedPeriods as $sIdx => $sp) {
                    if ($sp['label'] === ($cleanLbl !== '' ? $cleanLbl : (string) $oldPNo)) {
                        $rawOrderToSortedIdx[$sheetCol] = $sIdx + 1;
                        break;
                    }
                }
                if (!isset($rawOrderToSortedIdx[$sheetCol])) {
                    $rawOrderToSortedIdx[$sheetCol] = $oldPNo;
                }
            }

            $slots = [];
            for ($r = 1; $r < count($rows); $r++) {
                $row = $rows[$r];
                $dayRaw = strtolower(trim((string) ($row[0] ?? '')));
                $day = $validDays[$dayRaw] ?? null;
                if (!$day) continue;

                foreach ($rawOrderToSortedIdx as $sheetCol => $mappedPNo) {
                    $cellVal = trim((string) ($row[$sheetCol] ?? ''));
                    if (
                        $cellVal === '' ||
                        strtoupper($cellVal) === 'ISTIRAHAT' ||
                        strtolower(preg_replace('/\s+/', ' ', $cellVal)) === 'mapel | nama guru' ||
                        strtolower(preg_replace('/\s+/', ' ', $cellVal)) === 'mapel | kode guru'
                    ) {
                        continue;
                    }

                    $parts = explode('|', $cellVal, 2);
                    $mapel = trim($parts[0] ?? '');
                    $guruRaw = trim($parts[1] ?? '');
                    if ($mapel === '') continue;

                    $subjMatch = $subjects->first(fn ($s) => strcasecmp(trim($s->name), $mapel) === 0);
                    $tchMatch = $guruRaw !== '' ? ($matchTeacherByCode($guruRaw) ?? $teachers->first(fn ($t) => strcasecmp(trim($t->name), $guruRaw) === 0)) : null;
                    if ($guruRaw !== '' && !$tchMatch) {
                        $warnings[] = "{$day}, Jam {$mappedPNo}: Kode guru \"{$guruRaw}\" tidak ditemukan di database.";
                    }

                    $slots[] = [
                        'uid' => 'imp-m-' . $r . '-' . $sheetCol . '-' . substr(md5($day . $mappedPNo . $mapel), 0, 5),
                        'day_of_week' => $day,
                        'start_period' => $mappedPNo,
                        'end_period' => $mappedPNo,
                        'subject_id' => $subjMatch ? (int) $subjMatch->id : null,
                        'custom_label' => $subjMatch ? '' : $mapel,
                        'subject_label' => $subjMatch ? $subjMatch->name : $mapel,
                        'teacher_id' => $tchMatch ? (int) $tchMatch->id : null,
                        'teacher_name' => $tchMatch ? $tchMatch->name : '',
                        'teacher_code' => $tchMatch ? '' : ($guruRaw !== '' ? strtoupper(Str::substr($guruRaw, 0, 10)) : ''),
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'format' => 'matrix',
                'columns' => $columns,
                'slots' => $slots,
                'summary' => [
                    'period_count' => count($sortedPeriods),
                    'break_count' => count($columns) - count($sortedPeriods),
                    'lesson_count' => count($slots),
                    'warning_count' => count($warnings),
                ],
                'warnings' => $warnings,
            ]);
        }

        // Fallback: legacy flat row format (tipe, hari, label_jam, jam_mulai, jam_selesai, mata_pelajaran, guru_pengampu)
        $header = array_map(fn ($h) => strtolower(trim(str_replace([' ', '-'], '_', $h))), $rows[0]);
        $colIdx = function (array $candidates) use ($header) {
            foreach ($candidates as $cand) {
                $pos = array_search($cand, $header, true);
                if ($pos !== false) return $pos;
            }
            return -1;
        };

        $iTipe = $colIdx(['tipe', 'type', 'jenis']);
        $iHari = $colIdx(['hari', 'day', 'day_of_week']);
        $iLabel = $colIdx(['label_jam', 'jam', 'label', 'nama_jam']);
        $iStart = $colIdx(['jam_mulai', 'mulai', 'start_time', 'start']);
        $iEnd = $colIdx(['jam_selesai', 'selesai', 'end_time', 'end']);
        $iMapel = $colIdx(['mata_pelajaran', 'mapel', 'subject', 'kegiatan']);
        $iGuru = $colIdx(['guru_pengampu', 'guru', 'teacher', 'kode_guru']);

        if ($iTipe < 0 || $iStart < 0 || $iEnd < 0) {
            return response()->json([
                'success' => false,
                'message' => 'Format file tidak sesuai. Gunakan template matriks Excel (.xlsx) resmi dengan kolom Hari di kolom A dan jam pelajaran/ISTIRAHAT di baris 1.',
            ], 422);
        }

        $normTime = function (string $t): string {
            $t = str_replace('.', ':', trim($t));
            if (preg_match('/^(\d{1,2}):(\d{2})/', $t, $m)) {
                return str_pad($m[1], 2, '0', STR_PAD_LEFT) . ':' . $m[2];
            }
            return '';
        };

        $colMap = []; // key => col obj
        $rawLessons = [];
        $warnings = [];
        $breakCount = 0;

        for ($r = 1; $r < count($rows); $r++) {
            $row = $rows[$r];
            $tipe = strtolower(trim($row[$iTipe] ?? ''));
            $start = $normTime((string) ($row[$iStart] ?? ''));
            $end = $normTime((string) ($row[$iEnd] ?? ''));
            $label = trim((string) ($iLabel >= 0 ? ($row[$iLabel] ?? '') : ''));

            if ($start === '' || $end === '' || $end <= $start) {
                $warnings[] = "Baris " . ($r + 1) . ": waktu mulai/selesai tidak valid dilewati.";
                continue;
            }

            if ($tipe === 'istirahat' || $tipe === 'break') {
                $key = "break|{$start}|{$end}";
                if (!isset($colMap[$key])) {
                    $colMap[$key] = [
                        'id' => 'imp-b-' . (++$breakCount) . '-' . str_replace(':', '', $start),
                        'type' => 'break',
                        'label' => $label !== '' ? $label : "ISTIRAHAT {$breakCount}",
                        'start' => $start,
                        'end' => $end,
                    ];
                }
                continue;
            }

            if ($tipe === 'pelajaran' || $tipe === 'lesson' || $tipe === '') {
                $key = "period|{$start}|{$end}";
                if (!isset($colMap[$key])) {
                    $colMap[$key] = [
                        'id' => 'imp-p-' . str_replace(':', '', $start) . '-' . str_replace(':', '', $end),
                        'type' => 'period',
                        'label' => $label !== '' ? $label : (string) (count(array_filter($colMap, fn ($c) => $c['type'] === 'period')) + 1),
                        'start' => $start,
                        'end' => $end,
                    ];
                }

                $dayRaw = strtolower(trim((string) ($iHari >= 0 ? ($row[$iHari] ?? '') : '')));
                $day = $validDays[$dayRaw] ?? null;
                $mapel = trim((string) ($iMapel >= 0 ? ($row[$iMapel] ?? '') : ''));
                $guruRaw = trim((string) ($iGuru >= 0 ? ($row[$iGuru] ?? '') : ''));

                if ($day && $mapel !== '') {
                    $rawLessons[] = [
                        'col_key' => $key,
                        'day_of_week' => $day,
                        'mapel' => $mapel,
                        'guru' => $guruRaw,
                    ];
                } elseif ($mapel !== '' && !$day) {
                    $warnings[] = "Baris " . ($r + 1) . ": hari '{$dayRaw}' tidak dikenali (gunakan Senin–Jumat).";
                }
            }
        }

        $columns = array_values($colMap);
        usort($columns, fn ($a, $b) => strcmp($a['start'], $b['start']));
        $periodCols = array_values(array_filter($columns, fn ($c) => $c['type'] === 'period'));
        $periodKeyToIdx = [];
        foreach ($periodCols as $idx => $pc) {
            $periodKeyToIdx["period|{$pc['start']}|{$pc['end']}"] = $idx + 1;
        }

        $slots = [];
        foreach ($rawLessons as $idx => $ls) {
            $pNo = $periodKeyToIdx[$ls['col_key']] ?? null;
            if (!$pNo) continue;

            $subjMatch = $subjects->first(fn ($s) => strcasecmp(trim($s->name), $ls['mapel']) === 0);
            $tchMatch = $ls['guru'] !== ''
                ? $teachers->first(fn ($t) => strcasecmp(trim($t->name), $ls['guru']) === 0 || strcasecmp(trim($t->username), $ls['guru']) === 0 || stripos($t->name, $ls['guru']) !== false)
                : null;

            $slots[] = [
                'uid' => 'imp-sl-' . $idx . '-' . substr(md5($ls['day_of_week'] . $pNo . $ls['mapel']), 0, 5),
                'day_of_week' => $ls['day_of_week'],
                'start_period' => $pNo,
                'end_period' => $pNo,
                'subject_id' => $subjMatch ? (int) $subjMatch->id : null,
                'custom_label' => $subjMatch ? '' : $ls['mapel'],
                'subject_label' => $subjMatch ? $subjMatch->name : $ls['mapel'],
                'teacher_id' => $tchMatch ? (int) $tchMatch->id : null,
                'teacher_name' => $tchMatch ? $tchMatch->name : '',
                'teacher_code' => $tchMatch ? '' : ($ls['guru'] !== '' ? strtoupper(Str::substr($ls['guru'], 0, 10)) : ''),
            ];
        }

        return response()->json([
            'success' => true,
            'columns' => $columns,
            'slots' => $slots,
            'summary' => [
                'period_count' => count($periodCols),
                'break_count' => count($columns) - count($periodCols),
                'lesson_count' => count($slots),
                'warning_count' => count($warnings),
            ],
            'warnings' => array_slice($warnings, 0, 5),
        ]);
    }

    public function updateClass(Request $request, int $classId): JsonResponse
    {
        $cls = DB::table('class_groups')->where('id', $classId)->first();
        if (!$cls) {
            return response()->json(['success' => false, 'message' => 'Kelas tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:80',
            'capacity' => 'nullable|integer|min:1|max:60',
            'grade_level_id' => 'required|integer|exists:grade_levels,id',
            'concentration_id' => 'required|integer|exists:concentrations,id',
        ]);

        $newCode = strtoupper(Str::slug($validated['name']));
        $exists = DB::table('class_groups')
            ->where('code', $newCode)
            ->where('id', '!=', $classId)
            ->exists();
        if ($exists) {
            return response()->json(['success' => false, 'message' => "Nama kelas '{$validated['name']}' sudah digunakan."], 422);
        }

        DB::table('class_groups')->where('id', $classId)->update([
            'name' => trim($validated['name']),
            'code' => $newCode,
            'capacity' => $validated['capacity'] ?? $cls->capacity,
            'grade_level_id' => $validated['grade_level_id'],
            'concentration_id' => $validated['concentration_id'],
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'slug' => Str::slug($validated['name']),
            'message' => "Info kelas \"{$validated['name']}\" berhasil diperbarui.",
        ]);
    }

    public function moveStudents(Request $request, int $classId): JsonResponse
    {
        $validated = $request->validate([
            'student_ids' => 'required|array|min:1',
            'student_ids.*' => 'integer|exists:users,id',
            'target_class_id' => 'required|integer|exists:class_groups,id',
        ]);

        $targetClass = DB::table('class_groups')->where('id', $validated['target_class_id'])->first();
        if (!$targetClass || (int) $targetClass->id === $classId) {
            return response()->json(['success' => false, 'message' => 'Pilih kelas tujuan yang berbeda.'], 422);
        }

        $yearId = DB::table('academic_years')->where('is_current', 1)->value('id')
            ?? DB::table('academic_years')->value('id');
        $now = now();

        foreach ($validated['student_ids'] as $sid) {
            DB::table('student_enrollments')
                ->where('student_user_id', $sid)
                ->where('academic_year_id', '!=', $yearId)
                ->where('status', 'active')
                ->update(['status' => 'transferred', 'ended_on' => $now->toDateString(), 'updated_at' => $now]);

            $existing = DB::table('student_enrollments')
                ->where('student_user_id', $sid)
                ->where('academic_year_id', $yearId)
                ->first();

            if ($existing) {
                DB::table('student_enrollments')
                    ->where('id', $existing->id)
                    ->update([
                        'class_group_id' => $targetClass->id,
                        'status' => 'active',
                        'enrolled_on' => $now->toDateString(),
                        'ended_on' => null,
                        'updated_at' => $now,
                    ]);
            } else {
                DB::table('student_enrollments')->insert([
                    'student_user_id' => $sid,
                    'academic_year_id' => $yearId,
                    'class_group_id' => $targetClass->id,
                    'status' => 'active',
                    'enrolled_on' => $now->toDateString(),
                    'ended_on' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => count($validated['student_ids']) . " siswa berhasil dipindahkan ke kelas {$targetClass->name}.",
        ]);
    }

    public function downloadClassTemplate()
    {
        $grades = DB::table('grade_levels')->where('is_active', 1)->orderBy('sort_order')->pluck('code')->all();
        $majors = DB::table('concentrations')->where('is_active', 1)->orderBy('name')->get(['code', 'name']);
        $majorGuide = $majors->map(fn ($m) => "{$m->code} ({$m->name})")->implode(', ');
        $sampleMajor = $majors->first()?->code ?? 'RPL';
        $sampleMajor2 = $majors->skip(1)->first()?->code ?? $sampleMajor;

        $headers = ['nama_kelas', 'tingkat', 'jurusan', 'kapasitas', 'wali_kelas'];
        $rows = [
            ['X RPL 2', 'X', $sampleMajor, '36', ''],
            ['XI ' . $sampleMajor2 . ' 1', 'XI', $sampleMajor2, '36', ''],
        ];
        $guideRows = [
            ['Kolom', 'Wajib', 'Keterangan'],
            ['nama_kelas', 'Ya', 'Nama rombel/kelas unik (contoh: X RPL 2, XI TJKT 1).'],
            ['tingkat', 'Ya', 'Kode atau nama tingkat: ' . (count($grades) > 0 ? implode(', ', $grades) : 'X, XI, XII')],
            ['jurusan', 'Ya', 'Kode atau nama jurusan: ' . ($majorGuide ?: 'RPL, TJKT, TE, TP, TO, TM')],
            ['kapasitas', 'Opsional', 'Jumlah maksimal siswa (angka 1-60, default 36).'],
            ['wali_kelas', 'Opsional', 'Username atau nama lengkap guru wali kelas (harus sudah terdaftar di Manajemen Akun).'],
        ];

        $bin = $this->buildSimpleClassXlsx(
            'Data Kelas',
            $headers,
            $rows,
            [22, 14, 20, 14, 28],
            $guideRows
        );

        return response($bin, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="template-impor-kelas.xlsx"',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    public function exportClasses(Request $request)
    {
        $data = $this->index()->getData(true);
        $list = $data['classes'] ?? [];
        $gradeFilter = trim((string) $request->query('grade_level_id', 'all'));
        $majorFilter = trim((string) $request->query('concentration_id', 'all'));
        $q = strtolower(trim((string) $request->query('q', '')));

        $filtered = array_values(array_filter($list, function ($c) use ($gradeFilter, $majorFilter, $q) {
            if ($gradeFilter !== 'all' && $gradeFilter !== '' && (string) ($c['grade_level_id'] ?? '') !== $gradeFilter) {
                return false;
            }
            if ($majorFilter !== 'all' && $majorFilter !== '' && (string) ($c['concentration_id'] ?? '') !== $majorFilter) {
                return false;
            }
            if ($q !== '') {
                $hay = strtolower(($c['name'] ?? '') . ' ' . ($c['major_name'] ?? '') . ' ' . ($c['homeroom_teacher_name'] ?? ''));
                if (!str_contains($hay, $q)) return false;
            }
            return true;
        }));

        $headers = ['No', 'Nama Kelas', 'Tingkat', 'Kode Jurusan', 'Jurusan', 'Wali Kelas', 'Jumlah Siswa', 'Kapasitas', 'Sesi Jadwal', 'Paket Jadwal'];
        $rows = [];
        foreach ($filtered as $idx => $c) {
            $rows[] = [
                $idx + 1,
                $c['name'] ?? '-',
                $c['grade_code'] ?? '-',
                $c['major_code'] ?? '-',
                $c['major_name'] ?? '-',
                $c['homeroom_teacher_name'] ?? 'Belum diatur',
                (int) ($c['student_count'] ?? 0),
                (int) ($c['capacity'] ?? 36),
                (int) ($c['schedule_count'] ?? 0) . ' Sesi',
                $c['timetable_package_name'] ?? '-',
            ];
        }

        $bin = $this->buildSimpleClassXlsx(
            'Data Kelas',
            $headers,
            $rows,
            [8, 18, 12, 14, 28, 26, 14, 12, 14, 22]
        );

        return response($bin, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="ekspor-kelas-jurusan-' . now()->format('Ymd-His') . '.xlsx"',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    public function previewClassImport(Request $request): JsonResponse
    {
        $request->validate([
            'file' => 'required|file|max:5120',
        ]);

        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, ['xlsx', 'csv', 'txt'], true)) {
            return response()->json(['success' => false, 'message' => 'Format file harus .xlsx atau .csv.'], 422);
        }

        $rows = $this->parseSimpleClassSpreadsheet($file->getRealPath(), $ext);
        if (count($rows) < 2) {
            return response()->json(['success' => false, 'message' => 'File kosong atau hanya berisi header.'], 422);
        }

        $header = array_map(fn ($h) => strtolower(trim(preg_replace('/\x{FEFF}/u', '', (string) $h))), $rows[0]);
        $parsedRows = [];
        foreach (array_slice($rows, 1) as $idx => $raw) {
            $lineNo = $idx + 2;
            $nonEmpty = array_filter($raw, fn ($v) => trim((string) $v) !== '');
            if (empty($nonEmpty)) continue;

            $assoc = ['line' => $lineNo];
            foreach ($header as $colIdx => $colName) {
                $assoc[$colName] = trim((string) ($raw[$colIdx] ?? ''));
            }
            $parsedRows[] = $assoc;
        }

        if (empty($parsedRows)) {
            return response()->json(['success' => false, 'message' => 'Tidak ada baris data kelas yang dapat diproses.'], 422);
        }

        $validation = \App\Services\AdminImportValidator::validateClassRows($parsedRows);

        return response()->json([
            'success' => true,
            'has_errors' => count($validation['invalid_rows']) > 0,
            'total_rows' => count($validation['valid_rows']) + count($validation['invalid_rows']),
            'valid_count' => count($validation['valid_rows']),
            'invalid_count' => count($validation['invalid_rows']),
            'valid_rows' => $validation['valid_rows'],
            'invalid_rows' => $validation['invalid_rows'],
            'errors' => $validation['errors'],
        ]);
    }

    public function executeClassImport(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'rows' => 'required|array|min:1',
        ]);

        $yearId = DB::table('academic_years')->where('is_current', 1)->value('id')
            ?? DB::table('academic_years')->value('id');
        $now = now();

        DB::beginTransaction();
        try {
            $validation = \App\Services\AdminImportValidator::validateClassRows($validated['rows']);
            if (count($validation['invalid_rows']) > 0 || empty($validation['valid_rows'])) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Impor kelas dibatalkan (All-or-Nothing). Perbaiki kesalahan berikut:',
                    'errors' => $validation['errors'],
                    'invalid_rows' => $validation['invalid_rows'],
                ], 422);
            }

            $imported = 0;
            foreach ($validation['valid_rows'] as $row) {
                $classId = DB::table('class_groups')->insertGetId([
                    'academic_year_id' => $yearId,
                    'grade_level_id' => (int) $row['grade_level_id'],
                    'concentration_id' => (int) $row['concentration_id'],
                    'code' => $row['code'],
                    'name' => $row['name'],
                    'capacity' => max(1, min(60, (int) $row['capacity'])),
                    'status' => 'active',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                if (!empty($row['homeroom_teacher_id'])) {
                    DB::table('class_group_homeroom_assignments')->insert([
                        'class_group_id' => $classId,
                        'teacher_user_id' => (int) $row['homeroom_teacher_id'],
                        'assigned_by' => Auth::id(),
                        'starts_on' => $now->toDateString(),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }

                $imported++;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "{$imported} kelas berhasil diimpor.",
                'imported_count' => $imported,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Impor kelas dibatalkan karena kesalahan: ' . $e->getMessage(),
                'errors' => [$e->getMessage()],
            ], 422);
        }
    }

    private function buildSimpleClassXlsx(string $sheetTitle, array $headers, array $rows, array $widths, ?array $guideRows = null): string
    {
        $esc = fn ($v) => htmlspecialchars((string) $v, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $colLetter = function ($idx) {
            $s = '';
            $idx++;
            while ($idx > 0) {
                $m = ($idx - 1) % 26;
                $s = chr(65 + $m) . $s;
                $idx = intdiv($idx - $m - 1, 26);
            }
            return $s;
        };

        $buildSheet = function ($h, $rList, $wList) use ($esc, $colLetter) {
            $colsXml = '<cols>';
            foreach ($h as $i => $_) {
                $w = $wList[$i] ?? 20;
                $colsXml .= '<col min="' . ($i + 1) . '" max="' . ($i + 1) . '" width="' . $w . '" customWidth="1"/>';
            }
            $colsXml .= '</cols>';

            $xmlRows = [];
            $hCells = [];
            foreach ($h as $i => $val) {
                $hCells[] = '<c r="' . $colLetter($i) . '1" t="inlineStr" s="1"><is><t>' . $esc($val) . '</t></is></c>';
            }
            $xmlRows[] = '<row r="1" ht="24" customHeight="1">' . implode('', $hCells) . '</row>';

            foreach ($rList as $rIdx => $rVals) {
                $rNum = $rIdx + 2;
                $cells = [];
                foreach ($rVals as $cIdx => $val) {
                    $cells[] = '<c r="' . $colLetter($cIdx) . $rNum . '" t="inlineStr" s="2"><is><t>' . $esc((string) $val) . '</t></is></c>';
                }
                $xmlRows[] = '<row r="' . $rNum . '" ht="20" customHeight="1">' . implode('', $cells) . '</row>';
            }

            return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">' . $colsXml . '<sheetData>' . implode('', $xmlRows) . '</sheetData></worksheet>';
        };

        $sheet1Xml = $buildSheet($headers, $rows, $widths);
        $hasGuide = !empty($guideRows) && count($guideRows) > 1;
        $sheet2Xml = $hasGuide ? $buildSheet($guideRows[0], array_slice($guideRows, 1), [18, 12, 70]) : null;

        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><fonts count="2"><font><sz val="10"/><name val="Calibri"/></font><font><b/><sz val="10"/><name val="Calibri"/><color rgb="FFFFFFFF"/></font></fonts><fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF2563EB"/></patternFill></fill></fills><borders count="2"><border><left/><right/><top/><bottom/></border><border><left style="thin"><color rgb="FFCBD5E1"/></left><right style="thin"><color rgb="FFCBD5E1"/></right><top style="thin"><color rgb="FFCBD5E1"/></top><bottom style="thin"><color rgb="FFCBD5E1"/></bottom></border></borders><cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="3"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf><xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf></cellXfs></styleSheet>';

        $tmpDir = storage_path('app/private');
        if (!is_dir($tmpDir)) @mkdir($tmpDir, 0775, true);
        $tmpFile = $tmpDir . DIRECTORY_SEPARATOR . 'cls_' . bin2hex(random_bytes(8)) . '.xlsx';
        $zip = new \ZipArchive();
        $zip->open($tmpFile, \ZipArchive::OVERWRITE | \ZipArchive::CREATE);
        $overrides = '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>';
        $sheetsXml = '<sheet name="' . $esc($sheetTitle) . '" sheetId="1" r:id="rId1"/>';
        $wbRels = '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>';

        if ($sheet2Xml) {
            $overrides .= '<Override PartName="/xl/worksheets/sheet2.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
            $sheetsXml .= '<sheet name="Panduan" sheetId="2" r:id="rId3"/>';
            $wbRels .= '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet2.xml"/>';
            $zip->addFromString('xl/worksheets/sheet2.xml', $sheet2Xml);
        }

        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/>' . $overrides . '</Types>');
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets>' . $sheetsXml . '</sheets></workbook>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' . $wbRels . '</Relationships>');
        $zip->addFromString('xl/styles.xml', $stylesXml);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheet1Xml);
        $zip->close();

        $bin = (string) file_get_contents($tmpFile);
        @unlink($tmpFile);
        return $bin;
    }

    private function parseSimpleClassSpreadsheet(string $path, string $ext): array
    {
        if ($ext === 'csv' || $ext === 'txt') {
            $rows = [];
            if (($h = fopen($path, 'r')) !== false) {
                while (($data = fgetcsv($h)) !== false) {
                    $rows[] = $data;
                }
                fclose($h);
            }
            return $rows;
        }

        if (!class_exists(\ZipArchive::class)) return [];
        $zip = new \ZipArchive();
        if ($zip->open($path) !== true) return [];

        $sharedStrings = [];
        if (($ssXml = $zip->getFromName('xl/sharedStrings.xml')) !== false) {
            $sx = @simplexml_load_string($ssXml);
            if ($sx && isset($sx->si)) {
                foreach ($sx->si as $si) {
                    $sharedStrings[] = isset($si->t) ? (string) $si->t : implode('', array_map(fn ($r) => (string) $r->t, iterator_to_array($si->r ?? [])));
                }
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();
        if (!$sheetXml) return [];

        $sx = @simplexml_load_string($sheetXml);
        if (!$sx || !isset($sx->sheetData->row)) return [];

        $colToIdx = function ($ref) {
            $letters = preg_replace('/[^A-Z]/', '', strtoupper((string) $ref));
            $idx = 0;
            for ($i = 0; $i < strlen($letters); $i++) {
                $idx = $idx * 26 + (ord($letters[$i]) - 64);
            }
            return max(0, $idx - 1);
        };

        $rows = [];
        foreach ($sx->sheetData->row as $row) {
            $arr = [];
            foreach ($row->c as $c) {
                $ci = $colToIdx((string) $c['r']);
                $t = (string) ($c['t'] ?? '');
                $val = '';
                if ($t === 's') {
                    $val = $sharedStrings[(int) ($c->v ?? 0)] ?? '';
                } elseif ($t === 'inlineStr') {
                    $val = (string) ($c->is->t ?? '');
                } else {
                    $val = (string) ($c->v ?? '');
                }
                $arr[$ci] = $val;
            }
            if (!empty($arr)) {
                $max = max(array_keys($arr));
                $line = [];
                for ($i = 0; $i <= $max; $i++) {
                    $line[] = $arr[$i] ?? '';
                }
                $rows[] = $line;
            }
        }
        return $rows;
    }
}
