<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use HasFactory;

    public const STATUSES = [
        'activo',
        'finalizado',
        'inactivo',
    ];

    protected $fillable = [
        'training_program_id',
        'instructor_id',
        'code',
        'name',
        'competencies',
        'max_capacity',
        'start_date',
        'end_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'max_capacity' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function trainingProgram(): BelongsTo
    {
        return $this->belongsTo(TrainingProgram::class, 'training_program_id');
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'course_id');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'course_id');
    }
}
