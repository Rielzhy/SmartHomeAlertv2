<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Device extends Model
{
    /** Alat dianggap offline jika tidak mengirim data selama ini (detik). */
    public const OFFLINE_AFTER = 60;

    protected $fillable = ['name', 'location', 'temp_threshold', 'distance_threshold', 'motion_armed'];

    protected $hidden = ['token_hash'];

    protected function casts(): array
    {
        return [
            'temp_threshold' => 'float',
            'distance_threshold' => 'float',
            'motion_armed' => 'boolean',
            'last_seen_at' => 'datetime',
        ];
    }

    /** Buat token baru. Yang disimpan hanya hash-nya. */
    public function issueToken(): string
    {
        $token = Str::random(40);
        $this->token_hash = hash('sha256', $token);

        return $token;
    }

    public function isOnline(): bool
    {
        return $this->last_seen_at !== null
            && $this->last_seen_at->gt(now()->subSeconds(self::OFFLINE_AFTER));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function readings(): HasMany
    {
        return $this->hasMany(Reading::class);
    }

    public function latestReading(): HasOne
    {
        return $this->hasOne(Reading::class)->latestOfMany();
    }

    public function alerts(): HasMany
    {
        return $this->hasMany(Alert::class);
    }
}
