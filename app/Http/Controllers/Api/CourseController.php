<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Courses\StoreCourseRequest;
use App\Http\Requests\Courses\UpdateCourseRequest;
use App\Models\Course;
use App\Models\TrainingProgram;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class CourseController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Course::query()
            ->with(['trainingProgram:id,code,name,level', 'instructor:id,name,email'])
            ->withCount('enrollments');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('training_program_id')) {
            $query->where('training_program_id', $request->integer('training_program_id'));
        }

        if ($request->filled('instructor_id')) {
            $query->where('instructor_id', $request->integer('instructor_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        $perPage = min(max((int) $request->integer('per_page', 15), 1), 100);

        return response()->json($query->latest('id')->paginate($perPage));
    }

    public function store(StoreCourseRequest $request): JsonResponse
    {
        $data = $request->validated();

        $program = TrainingProgram::findOrFail($data['training_program_id']);
        if (! $program->is_active) {
            return response()->json([
                'message' => 'No se puede crear un curso en un programa de formación inactivo.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $instructor = User::findOrFail($data['instructor_id']);
        if (! $instructor->hasRole('instructor') || ! $instructor->isActive()) {
            return response()->json([
                'message' => 'El responsable asignado debe ser un instructor activo.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $data['status'] = $data['status'] ?? 'activo';
        $course = Course::create($data);

        return response()->json([
            'message' => 'Curso creado correctamente.',
            'data' => $course->load(['trainingProgram', 'instructor']),
        ], Response::HTTP_CREATED);
    }

    public function show(Course $course): JsonResponse
    {
        return response()->json([
            'data' => $course->load([
                'trainingProgram',
                'instructor.instructorProfile',
                'enrollments.apprentice:id,document_type,document_number,name,email,status',
                'evaluations',
            ]),
        ]);
    }

    public function update(UpdateCourseRequest $request, Course $course): JsonResponse
    {
        $data = $request->validated();

        if (isset($data['instructor_id'])) {
            $instructor = User::findOrFail($data['instructor_id']);
            if (! $instructor->hasRole('instructor') || ! $instructor->isActive()) {
                return response()->json([
                    'message' => 'El responsable asignado debe ser un instructor activo.',
                ], Response::HTTP_UNPROCESSABLE_ENTITY);
            }
        }

        $course->update($data);

        return response()->json([
            'message' => 'Curso actualizado correctamente.',
            'data' => $course->fresh(['trainingProgram', 'instructor']),
        ]);
    }

    public function updateStatus(Request $request, Course $course): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(Course::STATUSES)],
        ]);

        $course->update(['status' => $validated['status']]);

        return response()->json([
            'message' => 'Estado del curso actualizado correctamente.',
            'data' => $course->fresh(),
        ]);
    }

    public function assignInstructor(Request $request, Course $course): JsonResponse
    {
        $validated = $request->validate([
            'instructor_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        $instructor = User::findOrFail($validated['instructor_id']);
        if (! $instructor->hasRole('instructor') || ! $instructor->isActive()) {
            return response()->json([
                'message' => 'Solo se puede asignar un instructor activo.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $course->update(['instructor_id' => $instructor->id]);

        return response()->json([
            'message' => 'Instructor asignado al curso correctamente.',
            'data' => $course->fresh(['trainingProgram', 'instructor']),
        ]);
    }

    public function destroy(Course $course): JsonResponse
    {
        if ($course->enrollments()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar el curso porque tiene matrículas registradas.',
            ], Response::HTTP_CONFLICT);
        }

        $course->delete();

        return response()->json([
            'message' => 'Curso eliminado correctamente.',
        ]);
    }
}
