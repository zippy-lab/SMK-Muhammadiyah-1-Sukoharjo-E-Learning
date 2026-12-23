<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class UserNotificationService
{
    public static function mapCategory(string $raw): string
    {
        $key = strtolower(trim($raw));
        if (str_contains($key, 'penting') || str_contains($key, 'mendesak') || str_contains($key, 'urgent') || str_contains($key, 'error')) {
            return 'penting';
        }
        if (str_contains($key, 'kegiatan') || str_contains($key, 'sukses') || str_contains($key, 'event')) {
            return 'kegiatan_sekolah';
        }
        if (str_contains($key, 'admin') || str_contains($key, 'keuangan') || str_contains($key, 'tiket') || str_contains($key, 'akun')) {
            return 'administrasi';
        }
        return 'akademik';
    }

    public static function categoryLabel(string $category): string
    {
        return match ($category) {
            'kegiatan_sekolah' => 'Kegiatan Sekolah',
            'administrasi' => 'Administrasi',
            'penting' => 'Penting',
            default => 'Akademik',
        };
    }

    public static function notifyUsers(
        array $userIds,
        string $category,
        string $title,
        string $message,
        ?string $actionUrl = null
    ): int {
        if (!Schema::hasTable('user_notifications')) {
            return 0;
        }

        $ids = array_values(array_unique(array_filter(array_map('intval', $userIds), fn ($id) => $id > 0)));
        if (empty($ids)) {
            return 0;
        }

        $cat = in_array($category, ['akademik', 'kegiatan_sekolah', 'administrasi', 'penting'], true)
            ? $category
            : self::mapCategory($category);

        $now = now();
        $rows = [];
        foreach ($ids as $uid) {
            $rows[] = [
                'user_id' => $uid,
                'category' => $cat,
                'title' => Str::limit(trim($title), 175),
                'message' => Str::limit(trim($message), 400),
                'action_url' => $actionUrl,
                'read_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach (array_chunk($rows, 200) as $chunk) {
            DB::table('user_notifications')->insert($chunk);
        }

        return count($rows);
    }

    public static function adminUserIds(): array
    {
        if (!Schema::hasTable('role_user') || !Schema::hasTable('roles')) {
            return [];
        }

        return DB::table('role_user')
            ->join('roles', 'roles.id', '=', 'role_user.role_id')
            ->whereIn(DB::raw('LOWER(roles.name)'), ['admin', 'admin sekolah', 'super admin', 'school_admin', 'super_admin'])
            ->pluck('role_user.user_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();
    }

    public static function notifyAdmins(string $category, string $title, string $message, ?string $actionUrl = '/admin/dashboard?menu=tiket'): int
    {
        return self::notifyUsers(self::adminUserIds(), $category, $title, $message, $actionUrl);
    }

    public static function notifyAnnouncementAudience(string $title, string $content, string $rawCategory, array $targetRoles, ?array $targetClassIds): int
    {
        $cat = self::mapCategory($rawCategory);
        $classIds = !empty($targetClassIds) ? array_values(array_unique(array_map('intval', $targetClassIds))) : null;
        $snippet = Str::limit(strip_tags(trim($content)), 140);
        $totalSent = 0;

        $studentIds = [];
        $teacherIds = [];
        $homeroomIds = [];
        $parentIds = [];

        if (in_array('murid', $targetRoles, true)) {
            if ($classIds !== null && Schema::hasTable('student_enrollments')) {
                $studentIds = DB::table('student_enrollments')
                    ->where('status', 'active')
                    ->whereIn('class_group_id', $classIds)
                    ->pluck('student_user_id')
                    ->map(fn ($id) => (int) $id)
                    ->all();
            } elseif (Schema::hasTable('student_profiles')) {
                $studentIds = DB::table('student_profiles')->pluck('user_id')->map(fn ($id) => (int) $id)->all();
            }
        }

        if (in_array('guru', $targetRoles, true) && Schema::hasTable('role_user') && Schema::hasTable('roles')) {
            $teacherIds = DB::table('role_user')
                ->join('roles', 'roles.id', '=', 'role_user.role_id')
                ->whereIn(DB::raw('LOWER(roles.name)'), ['guru', 'teacher', 'wali kelas', 'homeroom_teacher'])
                ->pluck('role_user.user_id')
                ->map(fn ($id) => (int) $id)
                ->all();
        }

        if (in_array('wali_kelas', $targetRoles, true) && Schema::hasTable('class_group_homeroom_assignments')) {
            $q = DB::table('class_group_homeroom_assignments')->whereNotNull('teacher_user_id');
            if ($classIds !== null) {
                $q->whereIn('class_group_id', $classIds);
            }
            $homeroomIds = $q->pluck('teacher_user_id')->map(fn ($id) => (int) $id)->all();
        }

        if (in_array('wali_murid', $targetRoles, true) && Schema::hasTable('parent_student')) {
            if ($classIds !== null && Schema::hasTable('student_enrollments')) {
                $childIds = DB::table('student_enrollments')
                    ->where('status', 'active')
                    ->whereIn('class_group_id', $classIds)
                    ->pluck('student_user_id')
                    ->all();
                $parentIds = !empty($childIds)
                    ? DB::table('parent_student')->whereIn('student_id', $childIds)->pluck('parent_id')->map(fn ($id) => (int) $id)->all()
                    : [];
            } else {
                $parentIds = DB::table('parent_student')->pluck('parent_id')->map(fn ($id) => (int) $id)->all();
            }
        }

        // Send role-appropriate destination URLs
        $totalSent += self::notifyUsers($studentIds, $cat, $title, $snippet, '/siswa/beranda');
        $totalSent += self::notifyUsers(array_values(array_unique(array_merge($teacherIds, $homeroomIds))), $cat, $title, $snippet, '/guru/dashboard');
        $totalSent += self::notifyUsers($parentIds, $cat, $title, $snippet, '/wali/profil');

        return $totalSent;
    }

    public static function notifyClassScheduleChanged(int $classId, string $packageName): int
    {
        $className = Schema::hasTable('class_groups')
            ? (DB::table('class_groups')->where('id', $classId)->value('name') ?? 'Kelas')
            : 'Kelas';

        $studentIds = Schema::hasTable('student_enrollments')
            ? DB::table('student_enrollments')
                ->where('status', 'active')
                ->where('class_group_id', $classId)
                ->pluck('student_user_id')
                ->map(fn ($id) => (int) $id)
                ->all()
            : [];

        $teacherIds = [];
        if (Schema::hasTable('teaching_assignments')) {
            $teacherIds = DB::table('teaching_assignments')
                ->where('class_id', $classId)
                ->pluck('teacher_id')
                ->map(fn ($id) => (int) $id)
                ->all();
        } elseif (Schema::hasTable('class_schedules')) {
            $teacherIds = DB::table('class_schedules')
                ->where('class_group_id', $classId)
                ->whereNotNull('teacher_id')
                ->pluck('teacher_id')
                ->map(fn ($id) => (int) $id)
                ->all();
        }

        $sent = 0;
        $sent += self::notifyUsers(
            $studentIds,
            'akademik',
            "Jadwal Pelajaran {$className} Diperbarui",
            "Paket jadwal \"{$packageName}\" telah diterapkan untuk kelas {$className}. Silakan cek jadwal terbaru.",
            '/siswa/jadwal'
        );
        $sent += self::notifyUsers(
            $teacherIds,
            'akademik',
            "Jadwal Mengajar {$className} Diperbarui",
            "Paket jadwal \"{$packageName}\" telah diterapkan untuk kelas {$className}. Cek jadwal mengajar Anda.",
            '/guru/jadwal'
        );

        return $sent;
    }
}
