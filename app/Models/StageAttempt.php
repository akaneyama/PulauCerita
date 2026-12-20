<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StageAttempt extends Model
{
    protected $fillable = [
        'student_id',
        'stage_id',
        'score',
        'correct_count',
        'total_questions',
        'stars',
        'duration_seconds',
        'started_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'integer',
            'correct_count' => 'integer',
            'total_questions' => 'integer',
            'stars' => 'integer',
            'duration_seconds' => 'integer',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function stage(): BelongsTo
    {
        return $this->belongsTo(Stage::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(AttemptAnswer::class);
    }

    public function getFormattedDurationAttribute(): string
    {
        $secs = max(0, (int) $this->duration_seconds);
        return static::formatSeconds($secs);
    }

    public static function formatSeconds(int $secs): string
    {
        $secs = max(0, $secs);
        $minutes = intdiv($secs, 60);
        $rem = $secs % 60;
        if ($minutes > 0) {
            return sprintf('%dm %02dd', $minutes, $rem);
        }
        return sprintf('%dd', $rem);
    }
}
