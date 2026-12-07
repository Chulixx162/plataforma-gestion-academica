<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiReport extends Model
{
    use HasFactory;

    public const TARGET_TYPES = ['apprentice', 'course'];
    public const RISK_LEVELS = ['bajo', 'medio', 'alto'];

    protected $fillable = [
        'requested_by',
        'target_type',
        'target_id',
        'risk_level',
        'summary',
        'recommendations',
        'metrics_snapshot',
        'generated_at',
    ];

    protected function casts(): array
    {
        return [
            'metrics_snapshot' => 'array',
            'generated_at' => 'datetime',
        ];
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }
}
