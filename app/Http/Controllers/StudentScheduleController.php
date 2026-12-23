<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class StudentScheduleController extends Controller
{
    public static function getForStudent(?int $studentUserId): array
    {
        $daysOrder = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $dayMap = [
            0 => 'Minggu',
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
        ];
        $todayName = $dayMap[(int) now()->dayOfWeek] ?? 'Senin';

        $settings = Schema::hasTable('school_settings')
            ? DB::table('school_settings')->pluck('value', 'key')->toArray()
            : [];
        $defaultSemesterLabel = 'Semester ' . ($settings['active_semester'] ?? 'Gasal') . ' ' . ($settings['active_academic_year'] ?? '2026/2027');

        $emptyDays = array_map(fn ($d) => ['day' => $d, 'isToday' => $d === $todayName, 'classes' => []], $daysOrder);

        if (!$studentUserId || !Schema::hasTable('student_enrollments') || !Schema::hasTable('class_groups')) {
            return [
                'class_id' => null,
                'class_name' => 'Belum Ada Kelas',
                'package_name' => null,
                'semester_label' => $defaultSemesterLabel,
                'has_schedule' => false,
                'today_name' => $todayName,
                'today_classes' => [],
                'days' => $emptyDays,
            ];
        }

        $enrollment = DB::table('student_enrollments as se')
            ->join('class_groups as cg', 'cg.id', '=', 'se.class_group_id')
            ->where('se.student_user_id', $studentUserId)
            ->where('se.status', 'active')
            ->select('cg.id', 'cg.name', 'cg.code', 'cg.timetable_package_id')
            ->first();

        if (!$enrollment) {
            return [
                'class_id' => null,
                'class_name' => 'Belum Ada Kelas',
                'package_name' => null,
                'semester_label' => $defaultSemesterLabel,
                'has_schedule' => false,
                'today_name' => $todayName,
                'today_classes' => [],
                'days' => $emptyDays,
            ];
        }

        $classId = (int) $enrollment->id;
        $className = $enrollment->name;
        $packageId = $enrollment->timetable_package_id ? (int) $enrollment->timetable_package_id : null;
        $packageName = null;
        $semesterLabel = $defaultSemesterLabel;

        $homeroomTeacher = Schema::hasTable('class_group_homeroom_assignments')
            ? DB::table('class_group_homeroom_assignments as ha')
                ->join('users as u', 'u.id', '=', 'ha.teacher_user_id')
                ->where('ha.class_group_id', $classId)
                ->value('u.name')
            : null;

        $byDay = [];
        foreach ($daysOrder as $d) {
            $byDay[$d] = [];
        }

        $formatTime = function (?string $start, ?string $end): string {
            $s = $start ? str_replace(':', '.', substr($start, 0, 5)) : '07.00';
            $e = $end ? str_replace(':', '.', substr($end, 0, 5)) : '08.00';
            return "{$s} - {$e} WIB";
        };

        $mapSlug = function (string $subjectName): string {
            $lower = mb_strtolower($subjectName);
            if (str_contains($lower, 'bahasa indonesia')) return 'bahasa-indonesia';
            if (str_contains($lower, 'matematika')) return 'matematika-terapan';
            if (str_contains($lower, 'ipas')) return 'projek-ipas';
            if (str_contains($lower, 'pbo') || str_contains($lower, 'java')) return 'pbo-java';
            if (str_contains($lower, 'desain') || str_contains($lower, 'ui')) return 'desain-grafis-ui';
            if (str_contains($lower, 'database')) return 'dasar-database';
            return Str::slug($subjectName) ?: 'matematika-terapan';
        };

        if ($packageId && Schema::hasTable('timetable_slots') && Schema::hasTable('timetable_packages')) {
            $pkg = DB::table('timetable_packages')->where('id', $packageId)->first();
            if ($pkg) {
                $packageName = $pkg->name;
                if (!empty($pkg->semester_label)) {
                    $semesterLabel = $pkg->semester_label;
                }
            }

            $slots = DB::table('timetable_slots as ts')
                ->leftJoin('subjects as s', 's.id', '=', 'ts.subject_id')
                ->leftJoin('users as u', 'u.id', '=', 'ts.teacher_id')
                ->where('ts.package_id', $packageId)
                ->select(
                    'ts.day_of_week',
                    'ts.start_period',
                    'ts.end_period',
                    'ts.start_time',
                    'ts.end_time',
                    'ts.custom_label',
                    'ts.teacher_code',
                    's.name as subject_name',
                    's.category as subject_category',
                    'u.name as teacher_name'
                )
                ->orderBy('ts.start_period')
                ->orderBy('ts.start_time')
                ->get();

            foreach ($slots as $sl) {
                $day = ucfirst(strtolower(trim((string) $sl->day_of_week)));
                if (!isset($byDay[$day])) continue;

                $subj = trim((string) ($sl->subject_name ?: ($sl->custom_label ?: 'Kegiatan Belajar')));
                $isCustom = empty($sl->subject_name);
                $teacher = $sl->teacher_name ?: ($sl->teacher_code ?: ($isCustom ? ($homeroomTeacher ?: 'Wali Kelas') : 'Guru Pengampu'));
                $cat = $sl->subject_category ?: ($isCustom ? 'Kegiatan Kelas' : 'Mata Pelajaran');
                $periodLbl = ((int) $sl->start_period === (int) $sl->end_period)
                    ? "Jam {$sl->start_period}"
                    : "Jam {$sl->start_period}-{$sl->end_period}";

                $byDay[$day][] = [
                    'time' => $formatTime($sl->start_time, $sl->end_time),
                    'subject' => $subj,
                    'slug' => $mapSlug($subj),
                    'teacher' => $teacher,
                    'room' => "Kelas {$className} ({$periodLbl})",
                    'category' => $cat,
                    'is_custom' => $isCustom,
                ];
            }
        } elseif (Schema::hasTable('class_schedules')) {
            $slots = DB::table('class_schedules as cs')
                ->leftJoin('subjects as s', 's.id', '=', 'cs.subject_id')
                ->leftJoin('users as u', 'u.id', '=', 'cs.teacher_id')
                ->where('cs.class_id', $classId)
                ->select('cs.day_of_week', 'cs.start_time', 'cs.end_time', 's.name as subject_name', 's.category as subject_category', 'u.name as teacher_name')
                ->orderBy('cs.start_time')
                ->get();

            foreach ($slots as $sl) {
                $day = ucfirst(strtolower(trim((string) $sl->day_of_week)));
                if (!isset($byDay[$day])) continue;
                $subj = trim((string) ($sl->subject_name ?: 'Mata Pelajaran'));
                $byDay[$day][] = [
                    'time' => $formatTime($sl->start_time, $sl->end_time),
                    'subject' => $subj,
                    'slug' => $mapSlug($subj),
                    'teacher' => $sl->teacher_name ?: 'Guru Pengampu',
                    'room' => "Kelas {$className}",
                    'category' => $sl->subject_category ?: 'Mata Pelajaran',
                    'is_custom' => false,
                ];
            }
        }

        if ($classId && Schema::hasTable('schedule_reschedule_requests')) {
            $replacements = DB::table('schedule_reschedule_requests as srr')
                ->leftJoin('subjects as s', 's.id', '=', 'srr.subject_id')
                ->leftJoin('users as u', 'u.id', '=', 'srr.teacher_id')
                ->where('srr.class_id', $classId)
                ->where('srr.status', 'approved')
                ->where('srr.replacement_date', '>=', \Illuminate\Support\Carbon::now(config('app.timezone', 'Asia/Jakarta'))->subDays(7)->toDateString())
                ->select('srr.*', 's.name as subject_name', 's.category as subject_category', 'u.name as teacher_name')
                ->orderBy('srr.replacement_date')
                ->orderBy('srr.replacement_start_time')
                ->get();

            foreach ($replacements as $rep) {
                $dow = \Illuminate\Support\Carbon::parse($rep->replacement_date)->dayOfWeekIso;
                $repDay = match ($dow) {
                    1 => 'Senin',
                    2 => 'Selasa',
                    3 => 'Rabu',
                    4 => 'Kamis',
                    5 => 'Jumat',
                    6 => 'Sabtu',
                    default => null,
                };
                if (!$repDay || !isset($byDay[$repDay])) {
                    continue;
                }
                $subj = trim((string) ($rep->subject_name ?: 'Mata Pelajaran'));
                $byDay[$repDay][] = [
                    'time' => $formatTime($rep->replacement_start_time, $rep->replacement_end_time),
                    'subject' => $subj,
                    'slug' => $mapSlug($subj),
                    'teacher' => $rep->teacher_name ?: 'Guru Pengampu',
                    'room' => "Kelas {$className}",
                    'category' => 'Jadwal Pengganti',
                    'is_custom' => false,
                    'is_replacement' => true,
                    'replacement_date' => $rep->replacement_date,
                ];
            }
        }

        $days = [];
        $totalSlots = 0;
        foreach ($daysOrder as $d) {
            $classes = $byDay[$d] ?? [];
            $totalSlots += count($classes);
            $days[] = [
                'day' => $d,
                'isToday' => $d === $todayName,
                'classes' => $classes,
            ];
        }

        return [
            'class_id' => $classId,
            'class_name' => $className,
            'package_name' => $packageName,
            'semester_label' => $semesterLabel,
            'has_schedule' => $totalSlots > 0,
            'today_name' => $todayName,
            'today_classes' => $byDay[$todayName] ?? [],
            'days' => $days,
        ];
    }

    public function studentScheduleJson(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => self::getForStudent(Auth::id()),
        ]);
    }
}
