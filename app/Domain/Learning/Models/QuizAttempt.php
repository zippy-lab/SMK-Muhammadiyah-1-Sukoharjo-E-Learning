<?php

namespace App\Domain\Learning\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuizAttempt extends Model
{
    protected $fillable = [
        'quiz_id',
        'lesson_key',
        'user_id',
        'attempt_number',
        'score',
        'answers',
        'submitted_at',
    ];

    protected $casts = [
        'quiz_id' => 'integer',
        'user_id' => 'integer',
        'attempt_number' => 'integer',
        'score' => 'integer',
        'answers' => 'array',
        'submitted_at' => 'datetime',
    ];

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }
}
