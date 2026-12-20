<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Stage extends Model
{
    protected $fillable = [
        'material_id',
        'order_number',
        'title',
        'slug',
        'location_name',
        'icon_emoji',
        'theme_color',
        'map_x',
        'map_y',
        'path_curve',
        'curve_intensity',
        'description',
        'material_content',
        'video_type',
        'video_url',
        'video_path',
        'question_count',
        'star_1_min',
        'star_2_min',
        'star_3_min',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'order_number' => 'integer',
            'map_x' => 'integer',
            'map_y' => 'integer',
            'curve_intensity' => 'integer',
            'question_count' => 'integer',
            'star_1_min' => 'integer',
            'star_2_min' => 'integer',
            'star_3_min' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function material(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function activeQuestions(): HasMany
    {
        return $this->hasMany(Question::class)->where('is_active', true);
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(StageAttempt::class);
    }

    public function calculateStars(int $score): int
    {
        if ($score >= $this->star_3_min) {
            return 3;
        }
        if ($score >= $this->star_2_min) {
            return 2;
        }
        if ($score >= $this->star_1_min) {
            return 1;
        }

        return 1;
    }

    public function getYoutubeEmbedUrlAttribute(): ?string
    {
        return static::toYoutubeEmbedUrl($this->video_url);
    }

    public static function buildCurvedPathSvg(\Illuminate\Support\Collection $stages): string
    {
        $ordered = $stages->sortBy('order_number')->values();
        if ($ordered->count() < 2) {
            return '';
        }

        $d = '';
        foreach ($ordered as $i => $stage) {
            $x = ($stage->map_x / 100) * 1000;
            $y = ($stage->map_y / 100) * 562;

            if ($i === 0) {
                $d .= sprintf('M %.1f %.1f', $x, $y);
                continue;
            }

            $prev = $ordered[$i - 1];
            $px = ($prev->map_x / 100) * 1000;
            $py = ($prev->map_y / 100) * 562;

            $mx = ($px + $x) / 2;
            $my = ($py + $y) / 2;

            $dx = $x - $px;
            $dy = $y - $py;
            $len = max(1, sqrt($dx * $dx + $dy * $dy));
            $nx = -$dy / $len;
            $ny = $dx / $len;

            $curve = $stage->path_curve ?? 'auto';
            $intensity = (int) ($stage->curve_intensity ?? 60);

            if ($curve === 'straight') {
                $d .= sprintf(' L %.1f %.1f', $x, $y);
                continue;
            }

            $dir = match ($curve) {
                'left' => 1,
                'right' => -1,
                default => ($i % 2 === 1 ? 1 : -1),
            };

            $cx = $mx + $nx * $intensity * $dir;
            $cy = $my + $ny * $intensity * $dir;

            $d .= sprintf(' Q %.1f %.1f %.1f %.1f', $cx, $cy, $x, $y);
        }

        return $d;
    }

    public static function toYoutubeEmbedUrl(?string $url): ?string
    {
        if (!$url) {
            return null;
        }

        $patterns = [
            '/youtube\.com\/watch\?v=([a-zA-Z0-9_-]{11})/',
            '/youtu\.be\/([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/embed\/([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/shorts\/([a-zA-Z0-9_-]{11})/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                return 'https://www.youtube.com/embed/' . $matches[1] . '?rel=0';
            }
        }

        return null;
    }
}
