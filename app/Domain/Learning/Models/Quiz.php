<?php

namespace App\Domain\Learning\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    protected $fillable = [
        'lesson_key',
        'course_slug',
        'course_title',
        'module_title',
        'title',
        'duration',
        'duration_minutes',
        'kkm',
        'shuffle_questions',
        'allow_retake',
        'max_attempts',
        'grading_method',
        'created_by',
    ];

    protected $casts = [
        'duration_minutes' => 'integer',
        'kkm' => 'integer',
        'shuffle_questions' => 'boolean',
        'allow_retake' => 'boolean',
        'max_attempts' => 'integer',
    ];

    public function questions(): HasMany
    {
        return $this->hasMany(QuizQuestion::class)->orderBy('order');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class)->orderBy('attempt_number');
    }
}
