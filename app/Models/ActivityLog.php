<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class ActivityLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'actor_name',
        'category',
        'action',
        'description',
        'ip_address',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function record(string $category, string $action, ?string $description = null, ?string $actorName = null): void
    {
        try {
            if (!Schema::hasTable('activity_logs')) {
                return;
            }

            $user = Auth::user();
            static::create([
                'user_id' => $user?->id,
                'actor_name' => $actorName ?? ($user?->name ?? 'Sistem'),
                'category' => $category,
                'action' => $action,
                'description' => $description,
                'ip_address' => request()?->ip(),
                'created_at' => now(),
            ]);
        } catch (\Throwable) {
            // Never interrupt core flow if logging fails
        }
    }
}
