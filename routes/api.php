<?php

use App\Http\Controllers\Api\ApprenticeController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\EnrollmentController;
use App\Http\Controllers\Api\EvaluationController;
use App\Http\Controllers\Api\GradeController;
use App\Http\Controllers\Api\InstructorController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\TrainingProgramController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => response()->json([
    'status' => 'ok',
    'service' => 'Plataforma de Gestión Académica API',
]));

Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
        Route::put('/profile', [AuthController::class, 'updateProfile']);
        Route::put('/password', [AuthController::class, 'updatePassword']);
    });
});

Route::middleware('auth:sanctum')->group(function () {
    // Módulo 1: Usuarios (Administrador)
    Route::middleware('role:administrador')->prefix('users')->group(function () {
        Route::get('/', [UserController::class, 'index']);
        Route::post('/', [UserController::class, 'store']);
        Route::get('/{user}', [UserController::class, 'show']);
        Route::put('/{user}', [UserController::class, 'update']);
        Route::patch('/{user}/status', [UserController::class, 'updateStatus']);
        Route::delete('/{user}', [UserController::class, 'destroy']);
    });

    // Módulo 2: Aprendices (Administrador y Coordinador académico)
    Route::middleware('role:administrador,coordinador_academico')->prefix('apprentices')->group(function () {
        Route::get('/', [ApprenticeController::class, 'index']);
        Route::post('/', [ApprenticeController::class, 'store']);
        Route::get('/{apprentice}', [ApprenticeController::class, 'show']);
        Route::put('/{apprentice}', [ApprenticeController::class, 'update']);
        Route::patch('/{apprentice}/status', [ApprenticeController::class, 'updateStatus']);
        Route::get('/{apprentice}/documents', [ApprenticeController::class, 'documents']);
        Route::post('/{apprentice}/documents', [ApprenticeController::class, 'storeDocument']);
        Route::delete('/{apprentice}/documents/{document}', [ApprenticeController::class, 'destroyDocument']);
    });

    // Módulo 3: Instructores
    Route::middleware('role:administrador,coordinador_academico')->prefix('instructors')->group(function () {
        Route::get('/', [InstructorController::class, 'index']);
        Route::post('/', [InstructorController::class, 'store']);
        Route::get('/{instructor}', [InstructorController::class, 'show']);
        Route::put('/{instructor}', [InstructorController::class, 'update']);
        Route::patch('/{instructor}/status', [InstructorController::class, 'toggleStatus']);
    });

    Route::middleware('role:instructor')->get('/instructor/courses', [InstructorController::class, 'myCourses']);

    // Módulo 4: Programas de formación
    Route::middleware('role:administrador,coordinador_academico,director_academico,instructor')->prefix('training-programs')->group(function () {
        Route::get('/', [TrainingProgramController::class, 'index']);
        Route::get('/{trainingProgram}', [TrainingProgramController::class, 'show']);
    });

    Route::middleware('role:administrador,coordinador_academico')->prefix('training-programs')->group(function () {
        Route::post('/', [TrainingProgramController::class, 'store']);
        Route::put('/{trainingProgram}', [TrainingProgramController::class, 'update']);
        Route::patch('/{trainingProgram}/status', [TrainingProgramController::class, 'toggleStatus']);
        Route::delete('/{trainingProgram}', [TrainingProgramController::class, 'destroy']);
    });

    // Módulo 5: Cursos / Fichas
    Route::middleware('role:administrador,coordinador_academico,director_academico,instructor')->prefix('courses')->group(function () {
        Route::get('/', [CourseController::class, 'index']);
        Route::get('/{course}', [CourseController::class, 'show']);
    });

    Route::middleware('role:administrador,coordinador_academico')->prefix('courses')->group(function () {
        Route::post('/', [CourseController::class, 'store']);
        Route::put('/{course}', [CourseController::class, 'update']);
        Route::patch('/{course}/status', [CourseController::class, 'updateStatus']);
        Route::patch('/{course}/instructor', [CourseController::class, 'assignInstructor']);
        Route::delete('/{course}', [CourseController::class, 'destroy']);
    });

    // Módulo 6: Matrículas
    Route::middleware('role:administrador,coordinador_academico,instructor,director_academico')->get('/enrollments', [EnrollmentController::class, 'index']);
    Route::middleware('role:administrador,coordinador_academico,instructor,director_academico,aprendiz')->get('/enrollments/{enrollment}', [EnrollmentController::class, 'show']);

    Route::middleware('role:administrador,coordinador_academico')->group(function () {
        Route::post('/enrollments', [EnrollmentController::class, 'store']);
        Route::patch('/enrollments/{enrollment}/status', [EnrollmentController::class, 'updateStatus']);
    });

    Route::middleware('role:aprendiz')->get('/my-enrollments', [EnrollmentController::class, 'myEnrollments']);

    // Módulo 7: Evaluaciones y Calificaciones
    Route::middleware('role:administrador,coordinador_academico,instructor,aprendiz')->get('/courses/{course}/evaluations', [EvaluationController::class, 'index']);
    Route::middleware('role:administrador,coordinador_academico,instructor,director_academico')->get('/courses/{course}/at-risk', [EvaluationController::class, 'atRiskByCourse']);

    Route::middleware('role:instructor,administrador,coordinador_academico')->group(function () {
        Route::post('/courses/{course}/evaluations', [EvaluationController::class, 'store']);
        Route::put('/evaluations/{evaluation}', [EvaluationController::class, 'update']);
        Route::delete('/evaluations/{evaluation}', [EvaluationController::class, 'destroy']);
        Route::get('/evaluations/{evaluation}/grades', [GradeController::class, 'index']);
        Route::post('/evaluations/{evaluation}/grades', [GradeController::class, 'storeOrUpdate']);
    });

    // Módulo 8: Reportes e IA
    Route::middleware('role:administrador,coordinador_academico,instructor,aprendiz,director_academico')
        ->get('/reports/dashboard', [ReportController::class, 'dashboard']);

    Route::middleware('role:administrador,coordinador_academico,director_academico')->prefix('ai-reports')->group(function () {
        Route::get('/', [ReportController::class, 'aiReports']);
        Route::get('/{aiReport}', [ReportController::class, 'showAiReport']);
    });

    Route::middleware('role:administrador')->post('/ai-reports', [ReportController::class, 'generateAiReport']);
});
