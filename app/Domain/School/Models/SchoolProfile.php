<?php

namespace App\Domain\School\Models;

use App\Domain\Files\Models\FileAsset;
use App\Domain\Identity\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SchoolProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_name',
        'school_code',
        'npsn',
        'logo_file_id',
        'address',
        'phone',
        'email',
        'website',
        'is_verified',
        'verification_status',
        'verified_by_user_id',
        'verified_at',
        'verification_notes',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'verified_at' => 'datetime',
    ];

    public function logo(): BelongsTo
    {
        return $this->belongsTo(FileAsset::class, 'logo_file_id');
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by_user_id');
    }

    public static function current(): ?self
    {
        return static::first();
    }
}
