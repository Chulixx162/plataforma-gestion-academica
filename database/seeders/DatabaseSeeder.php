<?php

namespace Database\Seeders;

use App\Models\AiReport;
use App\Models\ApprenticeDocument;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Evaluation;
use App\Models\Grade;
use App\Models\InstructorProfile;
use App\Models\TrainingProgram;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('Password123!');

        $admin = User::create([
            'document_type' => 'CC',
            'document_number' => '1000000001',
            'name' => 'Administrador General',
            'email' => 'admin@pinto.edu.co',
            'password' => $password,
            'role' => 'administrador',
            'phone' => '3001110001',
            'address' => 'Sede Principal',
            'status' => 'activo',
        ]);

        User::create([
            'document_type' => 'CC',
            'document_number' => '1000000002',
            'name' => 'Laura Coordinadora',
            'email' => 'coordinador@pinto.edu.co',
            'password' => $password,
            'role' => 'coordinador_academico',
            'phone' => '3001110002',
            'address' => 'Sede Principal',
            'status' => 'activo',
        ]);

        $instructor = User::create([
            'document_type' => 'CC',
            'document_number' => '1000000003',
            'name' => 'Carlos Instructor',
            'email' => 'instructor@pinto.edu.co',
            'password' => $password,
            'role' => 'instructor',
            'phone' => '3001110003',
            'address' => 'Bloque B',
            'status' => 'activo',
        ]);

        InstructorProfile::create([
            'user_id' => $instructor->id,
            'profession' => 'Ingeniero de Sistemas',
            'specialty' => 'Desarrollo Web y Bases de Datos',
            'is_active' => true,
        ]);

        User::create([
            'document_type' => 'CC',
            'document_number' => '1000000004',
            'name' => 'María Directora',
            'email' => 'director@pinto.edu.co',
            'password' => $password,
            'role' => 'director_academico',
            'phone' => '3001110004',
            'address' => 'Dirección Académica',
            'status' => 'activo',
        ]);

        $apprentice1 = User::create([
            'document_type' => 'CC',
            'document_number' => '1000000005',
            'name' => 'Juan Aprendiz',
            'email' => 'aprendiz@pinto.edu.co',
            'password' => $password,
            'role' => 'aprendiz',
            'phone' => '3001110005',
            'address' => 'Calle 10 #20-30',
            'status' => 'activo',
        ]);

        $apprentice2 = User::create([
            'document_type' => 'TI',
            'document_number' => '1000000006',
            'name' => 'Sofía Martínez',
            'email' => 'sofia.martinez@pinto.edu.co',
            'password' => $password,
            'role' => 'aprendiz',
            'phone' => '3001110006',
            'address' => 'Carrera 15 #40-12',
            'status' => 'activo',
        ]);

        ApprenticeDocument::create([
            'apprentice_id' => $apprentice1->id,
            'document_name' => 'Documento de Identidad',
            'document_type' => 'identificacion',
            'file_path' => 'documents/aprendices/1000000005_cc.pdf',
            'uploaded_at' => now(),
        ]);

        $program = TrainingProgram::create([
            'code' => 'ADSO-2026',
            'name' => 'Análisis y Desarrollo de Software',
            'level' => 'tecnologo',
            'duration_months' => 27,
            'description' => 'Programa de formación tecnológica en ingeniería de software y desarrollo web.',
            'is_active' => true,
        ]);

        $course = Course::create([
            'training_program_id' => $program->id,
            'instructor_id' => $instructor->id,
            'code' => 'FICHA-299010',
            'name' => 'Desarrollo Backend con Laravel y MySQL',
            'competencies' => 'Diseño de bases de datos, API REST, autenticación y pruebas.',
            'max_capacity' => 30,
            'start_date' => '2026-11-01',
            'end_date' => '2027-03-31',
            'status' => 'activo',
        ]);

        $eval1 = Evaluation::create([
            'course_id' => $course->id,
            'title' => 'Taller Modelo Entidad-Relación',
            'description' => 'Normalización y migraciones en MySQL.',
            'weight_percentage' => 30.00,
            'max_score' => 5.00,
            'evaluation_date' => '2026-12-01',
        ]);

        $eval2 = Evaluation::create([
            'course_id' => $course->id,
            'title' => 'Parcial API REST y RBAC',
            'description' => 'Implementación de endpoints y control de roles.',
            'weight_percentage' => 40.00,
            'max_score' => 5.00,
            'evaluation_date' => '2026-12-10',
        ]);

        $eval3 = Evaluation::create([
            'course_id' => $course->id,
            'title' => 'Proyecto Final Backend',
            'description' => 'Entrega integral con documentación OpenAPI.',
            'weight_percentage' => 30.00,
            'max_score' => 5.00,
            'evaluation_date' => '2026-12-20',
        ]);

        // Matrícula 1: Juan Aprendiz (4.20 -> sin riesgo)
        $enrollment1 = Enrollment::create([
            'apprentice_id' => $apprentice1->id,
            'course_id' => $course->id,
            'enrollment_date' => '2026-11-01',
            'status' => 'activa',
            'final_average' => 4.20,
            'is_at_risk' => false,
        ]);

        Grade::create([
            'enrollment_id' => $enrollment1->id,
            'evaluation_id' => $eval1->id,
            'score' => 4.50,
            'observations' => 'Excelente diseño relacional.',
            'graded_at' => now(),
        ]);

        Grade::create([
            'enrollment_id' => $enrollment1->id,
            'evaluation_id' => $eval2->id,
            'score' => 4.00,
            'observations' => 'Buena estructura de controladores.',
            'graded_at' => now(),
        ]);

        Grade::create([
            'enrollment_id' => $enrollment1->id,
            'evaluation_id' => $eval3->id,
            'score' => 4.17,
            'observations' => 'Cumple con los estándares PSR-12.',
            'graded_at' => now(),
        ]);

        // Matrícula 2: Sofía Martínez (2.30 -> en riesgo académico)
        $enrollment2 = Enrollment::create([
            'apprentice_id' => $apprentice2->id,
            'course_id' => $course->id,
            'enrollment_date' => '2026-11-01',
            'status' => 'activa',
            'final_average' => 2.30,
            'is_at_risk' => true,
        ]);

        Grade::create([
            'enrollment_id' => $enrollment2->id,
            'evaluation_id' => $eval1->id,
            'score' => 2.50,
            'observations' => 'Faltaron llaves foráneas en el diagrama.',
            'graded_at' => now(),
        ]);

        Grade::create([
            'enrollment_id' => $enrollment2->id,
            'evaluation_id' => $eval2->id,
            'score' => 2.00,
            'observations' => 'Requiere refuerzo en middlewares RBAC.',
            'graded_at' => now(),
        ]);

        Grade::create([
            'enrollment_id' => $enrollment2->id,
            'evaluation_id' => $eval3->id,
            'score' => 2.50,
            'observations' => 'Entrega incompleta.',
            'graded_at' => now(),
        ]);

        AiReport::create([
            'requested_by' => $admin->id,
            'target_type' => 'course',
            'target_id' => $course->id,
            'risk_level' => 'medio',
            'summary' => 'El curso FICHA-299010 presenta un promedio general de 3.25 con 1 aprendiz en riesgo académico (50%).',
            'recommendations' => 'Programar tutoría de refuerzo en modelado de datos y seguridad API para Sofía Martínez.',
            'metrics_snapshot' => [
                'course_code' => 'FICHA-299010',
                'total_enrollments' => 2,
                'at_risk_count' => 1,
                'course_average' => 3.25,
            ],
            'generated_at' => now(),
        ]);
    }
}
