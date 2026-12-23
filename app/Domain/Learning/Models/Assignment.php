<?php

namespace App\Domain\Learning\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assignment extends Model
{
    protected $fillable = [
        'title',
        'course_slug',
        'description',
        'class_names',
        'due_date',
        'answer_key',
        'instructions_json',
        'allow_late_submission',
        'status',
        'created_by',
    ];

    protected $casts = [
        'due_date' => 'datetime',
        'instructions_json' => 'array',
        'allow_late_submission' => 'boolean',
    ];

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }
}
