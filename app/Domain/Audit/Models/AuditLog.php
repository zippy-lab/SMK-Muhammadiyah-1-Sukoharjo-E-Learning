<?php

namespace App\Domain\Audit\Models;

use App\Domain\Identity\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'actor_user_id',
        'action',
        'subject_type',
        'subject_id',
        'before_data',
        'after_data',
        'reason',
        'ip_address',
        'user_agent',
        'occurred_at',
    ];

    protected $casts = [
        'before_data' => 'array',
        'after_data' => 'array',
        'occurred_at' => 'datetime',
    ];

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_user_id');
    }

    /**
     * Recursively scrub sensitive credentials (passwords, tokens, sessions, api keys, secrets)
     */
    public static function redactSensitive(mixed $data): mixed
    {
        if (! is_array($data)) {
            return $data;
        }

        $redactPattern = '/(password|remember_token|token|secret|key|session_id|cookie|auth_signature)/i';

        $clean = [];
        foreach ($data as $k => $v) {
            if (is_string($k) && preg_match($redactPattern, $k)) {
                $clean[$k] = '[TEREDAKSI/CONFIDENTIAL]';
            } elseif (is_array($v)) {
                $clean[$k] = static::redactSensitive($v);
            } else {
                $clean[$k] = $v;
            }
        }

        return $clean;
    }

    public static function log(
        string $action,
        ?Model $subject = null,
        ?array $before = null,
        ?array $after = null,
        ?string $reason = null,
        ?User $actor = null
    ): self {
        $actorId = $actor?->id ?? auth()->id();

        $cleanBefore = $before ? static::redactSensitive($before) : null;
        $cleanAfter = $after ? static::redactSensitive($after) : null;

        // Secure client IP retrieval supporting reverse proxy (e.g. Nginx, Cloudflare)
        $ip = request()->header('CF-Connecting-IP')
            ?? request()->header('X-Forwarded-For')
            ?? request()->ip()
            ?? '127.0.0.1';

        if (str_contains($ip, ',')) {
            $ip = trim(explode(',', $ip)[0]);
        }

        return static::create([
            'actor_user_id' => $actorId,
            'action' => $action,
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id' => $subject?->getKey(),
            'before_data' => $cleanBefore,
            'after_data' => $cleanAfter,
            'reason' => $reason,
            'ip_address' => substr($ip, 0, 45),
            'user_agent' => request()->userAgent() ?? 'System / Console',
            'occurred_at' => now(),
        ]);
    }

    // Guard against accidental update or delete via application model
    public function update(array $attributes = [], array $options = []): bool
    {
        throw new \BadMethodCallException('AuditLog bersifat append-only dan tidak dapat diubah.');
    }

    public function delete(): ?bool
    {
        throw new \BadMethodCallException('AuditLog bersifat append-only dan tidak dapat dihapus.');
    }
}
