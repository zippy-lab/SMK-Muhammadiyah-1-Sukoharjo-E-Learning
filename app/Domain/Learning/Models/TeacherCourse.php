<?php

namespace App\Domain\Learning\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class TeacherCourse extends Model
{
    use SoftDeletes;
    use Prunable;

    protected $fillable = [
        'teacher_user_id',
        'client_key',
        'judul',
        'deskripsi',
        'status',
        'kelas_target',
        'total_siswa',
        'modul_count',
        'item_count',
        'modules_json',
        'trash_retention_days',
    ];

    protected $casts = [
        'teacher_user_id' => 'integer',
        'total_siswa' => 'integer',
        'modul_count' => 'integer',
        'item_count' => 'integer',
        'modules_json' => 'array',
        'trash_retention_days' => 'integer',
        'deleted_at' => 'datetime',
    ];

    public function prunable()
    {
        return static::onlyTrashed()
            ->whereRaw('TIMESTAMPDIFF(SECOND, deleted_at, NOW()) >= COALESCE(trash_retention_days, 7) * 86400');
    }

    protected function pruning(): void
    {
        $this->deleteRelatedQuizzes();
    }

    public function deleteRelatedQuizzes(): void
    {
        $modules = is_array($this->modules_json) ? $this->modules_json : [];
        $lessonKeys = [];
        foreach ($modules as $mod) {
            foreach (($mod['lessons'] ?? []) as $les) {
                if (($les['type'] ?? '') === 'kuis' && !empty($les['id'])) {
                    $lessonKeys[] = (string) $les['id'];
                }
            }
        }
        if (!empty($lessonKeys) && class_exists(Quiz::class)) {
            $quizzes = Quiz::whereIn('lesson_key', $lessonKeys)->get();
            foreach ($quizzes as $qz) {
                $qz->questions()->delete();
                $qz->delete();
            }
        }
    }

    public static function purgeExpiredForTeacher(?int $teacherUserId = null, ?int $overrideDays = null): int
    {
        $query = static::onlyTrashed();
        if ($teacherUserId !== null) {
            $query->where(function ($q) use ($teacherUserId) {
                $q->where('teacher_user_id', $teacherUserId)->orWhereNull('teacher_user_id');
            });
        }

        $expiredCount = 0;
        foreach ($query->get() as $course) {
            if (!$course->deleted_at) {
                continue;
            }
            $days = $overrideDays ?? ($course->trash_retention_days ?: 7);
            if ($course->deleted_at->copy()->addDays($days)->lessThanOrEqualTo(now())) {
                $course->deleteRelatedQuizzes();
                $course->forceDelete();
                $expiredCount++;
            }
        }

        return $expiredCount;
    }
}
