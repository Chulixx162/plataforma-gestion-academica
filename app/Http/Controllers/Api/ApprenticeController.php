<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Apprentices\StoreApprenticeDocumentRequest;
use App\Http\Requests\Apprentices\StoreApprenticeRequest;
use App\Http\Requests\Apprentices\UpdateApprenticeRequest;
use App\Http\Requests\Users\UpdateUserStatusRequest;
use App\Models\ApprenticeDocument;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class ApprenticeController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = User::query()->where('role', 'aprendiz');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('document_number', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        $perPage = min(max((int) $request->integer('per_page', 15), 1), 100);

        return response()->json($query->latest('id')->paginate($perPage));
    }

    public function store(StoreApprenticeRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['role'] = 'aprendiz';
        $data['status'] = $data['status'] ?? 'activo';

        $apprentice = User::create($data);

        return response()->json([
            'message' => 'Aprendiz registrado correctamente.',
            'data' => $apprentice,
        ], Response::HTTP_CREATED);
    }

    public function show(User $apprentice): JsonResponse
    {
        if (! $apprentice->hasRole('aprendiz')) {
            return response()->json(['message' => 'El usuario indicado no es un aprendiz.'], Response::HTTP_NOT_FOUND);
        }

        return response()->json([
            'data' => $apprentice->load([
                'apprenticeDocuments',
                'enrollments.course.trainingProgram',
            ]),
        ]);
    }

    public function update(UpdateApprenticeRequest $request, User $apprentice): JsonResponse
    {
        if (! $apprentice->hasRole('aprendiz')) {
            return response()->json(['message' => 'El usuario indicado no es un aprendiz.'], Response::HTTP_NOT_FOUND);
        }

        $apprentice->update($request->validated());

        return response()->json([
            'message' => 'Datos del aprendiz actualizados correctamente.',
            'data' => $apprentice->fresh(),
        ]);
    }

    public function updateStatus(UpdateUserStatusRequest $request, User $apprentice): JsonResponse
    {
        if (! $apprentice->hasRole('aprendiz')) {
            return response()->json(['message' => 'El usuario indicado no es un aprendiz.'], Response::HTTP_NOT_FOUND);
        }

        $apprentice->update(['status' => $request->string('status')->toString()]);

        return response()->json([
            'message' => 'Estado del aprendiz actualizado correctamente.',
            'data' => $apprentice->fresh(),
        ]);
    }

    public function documents(User $apprentice): JsonResponse
    {
        if (! $apprentice->hasRole('aprendiz')) {
            return response()->json(['message' => 'El usuario indicado no es un aprendiz.'], Response::HTTP_NOT_FOUND);
        }

        return response()->json([
            'data' => $apprentice->apprenticeDocuments()->latest('uploaded_at')->get(),
        ]);
    }

    public function storeDocument(StoreApprenticeDocumentRequest $request, User $apprentice): JsonResponse
    {
        if (! $apprentice->hasRole('aprendiz')) {
            return response()->json(['message' => 'El usuario indicado no es un aprendiz.'], Response::HTTP_NOT_FOUND);
        }

        $filePath = $request->hasFile('file')
            ? $request->file('file')->store('documents/aprendices', 'public')
            : $request->string('file_path')->toString();

        $document = $apprentice->apprenticeDocuments()->create([
            'document_name' => $request->string('document_name')->toString(),
            'document_type' => $request->string('document_type')->toString(),
            'file_path' => $filePath,
            'uploaded_at' => now(),
        ]);

        return response()->json([
            'message' => 'Documento registrado correctamente.',
            'data' => $document,
        ], Response::HTTP_CREATED);
    }

    public function destroyDocument(User $apprentice, ApprenticeDocument $document): JsonResponse
    {
        if (! $apprentice->hasRole('aprendiz') || $document->apprentice_id !== $apprentice->id) {
            return response()->json(['message' => 'Documento no encontrado para este aprendiz.'], Response::HTTP_NOT_FOUND);
        }

        if (Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        return response()->json([
            'message' => 'Documento eliminado correctamente.',
        ]);
    }
}
