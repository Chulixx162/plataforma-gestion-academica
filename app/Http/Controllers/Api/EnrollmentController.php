<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Enrollments\StoreEnrollmentRequest;
use App\Http\Requests\Enrollments\UpdateEnrollmentStatusRequest;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnrollmentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = Enrollment::query()->with([
            'apprentice:id,document_type,document_number,name,email,status',
            'course:id,code,name,instructor_id,status',
        ]);

        if ($user->hasRole('instructor')) {
            $query->whereHas('course', fn ($q) => $q->where('instructor_id', $user->id));
        }

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->integer('course_id'));
        }

        if ($request->filled('apprentice_id')) {
            $query->where('apprentice_id', $request->integer('apprentice_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->has('is_at_risk')) {
            $isAtRisk = filter_var($request->input('is_at_risk'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($isAtRisk !== null) {
                $query->where('is_at_risk', $isAtRisk);
            }
        }

        $perPage = min(max((int) $request->integer('per_page', 15), 1), 100);

        return response()->json($query->latest('id')->paginate($perPage));
    }

    public function store(StoreEnrollmentRequest $request): JsonResponse
    {
        $data = $request->validated();

        $apprentice = User::findOrFail($data['apprentice_id']);
        if (! $apprentice->hasRole('aprendiz') || ! $apprentice->isActive()) {
            return response()->json([
                'message' => 'Solo se pueden matricular aprendices en estado activo.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $course = Course::findOrFail($data['course_id']);
        if ($course->status !== 'activo') {
            return response()->json([
                'message' => 'El curso seleccionado no admite nuevas matrículas porque no está activo.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $exists = Enrollment::where('apprentice_id', $apprentice->id)
            ->where('course_id', $course->id)
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'El aprendiz ya se encuentra matriculado en este curso.',
            ], Response::HTTP_CONFLICT);
        }

        $activeCount = $course->enrollments()->where('status', 'activa')->count();
        if ($activeCount >= $course->max_capacity) {
            return response()->json([
                'message' => 'El curso ha alcanzado su cupo máximo permitido.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $enrollment = Enrollment::create([
            'apprentice_id' => $apprentice->id,
            'course_id' => $course->id,
            'enrollment_date' => $data['enrollment_date'] ?? now()->toDateString(),
            'status' => 'activa',
            'final_average' => 0.00,
            'is_at_risk' => false,
        ]);

        return response()->json([
            'message' => 'Matrícula registrada correctamente.',
            'data' => $enrollment->load(['apprentice', 'course']),
        ], Response::HTTP_CREATED);
    }

    public function show(Request $request, Enrollment $enrollment): JsonResponse
    {
        $user = $request->user();
        if ($user->hasRole('aprendiz') && $enrollment->apprentice_id !== $user->id) {
            return response()->json(['message' => 'No tiene permisos para ver esta matrícula.'], Response::HTTP_FORBIDDEN);
        }

        if ($user->hasRole('instructor') && $enrollment->course?->instructor_id !== $user->id) {
            return response()->json(['message' => 'No tiene permisos para ver esta matrícula.'], Response::HTTP_FORBIDDEN);
        }

        return response()->json([
            'data' => $enrollment->load([
                'apprentice:id,document_type,document_number,name,email,status',
                'course.trainingProgram',
                'grades.evaluation',
            ]),
        ]);
    }

    public function updateStatus(UpdateEnrollmentStatusRequest $request, Enrollment $enrollment): JsonResponse
    {
        $enrollment->update(['status' => $request->string('status')->toString()]);

        return response()->json([
            'message' => 'Estado de la matrícula actualizado correctamente.',
            'data' => $enrollment->fresh(['apprentice', 'course']),
        ]);
    }

    public function myEnrollments(Request $request): JsonResponse
    {
        $enrollments = $request->user()
            ->enrollments()
            ->with([
                'course.trainingProgram',
                'course.instructor:id,name,email',
                'course.evaluations',
                'grades.evaluation',
            ])
            ->latest('id')
            ->get();

        return response()->json([
            'data' => $enrollments,
        ]);
    }
}
