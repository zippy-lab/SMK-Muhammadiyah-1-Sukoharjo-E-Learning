<?php

namespace App\Domain\Learning\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuizAnswer extends Model
{
    protected $fillable = [
        'quiz_question_id',
        'student_user_id',
        'student_name',
        'class_name',
        'answer_text',
        'similarity_percentage',
        'is_ai_generated',
        'ai_confidence',
        'ai_reason',
        'paste_count',
        'is_instant_fill',
        'typing_duration_seconds',
        'auto_score',
        'final_score',
        'teacher_note',
    ];

    protected $casts = [
        'similarity_percentage' => 'integer',
        'is_ai_generated' => 'boolean',
        'ai_confidence' => 'integer',
        'paste_count' => 'integer',
        'is_instant_fill' => 'boolean',
        'typing_duration_seconds' => 'integer',
        'auto_score' => 'integer',
        'final_score' => 'integer',
    ];

    public function question(): BelongsTo
    {
        return $this->belongsTo(QuizQuestion::class, 'quiz_question_id');
    }
}
