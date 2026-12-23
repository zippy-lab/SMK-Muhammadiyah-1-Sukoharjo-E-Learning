<?php

namespace App\Http\Controllers\Teacher;

use App\Domain\Learning\Models\TeacherCourse;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TeacherCourseTrashController extends Controller
{
    private function resolveRetentionDays(?int $userId): int
    {
        if ($userId && Schema::hasTable('teacher_profiles') && Schema::hasColumn('teacher_profiles', 'trash_retention_days')) {
            $val = DB::table('teacher_profiles')->where('user_id', $userId)->value('trash_retention_days');
            if ($val && in_array((int) $val, [3, 7, 14, 30], true)) {
                return (int) $val;
            }
        }
        return 7;
    }

    private function findOrSyncCourse(Request $request, bool $withTrashed = false): ?TeacherCourse
    {
        $userId = auth()->id();
        $clientKey = trim((string) $request->input('client_key', ''));
        $query = $withTrashed ? TeacherCourse::withTrashed() : TeacherCourse::query();

        if ($clientKey !== '') {
            $found = (clone $query)->where('client_key', $clientKey)
                ->when($userId, fn ($q) => $q->where(fn ($sub) => $sub->where('teacher_user_id', $userId)->orWhereNull('teacher_user_id')))
                ->first();
            if ($found) {
                return $found;
            }
        }

        $judul = trim((string) $request->input('judul', ''));
        if ($judul === '') {
            return null;
        }

        $modules = $request->input('modules', []);
        $modulCount = is_array($modules) ? count($modules) : (int) $request->input('modul_count', 0);
        $itemCount = 0;
        if (is_array($modules)) {
            foreach ($modules as $mod) {
                $itemCount += count($mod['lessons'] ?? []);
            }
        } else {
            $itemCount = (int) $request->input('item_count', 0);
        }

        return TeacherCourse::create([
            'teacher_user_id' => $userId,
            'client_key' => $clientKey ?: null,
            'judul' => $judul,
            'deskripsi' => (string) $request->input('deskripsi', ''),
            'status' => (string) $request->input('status', 'Terbit'),
            'kelas_target' => (string) $request->input('kelas_target', ''),
            'total_siswa' => (int) $request->input('total_siswa', 0),
            'modul_count' => $modulCount,
            'item_count' => $itemCount,
            'modules_json' => is_array($modules) ? $modules : [],
            'trash_retention_days' => $this->resolveRetentionDays($userId),
        ]);
    }

    public function trash(Request $request): JsonResponse
    {
        $userId = auth()->id();
        $retentionDays = $this->resolveRetentionDays($userId);
        TeacherCourse::purgeExpiredForTeacher($userId, $retentionDays);

        $course = $this->findOrSyncCourse($request, true);
        if (!$course) {
            return response()->json(['success' => false, 'message' => 'Pembelajaran tidak ditemukan.'], 404);
        }

        $course->trash_retention_days = $retentionDays;
        $course->save();
        if (!$course->trashed()) {
            $course->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Pembelajaran dipindahkan ke Tempat Sampah.',
            'deleted_at' => optional($course->deleted_at)->toIso8601String(),
            'trash_retention_days' => $retentionDays,
        ]);
    }

    public function restore(Request $request): JsonResponse
    {
        $userId = auth()->id();
        $retentionDays = $this->resolveRetentionDays($userId);
        TeacherCourse::purgeExpiredForTeacher($userId, $retentionDays);

        $course = $this->findOrSyncCourse($request, true);
        if (!$course) {
            return response()->json(['success' => false, 'message' => 'Data di tempat sampah tidak ditemukan.'], 404);
        }

        if ($course->trashed()) {
            $course->restore();
        }

        return response()->json([
            'success' => true,
            'message' => 'Pembelajaran berhasil dipulihkan!',
        ]);
    }

    public function forceDelete(Request $request): JsonResponse
    {
        $course = $this->findOrSyncCourse($request, true);
        if ($course) {
            $course->deleteRelatedQuizzes();
            $course->forceDelete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Pembelajaran telah dihapus permanen.',
        ]);
    }

    public function emptyTrash(): JsonResponse
    {
        $userId = auth()->id();
        $trashed = TeacherCourse::onlyTrashed()
            ->when($userId, fn ($q) => $q->where(fn ($sub) => $sub->where('teacher_user_id', $userId)->orWhereNull('teacher_user_id')))
            ->get();

        foreach ($trashed as $course) {
            $course->deleteRelatedQuizzes();
            $course->forceDelete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Tempat Sampah berhasil dikosongkan.',
        ]);
    }

    public function updateRetention(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'retention_days' => 'required|integer|in:3,7,14,30',
        ]);

        $days = (int) $validated['retention_days'];
        $userId = auth()->id();

        if ($userId && Schema::hasTable('teacher_profiles') && Schema::hasColumn('teacher_profiles', 'trash_retention_days')) {
            DB::table('teacher_profiles')->where('user_id', $userId)->update([
                'trash_retention_days' => $days,
                'updated_at' => now(),
            ]);
        }

        TeacherCourse::withTrashed()
            ->when($userId, fn ($q) => $q->where(fn ($sub) => $sub->where('teacher_user_id', $userId)->orWhereNull('teacher_user_id')))
            ->update(['trash_retention_days' => $days]);

        $purged = TeacherCourse::purgeExpiredForTeacher($userId, $days);

        return response()->json([
            'success' => true,
            'retention_days' => $days,
            'purged_count' => $purged,
            'message' => "Masa simpan Tempat Sampah diatur menjadi {$days} hari.",
        ]);
    }
}
