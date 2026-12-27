<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Evaluations\StoreEvaluationRequest;
use App\Http\Requests\Evaluations\UpdateEvaluationRequest;
use App\Models\Course;
use App\Models\Evaluation;
use App\Services\AcademicAverageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EvaluationController extends Controller
{
    public function __construct(private readonly AcademicAverageService $averageService)
    {
    }

    public function index(Request $request, Course $course): JsonResponse
    {
        $user = $request->user();

        if ($user->hasRole('aprendiz')) {
            $enrolled = $course->enrollments()->where('apprentice_id', $user->id)->exists();
            if (! $enrolled) {
                return response()->json(['message' => 'No está matriculado en este curso.'], Response::HTTP_FORBIDDEN);
            }
        }

        $evaluations = $course->evaluations()->orderBy('evaluation_date')->get();
        $accumulatedWeight = round((float) $evaluations->sum('weight_percentage'), 2);

        return response()->json([
            'data' => $evaluations,
            'meta' => [
                'accumulated_weight' => $accumulatedWeight,
                'available_weight' => round(max(0, 100 - $accumulatedWeight), 2),
            ],
        ]);
    }

    public function store(StoreEvaluationRequest $request, Course $course): JsonResponse
    {
        $user = $request->user();
        if ($user->hasRole('instructor') && $course->instructor_id !== $user->id) {
            return response()->json(['message' => 'Solo puede crear evaluaciones en sus cursos asignados.'], Response::HTTP_FORBIDDEN);
        }

        $data = $request->validated();
        $currentWeight = (float) $course->evaluations()->sum('weight_percentage');
        $newWeight = (float) $data['weight_percentage'];

        if (round($currentWeight + $newWeight, 2) > 100.00) {
            return response()->json([
                'message' => 'La suma de porcentajes del curso no puede superar el 100%.',
                'meta' => [
                    'accumulated_weight' => round($currentWeight, 2),
                    'available_weight' => round(max(0, 100 - $currentWeight), 2),
                ],
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $evaluation = $course->evaluations()->create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'weight_percentage' => $newWeight,
            'max_score' => $data['max_score'] ?? 5.00,
            'evaluation_date' => $data['evaluation_date'],
        ]);

        $newAccumulated = round($currentWeight + $newWeight, 2);

        return response()->json([
            'message' => 'Evaluación creada correctamente.',
            'data' => $evaluation,
            'meta' => [
                'accumulated_weight' => $newAccumulated,
                'available_weight' => round(max(0, 100 - $newAccumulated), 2),
            ],
        ], Response::HTTP_CREATED);
    }

    public function update(UpdateEvaluationRequest $request, Evaluation $evaluation): JsonResponse
    {
        $user = $request->user();
        $course = $evaluation->course;

        if ($user->hasRole('instructor') && $course->instructor_id !== $user->id) {
            return response()->json(['message' => 'Solo puede editar evaluaciones en sus cursos asignados.'], Response::HTTP_FORBIDDEN);
        }

        $data = $request->validated();

        if (isset($data['weight_percentage'])) {
            $otherWeight = (float) $course->evaluations()->where('id', '!=', $evaluation->id)->sum('weight_percentage');
            $newWeight = (float) $data['weight_percentage'];

            if (round($otherWeight + $newWeight, 2) > 100.00) {
                return response()->json([
                    'message' => 'La suma de porcentajes del curso no puede superar el 100%.',
                ], Response::HTTP_UNPROCESSABLE_ENTITY);
            }
        }

        $evaluation->update($data);

        if (isset($data['weight_percentage'])) {
            $course->enrollments()->each(fn ($enrollment) => $this->averageService->recalculateEnrollment($enrollment));
        }

        return response()->json([
            'message' => 'Evaluación actualizada correctamente.',
            'data' => $evaluation->fresh(),
        ]);
    }

    public function destroy(Request $request, Evaluation $evaluation): JsonResponse
    {
        $user = $request->user();
        $course = $evaluation->course;

        if ($user->hasRole('instructor') && $course->instructor_id !== $user->id) {
            return response()->json(['message' => 'Solo puede eliminar evaluaciones en sus cursos asignados.'], Response::HTTP_FORBIDDEN);
        }

        $evaluation->delete();

        $course->enrollments()->each(fn ($enrollment) => $this->averageService->recalculateEnrollment($enrollment));

        return response()->json([
            'message' => 'Evaluación eliminada correctamente.',
        ]);
    }

    public function atRiskByCourse(Request $request, Course $course): JsonResponse
    {
        $user = $request->user();
        if ($user->hasRole('instructor') && $course->instructor_id !== $user->id) {
            return response()->json(['message' => 'No tiene permisos para consultar este curso.'], Response::HTTP_FORBIDDEN);
        }

        $atRiskEnrollments = $course->enrollments()
            ->where('is_at_risk', true)
            ->with('apprentice:id,document_type,document_number,name,email,status')
            ->get();

        return response()->json([
            'data' => $atRiskEnrollments,
        ]);
    }
}
