<?php

namespace App\Domain\Learning\Models;

use App\Domain\Academic\Models\AcademicYear;
use App\Domain\Academic\Models\ClassGroup;
use App\Domain\Academic\Models\Semester;
use App\Domain\Academic\Models\Subject;
use App\Domain\Identity\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class CourseOffering extends Model
{
    use HasFactory;

    protected $fillable = [
        'academic_year_id',
        'semester_id',
        'class_group_id',
        'subject_id',
        'code',
        'title',
        'description',
        'cover_file_id',
        'status',
        'published_at',
        'closed_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    public function classGroup(): BelongsTo
    {
        return $this->belongsTo(ClassGroup::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function teachers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'course_offering_teachers', 'course_offering_id', 'teacher_user_id')
            ->withPivot(['is_primary', 'assigned_by', 'assigned_at'])
            ->withTimestamps();
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'course_enrollments', 'course_offering_id', 'student_user_id')
            ->withPivot(['enrollment_source', 'status', 'enrolled_at', 'ended_at'])
            ->withTimestamps();
    }

    // Scope only for authenticated teacher
    public function scopeForTeacher($query, int $teacherUserId)
    {
        return $query->whereHas('teachers', function ($q) use ($teacherUserId) {
            $q->where('users.id', $teacherUserId);
        });
    }

    // Scope only for authenticated student
    public function scopeForStudent($query, int $studentUserId)
    {
        return $query->whereHas('students', function ($q) use ($studentUserId) {
            $q->where('users.id', $studentUserId);
        });
    }
}
