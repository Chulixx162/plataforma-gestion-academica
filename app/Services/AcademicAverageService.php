<?php

namespace App\Services;

use App\Models\Enrollment;

class AcademicAverageService
{
    public const PASSING_SCORE = 3.00;

    /**
     * Recalculate and persist the weighted final average and academic risk flag for an enrollment.
     */
    public function recalculateEnrollment(Enrollment $enrollment): Enrollment
    {
        $enrollment->load(['grades.evaluation']);

        $weightedSum = 0.0;

        foreach ($enrollment->grades as $grade) {
            if ($grade->evaluation) {
                $weight = (float) $grade->evaluation->weight_percentage;
                $weightedSum += ((float) $grade->score) * ($weight / 100);
            }
        }

        $finalAverage = round($weightedSum, 2);

        $enrollment->update([
            'final_average' => $finalAverage,
            'is_at_risk' => $finalAverage < self::PASSING_SCORE,
        ]);

        return $enrollment->fresh();
    }
}
