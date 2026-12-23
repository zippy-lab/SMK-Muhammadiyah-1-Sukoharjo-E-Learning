<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TeacherScheduleDateService
{
    private const DAY_MAP = [
        'Senin' => 1,
        'Selasa' => 2,
        'Rabu' => 3,
        'Kamis' => 4,
        'Jumat' => 5,
        'Sabtu' => 6,
        'Minggu' => 7,
    ];

    private const DAY_NAMES = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    private const MONTH_SHORT = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'Mei',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Agu',
        9 => 'Sep',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des',
    ];

    /**
     * Generate valid teaching dates (16 weeks ahead) grouped by class_code
     * based on the teacher's active slots in class_schedules.
     */
    public static function getScheduleDatesForTeacher(?int $teacherUserId, int $weeks = 16): array
    {
        if (!$teacherUserId || !Schema::hasTable('class_schedules')) {
            return [];
        }

        $tz = config('app.timezone', 'Asia/Jakarta');
        $now = now()->timezone($tz);
        $today = $now->copy()->startOfDay();
        $endDate = $today->copy()->startOfWeek(Carbon::MONDAY)->addWeeks($weeks);

        $rows = DB::table('class_schedules as cs')
            ->join('class_groups as cg', 'cg.id', '=', 'cs.class_id')
            ->leftJoin('subjects as s', 's.id', '=', 'cs.subject_id')
            ->where('cs.teacher_id', $teacherUserId)
            ->select(
                'cs.class_id',
                'cg.name as class_name',
                'cg.code as class_code',
                'cs.subject_id',
                's.name as subject_name',
                'cs.day_of_week',
                'cs.start_time',
                'cs.end_time'
            )
            ->orderBy('cs.start_time')
            ->get();

        // Collect already-used dates per class_code from pembelajaran_kelas
        $usedByClass = [];
        if (Schema::hasTable('pembelajaran_kelas')) {
            $usedRows = DB::table('pembelajaran_kelas')
                ->whereNotNull('available_from')
                ->where('status', '!=', 'Draf')
                ->select('class_code', 'available_from', 'course_client_key')
                ->get();

            foreach ($usedRows as $ur) {
                $cc = trim((string) $ur->class_code);
                $dStr = Carbon::parse($ur->available_from, $tz)->format('Y-m-d');
                $usedByClass[$cc][$dStr][] = (string) $ur->course_client_key;
            }
        }

        // Group schedule slots by class_name (display code)
        $slotsByClass = [];
        foreach ($rows as $row) {
            $className = trim((string) ($row->class_name ?: $row->class_code));
            if ($className === '') {
                continue;
            }
            $dayIso = self::DAY_MAP[trim((string) $row->day_of_week)] ?? null;
            if (!$dayIso) {
                continue;
            }
            $start = substr((string) $row->start_time, 0, 5);
            $end = substr((string) $row->end_time, 0, 5);

            $slotsByClass[$className][] = [
                'class_id' => (int) $row->class_id,
                'subject_id' => $row->subject_id ? (int) $row->subject_id : null,
                'subject_name' => (string) ($row->subject_name ?? ''),
                'day_iso' => $dayIso,
                'day_name' => self::DAY_NAMES[$dayIso],
                'start_time' => $start,
                'end_time' => $end,
            ];
        }

        $result = [];
        foreach ($slotsByClass as $className => $slots) {
            $dates = [];
            $cursor = $today->copy();

            while ($cursor->lte($endDate)) {
                $iso = (int) $cursor->dayOfWeekIso;
                foreach ($slots as $slot) {
                    if ($slot['day_iso'] !== $iso) {
                        continue;
                    }

                    $dateStr = $cursor->format('Y-m-d');
                    $availableFrom = $dateStr . ' ' . $slot['start_time'] . ':00';
                    $isToday = $cursor->isSameDay($today);
                    $dateLabel = $cursor->format('d') . ' ' . (self::MONTH_SHORT[(int) $cursor->format('n')] ?? $cursor->format('M')) . ' ' . $cursor->format('Y');
                    $prefix = $isToday ? 'Hari Ini • ' : '';

                    $dates[] = [
                        'date' => $dateStr,
                        'day_name' => $slot['day_name'],
                        'date_label' => $dateLabel,
                        'start_time' => $slot['start_time'],
                        'end_time' => $slot['end_time'],
                        'available_from' => $availableFrom,
                        'display_label' => "{$prefix}{$slot['day_name']}, {$dateLabel} ({$slot['start_time']} - {$slot['end_time']} WIB)",
                        'short_label' => "{$slot['day_name']}, {$dateLabel} • {$slot['start_time']} WIB",
                        'is_today' => $isToday,
                        'is_used' => !empty($usedByClass[$className][$dateStr] ?? []),
                        'used_by_keys' => array_values(array_unique($usedByClass[$className][$dateStr] ?? [])),
                        'subject_id' => $slot['subject_id'],
                        'subject_name' => $slot['subject_name'],
                    ];
                }
                $cursor->addDay();
            }

            usort($dates, fn ($a, $b) => strcmp($a['available_from'], $b['available_from']));
            $result[$className] = $dates;
        }

        return $result;
    }

    /**
     * Validate that a selected date (YYYY-MM-DD) matches one of the teacher's
     * active class_schedules slots for the given class code.
     */
    public static function validateDateForTeacher(int $teacherUserId, string $classCode, string $selectedDate, ?string $preferredStartTime = null): ?array
    {
        if (!Schema::hasTable('class_schedules')) {
            return null;
        }

        $tz = config('app.timezone', 'Asia/Jakarta');
        try {
            $carbonDate = Carbon::parse($selectedDate, $tz)->startOfDay();
        } catch (\Throwable $e) {
            return null;
        }

        $dayIso = (int) $carbonDate->dayOfWeekIso;
        $dayName = self::DAY_NAMES[$dayIso] ?? null;
        if (!$dayName) {
            return null;
        }

        $normTarget = strtoupper(preg_replace('/\s+/', '', trim($classCode)));

        $rows = DB::table('class_schedules as cs')
            ->join('class_groups as cg', 'cg.id', '=', 'cs.class_id')
            ->where('cs.teacher_id', $teacherUserId)
            ->where('cs.day_of_week', $dayName)
            ->select('cg.name as class_name', 'cg.code as class_code', 'cs.start_time', 'cs.end_time')
            ->orderBy('cs.start_time')
            ->get();

        $matching = $rows->filter(function ($r) use ($normTarget) {
            $n1 = strtoupper(preg_replace('/\s+/', '', trim((string) $r->class_name)));
            $n2 = strtoupper(preg_replace('/\s+/', '', trim((string) $r->class_code)));
            return $n1 === $normTarget || $n2 === $normTarget;
        })->values();

        if ($matching->isEmpty()) {
            return null;
        }

        $chosen = $matching->first();
        if ($preferredStartTime) {
            $pref = substr(trim($preferredStartTime), 0, 5);
            $exact = $matching->first(fn ($r) => substr((string) $r->start_time, 0, 5) === $pref);
            if ($exact) {
                $chosen = $exact;
            }
        }

        $start = substr((string) $chosen->start_time, 0, 5);
        $end = substr((string) $chosen->end_time, 0, 5);
        $dateStr = $carbonDate->format('Y-m-d');
        $availableFrom = Carbon::parse($dateStr . ' ' . $start . ':00', $tz);
        $dateLabel = $carbonDate->format('d') . ' ' . (self::MONTH_SHORT[(int) $carbonDate->format('n')] ?? $carbonDate->format('M')) . ' ' . $carbonDate->format('Y');

        return [
            'date' => $dateStr,
            'day_name' => $dayName,
            'start_time' => $start,
            'end_time' => $end,
            'available_from' => $availableFrom,
            'schedule_label' => "{$dayName}, {$dateLabel} • {$start} WIB",
        ];
    }
}
