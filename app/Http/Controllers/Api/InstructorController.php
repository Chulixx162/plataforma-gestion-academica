<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Instructors\StoreInstructorRequest;
use App\Http\Requests\Instructors\UpdateInstructorRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class InstructorController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = User::query()
            ->where('role', 'instructor')
            ->with('instructorProfile')
            ->withCount('instructedCourses');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('document_number', 'like', "%{$search}%")
                    ->orWhereHas('instructorProfile', function ($pq) use ($search) {
                        $pq->where('specialty', 'like', "%{$search}%")
                            ->orWhere('profession', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->has('is_active')) {
            $isActive = filter_var($request->input('is_active'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($isActive !== null) {
                $query->whereHas('instructorProfile', fn ($pq) => $pq->where('is_active', $isActive));
            }
        }

        $perPage = min(max((int) $request->integer('per_page', 15), 1), 100);

        return response()->json($query->latest('id')->paginate($perPage));
    }

    public function store(StoreInstructorRequest $request): JsonResponse
    {
        $data = $request->validated();
        $isActive = $data['is_active'] ?? true;

        $instructor = DB::transaction(function () use ($data, $isActive) {
            $user = User::create([
                'document_type' => $data['document_type'],
                'document_number' => $data['document_number'],
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'instructor',
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'status' => $isActive ? 'activo' : 'inactivo',
            ]);

            $user->instructorProfile()->create([
                'profession' => $data['profession'],
                'specialty' => $data['specialty'],
                'is_active' => $isActive,
            ]);

            return $user;
        });

        return response()->json([
            'message' => 'Instructor registrado correctamente.',
            'data' => $instructor->load('instructorProfile'),
        ], Response::HTTP_CREATED);
    }

    public function show(User $instructor): JsonResponse
    {
        if (! $instructor->hasRole('instructor')) {
            return response()->json(['message' => 'El usuario indicado no es un instructor.'], Response::HTTP_NOT_FOUND);
        }

        return response()->json([
            'data' => $instructor->load([
                'instructorProfile',
                'instructedCourses' => fn ($q) => $q->with('trainingProgram')->withCount('enrollments'),
            ]),
        ]);
    }

    public function update(UpdateInstructorRequest $request, User $instructor): JsonResponse
    {
        if (! $instructor->hasRole('instructor')) {
            return response()->json(['message' => 'El usuario indicado no es un instructor.'], Response::HTTP_NOT_FOUND);
        }

        $data = $request->validated();

        DB::transaction(function () use ($instructor, $data) {
            $userFields = array_intersect_key($data, array_flip([
                'document_type', 'document_number', 'name', 'email', 'phone', 'address',
            ]));

            if (array_key_exists('is_active', $data)) {
                $userFields['status'] = $data['is_active'] ? 'activo' : 'inactivo';
            }

            if ($userFields !== []) {
                $instructor->update($userFields);
            }

            $profileFields = array_intersect_key($data, array_flip([
                'profession', 'specialty', 'is_active',
            ]));

            if ($profileFields !== []) {
                $instructor->instructorProfile()->updateOrCreate(
                    ['user_id' => $instructor->id],
                    $profileFields
                );
            }
        });

        return response()->json([
            'message' => 'Instructor actualizado correctamente.',
            'data' => $instructor->fresh('instructorProfile'),
        ]);
    }

    public function toggleStatus(Request $request, User $instructor): JsonResponse
    {
        if (! $instructor->hasRole('instructor')) {
            return response()->json(['message' => 'El usuario indicado no es un instructor.'], Response::HTTP_NOT_FOUND);
        }

        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $isActive = (bool) $validated['is_active'];

        DB::transaction(function () use ($instructor, $isActive) {
            $instructor->update(['status' => $isActive ? 'activo' : 'inactivo']);
            $instructor->instructorProfile()->updateOrCreate(
                ['user_id' => $instructor->id],
                ['is_active' => $isActive]
            );
        });

        return response()->json([
            'message' => 'Estado del instructor actualizado correctamente.',
            'data' => $instructor->fresh('instructorProfile'),
        ]);
    }

    public function myCourses(Request $request): JsonResponse
    {
        $courses = $request->user()
            ->instructedCourses()
            ->with('trainingProgram')
            ->withCount('enrollments')
            ->latest('id')
            ->get();

        return response()->json([
            'data' => $courses,
        ]);
    }
}
