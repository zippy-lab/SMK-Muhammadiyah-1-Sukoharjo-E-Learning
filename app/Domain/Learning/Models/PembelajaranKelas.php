<?php

namespace App\Domain\Learning\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class PembelajaranKelas extends Model
{
    protected $table = 'pembelajaran_kelas';

    protected $fillable = [
        'teacher_course_id',
        'course_client_key',
        'course_slug',
        'course_title',
        'class_code',
        'status',
        'release_mode',
        'available_from',
        'schedule_label',
        'created_by',
    ];

    protected $casts = [
        'teacher_course_id' => 'integer',
        'available_from' => 'datetime',
        'created_by' => 'integer',
    ];

    /**
     * Aturan akses permanen:
     * Terkunci sebelum available_from, terbuka saat available_from tercapai,
     * dan tetap terbuka seterusnya setelah lewat jadwal.
     */
    public function isUnlocked(?Carbon $referenceTime = null): bool
    {
        if ($this->status === 'Draf') {
            return false;
        }
        if ($this->available_from === null) {
            return true;
        }
        $now = $referenceTime ?: now();
        return $now->greaterThanOrEqualTo($this->available_from);
    }

    /**
     * Hitung daftar sesi jadwal pelajaran terdekat berikutnya untuk suatu kelas.
     */
    public static function resolveWeeklySessionsForClass(string $classCode, ?Carbon $referenceTime = null): array
    {
        $schedules = [
            'X RPL 1' => [
                ['dayIndex' => 1, 'dayName' => 'Senin', 'start' => '07:30', 'end' => '10:00', 'label' => 'Senin, 07.30 WIB'],
                ['dayIndex' => 3, 'dayName' => 'Rabu', 'start' => '09:30', 'end' => '12:00', 'label' => 'Rabu, 09.30 WIB'],
            ],
            'XI TKJ 2' => [
                ['dayIndex' => 2, 'dayName' => 'Selasa', 'start' => '08:00', 'end' => '11:30', 'label' => 'Selasa, 08.00 WIB'],
            ],
            'XII RPL 2' => [
                ['dayIndex' => 3, 'dayName' => 'Rabu', 'start' => '09:30', 'end' => '12:00', 'label' => 'Rabu, 09.30 WIB'],
            ],
            'X DKV 1' => [
                ['dayIndex' => 4, 'dayName' => 'Kamis', 'start' => '07:30', 'end' => '10:00', 'label' => 'Kamis, 07.30 WIB'],
            ],
        ];

        $slots = $schedules[$classCode] ?? $schedules['X RPL 1'];
        $now = ($referenceTime ?: now())->copy()->timezone(config('app.timezone', 'Asia/Jakarta'));
        $currentDayIso = (int) $now->dayOfWeekIso;

        $candidates = [];
        foreach ($slots as $cfg) {
            $daysAhead = ($cfg['dayIndex'] - $currentDayIso + 7) % 7;
            [$sh, $sm] = array_map('intval', explode(':', $cfg['start']));
            [$eh, $em] = array_map('intval', explode(':', $cfg['end']));

            $candidate = $now->copy()->addDays($daysAhead)->setTime($sh, $sm, 0);
            $candidateEnd = $now->copy()->addDays($daysAhead)->setTime($eh, $em, 0);

            if ($daysAhead === 0 && $now->greaterThan($candidateEnd)) {
                $candidate->addWeek();
            }

            $candidates[] = [
                'available_from' => $candidate,
                'schedule_label' => $cfg['label'],
            ];
        }

        usort($candidates, fn ($a, $b) => $a['available_from']->timestamp <=> $b['available_from']->timestamp);
        return $candidates;
    }

    /**
     * Hitung jadwal pelajaran terdekat berikutnya untuk suatu kelas.
     */
    public static function resolveNextScheduleForClass(string $classCode, ?Carbon $referenceTime = null, int $sessionIndex = 0): array
    {
        $candidates = static::resolveWeeklySessionsForClass($classCode, $referenceTime);
        return $candidates[$sessionIndex] ?? $candidates[0];
    }
}
