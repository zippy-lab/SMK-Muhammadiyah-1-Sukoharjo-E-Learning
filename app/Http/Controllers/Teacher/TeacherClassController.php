<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class TeacherClassController extends Controller
{
    /**
     * Single source of truth: active `class_schedules` applied to classes
     * (automatically mirrored to `teaching_assignments`).
     */
    public function index(): JsonResponse
    {
        $teacherId = (int) Auth::id();

        $schedulesRaw = Schema::hasTable('class_schedules')
            ? DB::table('class_schedules')
                ->join('class_groups', 'class_groups.id', '=', 'class_schedules.class_id')
                ->join('subjects', 'subjects.id', '=', 'class_schedules.subject_id')
                ->leftJoin('concentrations', 'concentrations.id', '=', 'class_groups.concentration_id')
                ->where('class_schedules.teacher_id', $teacherId)
                ->select(
                    'class_schedules.*',
                    'class_groups.name as class_name',
                    'class_groups.code as class_code',
                    'concentrations.code as concentration_code',
                    'concentrations.name as concentration_name',
                    'subjects.name as subject_name',
                    'subjects.code as subject_code'
                )
                ->orderByRaw("FIELD(class_schedules.day_of_week, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu')")
                ->orderBy('class_schedules.start_time')
                ->get()
            : collect();

        $classIds = $schedulesRaw->pluck('class_id')->unique()->values()->all();

        $studentsByClass = (!empty($classIds) && Schema::hasTable('student_enrollments'))
            ? DB::table('student_enrollments')
                ->join('users', 'users.id', '=', 'student_enrollments.student_user_id')
                ->whereIn('student_enrollments.class_group_id', $classIds)
                ->where('student_enrollments.status', 'active')
                ->select('student_enrollments.class_group_id', 'users.id', 'users.name', 'users.username')
                ->orderBy('users.name')
                ->get()
                ->groupBy('class_group_id')
            : collect();

        $classes = $schedulesRaw->groupBy('class_id')->map(function ($group) use ($studentsByClass) {
            $first = $group->first();
            $stList = ($studentsByClass->get($first->class_id) ?? collect())->values();
            $subjects = $group->unique('subject_id')->map(fn ($g) => [
                'id' => (int) $g->subject_id,
                'code' => $g->subject_code,
                'name' => $g->subject_name,
            ])->values();

            $daysSummary = $group->pluck('day_of_week')->unique()->values()->implode(', ');
            $firstTime = substr((string) $first->start_time, 0, 5) . ' - ' . substr((string) $first->end_time, 0, 5);
            $courseCount = Schema::hasTable('pembelajaran_kelas')
                ? DB::table('pembelajaran_kelas')->where('class_code', $first->class_name)->where('status', 'Terbit')->count()
                : 0;

            return [
                'id' => (int) $first->class_id,
                'code' => $first->class_code,
                'slug' => Str::slug($first->class_name),
                'name' => $first->class_name,
                'concentration_code' => $first->concentration_code ?? '-',
                'concentration_name' => $first->concentration_name ?? ($first->concentration_code ?? 'Kejuruan'),
                'student_count' => $stList->count(),
                'students' => $stList,
                'subjects' => $subjects,
                'schedule_label' => $daysSummary ?: 'Sesuai Jadwal',
                'first_time' => $firstTime,
                'modules_count' => $courseCount,
                'manage_url' => url('/guru/kelas/' . Str::slug($first->class_name) . '/pembelajaran'),
            ];
        })->values();

        $schedules = $schedulesRaw->map(fn ($sc) => [
            'id' => (int) $sc->id,
            'class_id' => (int) $sc->class_id,
            'class_name' => $sc->class_name,
            'class_slug' => Str::slug($sc->class_name),
            'subject_id' => (int) $sc->subject_id,
            'subject_name' => $sc->subject_name,
            'day_of_week' => $sc->day_of_week,
            'start_time' => substr((string) $sc->start_time, 0, 5),
            'end_time' => substr((string) $sc->end_time, 0, 5),
            'manage_url' => url('/guru/kelas/' . Str::slug($sc->class_name) . '/pembelajaran'),
        ])->values();

        return response()->json([
            'success' => true,
            'classes' => $classes,
            'schedules' => $schedules,
        ]);
    }
}
