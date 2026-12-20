<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'game_session_id',
        'material_id',
        'play_mode',
        'session_code_input',
        'name',
        'partner_name',
        'grade',
        'attendance_number',
        'avatar',
    ];

    public const AVATARS = [
        'kancil' => ['label' => 'Kancil Cerdik', 'emoji' => '🦌', 'image' => 'images/avatars/kancil.jpg', 'bg' => 'bg-amber-100', 'ring' => 'ring-amber-400'],
        'elang' => ['label' => 'Elang Perkasa', 'emoji' => '🦅', 'image' => 'images/avatars/elang.jpg', 'bg' => 'bg-sky-100', 'ring' => 'ring-sky-400'],
        'kelinci' => ['label' => 'Kelinci Lincah', 'emoji' => '🐰', 'image' => 'images/avatars/kelinci.jpg', 'bg' => 'bg-pink-100', 'ring' => 'ring-pink-400'],
        'rubah' => ['label' => 'Rubah Pintar', 'emoji' => '🦊', 'image' => 'images/avatars/rubah.jpg', 'bg' => 'bg-orange-100', 'ring' => 'ring-orange-400'],
        'kura' => ['label' => 'Kura Bijak', 'emoji' => '🐢', 'image' => 'images/avatars/kura.jpg', 'bg' => 'bg-emerald-100', 'ring' => 'ring-emerald-400'],
        'kucing' => ['label' => 'Kucing Ceria', 'emoji' => '🐱', 'image' => null, 'bg' => 'bg-violet-100', 'ring' => 'ring-violet-400'],
    ];

    public function gameSession(): BelongsTo
    {
        return $this->belongsTo(GameSession::class);
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(StageAttempt::class);
    }

    public function getAvatarMetaAttribute(): array
    {
        return self::AVATARS[$this->avatar] ?? self::AVATARS['kancil'];
    }

    public function getAvatarUrlAttribute(): ?string
    {
        $img = $this->avatar_meta['image'] ?? null;
        return $img ? asset($img) : null;
    }

    public function getDisplayNameAttribute(): string
    {
        if ($this->partner_name && trim($this->partner_name) !== '') {
            return trim($this->name) . ' dan ' . trim($this->partner_name);
        }

        return $this->name;
    }

    public function getModeLabelAttribute(): string
    {
        if ($this->play_mode === 'online') {
            return $this->partner_name ? 'Online (Tim)' : 'Online (Solo)';
        }

        return match ($this->play_mode) {
            'group' => 'Kelompok',
            default => 'Solo',
        };
    }

    public function getModeEmojiAttribute(): string
    {
        return match ($this->play_mode) {
            'group' => '👥',
            'online' => '🌐',
            default => '🧍',
        };
    }

    public function bestAttemptForStage(int $stageId): ?StageAttempt
    {
        return $this->attempts
            ->where('stage_id', $stageId)
            ->whereNotNull('completed_at')
            ->sort(function (StageAttempt $a, StageAttempt $b) {
                if ($a->score !== $b->score) {
                    return $b->score <=> $a->score; // Higher score first
                }
                return $a->duration_seconds <=> $b->duration_seconds; // Faster time wins tie
            })
            ->first();
    }
}
