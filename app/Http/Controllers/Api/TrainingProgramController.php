<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TrainingPrograms\StoreTrainingProgramRequest;
use App\Http\Requests\TrainingPrograms\UpdateTrainingProgramRequest;
use App\Models\TrainingProgram;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrainingProgramController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = TrainingProgram::query()->withCount('courses');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('level')) {
            $query->where('level', $request->string('level')->toString());
        }

        if ($request->has('is_active')) {
            $isActive = filter_var($request->input('is_active'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($isActive !== null) {
                $query->where('is_active', $isActive);
            }
        }

        $perPage = min(max((int) $request->integer('per_page', 15), 1), 100);

        return response()->json($query->latest('id')->paginate($perPage));
    }

    public function store(StoreTrainingProgramRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['is_active'] = $data['is_active'] ?? true;

        $program = TrainingProgram::create($data);

        return response()->json([
            'message' => 'Programa de formación creado correctamente.',
            'data' => $program,
        ], Response::HTTP_CREATED);
    }

    public function show(TrainingProgram $trainingProgram): JsonResponse
    {
        $trainingProgram->load([
            'courses' => fn ($q) => $q->with('instructor:id,name,email')->withCount('enrollments'),
        ]);

        return response()->json([
            'data' => $trainingProgram,
        ]);
    }

    public function update(UpdateTrainingProgramRequest $request, TrainingProgram $trainingProgram): JsonResponse
    {
        $trainingProgram->update($request->validated());

        return response()->json([
            'message' => 'Programa de formación actualizado correctamente.',
            'data' => $trainingProgram->fresh(),
        ]);
    }

    public function toggleStatus(Request $request, TrainingProgram $trainingProgram): JsonResponse
    {
        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $trainingProgram->update(['is_active' => (bool) $validated['is_active']]);

        return response()->json([
            'message' => 'Estado del programa actualizado correctamente.',
            'data' => $trainingProgram->fresh(),
        ]);
    }

    public function destroy(TrainingProgram $trainingProgram): JsonResponse
    {
        if ($trainingProgram->courses()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar el programa porque tiene cursos asociados.',
            ], Response::HTTP_CONFLICT);
        }

        $trainingProgram->delete();

        return response()->json([
            'message' => 'Programa de formación eliminado correctamente.',
        ]);
    }
}
