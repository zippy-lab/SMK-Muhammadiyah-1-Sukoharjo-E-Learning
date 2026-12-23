<?php

namespace App\Domain\Academic\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Semester extends Model
{
    use HasFactory;

    protected $fillable = [
        'academic_year_id',
        'name',
        'sequence',
        'starts_on',
        'ends_on',
        'status',
    ];

    protected $casts = [
        'starts_on' => 'date',
        'ends_on' => 'date',
        'sequence' => 'integer',
    ];

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public static function current(): ?self
    {
        $today = now()->setTimezone('Asia/Jakarta')->toDateString();

        // 1. Look for active academic year's active semester matching today
        $semester = static::whereHas('academicYear', fn ($q) => $q->where('is_current', true))
            ->where('status', 'active')
            ->whereDate('starts_on', '<=', $today)
            ->whereDate('ends_on', '>=', $today)
            ->first();

        if ($semester) {
            return $semester;
        }

        // 2. Fallback to active semester in current academic year
        $semester = static::whereHas('academicYear', fn ($q) => $q->where('is_current', true))
            ->where('status', 'active')
            ->first();

        if ($semester) {
            return $semester;
        }

        // 3. Fallback to any active semester
        return static::where('status', 'active')->first();
    }
}

