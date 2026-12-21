<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class GameSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public const MAP_THEMES = [
        'pulau-cerita' => [
            'name' => 'Pulau Cerita',
            'emoji' => '🏝️',
            'file' => 'images/pulau-cerita-map.jpg',
            'description' => 'Pulau tropis ceria dengan desa mungil, jembatan hutan, dan istana di puncak bukit.',
            'accent' => 'emerald',
        ],
        'kerajaan-dongeng' => [
            'name' => 'Kerajaan Dongeng',
            'emoji' => '🏰',
            'file' => 'images/kerajaan-dongeng-map.jpg',
            'description' => 'Kerajaan klasik penuh warna dengan desa pasar, jembatan batu, dan istana kubah emas.',
            'accent' => 'violet',
        ],
        'kepulauan-nusantara' => [
            'name' => 'Kepulauan Nusantara',
            'emoji' => '🇮🇩',
            'file' => 'images/kepulauan-nusantara-map.jpg',
            'description' => 'Gugusan pulau bernuansa Indonesia dengan rumah Joglo, sawah terasering, dan pendopo puncak.',
            'accent' => 'amber',
        ],
        'lembah-ajaib' => [
            'name' => 'Lembah Ajaib',
            'emoji' => '✨',
            'file' => 'images/lembah-ajaib-map.jpg',
            'description' => 'Lembah fantasi di atas awan dengan desa jamur bercahaya, sungai kristal, dan menara observatorium.',
            'accent' => 'sky',
        ],
    ];

    public static function getValue(string $key, ?string $default = null): ?string
    {
        try {
            if (!Schema::hasTable('game_settings')) {
                return $default;
            }
            return static::where('key', $key)->value('value') ?? $default;
        } catch (\Throwable) {
            return $default;
        }
    }

    public static function setValue(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    public static function activeMapKey(): string
    {
        $key = static::getValue('active_map_theme', 'pulau-cerita');
        if ($key === 'custom' && static::getValue('custom_map_path')) {
            return 'custom';
        }
        return array_key_exists($key, self::MAP_THEMES) ? $key : 'pulau-cerita';
    }

    public static function activeMap(): array
    {
        $key = static::activeMapKey();
        if ($key === 'custom') {
            $path = static::getValue('custom_map_path');
            return [
                'key' => 'custom',
                'name' => static::getValue('custom_map_name', 'Peta Custom'),
                'emoji' => '🗺️',
                'file' => 'storage/' . $path,
                'description' => 'Peta custom yang diunggah oleh guru dari dashboard admin.',
                'accent' => 'emerald',
            ];
        }

        return array_merge(self::MAP_THEMES[$key], ['key' => $key]);
    }

    public static function prologSettings(): array
    {
        $videoType = static::getValue('prolog_video_type', 'none');
        $videoUrl = static::getValue('prolog_video_url');
        $videoPath = static::getValue('prolog_video_path');

        return [
            'enabled' => static::getValue('prolog_enabled', '1') === '1',
            'title' => static::getValue('prolog_title', 'Kisah Cerita Rakyat Nusantara'),
            'subtitle' => static::getValue('prolog_subtitle', 'Simak video animasi singkat (2–3 menit) ini sebelum memulai petualanganmu!'),
            'synopsis' => static::getValue('prolog_synopsis', 'Perhatikan dengan saksama judul cerita, siapa saja tokohnya, bagaimana alur ceritanya, permasalahan yang muncul, serta amanat atau pesan moral di akhir cerita.'),
            'video_type' => $videoType,
            'video_url' => $videoUrl,
            'youtube_embed_url' => Stage::toYoutubeEmbedUrl($videoUrl),
            'video_path' => $videoPath,
        ];
    }

    public static function appSettings(): array
    {
        return [
            'app_name' => static::getValue('app_name', 'Pulau Cerita') ?: 'Pulau Cerita',
            'app_subtitle' => static::getValue('app_subtitle', 'Literasi Naratif SD') ?: 'Literasi Naratif SD',
            'school_name' => static::getValue('school_name', ''),
            'allow_solo' => static::getValue('allow_solo', '1') === '1',
            'allow_group' => static::getValue('allow_group', '1') === '1',
            'allow_online' => static::getValue('allow_online', '1') === '1',
            'allow_sound' => static::getValue('allow_sound', '1') === '1',
            'show_leaderboard' => static::getValue('show_leaderboard', '1') === '1',
            'show_explanations' => static::getValue('show_explanations', '1') === '1',
            'allow_retry' => static::getValue('allow_retry', '1') === '1',
            'show_timer' => static::getValue('show_timer', '1') === '1',
            'shuffle_questions' => static::getValue('shuffle_questions', '1') === '1',
            'shuffle_options' => static::getValue('shuffle_options', '1') === '1',
            'enable_certificate' => static::getValue('enable_certificate', '1') === '1',
            'sequential_stages' => static::getValue('sequential_stages', '1') === '1',
            'allow_student_pick_material' => static::getValue('allow_student_pick_material', '0') === '1',
            'show_system_logs' => static::getValue('show_system_logs', '0') === '1',
        ];
    }
}
