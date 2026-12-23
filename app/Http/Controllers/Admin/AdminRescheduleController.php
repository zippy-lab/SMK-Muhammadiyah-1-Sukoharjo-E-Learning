<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Teacher\TeacherRescheduleController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminRescheduleController extends Controller
{
    public function index(): JsonResponse
    {
        if (!Schema::hasTable('schedule_reschedule_requests')) {
            return response()->json(['success' => true, 'pending_count' => 0, 'requests' => []]);
        }

        $rows = DB::table('schedule_reschedule_requests as srr')
            ->leftJoin('users as t', 't.id', '=', 'srr.teacher_id')
            ->leftJoin('class_groups as cg', 'cg.id', '=', 'srr.class_id')
            ->leftJoin('subjects as s', 's.id', '=', 'srr.subject_id')
            ->leftJoin('users as rev', 'rev.id', '=', 'srr.reviewed_by')
            ->orderByRaw("CASE WHEN srr.status = 'pending' THEN 0 ELSE 1 END")
            ->orderByDesc('srr.created_at')
            ->select(
                'srr.*',
                't.name as teacher_name',
                'cg.name as class_name',
                's.name as subject_name',
                'rev.name as reviewer_name'
            )
            ->get();

        $pendingCount = 0;
        $list = [];
        foreach ($rows as $r) {
            if ($r->status === 'pending') {
                $pendingCount++;
            }
            $conflicts = $r->status === 'pending'
                ? TeacherRescheduleController::detectConflicts(
                    (int) $r->class_id,
                    (int) $r->teacher_id,
                    (string) $r->replacement_date,
                    substr((string) $r->replacement_start_time, 0, 5),
                    substr((string) $r->replacement_end_time, 0, 5),
                    (int) $r->id
                )
                : [];

            $list[] = [
                'id' => (int) $r->id,
                'teacher_name' => $r->teacher_name ?: 'Guru',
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
                'conflicts' => $conflicts,
            ];
        }

        return response()->json([
            'success' => true,
            'pending_count' => $pendingCount,
            'requests' => $list,
        ]);
    }

    public function approve(Request $request, int $id): JsonResponse
    {
        $row = DB::table('schedule_reschedule_requests as srr')
            ->leftJoin('users as t', 't.id', '=', 'srr.teacher_id')
            ->leftJoin('class_groups as cg', 'cg.id', '=', 'srr.class_id')
            ->leftJoin('subjects as s', 's.id', '=', 'srr.subject_id')
            ->where('srr.id', $id)
            ->select('srr.*', 't.name as teacher_name', 'cg.name as class_name', 's.name as subject_name')
            ->first();

        if (!$row) {
            return response()->json(['success' => false, 'message' => 'Pengajuan tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'admin_note' => 'nullable|string|max:1000',
        ]);
        $adminNote = trim((string) ($validated['admin_note'] ?? '')) ?: 'Disetujui oleh Admin Sekolah.';

        DB::transaction(function () use ($row, $adminNote) {
            $now = now();
            DB::table('schedule_reschedule_requests')
                ->where('id', $row->id)
                ->update([
                    'status' => 'approved',
                    'admin_note' => $adminNote,
                    'reviewed_by' => Auth::id(),
                    'reviewed_at' => $now,
                    'updated_at' => $now,
                ]);

            if (Schema::hasTable('school_announcements')) {
                $className = $row->class_name ?: 'Kelas';
                $subjectName = $row->subject_name ?: 'Mata Pelajaran';
                $teacherName = $row->teacher_name ?: 'Guru';
                $repDate = Carbon::parse($row->replacement_date)->translatedFormat('l, d M Y');
                $repTime = substr((string) $row->replacement_start_time, 0, 5) . ' - ' . substr((string) $row->replacement_end_time, 0, 5);

                // Notifikasi untuk Guru pengaju
                DB::table('school_announcements')->insert([
                    'title' => "Jadwal Pengganti Disetujui: {$subjectName} ({$className})",
                    'category' => 'Akademik',
                    'content' => "Pengajuan jadwal pengganti {$teacherName} untuk kelas {$className} ({$subjectName}) disetujui pada {$repDate} pukul {$repTime} WIB. Catatan Admin: {$adminNote}",
                    'target_roles' => json_encode(['guru']),
                    'target_class_ids' => null,
                    'is_pinned' => false,
                    'status' => 'published',
                    'published_at' => $now,
                    'expires_at' => Carbon::parse($row->replacement_date)->endOfDay()->addDays(3),
                    'created_by' => Auth::id(),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                // Notifikasi untuk Siswa di kelas terkait
                DB::table('school_announcements')->insert([
                    'title' => "Jadwal Pengganti {$className}: {$subjectName}",
                    'category' => 'Akademik',
                    'content' => "Pemberitahuan kelas {$className}: Mata pelajaran {$subjectName} ({$teacherName}) dijadwalkan ulang menjadi {$repDate} pukul {$repTime} WIB." . ($row->notes ? " Arahan guru: {$row->notes}" : ''),
                    'target_roles' => json_encode(['murid']),
                    'target_class_ids' => json_encode([(int) $row->class_id]),
                    'is_pinned' => false,
                    'status' => 'published',
                    'published_at' => $now,
                    'expires_at' => Carbon::parse($row->replacement_date)->endOfDay()->addDays(3),
                    'created_by' => Auth::id(),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan jadwal pengganti disetujui dan notifikasi Akademik telah dikirim.',
        ]);
    }

    public function reject(Request $request, int $id): JsonResponse
    {
        $row = DB::table('schedule_reschedule_requests as srr')
            ->leftJoin('users as t', 't.id', '=', 'srr.teacher_id')
            ->leftJoin('class_groups as cg', 'cg.id', '=', 'srr.class_id')
            ->leftJoin('subjects as s', 's.id', '=', 'srr.subject_id')
            ->where('srr.id', $id)
            ->select('srr.*', 't.name as teacher_name', 'cg.name as class_name', 's.name as subject_name')
            ->first();

        if (!$row) {
            return response()->json(['success' => false, 'message' => 'Pengajuan tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'admin_note' => 'nullable|string|max:1000',
        ]);
        $adminNote = trim((string) ($validated['admin_note'] ?? '')) ?: 'Ditolak oleh Admin Sekolah.';

        DB::transaction(function () use ($row, $adminNote) {
            $now = now();
            DB::table('schedule_reschedule_requests')
                ->where('id', $row->id)
                ->update([
                    'status' => 'rejected',
                    'admin_note' => $adminNote,
                    'reviewed_by' => Auth::id(),
                    'reviewed_at' => $now,
                    'updated_at' => $now,
                ]);

            if (Schema::hasTable('school_announcements')) {
                $className = $row->class_name ?: 'Kelas';
                $subjectName = $row->subject_name ?: 'Mata Pelajaran';
                DB::table('school_announcements')->insert([
                    'title' => "Pengajuan Jadwal Pengganti Ditolak: {$subjectName} ({$className})",
                    'category' => 'Akademik',
                    'content' => "Pengajuan jadwal pengganti untuk {$className} ({$subjectName}) belum dapat disetujui. Alasan: {$adminNote}",
                    'target_roles' => json_encode(['guru']),
                    'target_class_ids' => null,
                    'is_pinned' => false,
                    'status' => 'published',
                    'published_at' => $now,
                    'expires_at' => $now->copy()->addDays(7),
                    'created_by' => Auth::id(),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan jadwal pengganti ditolak.',
        ]);
    }
}
