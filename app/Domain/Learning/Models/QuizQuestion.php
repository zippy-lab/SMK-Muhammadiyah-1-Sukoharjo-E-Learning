<?php

namespace App\Domain\Learning\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuizQuestion extends Model
{
    protected $fillable = [
        'quiz_id',
        'quiz_title',
        'question_text',
        'question_type',
        'options_json',
        'correct_answer',
        'answer_key',
        'max_score',
        'points',
        'similarity_threshold',
        'ai_detector_enabled',
        'ai_action',
        'image_url',
        'order',
    ];

    protected $casts = [
        'options_json' => 'array',
        'max_score' => 'integer',
        'points' => 'integer',
        'similarity_threshold' => 'integer',
        'ai_detector_enabled' => 'boolean',
        'order' => 'integer',
    ];

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(QuizAnswer::class);
    }
}
