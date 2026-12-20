<?php

namespace Tests\Feature\Web;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FrontendIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_web_routes_and_frontend_assets_are_available(): void
    {
        $this->get('/')->assertRedirect('/login');

        $this->get('/login')
            ->assertOk()
            ->assertSee('AcadIA')
            ->assertSee('login-form');

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('sidebar-nav')
            ->assertSee('/js/modules.js')
            ->assertSee('/js/app.js');

        $this->assertFileExists(public_path('css/acadia.css'));
        $this->assertFileExists(public_path('js/api.js'));
        $this->assertFileExists(public_path('js/app.js'));
        $this->assertFileExists(public_path('js/modules.js'));
    }

    public function test_end_to_end_frontend_api_workflow(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin.e2e@pinto.edu.co',
            'password' => Hash::make('Password123!'),
            'role' => 'administrador',
            'status' => 'activo',
        ]);

        // 1. Login via API as frontend does
        $login = $this->postJson('/api/auth/login', [
            'email' => $admin->email,
            'password' => 'Password123!',
        ])->assertOk();

        $token = $login->json('token');

        // 2. Fetch dashboard KPIs
        $this->withToken($token)
            ->getJson('/api/reports/dashboard')
            ->assertOk()
            ->assertJsonStructure(['data' => ['kpis', 'course_averages', 'performance_distribution']]);

        // 3. Create instructor, apprentice, program, course, enrollment, evaluation & grade
        $instructorId = $this->withToken($token)->postJson('/api/instructors', [
            'document_type' => 'CC',
            'document_number' => '88001122',
            'name' => 'Instructor E2E',
            'email' => 'inst.e2e@pinto.edu.co',
            'password' => 'Password123!',
            'profession' => 'Ingeniero',
            'specialty' => 'Frontend & API',
        ])->assertCreated()->json('data.id');

        $apprenticeId = $this->withToken($token)->postJson('/api/apprentices', [
            'document_type' => 'CC',
            'document_number' => '88001133',
            'name' => 'Aprendiz E2E',
            'email' => 'apr.e2e@pinto.edu.co',
            'password' => 'Password123!',
        ])->assertCreated()->json('data.id');

        $programId = $this->withToken($token)->postJson('/api/training-programs', [
            'code' => 'E2E-100',
            'name' => 'Programa Integración',
            'level' => 'tecnologo',
            'duration_months' => 24,
        ])->assertCreated()->json('data.id');

        $courseId = $this->withToken($token)->postJson('/api/courses', [
            'training_program_id' => $programId,
            'instructor_id' => $instructorId,
            'code' => 'FICHA-E2E',
            'name' => 'Curso Integración',
            'max_capacity' => 25,
            'start_date' => '2026-12-01',
            'end_date' => '2027-03-01',
        ])->assertCreated()->json('data.id');

        $enrollmentId = $this->withToken($token)->postJson('/api/enrollments', [
            'apprentice_id' => $apprenticeId,
            'course_id' => $courseId,
        ])->assertCreated()->json('data.id');

        $evalId = $this->withToken($token)->postJson("/api/courses/{$courseId}/evaluations", [
            'title' => 'Evaluación Integral',
            'weight_percentage' => 100,
            'evaluation_date' => '2026-12-15',
        ])->assertCreated()->json('data.id');

        $this->withToken($token)->postJson("/api/evaluations/{$evalId}/grades", [
            'enrollment_id' => $enrollmentId,
            'score' => 2.4,
            'observations' => 'Bajo rendimiento en prueba',
        ])->assertOk()->assertJsonPath('data.enrollment.is_at_risk', true);

        // 4. Generate AI Report
        $this->withToken($token)->postJson('/api/ai-reports', [
            'target_type' => 'course',
            'target_id' => $courseId,
        ])->assertCreated()->assertJsonPath('data.risk_level', 'alto');

        // 5. Logout
        $this->withToken($token)->postJson('/api/auth/logout')->assertOk();
    }
}
