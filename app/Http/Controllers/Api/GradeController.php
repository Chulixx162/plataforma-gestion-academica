<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Evaluations\StoreGradeRequest;
use App\Models\Enrollment;
use App\Models\Evaluation;
use App\Models\Grade;
use App\Services\AcademicAverageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GradeController extends Controller
{
    public function __construct(private readonly AcademicAverageService $averageService)
    {
    }

    public function index(Request $request, Evaluation $evaluation): JsonResponse
    {
        $user = $request->user();
        $course = $evaluation->course;

        if ($user->hasRole('instructor') && $course->instructor_id !== $user->id) {
            return response()->json(['message' => 'No tiene permisos para ver las calificaciones de este curso.'], Response::HTTP_FORBIDDEN);
        }

        $grades = $evaluation->grades()
            ->with('enrollment.apprentice:id,document_type,document_number,name,email')
            ->get();

        return response()->json([
            'data' => $grades,
        ]);
    }

    public function storeOrUpdate(StoreGradeRequest $request, Evaluation $evaluation): JsonResponse
    {
        $user = $request->user();
        $course = $evaluation->course;

        if ($user->hasRole('instructor') && $course->instructor_id !== $user->id) {
            return response()->json(['message' => 'Solo puede calificar evaluaciones de sus cursos asignados.'], Response::HTTP_FORBIDDEN);
        }

        $data = $request->validated();
        $enrollment = Enrollment::findOrFail($data['enrollment_id']);

        if ($enrollment->course_id !== $evaluation->course_id) {
            return response()->json([
                'message' => 'La matrícula seleccionada no pertenece al curso de esta evaluación.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $grade = Grade::updateOrCreate(
            [
                'enrollment_id' => $enrollment->id,
                'evaluation_id' => $evaluation->id,
            ],
            [
                'score' => $data['score'],
                'observations' => $data['observations'] ?? null,
                'graded_at' => now(),
            ]
        );

        $updatedEnrollment = $this->averageService->recalculateEnrollment($enrollment);

        return response()->json([
            'message' => 'Calificación registrada correctamente.',
            'data' => [
                'grade' => $grade->fresh(),
                'enrollment' => $updatedEnrollment,
            ],
        ]);
    }
}
