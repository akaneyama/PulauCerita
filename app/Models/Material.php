<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;

class Material extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'is_active',
        'is_default',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_default' => 'boolean',
        ];
    }

    public function stages(): HasMany
    {
        return $this->hasMany(Stage::class)->orderBy('order_number');
    }

    public function activeStages(): HasMany
    {
        return $this->hasMany(Stage::class)->where('is_active', true)->orderBy('order_number');
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    public static function defaultMaterial(): ?self
    {
        try {
            if (!Schema::hasTable('materials')) {
                return null;
            }
            return static::where('is_default', true)->where('is_active', true)->first()
                ?? static::where('is_active', true)->orderBy('id')->first()
                ?? static::orderBy('id')->first();
        } catch (\Throwable) {
            return null;
        }
    }
}
