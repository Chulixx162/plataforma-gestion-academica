<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enrollment extends Model
{
    use HasFactory;

    public const STATUSES = [
        'activa',
        'retirada',
        'aprobada',
        'reprobada',
    ];

    protected $fillable = [
        'apprentice_id',
        'course_id',
        'enrollment_date',
        'status',
        'final_average',
        'is_at_risk',
    ];

    protected function casts(): array
    {
        return [
            'enrollment_date' => 'date',
            'final_average' => 'decimal:2',
            'is_at_risk' => 'boolean',
        ];
    }

    public function apprentice(): BelongsTo
    {
        return $this->belongsTo(User::class, 'apprentice_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class, 'enrollment_id');
    }
}
