<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AuditAction;
use App\Exports\InstitutionalReportExcelExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReportingFilterRequest;
use App\Models\ActionPlan;
use App\Models\Activity;
use App\Models\AuditLog;
use App\Models\Deliverable;
use App\Models\Direction;
use App\Models\Institution;
use App\Models\PlanAction;
use App\Models\StrategicAxis;
use App\Models\User;
use App\Services\Audit\AuditLogger;
use App\Services\Reporting\InstitutionalReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportingController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:report.generate')->only(['index']);
        $this->middleware('permission:report.export')->only([
            'export',
            'exportDecisionsExcel',
            'exportOperationalExcel',
            'exportPdf',
        ]);
    }

    public function index(ReportingFilterRequest $request, InstitutionalReportService $service): View
    {
        $filters = $request->validatedFilters();
        $payload = $service->build($filters['report'], $filters);

        return view('admin.reports.index', [
            'catalog' => $service->catalog(),
            'payload' => $payload,
            'filters' => $filters,
            'filterOptions' => $this->filterOptions(),
        ]);
    }

    public function export(ReportingFilterRequest $request, InstitutionalReportService $service, string $report, string $format): BinaryFileResponse|StreamedResponse|Response
    {
        $filters = array_merge($request->validatedFilters(), ['report' => $report]);
        $payload = $service->build($report, $filters);
        $this->logExport($report, $format, $filters, count($payload['rows']));

        return match ($format) {
            'excel' => Excel::download(
                new InstitutionalReportExcelExport($payload['columns'], $payload['rows'], $payload['title']),
                $this->filename($report, 'xlsx')
            ),
            'csv' => $this->streamCsv($payload, $this->filename($report, 'csv')),
            default => $this->downloadPdf($payload, $this->filename($report, 'pdf')),
        };
    }

    public function exportDecisionsExcel(ReportingFilterRequest $request, InstitutionalReportService $service): BinaryFileResponse
    {
        return $this->export($request, $service, 'plan-progress', 'excel');
    }

    public function exportOperationalExcel(ReportingFilterRequest $request, InstitutionalReportService $service): BinaryFileResponse
    {
        return $this->export($request, $service, 'responsible', 'excel');
    }

    public function exportPdf(ReportingFilterRequest $request, InstitutionalReportService $service): Response
    {
        return $this->export($request, $service, 'plan-progress', 'pdf');
    }

    private function streamCsv(array $payload, string $filename): StreamedResponse
    {
        return response()->streamDownload(function () use ($payload): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, array_values($payload['columns']), ';');

            foreach ($payload['rows'] as $row) {
                $line = [];
                foreach (array_keys($payload['columns']) as $key) {
                    $line[] = $row[$key] ?? null;
                }
                fputcsv($handle, $line, ';');
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function downloadPdf(array $payload, string $filename): Response
    {
        $isExecutive = $payload['key'] === 'executive-performance';
        $view = $isExecutive ? 'admin.reports.pdf-executive' : 'admin.reports.pdf';

        $pdf = Pdf::loadView($view, [
            'payload' => $payload,
            'logoPath' => public_path('images/LOGO-CEEAC.png'),
            'userName' => auth()->user()?->name,
            'executiveSummary' => $isExecutive ? $this->buildExecutiveSummary($payload) : null,
        ])->setPaper('a4', $isExecutive ? 'portrait' : 'landscape');

        return $pdf->download($filename);
    }

    private function filename(string $report, string $extension): string
    {
        return sprintf('reporting-%s-%s.%s', $report, now()->format('Ymd-His'), $extension);
    }

    private function logExport(string $report, string $format, array $filters, int $rowsCount): void
    {
        app(AuditLogger::class)->log(AuditAction::EXPORTED, null, null, null, [
            'report_type' => $report,
            'format' => $format,
            'rows_count' => $rowsCount,
            'filters' => collect($filters)->except(['per_page'])->all(),
        ]);
    }

    private function filterOptions(): array
    {
        return [
            'plans' => ActionPlan::query()->orderBy('title')->get(['id', 'title']),
            'axes' => StrategicAxis::query()->orderBy('title')->get(['id', 'title']),
            'actions' => PlanAction::query()->orderBy('title')->get(['id', 'title']),
            'activities' => Activity::query()->orderBy('title')->get(['id', 'title']),
            'deliverables' => Deliverable::query()->orderBy('title')->get(['id', 'title']),
            'responsibles' => User::query()->orderBy('name')->get(['id', 'name']),
            'institutions' => Institution::query()->orderBy('name')->get(['id', 'name']),
            'directions' => Direction::query()->orderBy('name')->get(['id', 'name']),
            'audit_actions' => AuditLog::query()->select('action')->distinct()->orderBy('action')->pluck('action'),
        ];
    }

    private function buildExecutiveSummary(array $payload): array
    {
        $rows = collect($payload['rows']);
        $leader = $rows->sortByDesc('composite_score')->first();
        $laggard = $rows->sortBy('composite_score')->first();
        $highRisk = $rows->filter(fn (array $row) => (float) ($row['critical_rate'] ?? 0) >= 30 || (float) ($row['delay_rate'] ?? 0) >= 35);

        $recommendations = collect();
        if ($highRisk->isNotEmpty()) {
            $recommendations->push("Mettre en place une revue hebdomadaire de mitigation pour les institutions a risque eleve.");
        }
        if ((float) ($laggard['composite_score'] ?? 0) < 50) {
            $recommendations->push("Declencher un plan de redressement cible avec objectifs a 90 jours pour l'institution la moins performante.");
        }
        if ($rows->avg('validation_rate') < 70) {
            $recommendations->push('Renforcer la cadence des validations et l accompagnement des responsables metier.');
        }
        if ($recommendations->isEmpty()) {
            $recommendations->push('Maintenir la gouvernance actuelle et poursuivre la surveillance mensuelle des indicateurs.');
        }

        return [
            'leader' => $leader,
            'laggard' => $laggard,
            'high_risk' => $highRisk->values()->all(),
            'top3' => $rows->sortByDesc('composite_score')->take(3)->values()->all(),
            'recommendations' => $recommendations->values()->all(),
        ];
    }
}
