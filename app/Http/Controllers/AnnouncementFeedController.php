<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class AnnouncementFeedController extends Controller
{
    /**
     * Returns published announcements strictly filtered by the authenticated user's
     * role(s) and class(es) — never per-user targeting.
     */
    public function index(): JsonResponse
    {
        if (!Schema::hasTable('school_announcements')) {
            return response()->json(['success' => true, 'announcements' => []]);
        }

        $user = Auth::user();
        $userId = (int) $user->id;

        $roleNames = DB::table('role_user')
            ->join('roles', 'roles.id', '=', 'role_user.role_id')
            ->where('role_user.user_id', $userId)
            ->pluck('roles.name')
            ->map(fn ($r) => strtolower(trim((string) $r)))
            ->all();

        $isStudent = in_array('siswa', $roleNames, true) || in_array('student', $roleNames, true);
        $isTeacher = in_array('guru', $roleNames, true) || in_array('teacher', $roleNames, true) || in_array('wali kelas', $roleNames, true) || in_array('homeroom_teacher', $roleNames, true);
        $isParent = in_array('orang tua / wali', $roleNames, true) || in_array('parent', $roleNames, true) || in_array('orang_tua', $roleNames, true) || in_array('wali', $roleNames, true);

        $studentClassIds = $isStudent && Schema::hasTable('student_enrollments')
            ? DB::table('student_enrollments')
                ->where('student_user_id', $userId)
                ->where('status', 'active')
                ->pluck('class_group_id')
                ->map(fn ($v) => (int) $v)
                ->all()
            : [];

        $homeroomClassIds = $isTeacher && Schema::hasTable('class_group_homeroom_assignments')
            ? DB::table('class_group_homeroom_assignments')
                ->where('teacher_user_id', $userId)
                ->whereNull('ends_on')
                ->pluck('class_group_id')
                ->map(fn ($v) => (int) $v)
                ->all()
            : [];

        $parentChildClassIds = [];
        if ($isParent && Schema::hasTable('parent_student') && Schema::hasTable('student_enrollments')) {
            $childIds = DB::table('parent_student')
                ->where('parent_id', $userId)
                ->pluck('student_id')
                ->all();
            if (!empty($childIds)) {
                $parentChildClassIds = DB::table('student_enrollments')
                    ->whereIn('student_user_id', $childIds)
                    ->where('status', 'active')
                    ->pluck('class_group_id')
                    ->map(fn ($v) => (int) $v)
                    ->unique()
                    ->values()
                    ->all();
            }
        }

        $now = now();
        $rows = DB::table('school_announcements')
            ->whereIn('status', ['published', 'scheduled'])
            ->whereNotNull('published_at')
            ->where('published_at', '<=', $now)
            ->where(function ($q) use ($now) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', $now);
            })
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->get()
            ->filter(function ($a) use ($isStudent, $isTeacher, $isParent, $studentClassIds, $homeroomClassIds, $parentChildClassIds) {
                $roles = json_decode((string) $a->target_roles, true) ?: [];
                $classIds = $a->target_class_ids !== null ? (json_decode((string) $a->target_class_ids, true) ?: null) : null;
                $classIds = is_array($classIds) ? array_map('intval', $classIds) : null;

                if ($isStudent && in_array('murid', $roles, true)) {
                    if ($classIds === null || count(array_intersect($studentClassIds, $classIds)) > 0) {
                        return true;
                    }
                }
                if ($isTeacher && in_array('guru', $roles, true)) {
                    return true;
                }
                if ($isTeacher && in_array('wali_kelas', $roles, true) && !empty($homeroomClassIds)) {
                    if ($classIds === null || count(array_intersect($homeroomClassIds, $classIds)) > 0) {
                        return true;
                    }
                }
                if ($isParent && in_array('wali_murid', $roles, true)) {
                    if ($classIds === null || count(array_intersect($parentChildClassIds, $classIds)) > 0) {
                        return true;
                    }
                }
                return false;
            })
            ->map(fn ($a) => [
                'id' => (int) $a->id,
                'title' => $a->title,
                'category' => $a->category,
                'content' => $a->content,
                'attachment_url' => $a->attachment_path ? Storage::disk('public')->url($a->attachment_path) : null,
                'attachment_name' => $a->attachment_name,
                'is_pinned' => (bool) $a->is_pinned,
                'published_label' => \Carbon\Carbon::parse($a->published_at)->translatedFormat('d M Y, H:i') . ' WIB',
            ])
            ->values();

        return response()->json(['success' => true, 'announcements' => $rows]);
    }
}
