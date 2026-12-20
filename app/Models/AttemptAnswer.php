<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttemptAnswer extends Model
{
    protected $fillable = [
        'stage_attempt_id',
        'question_id',
        'selected_option',
        'is_correct',
        'option_order',
    ];

    protected function casts(): array
    {
        return [
            'is_correct' => 'boolean',
            'option_order' => 'array',
        ];
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(StageAttempt::class, 'stage_attempt_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}
