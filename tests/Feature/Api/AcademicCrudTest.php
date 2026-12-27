<?php

namespace Tests\Feature\Api;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Evaluation;
use App\Models\TrainingProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademicCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_users_and_non_admin_is_forbidden(): void
    {
        $admin = User::factory()->create(['role' => 'administrador', 'status' => 'activo']);
        $aprendiz = User::factory()->create(['role' => 'aprendiz', 'status' => 'activo']);

        $this->actingAs($aprendiz, 'sanctum')
            ->getJson('/api/users')
            ->assertForbidden();

        $createResponse = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/users', [
                'document_type' => 'CC',
                'document_number' => '1099887766',
                'name' => 'Nuevo Coordinador',
                'email' => 'coord.nuevo@pinto.edu.co',
                'password' => 'Password123!',
                'role' => 'coordinador_academico',
            ]);

        $createResponse->assertCreated()
            ->assertJsonPath('data.role', 'coordinador_academico');

        $userId = $createResponse->json('data.id');

        $this->actingAs($admin, 'sanctum')
            ->patchJson("/api/users/{$userId}/status", ['status' => 'inactivo'])
            ->assertOk()
            ->assertJsonPath('data.status', 'inactivo');
    }

    public function test_coordinator_can_manage_apprentices_instructors_programs_and_courses(): void
    {
        $coordinator = User::factory()->create(['role' => 'coordinador_academico', 'status' => 'activo']);

        $apprenticeRes = $this->actingAs($coordinator, 'sanctum')
            ->postJson('/api/apprentices', [
                'document_type' => 'TI',
                'document_number' => '2000000001',
                'name' => 'Camila Aprendiz',
                'email' => 'camila@pinto.edu.co',
                'password' => 'Password123!',
            ]);
        $apprenticeRes->assertCreated();
        $apprenticeId = $apprenticeRes->json('data.id');

        $this->actingAs($coordinator, 'sanctum')
            ->postJson("/api/apprentices/{$apprenticeId}/documents", [
                'document_name' => 'Cédula',
                'document_type' => 'identificacion',
                'file_path' => 'documents/aprendices/2000000001.pdf',
            ])
            ->assertCreated();

        $instructorRes = $this->actingAs($coordinator, 'sanctum')
            ->postJson('/api/instructors', [
                'document_type' => 'CC',
                'document_number' => '2000000002',
                'name' => 'Andrés Docente',
                'email' => 'andres@pinto.edu.co',
                'password' => 'Password123!',
                'profession' => 'Ingeniero de Software',
                'specialty' => 'APIs REST',
            ]);
        $instructorRes->assertCreated();
        $instructorId = $instructorRes->json('data.id');

        $programRes = $this->actingAs($coordinator, 'sanctum')
            ->postJson('/api/training-programs', [
                'code' => 'ADSO-99',
                'name' => 'Tecnología en Software',
                'level' => 'tecnologo',
                'duration_months' => 24,
            ]);
        $programRes->assertCreated();
        $programId = $programRes->json('data.id');

        $courseRes = $this->actingAs($coordinator, 'sanctum')
            ->postJson('/api/courses', [
                'training_program_id' => $programId,
                'instructor_id' => $instructorId,
                'code' => 'FICHA-9901',
                'name' => 'Backend Laravel',
                'competencies' => 'REST y MySQL',
                'max_capacity' => 1,
                'start_date' => '2026-11-01',
                'end_date' => '2027-02-01',
            ]);
        $courseRes->assertCreated();
        $courseId = $courseRes->json('data.id');

        $this->actingAs($coordinator, 'sanctum')
            ->postJson('/api/enrollments', [
                'apprentice_id' => $apprenticeId,
                'course_id' => $courseId,
            ])
            ->assertCreated();

        // Duplicate enrollment should fail
        $this->actingAs($coordinator, 'sanctum')
            ->postJson('/api/enrollments', [
                'apprentice_id' => $apprenticeId,
                'course_id' => $courseId,
            ])
            ->assertStatus(409);

        // Max capacity reached should fail for second apprentice
        $apprentice2 = User::factory()->create(['role' => 'aprendiz', 'status' => 'activo']);
        $this->actingAs($coordinator, 'sanctum')
            ->postJson('/api/enrollments', [
                'apprentice_id' => $apprentice2->id,
                'course_id' => $courseId,
            ])
            ->assertStatus(422);
    }

    public function test_instructor_evaluations_grades_risk_calculation_and_ai_reports(): void
    {
        $admin = User::factory()->create(['role' => 'administrador', 'status' => 'activo']);
        $instructor = User::factory()->create(['role' => 'instructor', 'status' => 'activo']);
        $apprentice = User::factory()->create(['role' => 'aprendiz', 'status' => 'activo']);

        $program = TrainingProgram::create([
            'code' => 'PROG-1',
            'name' => 'Programa Prueba',
            'level' => 'tecnico',
            'duration_months' => 12,
            'is_active' => true,
        ]);

        $course = Course::create([
            'training_program_id' => $program->id,
            'instructor_id' => $instructor->id,
            'code' => 'CUR-1',
            'name' => 'Curso Prueba',
            'max_capacity' => 20,
            'start_date' => '2026-11-01',
            'end_date' => '2027-01-31',
            'status' => 'activo',
        ]);

        $enrollment = Enrollment::create([
            'apprentice_id' => $apprentice->id,
            'course_id' => $course->id,
            'enrollment_date' => '2026-11-01',
            'status' => 'activa',
            'final_average' => 0.00,
            'is_at_risk' => false,
        ]);

        $eval1 = $this->actingAs($instructor, 'sanctum')
            ->postJson("/api/courses/{$course->id}/evaluations", [
                'title' => 'Parcial 1',
                'weight_percentage' => 60,
                'evaluation_date' => '2026-12-01',
            ])
            ->assertCreated();

        // Exceeding 100% weight should fail
        $this->actingAs($instructor, 'sanctum')
            ->postJson("/api/courses/{$course->id}/evaluations", [
                'title' => 'Parcial 2',
                'weight_percentage' => 50,
                'evaluation_date' => '2026-12-15',
            ])
            ->assertStatus(422);

        $evaluationId = $eval1->json('data.id');

        // Grade below 3.0 triggers risk
        $this->actingAs($instructor, 'sanctum')
            ->postJson("/api/evaluations/{$evaluationId}/grades", [
                'enrollment_id' => $enrollment->id,
                'score' => 2.5,
                'observations' => 'Requiere refuerzo',
            ])
            ->assertOk()
            ->assertJsonPath('data.enrollment.is_at_risk', true);

        $this->actingAs($instructor, 'sanctum')
            ->getJson("/api/courses/{$course->id}/at-risk")
            ->assertOk()
            ->assertJsonCount(1, 'data');

        // Dashboard accessible to apprentice
        $this->actingAs($apprentice, 'sanctum')
            ->getJson('/api/reports/dashboard')
            ->assertOk()
            ->assertJsonPath('data.role', 'aprendiz');

        // AI Report only admin
        $this->actingAs($instructor, 'sanctum')
            ->postJson('/api/ai-reports', [
                'target_type' => 'course',
                'target_id' => $course->id,
            ])
            ->assertForbidden();

        $this->actingAs($admin, 'sanctum')
            ->postJson('/api/ai-reports', [
                'target_type' => 'course',
                'target_id' => $course->id,
            ])
            ->assertCreated()
            ->assertJsonPath('data.target_type', 'course');
    }
}
