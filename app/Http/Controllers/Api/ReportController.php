<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Reports\GenerateAiReportRequest;
use App\Models\AiReport;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\TrainingProgram;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    public function dashboard(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user->hasRole('aprendiz')) {
            $enrollments = $user->enrollments()->with('course:id,code,name,status')->get();

            return response()->json([
                'data' => [
                    'role' => $user->role,
                    'kpis' => [
                        'total_enrollments' => $enrollments->count(),
                        'active_enrollments' => $enrollments->where('status', 'activa')->count(),
                        'overall_average' => round((float) ($enrollments->avg('final_average') ?? 0), 2),
                        'at_risk_courses' => $enrollments->where('is_at_risk', true)->count(),
                    ],
                    'course_averages' => $enrollments->map(fn ($e) => [
                        'course_code' => $e->course?->code,
                        'course_name' => $e->course?->name,
                        'average' => (float) $e->final_average,
                    ])->values(),
                    'performance_distribution' => $this->buildDistribution($enrollments),
                ],
            ]);
        }

        $enrollmentQuery = Enrollment::query();
        $courseQuery = Course::query();

        if ($user->hasRole('instructor')) {
            $courseQuery->where('instructor_id', $user->id);
            $enrollmentQuery->whereHas('course', fn ($q) => $q->where('instructor_id', $user->id));
        }

        $enrollments = $enrollmentQuery->get();
        $courses = $courseQuery->withAvg('enrollments', 'final_average')->get();

        return response()->json([
            'data' => [
                'role' => $user->role,
                'kpis' => [
                    'total_programs' => TrainingProgram::where('is_active', true)->count(),
                    'total_courses' => $courses->count(),
                    'total_apprentices' => User::where('role', 'aprendiz')->where('status', 'activo')->count(),
                    'total_enrollments' => $enrollments->count(),
                    'at_risk_count' => $enrollments->where('is_at_risk', true)->count(),
                    'overall_average' => round((float) ($enrollments->avg('final_average') ?? 0), 2),
                ],
                'course_averages' => $courses->map(fn ($c) => [
                    'course_id' => $c->id,
                    'course_code' => $c->code,
                    'course_name' => $c->name,
                    'average' => round((float) ($c->enrollments_avg_final_average ?? 0), 2),
                ])->values(),
                'performance_distribution' => $this->buildDistribution($enrollments),
            ],
        ]);
    }

    public function aiReports(Request $request): JsonResponse
    {
        $query = AiReport::query()->with('requester:id,name,email,role');

        if ($request->filled('target_type')) {
            $query->where('target_type', $request->string('target_type')->toString());
        }

        if ($request->filled('risk_level')) {
            $query->where('risk_level', $request->string('risk_level')->toString());
        }

        $perPage = min(max((int) $request->integer('per_page', 15), 1), 100);

        return response()->json($query->latest('generated_at')->paginate($perPage));
    }

    public function showAiReport(AiReport $aiReport): JsonResponse
    {
        return response()->json([
            'data' => $aiReport->load('requester:id,name,email,role'),
        ]);
    }

    public function generateAiReport(GenerateAiReportRequest $request): JsonResponse
    {
        $targetType = $request->string('target_type')->toString();
        $targetId = $request->integer('target_id');

        if ($targetType === 'course') {
            $course = Course::with('enrollments')->find($targetId);
            if (! $course) {
                return response()->json(['message' => 'Curso no encontrado.'], Response::HTTP_NOT_FOUND);
            }

            $total = $course->enrollments->count();
            $atRisk = $course->enrollments->where('is_at_risk', true)->count();
            $avg = round((float) ($course->enrollments->avg('final_average') ?? 0), 2);
            $riskRatio = $total > 0 ? ($atRisk / $total) : 0;
            $riskLevel = $riskRatio >= 0.5 || ($total > 0 && $avg < 3.0) ? 'alto' : ($atRisk > 0 ? 'medio' : 'bajo');

            $snapshot = [
                'course_code' => $course->code,
                'course_name' => $course->name,
                'total_enrollments' => $total,
                'at_risk_count' => $atRisk,
                'course_average' => $avg,
            ];

            $summary = "El curso {$course->code} ({$course->name}) registra {$total} matrícula(s), promedio general de {$avg} y {$atRisk} aprendiz(ces) en riesgo académico.";
            $recommendations = $atRisk > 0
                ? 'Programar sesiones de tutoría y seguimiento individualizado para los aprendices con promedio inferior a 3.0.'
                : 'Mantener la estrategia pedagógica actual y continuar el monitoreo periódico de evaluaciones.';
        } else {
            $apprentice = User::where('role', 'aprendiz')->with('enrollments.course')->find($targetId);
            if (! $apprentice) {
                return response()->json(['message' => 'Aprendiz no encontrado.'], Response::HTTP_NOT_FOUND);
            }

            $total = $apprentice->enrollments->count();
            $atRisk = $apprentice->enrollments->where('is_at_risk', true)->count();
            $avg = round((float) ($apprentice->enrollments->avg('final_average') ?? 0), 2);
            $riskLevel = $avg < 3.0 && $total > 0 ? 'alto' : ($atRisk > 0 ? 'medio' : 'bajo');

            $snapshot = [
                'apprentice_name' => $apprentice->name,
                'document_number' => $apprentice->document_number,
                'total_enrollments' => $total,
                'at_risk_courses' => $atRisk,
                'overall_average' => $avg,
            ];

            $summary = "El aprendiz {$apprentice->name} presenta un promedio acumulado de {$avg} en {$total} curso(s), con {$atRisk} curso(s) en riesgo académico.";
            $recommendations = $atRisk > 0
                ? 'Asignar plan de mejoramiento académico y acompañamiento con el instructor responsable.'
                : 'Desempeño satisfactorio; reforzar participación en actividades avanzadas.';
        }

        $report = AiReport::create([
            'requested_by' => $request->user()->id,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'risk_level' => $riskLevel,
            'summary' => $summary,
            'recommendations' => $recommendations,
            'metrics_snapshot' => $snapshot,
            'generated_at' => now(),
        ]);

        return response()->json([
            'message' => 'Informe generado correctamente.',
            'data' => $report->load('requester:id,name,email,role'),
        ], Response::HTTP_CREATED);
    }

    /**
     * @param  \Illuminate\Support\Collection<int, Enrollment>  $enrollments
     */
    private function buildDistribution($enrollments): array
    {
        return [
            'optimo' => $enrollments->filter(fn ($e) => (float) $e->final_average >= 4.0)->count(),
            'seguimiento' => $enrollments->filter(fn ($e) => (float) $e->final_average >= 3.0 && (float) $e->final_average < 4.0)->count(),
            'en_riesgo' => $enrollments->filter(fn ($e) => (float) $e->final_average < 3.0)->count(),
        ];
    }
}
