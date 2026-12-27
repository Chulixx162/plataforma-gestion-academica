<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Users\StoreUserRequest;
use App\Http\Requests\Users\UpdateUserRequest;
use App\Http\Requests\Users\UpdateUserStatusRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = User::query()->with('instructorProfile');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('document_number', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->string('role')->toString());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        $perPage = min(max((int) $request->integer('per_page', 15), 1), 100);

        return response()->json($query->latest('id')->paginate($perPage));
    }

    public function store(StoreUserRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['status'] = $data['status'] ?? 'activo';

        $user = User::create($data);

        return response()->json([
            'message' => 'Usuario creado correctamente.',
            'data' => $user->load('instructorProfile'),
        ], Response::HTTP_CREATED);
    }

    public function show(User $user): JsonResponse
    {
        return response()->json([
            'data' => $user->load('instructorProfile'),
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        $data = $request->validated();

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return response()->json([
            'message' => 'Usuario actualizado correctamente.',
            'data' => $user->fresh('instructorProfile'),
        ]);
    }

    public function updateStatus(UpdateUserStatusRequest $request, User $user): JsonResponse
    {
        if ($user->id === $request->user()->id && $request->string('status')->toString() !== 'activo') {
            return response()->json([
                'message' => 'No puede inactivar su propia cuenta.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $user->update(['status' => $request->string('status')->toString()]);

        return response()->json([
            'message' => 'Estado del usuario actualizado correctamente.',
            'data' => $user->fresh(),
        ]);
    }

    public function destroy(Request $request, User $user): JsonResponse
    {
        if ($user->id === $request->user()->id) {
            return response()->json([
                'message' => 'No puede eliminar su propia cuenta.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        if ($user->instructedCourses()->exists() || $user->enrollments()->exists() || $user->aiReports()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar el usuario porque tiene registros académicos asociados. Considere inactivarlo.',
            ], Response::HTTP_CONFLICT);
        }

        $user->delete();

        return response()->json([
            'message' => 'Usuario eliminado correctamente.',
        ]);
    }
}
