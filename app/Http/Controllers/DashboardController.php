<?php

namespace App\Http\Controllers;

use App\Models\Decision;
use App\Models\Document;
use App\Models\OperationalUpdate;
use App\Models\ValidationRequest;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpKernel\Exception\HttpException;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = auth()->user();
        $canViewExecutive = (bool) $user?->can('dashboard.view.executive');
        $canViewOperational = (bool) $user?->can('dashboard.view.operational');

        if (! $canViewExecutive && ! $canViewOperational) {
            throw new HttpException(403, 'Acces non autorise au dashboard.');
        }

        $kpis = $this->globalKpis();
        $executive = $canViewExecutive ? $this->executiveData() : null;
        $operational = $canViewOperational ? $this->operationalData() : null;

        $trend = $this->monthlyTrend();

        return view('dashboard', compact(
            'kpis',
            'executive',
            'operational',
            'trend',
            'canViewExecutive',
            'canViewOperational'
        ));
    }

    private function count(string $table): int
    {
        if (! Schema::hasTable($table)) {
            return 0;
        }

        return DB::table($table)->count();
    }

    private function globalKpis(): array
    {
        return [
            'decisions' => $this->count('decisions'),
            'operational_updates' => $this->count('operational_updates'),
            'validations' => $this->count('validation_requests'),
            'documents' => $this->count('documents'),
            'avg_decision_progress' => $this->avg('decisions', 'progress_rate'),
            'avg_operational_progress' => $this->avg('operational_updates', 'progress_rate'),
        ];
    }

    private function executiveData(): array
    {
        $decisionByStatus = Decision::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $validationByStatus = ValidationRequest::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'decision_status_labels' => $decisionByStatus->keys()
                ->map(fn (string $status): string => $this->translateStatus('decision', $status))
                ->values(),
            'decision_status_values' => $decisionByStatus->values(),
            'validation_status_labels' => $validationByStatus->keys()
                ->map(fn (string $status): string => $this->translateStatus('validation', $status))
                ->values(),
            'validation_status_values' => $validationByStatus->values(),
            'approved_validations' => ValidationRequest::query()->where('status', 'approved')->count(),
            'rejected_validations' => ValidationRequest::query()->where('status', 'rejected')->count(),
        ];
    }

    private function operationalData(): array
    {
        $operationalByStatus = OperationalUpdate::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'status_labels' => $operationalByStatus->keys()
                ->map(fn (string $status): string => $this->translateStatus('operational', $status))
                ->values(),
            'status_values' => $operationalByStatus->values(),
            'critical_count' => OperationalUpdate::query()
                ->whereIn('status', ['at_risk', 'blocked'])
                ->count(),
            'active_documents' => Document::query()->where('status', 'active')->count(),
        ];
    }

    private function monthlyTrend(): array
    {
        $start = Carbon::now()->startOfMonth()->subMonths(5);
        $months = [];

        for ($i = 0; $i < 6; $i++) {
            $months[] = $start->copy()->addMonths($i);
        }

        $labels = collect($months)->map(fn (Carbon $month) => $month->format('Y-m'))->values();

        $decisionSeries = collect($months)->map(function (Carbon $month): int {
            return Decision::query()
                ->whereBetween('created_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])
                ->count();
        })->values();

        $validationSeries = collect($months)->map(function (Carbon $month): int {
            return ValidationRequest::query()
                ->whereBetween('created_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])
                ->count();
        })->values();

        $updateSeries = collect($months)->map(function (Carbon $month): int {
            return OperationalUpdate::query()
                ->whereBetween('created_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])
                ->count();
        })->values();

        return [
            'labels' => $labels,
            'decisions' => $decisionSeries,
            'validations' => $validationSeries,
            'updates' => $updateSeries,
        ];
    }

    private function avg(string $table, string $column): float
    {
        if (! Schema::hasTable($table)) {
            return 0.0;
        }

        return round((float) DB::table($table)->avg($column), 2);
    }

    private function translateStatus(string $context, string $status): string
    {
        $maps = [
            'decision' => [
                'draft' => 'Brouillon',
                'active' => 'Active',
                'in_progress' => 'En cours',
                'validated' => 'Validee',
                'closed' => 'Cloturee',
                'cancelled' => 'Annulee',
            ],
            'validation' => [
                'draft' => 'Brouillon',
                'submitted' => 'Soumise',
                'approved' => 'Approuvee',
                'rejected' => 'Rejetee',
                'cancelled' => 'Annulee',
            ],
            'operational' => [
                'not_started' => 'Non demarree',
                'in_progress' => 'En cours',
                'at_risk' => 'A risque',
                'blocked' => 'Bloquee',
                'completed' => 'Achevee',
                'cancelled' => 'Annulee',
            ],
        ];

        return $maps[$context][$status] ?? ucfirst(str_replace('_', ' ', $status));
    }
}
