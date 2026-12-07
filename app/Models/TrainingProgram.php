<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrainingProgram extends Model
{
    use HasFactory;

    public const LEVELS = [
        'tecnico',
        'tecnologo',
        'curso_corto',
        'diplomado',
    ];

    protected $fillable = [
        'code',
        'name',
        'level',
        'duration_months',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'duration_months' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class, 'training_program_id');
    }
}
