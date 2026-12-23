<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TeacherRescheduleController extends Controller
{
    public const REASON_CATEGORIES = [
        'Dinas Luar',
        'Sakit',
        'Rapat / Kegiatan Sekolah',
        'Keperluan Mendesak',
        'Lainnya',
    ];

    public static function dayNameFromDate(string $dateStr): string
    {
        $dow = Carbon::parse($dateStr)->dayOfWeekIso; // 1=Mon .. 7=Sun
        return match ($dow) {
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            default => 'Minggu',
        };
    }

    public static function nearestDateForDayName(string $dayName): string
    {
        $map = [
            'senin' => 1,
            'selasa' => 2,
            'rabu' => 3,
            'kamis' => 4,
            'jumat' => 5,
            'sabtu' => 6,
            'minggu' => 7,
        ];
        $targetIso = $map[strtolower(trim($dayName))] ?? 1;
        $d = Carbon::now(config('app.timezone', 'Asia/Jakarta'))->startOfDay();
        for ($i = 0; $i < 7; $i++) {
            if ($d->dayOfWeekIso === $targetIso) {
                return $d->format('Y-m-d');
            }
            $d->addDay();
        }
        return Carbon::now(config('app.timezone', 'Asia/Jakarta'))->format('Y-m-d');
    }

    /**
     * Cek bentrok jadwal reguler (class_schedules) maupun jadwal pengganti yang sudah disetujui.
     */
    public static function detectConflicts(
        int $classId,
        int $teacherId,
        string $dateStr,
        string $startTime,
        string $endTime,
        ?int $ignoreRequestId = null
    ): array {
        $conflicts = [];
        $startNorm = strlen($startTime) === 5 ? ($startTime . ':00') : $startTime;
        $endNorm = strlen($endTime) === 5 ? ($endTime . ':00') : $endTime;
        $dayName = self::dayNameFromDate($dateStr);

        if (Schema::hasTable('class_schedules')) {
            $regulars = DB::table('class_schedules as cs')
                ->leftJoin('class_groups as cg', 'cg.id', '=', 'cs.class_id')
                ->leftJoin('subjects as s', 's.id', '=', 'cs.subject_id')
                ->leftJoin('users as u', 'u.id', '=', 'cs.teacher_id')
                ->where('cs.day_of_week', $dayName)
                ->where(function ($q) use ($classId, $teacherId) {
                    $q->where('cs.class_id', $classId)
                        ->orWhere('cs.teacher_id', $teacherId);
                })
                ->where('cs.start_time', '<', $endNorm)
                ->where('cs.end_time', '>', $startNorm)
                ->select(
                    'cs.class_id',
                    'cs.teacher_id',
                    'cs.start_time',
                    'cs.end_time',
                    'cg.name as class_name',
                    's.name as subject_name',
                    'u.name as teacher_name'
                )
                ->get();

            foreach ($regulars as $r) {
                $slotTime = substr((string) $r->start_time, 0, 5) . ' - ' . substr((string) $r->end_time, 0, 5);
                if ((int) $r->class_id === $classId) {
                    $conflicts[] = "Kelas {$r->class_name} sudah memiliki jadwal reguler {$r->subject_name} ({$dayName}, {$slotTime} WIB).";
                } elseif ((int) $r->teacher_id === $teacherId) {
                    $conflicts[] = "Anda sudah memiliki jadwal mengajar di kelas {$r->class_name} ({$r->subject_name}, {$dayName}, {$slotTime} WIB).";
                }
            }
        }

        if (Schema::hasTable('schedule_reschedule_requests')) {
            $approved = DB::table('schedule_reschedule_requests as srr')
                ->leftJoin('class_groups as cg', 'cg.id', '=', 'srr.class_id')
                ->leftJoin('subjects as s', 's.id', '=', 'srr.subject_id')
                ->where('srr.status', 'approved')
                ->where('srr.replacement_date', $dateStr)
                ->when($ignoreRequestId, fn ($q) => $q->where('srr.id', '!=', $ignoreRequestId))
                ->where(function ($q) use ($classId, $teacherId) {
                    $q->where('srr.class_id', $classId)
                        ->orWhere('srr.teacher_id', $teacherId);
                })
                ->where('srr.replacement_start_time', '<', $endNorm)
                ->where('srr.replacement_end_time', '>', $startNorm)
                ->select(
                    'srr.class_id',
                    'srr.teacher_id',
                    'srr.replacement_start_time',
                    'srr.replacement_end_time',
                    'cg.name as class_name',
                    's.name as subject_name'
                )
                ->get();

            foreach ($approved as $a) {
                $slotTime = substr((string) $a->replacement_start_time, 0, 5) . ' - ' . substr((string) $a->replacement_end_time, 0, 5);
                if ((int) $a->class_id === $classId) {
                    $conflicts[] = "Kelas {$a->class_name} sudah memiliki jadwal pengganti yang disetujui ({$a->subject_name}, {$slotTime} WIB).";
                } elseif ((int) $a->teacher_id === $teacherId) {
                    $conflicts[] = "Anda sudah memiliki jadwal pengganti lain di kelas {$a->class_name} ({$slotTime} WIB).";
                }
            }
        }

        return array_values(array_unique($conflicts));
    }

    public function create(int $scheduleId)
    {
        $teacher = Auth::user();
        $schedule = DB::table('class_schedules as cs')
            ->leftJoin('class_groups as cg', 'cg.id', '=', 'cs.class_id')
            ->leftJoin('subjects as s', 's.id', '=', 'cs.subject_id')
            ->leftJoin('users as u', 'u.id', '=', 'cs.teacher_id')
            ->where('cs.id', $scheduleId)
            ->select(
                'cs.*',
                'cg.name as class_name',
                's.name as subject_name',
                's.code as subject_code',
                'u.name as teacher_name'
            )
            ->first();

        abort_if(!$schedule, 404, 'Jadwal mengajar tidak ditemukan.');
        abort_if((int) $schedule->teacher_id !== (int) $teacher->id, 403, 'Anda tidak memiliki akses ke jadwal ini.');

        $defaultOriginalDate = self::nearestDateForDayName((string) $schedule->day_of_week);
        $defaultReplacementDate = Carbon::parse($defaultOriginalDate)->addDay()->format('Y-m-d');
        $history = $this->fetchTeacherRequests((int) $teacher->id);

        return view('pages.teacher.reschedule-form', [
            'schedule' => $schedule,
            'teacher' => $teacher,
            'defaultOriginalDate' => $defaultOriginalDate,
            'defaultReplacementDate' => $defaultReplacementDate,
            'reasonCategories' => self::REASON_CATEGORIES,
            'history' => $history,
        ]);
    }

    public function checkConflict(Request $request): JsonResponse
    {
        $data = $request->validate([
            'class_schedule_id' => 'required|integer|exists:class_schedules,id',
            'replacement_date' => 'required|date',
            'replacement_start_time' => 'required|date_format:H:i',
            'replacement_end_time' => 'required|date_format:H:i',
        ]);

        if ($data['replacement_end_time'] <= $data['replacement_start_time']) {
            return response()->json([
                'conflict' => true,
                'messages' => ['Jam selesai pengganti harus lebih besar dari jam mulai.'],
            ]);
        }

        $schedule = DB::table('class_schedules')->where('id', $data['class_schedule_id'])->first();
        if (!$schedule || (int) $schedule->teacher_id !== (int) Auth::id()) {
            return response()->json(['conflict' => true, 'messages' => ['Jadwal tidak valid.']], 403);
        }

        $messages = self::detectConflicts(
            (int) $schedule->class_id,
            (int) $schedule->teacher_id,
            $data['replacement_date'],
            $data['replacement_start_time'],
            $data['replacement_end_time']
        );

        return response()->json([
            'conflict' => count($messages) > 0,
            'messages' => $messages,
        ]);
    }

    public function store(Request $request, int $scheduleId): JsonResponse
    {
        $teacher = Auth::user();
        $schedule = DB::table('class_schedules')->where('id', $scheduleId)->first();
        if (!$schedule) {
            return response()->json(['success' => false, 'message' => 'Jadwal tidak ditemukan.'], 404);
        }
        if ((int) $schedule->teacher_id !== (int) $teacher->id) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $validated = $request->validate([
            'original_date' => 'required|date',
            'replacement_date' => 'required|date',
            'replacement_start_time' => 'required|date_format:H:i',
            'replacement_end_time' => 'required|date_format:H:i|after:replacement_start_time',
            'reason_category' => 'required|string|in:' . implode(',', self::REASON_CATEGORIES),
            'notes' => 'nullable|string|max:1000',
        ], [
            'replacement_end_time.after' => 'Jam selesai pengganti harus lebih besar dari jam mulai.',
        ]);

        $conflicts = self::detectConflicts(
            (int) $schedule->class_id,
            (int) $schedule->teacher_id,
            $validated['replacement_date'],
            $validated['replacement_start_time'],
            $validated['replacement_end_time']
        );

        if (count($conflicts) > 0) {
            return response()->json([
                'success' => false,
                'message' => $conflicts[0],
                'conflicts' => $conflicts,
            ], 422);
        }

        $now = now();
        $id = DB::table('schedule_reschedule_requests')->insertGetId([
            'class_schedule_id' => (int) $schedule->id,
            'teacher_id' => (int) $teacher->id,
            'class_id' => (int) $schedule->class_id,
            'subject_id' => $schedule->subject_id ? (int) $schedule->subject_id : null,
            'original_date' => $validated['original_date'],
            'original_start_time' => $schedule->start_time,
            'original_end_time' => $schedule->end_time,
            'replacement_date' => $validated['replacement_date'],
            'replacement_start_time' => $validated['replacement_start_time'] . ':00',
            'replacement_end_time' => $validated['replacement_end_time'] . ':00',
            'reason_category' => $validated['reason_category'],
            'notes' => trim((string) ($validated['notes'] ?? '')) ?: null,
            'status' => 'pending',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan jadwal pengganti berhasil dikirim dan menunggu persetujuan Admin Sekolah.',
            'request_id' => $id,
            'history' => $this->fetchTeacherRequests((int) $teacher->id),
        ]);
    }

    public function myRequests(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'requests' => $this->fetchTeacherRequests((int) Auth::id()),
        ]);
    }

    private function fetchTeacherRequests(int $teacherId): array
    {
        if (!Schema::hasTable('schedule_reschedule_requests')) {
            return [];
        }

        return DB::table('schedule_reschedule_requests as srr')
            ->leftJoin('class_groups as cg', 'cg.id', '=', 'srr.class_id')
            ->leftJoin('subjects as s', 's.id', '=', 'srr.subject_id')
            ->leftJoin('users as rev', 'rev.id', '=', 'srr.reviewed_by')
            ->where('srr.teacher_id', $teacherId)
            ->orderByDesc('srr.created_at')
            ->select(
                'srr.*',
                'cg.name as class_name',
                's.name as subject_name',
                'rev.name as reviewer_name'
            )
            ->get()
            ->map(function ($r) {
                return [
                    'id' => (int) $r->id,
                    'class_name' => $r->class_name ?: '-',
                    'subject_name' => $r->subject_name ?: '-',
                    'original_date' => $r->original_date,
                    'original_time' => substr((string) $r->original_start_time, 0, 5) . ' - ' . substr((string) $r->original_end_time, 0, 5),
                    'replacement_date' => $r->replacement_date,
                    'replacement_time' => substr((string) $r->replacement_start_time, 0, 5) . ' - ' . substr((string) $r->replacement_end_time, 0, 5),
                    'reason_category' => $r->reason_category,
                    'notes' => $r->notes,
                    'status' => $r->status,
                    'admin_note' => $r->admin_note,
                    'reviewer_name' => $r->reviewer_name,
                    'reviewed_at' => $r->reviewed_at,
                    'created_at' => $r->created_at,
                ];
            })
            ->all();
    }
}
