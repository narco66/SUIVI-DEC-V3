<?php

namespace App\Services\Reporting;

use App\Models\ActionPlan;
use App\Models\Activity;
use App\Models\ActorAssignment;
use App\Models\AuditLog;
use App\Models\CommunitySession;
use App\Models\Decision;
use App\Models\Deliverable;
use App\Models\Milestone;
use App\Models\OperationalUpdate;
use App\Models\PlanAction;
use App\Models\StrategicAxis;
use App\Models\ValidationRequest;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class InstitutionalReportService
{
    public function catalog(): array
    {
        return [
            'plan-progress' => "Rapport d'avancement du plan",
            'axis' => 'Rapport par axe',
            'responsible' => 'Rapport par responsable',
            'delays' => 'Rapport des retards',
            'deliverables' => 'Rapport des livrables',
            'decision' => 'Rapport par decision',
            'session' => 'Rapport par session',
            'pending-validations' => 'Rapport des validations en attente',
            'period-comparison' => 'Rapport comparatif entre periodes',
            'update-compliance' => 'Rapport de conformite des mises a jour',
            'audit-modifications' => "Rapport d'audit des modifications",
            'executive-performance' => 'Rapport de performance globale',
        ];
    }

    public function build(string $report, array $filters): array
    {
        $method = match ($report) {
            'axis' => 'buildAxisReport',
            'responsible' => 'buildResponsibleReport',
            'delays' => 'buildDelaysReport',
            'deliverables' => 'buildDeliverablesReport',
            'decision' => 'buildDecisionReport',
            'session' => 'buildSessionReport',
            'pending-validations' => 'buildPendingValidationsReport',
            'period-comparison' => 'buildPeriodComparisonReport',
            'update-compliance' => 'buildUpdateComplianceReport',
            'audit-modifications' => 'buildAuditModificationsReport',
            'executive-performance' => 'buildExecutivePerformanceReport',
            default => 'buildPlanProgressReport',
        };

        /** @var array{columns: array<string, string>, rows: array<int, array<string, mixed>>, kpis: array<int, array<string, string|int|float>>} $payload */
        $payload = $this->{$method}($filters);

        return [
            'key' => $report,
            'title' => $this->catalog()[$report] ?? $this->catalog()['plan-progress'],
            'generated_at' => now(),
            'period' => ['from' => $filters['from'], 'to' => $filters['to']],
            'applied_filters' => $this->appliedFilters($filters),
            'columns' => $payload['columns'],
            'rows' => $payload['rows'],
            'kpis' => $payload['kpis'],
        ];
    }

    private function buildPlanProgressReport(array $filters): array
    {
        $plans = ActionPlan::query()
            ->with([
                'decision:id,code,title,status',
                'axes:id,action_plan_id,title,code',
                'axes.actions:id,axis_id,title,code,status',
                'axes.actions.activities:id,action_id,title,code,status,progress_rate,end_date,direction_id',
                'axes.actions.activities.milestones:id,activity_id,status',
                'axes.actions.activities.deliverables:id,activity_id,status',
            ])
            ->when($filters['plan_id'], fn (Builder $q, int $id) => $q->whereKey($id))
            ->when($filters['status'], fn (Builder $q, string $status) => $q->where('status', $status))
            ->when($filters['from'], fn (Builder $q, string $from) => $q->whereDate('start_date', '>=', $from))
            ->when($filters['to'], fn (Builder $q, string $to) => $q->whereDate('end_date', '<=', $to))
            ->get();

        $rows = $plans->map(function (ActionPlan $plan): array {
            $actions = $plan->axes->flatMap(fn ($axis) => $axis->actions);
            $activities = $actions->flatMap(fn ($action) => $action->activities);
            $milestones = $activities->flatMap(fn ($activity) => $activity->milestones);
            $deliverables = $activities->flatMap(fn ($activity) => $activity->deliverables);

            $completed = $activities->where('status', 'completed')->count();
            $inProgress = $activities->whereIn('status', ['active', 'in_progress'])->count();
            $notStarted = $activities->where('status', 'draft')->count();
            $delayed = $activities->filter(fn (Activity $activity) => $this->isActivityDelayed($activity))->count();
            $critical = $delayed + $activities->where('status', 'blocked')->count() + $milestones->where('status', 'late')->count() + $deliverables->where('status', 'rejected')->count();

            return [
                'plan' => (string) $plan->title,
                'decision' => (string) ($plan->decision?->code ?? '-'),
                'status' => (string) $plan->status,
                'global_progress' => round((float) ($activities->avg('progress_rate') ?? 0), 2),
                'axes_total' => $plan->axes->count(),
                'actions_total' => $actions->count(),
                'activities_total' => $activities->count(),
                'activities_completed' => $completed,
                'activities_in_progress' => $inProgress,
                'activities_not_started' => $notStarted,
                'milestones_total' => $milestones->count(),
                'deliverables_total' => $deliverables->count(),
                'critical_alerts' => $critical,
            ];
        })->values();

        return [
            'columns' => [
                'plan' => 'Plan',
                'decision' => 'Decision',
                'status' => 'Statut',
                'global_progress' => 'Avancement global (%)',
                'axes_total' => 'Axes',
                'actions_total' => 'Actions',
                'activities_total' => 'Activites',
                'activities_completed' => 'Activites terminees',
                'activities_in_progress' => 'Activites en cours',
                'activities_not_started' => 'Activites non demarrees',
                'milestones_total' => 'Jalons',
                'deliverables_total' => 'Livrables',
                'critical_alerts' => 'Alertes critiques',
            ],
            'rows' => $rows->all(),
            'kpis' => [
                ['label' => 'Plans suivis', 'value' => $rows->count()],
                ['label' => 'Avancement moyen (%)', 'value' => round((float) ($rows->avg('global_progress') ?? 0), 2)],
                ['label' => 'Alertes critiques', 'value' => (int) $rows->sum('critical_alerts')],
            ],
        ];
    }

    private function buildAxisReport(array $filters): array
    {
        $axes = StrategicAxis::query()
            ->with([
                'actionPlan:id,title',
                'actions:id,axis_id,title,code,status',
                'actions.activities:id,action_id,title,status,progress_rate,end_date,direction_id',
                'actions.activities.milestones:id,activity_id,status',
                'actions.activities.deliverables:id,activity_id,status',
            ])
            ->when($filters['plan_id'], fn (Builder $q, int $id) => $q->where('action_plan_id', $id))
            ->when($filters['axis_id'], fn (Builder $q, int $id) => $q->whereKey($id))
            ->get();

        $rows = $axes->map(function (StrategicAxis $axis): array {
            $actions = $axis->actions;
            $activities = $actions->flatMap(fn (PlanAction $action) => $action->activities);
            $milestones = $activities->flatMap(fn (Activity $activity) => $activity->milestones);
            $deliverables = $activities->flatMap(fn (Activity $activity) => $activity->deliverables);

            return [
                'plan' => (string) ($axis->actionPlan?->title ?? '-'),
                'axis' => (string) $axis->title,
                'axis_code' => (string) ($axis->code ?? '-'),
                'axis_progress' => round((float) ($activities->avg('progress_rate') ?? 0), 2),
                'actions_total' => $actions->count(),
                'activities_total' => $activities->count(),
                'delayed_activities' => $activities->filter(fn (Activity $activity) => $this->isActivityDelayed($activity))->count(),
                'milestones_achieved' => $milestones->where('status', 'achieved')->count(),
                'milestones_pending' => $milestones->where('status', 'pending')->count(),
                'milestones_late' => $milestones->where('status', 'late')->count(),
                'deliverables_validated' => $deliverables->where('status', 'validated')->count(),
                'deliverables_pending' => $deliverables->where('status', 'pending')->count(),
                'deliverables_rejected' => $deliverables->where('status', 'rejected')->count(),
            ];
        })->values();

        return [
            'columns' => [
                'plan' => 'Plan',
                'axis' => 'Axe',
                'axis_code' => 'Code axe',
                'axis_progress' => 'Avancement axe (%)',
                'actions_total' => 'Actions',
                'activities_total' => 'Activites',
                'delayed_activities' => 'Activites en retard',
                'milestones_achieved' => 'Jalons atteints',
                'milestones_pending' => 'Jalons en attente',
                'milestones_late' => 'Jalons en retard',
                'deliverables_validated' => 'Livrables valides',
                'deliverables_pending' => 'Livrables en attente',
                'deliverables_rejected' => 'Livrables rejetes',
            ],
            'rows' => $rows->all(),
            'kpis' => [
                ['label' => 'Axes analyses', 'value' => $rows->count()],
                ['label' => 'Avancement moyen (%)', 'value' => round((float) ($rows->avg('axis_progress') ?? 0), 2)],
                ['label' => 'Jalons en retard', 'value' => (int) $rows->sum('milestones_late')],
            ],
        ];
    }

    private function buildResponsibleReport(array $filters): array
    {
        $assignments = ActorAssignment::query()
            ->with([
                'user:id,name,institution_id,department_id,direction_id,country_id',
                'user.institution:id,name',
                'user.department:id,name',
                'user.direction:id,name',
                'user.country:id,name',
                'assignable',
            ])
            ->when($filters['responsible_id'], fn (Builder $q, int $id) => $q->where('user_id', $id))
            ->when($filters['institution_id'], fn (Builder $q, int $id) => $q->where('institution_id', $id))
            ->when($filters['country_id'], fn (Builder $q, int $id) => $q->where('country_id', $id))
            ->get();

        $updatesByAssignment = OperationalUpdate::query()
            ->select(['id', 'actor_assignment_id', 'status', 'progress_rate', 'next_due_date'])
            ->whereNotNull('actor_assignment_id')
            ->when($filters['from'], fn (Builder $q, string $from) => $q->whereDate('report_date', '>=', $from))
            ->when($filters['to'], fn (Builder $q, string $to) => $q->whereDate('report_date', '<=', $to))
            ->get()
            ->groupBy('actor_assignment_id');

        $rows = $assignments
            ->groupBy('user_id')
            ->map(function (Collection $items, int|string $userId) use ($updatesByAssignment): array {
                $user = $items->first()?->user;
                $assignmentIds = $items->pluck('id')->filter()->map(fn ($id) => (int) $id)->all();
                $updates = collect($assignmentIds)->flatMap(fn (int $id) => $updatesByAssignment->get($id, collect()))->values();
                $assignables = $items->pluck('assignable')->filter();

                $actionsCount = $assignables->whereInstanceOf(PlanAction::class)->count();
                $activitiesAssigned = $assignables->whereInstanceOf(Activity::class);
                $activitiesCount = $activitiesAssigned->count();
                $deliverablesCount = $assignables->whereInstanceOf(Deliverable::class)->count()
                    + $activitiesAssigned->sum(fn (Activity $activity) => $activity->deliverables()->count());

                $delayedUpdates = $updates->filter(function (OperationalUpdate $update): bool {
                    return $update->next_due_date !== null
                        && $update->next_due_date->isPast()
                        && ! in_array($update->status, ['completed', 'cancelled'], true);
                })->count();

                return [
                    'responsible' => (string) ($user?->name ?? 'N/A'),
                    'institution' => (string) ($user?->institution?->name ?? '-'),
                    'department' => (string) ($user?->department?->name ?? '-'),
                    'direction' => (string) ($user?->direction?->name ?? '-'),
                    'country' => (string) ($user?->country?->name ?? '-'),
                    'assignments_total' => $items->count(),
                    'actions_total' => $actionsCount,
                    'activities_total' => $activitiesCount,
                    'deliverables_total' => $deliverablesCount,
                    'updates_total' => $updates->count(),
                    'average_progress' => round((float) ($updates->avg('progress_rate') ?? 0), 2),
                    'delayed_updates' => $delayedUpdates,
                    'critical_updates' => $updates->whereIn('status', ['at_risk', 'blocked'])->count(),
                ];
            })
            ->sortByDesc('critical_updates')
            ->values();

        return [
            'columns' => [
                'responsible' => 'Responsable',
                'institution' => 'Structure',
                'department' => 'Departement',
                'direction' => 'Direction',
                'country' => 'Etat membre',
                'assignments_total' => 'Affectations',
                'actions_total' => 'Actions',
                'activities_total' => 'Activites',
                'deliverables_total' => 'Livrables attendus',
                'updates_total' => 'Rapports produits',
                'average_progress' => 'Avancement moyen (%)',
                'delayed_updates' => 'Retards constates',
                'critical_updates' => 'Alertes critiques',
            ],
            'rows' => $rows->all(),
            'kpis' => [
                ['label' => 'Responsables actifs', 'value' => $rows->count()],
                ['label' => 'Charge moyenne (affectations)', 'value' => round((float) ($rows->avg('assignments_total') ?? 0), 2)],
                ['label' => 'Retards constates', 'value' => (int) $rows->sum('delayed_updates')],
            ],
        ];
    }

    private function buildDelaysReport(array $filters): array
    {
        $today = CarbonImmutable::today();

        $activities = Activity::query()
            ->with(['action.axis.actionPlan', 'assignments.user'])
            ->whereDate('end_date', '<', $today->toDateString())
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->when($filters['activity_id'], fn (Builder $q, int $id) => $q->whereKey($id))
            ->when($filters['action_id'], fn (Builder $q, int $id) => $q->where('action_id', $id))
            ->get();

        $milestones = Milestone::query()
            ->with(['activity.action.axis.actionPlan'])
            ->whereDate('expected_date', '<', $today->toDateString())
            ->whereNotIn('status', ['achieved', 'cancelled'])
            ->when($filters['milestone_id'], fn (Builder $q, int $id) => $q->whereKey($id))
            ->get();

        $deliverables = Deliverable::query()
            ->with(['activity.action.axis.actionPlan', 'activity.assignments.user'])
            ->whereDate('expected_date', '<', $today->toDateString())
            ->whereNotIn('status', ['validated', 'submitted'])
            ->when($filters['deliverable_id'], fn (Builder $q, int $id) => $q->whereKey($id))
            ->get();

        $rows = collect();

        foreach ($activities as $activity) {
            $days = max(1, CarbonImmutable::parse($activity->end_date)->diffInDays($today));
            $rows->push([
                'item_type' => 'Activite',
                'reference' => $activity->code ?? 'ATV-'.$activity->id,
                'label' => (string) $activity->title,
                'plan' => (string) ($activity->action?->axis?->actionPlan?->title ?? '-'),
                'axis' => (string) ($activity->action?->axis?->title ?? '-'),
                'responsible' => (string) ($activity->assignments->first()?->user?->name ?? '-'),
                'expected_date' => optional($activity->end_date)->format('Y-m-d'),
                'actual_date' => '-',
                'days_delay' => $days,
                'criticality' => $this->criticality($days),
                'status' => (string) $activity->status,
            ]);
        }

        foreach ($milestones as $milestone) {
            $days = max(1, CarbonImmutable::parse($milestone->expected_date)->diffInDays($today));
            $rows->push([
                'item_type' => 'Jalon',
                'reference' => 'MIL-'.$milestone->id,
                'label' => (string) $milestone->title,
                'plan' => (string) ($milestone->activity?->action?->axis?->actionPlan?->title ?? '-'),
                'axis' => (string) ($milestone->activity?->action?->axis?->title ?? '-'),
                'responsible' => (string) ($milestone->activity?->assignments?->first()?->user?->name ?? '-'),
                'expected_date' => optional($milestone->expected_date)->format('Y-m-d'),
                'actual_date' => optional($milestone->achieved_date)->format('Y-m-d') ?: '-',
                'days_delay' => $days,
                'criticality' => $this->criticality($days),
                'status' => (string) $milestone->status,
            ]);
        }

        foreach ($deliverables as $deliverable) {
            $days = max(1, CarbonImmutable::parse($deliverable->expected_date)->diffInDays($today));
            $rows->push([
                'item_type' => 'Livrable',
                'reference' => 'DEL-'.$deliverable->id,
                'label' => (string) $deliverable->title,
                'plan' => (string) ($deliverable->activity?->action?->axis?->actionPlan?->title ?? '-'),
                'axis' => (string) ($deliverable->activity?->action?->axis?->title ?? '-'),
                'responsible' => (string) ($deliverable->activity?->assignments->first()?->user?->name ?? '-'),
                'expected_date' => optional($deliverable->expected_date)->format('Y-m-d'),
                'actual_date' => '-',
                'days_delay' => $days,
                'criticality' => $this->criticality($days),
                'status' => (string) $deliverable->status,
            ]);
        }

        $rows = $rows
            ->when($filters['criticality'], fn (Collection $collection, string $criticality) => $collection->where('criticality', $criticality))
            ->sortByDesc('days_delay')
            ->values();

        return [
            'columns' => [
                'item_type' => 'Type',
                'reference' => 'Reference',
                'label' => 'Element',
                'plan' => 'Plan',
                'axis' => 'Axe',
                'responsible' => 'Responsable',
                'expected_date' => 'Date prevue',
                'actual_date' => 'Date reelle',
                'days_delay' => 'Jours de retard',
                'criticality' => 'Criticite',
                'status' => 'Statut',
            ],
            'rows' => $rows->all(),
            'kpis' => [
                ['label' => 'Retards identifies', 'value' => $rows->count()],
                ['label' => 'Retards critiques', 'value' => $rows->where('criticality', 'high')->count()],
                ['label' => 'Retard moyen (jours)', 'value' => round((float) ($rows->avg('days_delay') ?? 0), 2)],
            ],
        ];
    }

    private function buildDeliverablesReport(array $filters): array
    {
        $deliverables = Deliverable::query()
            ->with([
                'activity.action.axis.actionPlan',
                'activity.direction.department.institution',
                'operationalUpdates:id,trackable_type,trackable_id,report_date,status,validation_state',
                'documents:id,documentable_type,documentable_id,status',
            ])
            ->when($filters['deliverable_id'], fn (Builder $q, int $id) => $q->whereKey($id))
            ->when($filters['activity_id'], fn (Builder $q, int $id) => $q->where('activity_id', $id))
            ->when($filters['status'], fn (Builder $q, string $status) => $q->where('status', $status))
            ->when($filters['from'], fn (Builder $q, string $from) => $q->whereDate('expected_date', '>=', $from))
            ->when($filters['to'], fn (Builder $q, string $to) => $q->whereDate('expected_date', '<=', $to))
            ->get();

        $rows = $deliverables->map(function (Deliverable $deliverable): array {
            $producedAt = $deliverable->operationalUpdates
                ->sortByDesc('report_date')
                ->firstWhere('status', 'completed')?->report_date;

            $latestValidation = $deliverable->operationalUpdates
                ->sortByDesc('report_date')
                ->first()?->validation_state;

            $documentsCount = $deliverable->documents->count();
            $coverage = $documentsCount > 0 ? 'complete' : 'missing';

            return [
                'plan' => (string) ($deliverable->activity?->action?->axis?->actionPlan?->title ?? '-'),
                'axis' => (string) ($deliverable->activity?->action?->axis?->title ?? '-'),
                'action' => (string) ($deliverable->activity?->action?->title ?? '-'),
                'activity' => (string) ($deliverable->activity?->title ?? '-'),
                'deliverable' => (string) $deliverable->title,
                'status' => (string) $deliverable->status,
                'validation_state' => (string) ($latestValidation ?? '-'),
                'expected_date' => optional($deliverable->expected_date)->format('Y-m-d'),
                'produced_date' => optional($producedAt)->format('Y-m-d') ?: '-',
                'documents_total' => $documentsCount,
                'document_coverage' => $coverage,
            ];
        })->values();

        return [
            'columns' => [
                'plan' => 'Plan',
                'axis' => 'Axe',
                'action' => 'Action',
                'activity' => 'Activite',
                'deliverable' => 'Livrable',
                'status' => 'Statut livrable',
                'validation_state' => 'Etat validation',
                'expected_date' => 'Date prevue',
                'produced_date' => 'Date production',
                'documents_total' => 'Pieces jointes',
                'document_coverage' => 'Couverture documentaire',
            ],
            'rows' => $rows->all(),
            'kpis' => [
                ['label' => 'Livrables suivis', 'value' => $rows->count()],
                ['label' => 'Livrables valides', 'value' => $rows->where('status', 'validated')->count()],
                ['label' => 'Couverture documentaire complete', 'value' => $rows->where('document_coverage', 'complete')->count()],
            ],
        ];
    }

    private function buildDecisionReport(array $filters): array
    {
        $decisions = Decision::query()
            ->with(['session:id,code,title,date_start,date_end', 'institution:id,name', 'actionPlan:id,decision_id,title,status'])
            ->when($filters['status'], fn (Builder $q, string $status) => $q->where('status', $status))
            ->when($filters['institution_id'], fn (Builder $q, int $id) => $q->where('institution_id', $id))
            ->when($filters['from'], fn (Builder $q, string $from) => $q->whereDate('date_adoption', '>=', $from))
            ->when($filters['to'], fn (Builder $q, string $to) => $q->whereDate('date_adoption', '<=', $to))
            ->orderByDesc('date_adoption')
            ->get();

        $rows = $decisions->map(function (Decision $decision): array {
            return [
                'decision_code' => (string) $decision->code,
                'decision_title' => (string) $decision->title,
                'session_code' => (string) ($decision->session?->code ?? '-'),
                'institution' => (string) ($decision->institution?->name ?? '-'),
                'status' => (string) $decision->status,
                'priority' => (int) $decision->priority,
                'progress_rate' => (float) $decision->progress_rate,
                'date_adoption' => optional($decision->date_adoption)->format('Y-m-d'),
                'date_echeance' => optional($decision->date_echeance)->format('Y-m-d'),
                'plan_status' => (string) ($decision->actionPlan?->status ?? '-'),
            ];
        })->values();

        return [
            'columns' => [
                'decision_code' => 'Code decision',
                'decision_title' => 'Decision',
                'session_code' => 'Session',
                'institution' => 'Institution',
                'status' => 'Statut',
                'priority' => 'Priorite',
                'progress_rate' => 'Avancement (%)',
                'date_adoption' => 'Date adoption',
                'date_echeance' => 'Date echeance',
                'plan_status' => 'Statut plan',
            ],
            'rows' => $rows->all(),
            'kpis' => [
                ['label' => 'Decisions suivies', 'value' => $rows->count()],
                ['label' => 'Decisions en retard', 'value' => $rows->filter(fn (array $row) => $row['date_echeance'] && CarbonImmutable::parse($row['date_echeance'])->isPast() && ! in_array($row['status'], ['validated', 'closed', 'cancelled'], true))->count()],
                ['label' => 'Avancement moyen (%)', 'value' => round((float) ($rows->avg('progress_rate') ?? 0), 2)],
            ],
        ];
    }

    private function buildSessionReport(array $filters): array
    {
        $sessions = CommunitySession::query()
            ->with(['organ:id,name', 'decisions:id,session_id,status,progress_rate'])
            ->when($filters['from'], fn (Builder $q, string $from) => $q->whereDate('date_start', '>=', $from))
            ->when($filters['to'], fn (Builder $q, string $to) => $q->whereDate('date_end', '<=', $to))
            ->orderByDesc('date_start')
            ->get();

        $rows = $sessions->map(function (CommunitySession $session): array {
            $decisions = $session->decisions;

            return [
                'session_code' => (string) $session->code,
                'session_title' => (string) $session->title,
                'organ' => (string) ($session->organ?->name ?? '-'),
                'status' => (string) $session->status,
                'date_start' => optional($session->date_start)->format('Y-m-d'),
                'date_end' => optional($session->date_end)->format('Y-m-d'),
                'decisions_total' => $decisions->count(),
                'decisions_validated' => $decisions->where('status', 'validated')->count(),
                'decisions_closed' => $decisions->where('status', 'closed')->count(),
                'avg_decision_progress' => round((float) ($decisions->avg('progress_rate') ?? 0), 2),
            ];
        })->values();

        return [
            'columns' => [
                'session_code' => 'Code session',
                'session_title' => 'Session',
                'organ' => 'Organe',
                'status' => 'Statut',
                'date_start' => 'Debut',
                'date_end' => 'Fin',
                'decisions_total' => 'Decisions',
                'decisions_validated' => 'Decisions validees',
                'decisions_closed' => 'Decisions cloturees',
                'avg_decision_progress' => 'Avancement moyen (%)',
            ],
            'rows' => $rows->all(),
            'kpis' => [
                ['label' => 'Sessions analysees', 'value' => $rows->count()],
                ['label' => 'Decisions consolidees', 'value' => (int) $rows->sum('decisions_total')],
                ['label' => 'Avancement moyen decisions (%)', 'value' => round((float) ($rows->avg('avg_decision_progress') ?? 0), 2)],
            ],
        ];
    }

    private function buildPendingValidationsReport(array $filters): array
    {
        $requests = ValidationRequest::query()
            ->with(['requester:id,name', 'workflow:id,name'])
            ->whereIn('status', ['submitted', 'draft'])
            ->when($filters['validation_state'], fn (Builder $q, string $state) => $q->where('status', $state))
            ->when($filters['responsible_id'], fn (Builder $q, int $id) => $q->where('requested_by', $id))
            ->when($filters['from'], fn (Builder $q, string $from) => $q->whereDate('created_at', '>=', $from))
            ->when($filters['to'], fn (Builder $q, string $to) => $q->whereDate('created_at', '<=', $to))
            ->orderByDesc('created_at')
            ->get();

        $rows = $requests->map(function (ValidationRequest $request): array {
            $ageDays = CarbonImmutable::parse($request->created_at)->diffInDays(now());

            return [
                'validation_id' => $request->id,
                'workflow' => (string) ($request->workflow?->name ?? '-'),
                'requester' => (string) ($request->requester?->name ?? '-'),
                'status' => (string) $request->status,
                'current_level' => $request->current_level ?? '-',
                'submitted_at' => optional($request->submitted_at)->format('Y-m-d H:i') ?: '-',
                'created_at' => optional($request->created_at)->format('Y-m-d H:i'),
                'age_days' => $ageDays,
                'criticality' => $this->criticality($ageDays),
                'target' => class_basename((string) $request->validatable_type).'#'.$request->validatable_id,
            ];
        })->values();

        return [
            'columns' => [
                'validation_id' => 'ID',
                'workflow' => 'Circuit de validation',
                'requester' => 'Demandeur',
                'status' => 'Statut',
                'current_level' => 'Niveau courant',
                'submitted_at' => 'Date soumission',
                'created_at' => 'Date creation',
                'age_days' => 'Age (jours)',
                'criticality' => 'Criticite',
                'target' => 'Objet',
            ],
            'rows' => $rows->all(),
            'kpis' => [
                ['label' => 'Validations en attente', 'value' => $rows->count()],
                ['label' => 'Validations critiques', 'value' => $rows->where('criticality', 'high')->count()],
                ['label' => 'Age moyen (jours)', 'value' => round((float) ($rows->avg('age_days') ?? 0), 2)],
            ],
        ];
    }

    private function buildPeriodComparisonReport(array $filters): array
    {
        $currentFrom = CarbonImmutable::parse($filters['from']);
        $currentTo = CarbonImmutable::parse($filters['to']);
        $daysSpan = max(1, $currentFrom->diffInDays($currentTo) + 1);
        $previousFrom = $currentFrom->subDays($daysSpan);
        $previousTo = $currentFrom->subDay();

        $metrics = [
            [
                'metric' => 'Decisions creees',
                'current' => Decision::query()->whereBetween('created_at', [$currentFrom, $currentTo->endOfDay()])->count(),
                'previous' => Decision::query()->whereBetween('created_at', [$previousFrom, $previousTo->endOfDay()])->count(),
            ],
            [
                'metric' => 'Suivis operationnels',
                'current' => OperationalUpdate::query()->whereBetween('report_date', [$currentFrom->toDateString(), $currentTo->toDateString()])->count(),
                'previous' => OperationalUpdate::query()->whereBetween('report_date', [$previousFrom->toDateString(), $previousTo->toDateString()])->count(),
            ],
            [
                'metric' => 'Validations traitees',
                'current' => ValidationRequest::query()->whereBetween('closed_at', [$currentFrom, $currentTo->endOfDay()])->count(),
                'previous' => ValidationRequest::query()->whereBetween('closed_at', [$previousFrom, $previousTo->endOfDay()])->count(),
            ],
            [
                'metric' => 'Livrables valides',
                'current' => Deliverable::query()->where('status', 'validated')->whereBetween('updated_at', [$currentFrom, $currentTo->endOfDay()])->count(),
                'previous' => Deliverable::query()->where('status', 'validated')->whereBetween('updated_at', [$previousFrom, $previousTo->endOfDay()])->count(),
            ],
        ];

        $rows = collect($metrics)->map(function (array $row) use ($currentFrom, $currentTo, $previousFrom, $previousTo): array {
            $delta = (int) $row['current'] - (int) $row['previous'];
            $trend = $delta > 0 ? 'hausse' : ($delta < 0 ? 'baisse' : 'stable');
            $ratio = (int) $row['previous'] === 0 ? null : round(($delta / $row['previous']) * 100, 2);

            return [
                'metric' => $row['metric'],
                'current_period' => $currentFrom->toDateString().' -> '.$currentTo->toDateString(),
                'current_value' => (int) $row['current'],
                'previous_period' => $previousFrom->toDateString().' -> '.$previousTo->toDateString(),
                'previous_value' => (int) $row['previous'],
                'delta' => $delta,
                'delta_percent' => $ratio === null ? '-' : $ratio.'%',
                'trend' => $trend,
            ];
        })->values();

        return [
            'columns' => [
                'metric' => 'Indicateur',
                'current_period' => 'Periode courante',
                'current_value' => 'Valeur courante',
                'previous_period' => 'Periode precedente',
                'previous_value' => 'Valeur precedente',
                'delta' => 'Variation',
                'delta_percent' => 'Variation (%)',
                'trend' => 'Tendance',
            ],
            'rows' => $rows->all(),
            'kpis' => [
                ['label' => 'Indicateurs compares', 'value' => $rows->count()],
                ['label' => 'Indicateurs en hausse', 'value' => $rows->where('trend', 'hausse')->count()],
                ['label' => 'Indicateurs en baisse', 'value' => $rows->where('trend', 'baisse')->count()],
            ],
        ];
    }

    private function buildUpdateComplianceReport(array $filters): array
    {
        $from = CarbonImmutable::parse($filters['from'])->startOfDay();
        $to = CarbonImmutable::parse($filters['to'])->endOfDay();

        $assignments = ActorAssignment::query()
            ->with([
                'user:id,name,institution_id,department_id,direction_id,country_id',
                'user.institution:id,name',
                'user.department:id,name',
                'user.direction:id,name',
            ])
            ->when($filters['responsible_id'], fn (Builder $q, int $id) => $q->where('user_id', $id))
            ->when($filters['institution_id'], fn (Builder $q, int $id) => $q->where('institution_id', $id))
            ->when($filters['country_id'], fn (Builder $q, int $id) => $q->where('country_id', $id))
            ->get();

        $updates = OperationalUpdate::query()
            ->whereNotNull('actor_assignment_id')
            ->whereBetween('report_date', [$from->toDateString(), $to->toDateString()])
            ->get()
            ->groupBy('actor_assignment_id');

        $rows = $assignments
            ->groupBy('user_id')
            ->map(function (Collection $group) use ($updates): array {
                $user = $group->first()?->user;
                $assignmentIds = $group->pluck('id')->map(fn ($id) => (int) $id)->all();
                $userUpdates = collect($assignmentIds)->flatMap(fn (int $id) => $updates->get($id, collect()))->values();
                $assignmentsWithUpdate = collect($assignmentIds)->filter(fn (int $id) => $updates->has($id))->count();

                $assignmentsTotal = max(1, count($assignmentIds));
                $coverageRate = round(($assignmentsWithUpdate / $assignmentsTotal) * 100, 2);

                $overdueFollowups = $userUpdates->filter(function (OperationalUpdate $update): bool {
                    return $update->next_due_date !== null
                        && $update->next_due_date->isPast()
                        && ! in_array($update->status, ['completed', 'cancelled'], true);
                })->count();

                $updatesTotal = max(1, $userUpdates->count());
                $timelinessRate = round(max(0, 100 - (($overdueFollowups / $updatesTotal) * 100)), 2);
                $score = round(($coverageRate * 0.6) + ($timelinessRate * 0.4), 2);

                return [
                    'responsible' => (string) ($user?->name ?? 'N/A'),
                    'institution' => (string) ($user?->institution?->name ?? '-'),
                    'department' => (string) ($user?->department?->name ?? '-'),
                    'direction' => (string) ($user?->direction?->name ?? '-'),
                    'assignments_total' => $group->count(),
                    'assignments_with_update' => $assignmentsWithUpdate,
                    'updates_total' => $userUpdates->count(),
                    'updates_approved' => $userUpdates->where('validation_state', 'approved')->count(),
                    'updates_submitted' => $userUpdates->where('validation_state', 'submitted')->count(),
                    'updates_draft' => $userUpdates->where('validation_state', 'draft')->count(),
                    'critical_updates' => $userUpdates->whereIn('status', ['at_risk', 'blocked'])->count(),
                    'overdue_followups' => $overdueFollowups,
                    'coverage_rate' => $coverageRate,
                    'timeliness_rate' => $timelinessRate,
                    'compliance_score' => $score,
                ];
            })
            ->sortByDesc('compliance_score')
            ->values();

        return [
            'columns' => [
                'responsible' => 'Responsable',
                'institution' => 'Structure',
                'department' => 'Departement',
                'direction' => 'Direction',
                'assignments_total' => 'Affectations',
                'assignments_with_update' => 'Affectations mises a jour',
                'updates_total' => 'Mises a jour',
                'updates_approved' => 'Mises a jour approuvees',
                'updates_submitted' => 'Mises a jour soumises',
                'updates_draft' => 'Mises a jour brouillon',
                'critical_updates' => 'Mises a jour critiques',
                'overdue_followups' => 'Suivis echus non clotures',
                'coverage_rate' => 'Taux couverture (%)',
                'timeliness_rate' => 'Taux ponctualite (%)',
                'compliance_score' => 'Score conformite (%)',
            ],
            'rows' => $rows->all(),
            'kpis' => [
                ['label' => 'Responsables evalues', 'value' => $rows->count()],
                ['label' => 'Score conformite moyen (%)', 'value' => round((float) ($rows->avg('compliance_score') ?? 0), 2)],
                ['label' => 'Suivis echus non clotures', 'value' => (int) $rows->sum('overdue_followups')],
            ],
        ];
    }

    private function buildAuditModificationsReport(array $filters): array
    {
        $logs = AuditLog::query()
            ->with('user:id,name,email')
            ->whereBetween('created_at', [
                CarbonImmutable::parse($filters['from'])->startOfDay(),
                CarbonImmutable::parse($filters['to'])->endOfDay(),
            ])
            ->when($filters['audit_action'], fn (Builder $q, string $action) => $q->where('action', $action))
            ->when($filters['responsible_id'], fn (Builder $q, int $id) => $q->where('user_id', $id))
            ->when($filters['q'], function (Builder $q, string $search): void {
                $like = '%'.$search.'%';
                $q->where(function (Builder $sub) use ($like): void {
                    $sub->where('url', 'like', $like)
                        ->orWhere('request_id', 'like', $like)
                        ->orWhere('ip_address', 'like', $like)
                        ->orWhere('auditable_type', 'like', $like);
                });
            })
            ->orderByDesc('created_at')
            ->limit(5000)
            ->get();

        $rows = $logs->map(function (AuditLog $log): array {
            $old = collect((array) $log->old_values);
            $new = collect((array) $log->new_values);
            $changedKeys = $old->keys()->merge($new->keys())->unique()->values();
            $changesCount = $changedKeys->count();
            $sampleKeys = $changedKeys->take(5)->implode(', ');

            return [
                'logged_at' => optional($log->created_at)->format('Y-m-d H:i:s'),
                'actor' => (string) ($log->user?->name ?? $log->user?->email ?? 'Systeme'),
                'action' => (string) $log->action,
                'module' => (string) (data_get($log->metadata, 'module') ?? '-'),
                'auditable' => class_basename((string) $log->auditable_type).'#'.$log->auditable_id,
                'changes_count' => $changesCount,
                'changed_fields' => $sampleKeys !== '' ? $sampleKeys : '-',
                'ip_address' => (string) ($log->ip_address ?? '-'),
                'method' => (string) ($log->method ?? '-'),
                'url' => (string) ($log->url ?? '-'),
                'request_id' => (string) ($log->request_id ?? '-'),
            ];
        })->values();

        return [
            'columns' => [
                'logged_at' => 'Date',
                'actor' => 'Acteur',
                'action' => 'Action',
                'module' => 'Module',
                'auditable' => 'Objet audite',
                'changes_count' => 'Nb changements',
                'changed_fields' => 'Champs modifies',
                'ip_address' => 'IP',
                'method' => 'HTTP',
                'url' => 'URL',
                'request_id' => 'Request ID',
            ],
            'rows' => $rows->all(),
            'kpis' => [
                ['label' => 'Evenements audites', 'value' => $rows->count()],
                ['label' => 'Actions export', 'value' => $rows->where('action', 'exported')->count()],
                ['label' => 'Acteurs distincts', 'value' => $rows->pluck('actor')->unique()->count()],
            ],
        ];
    }

    private function buildExecutivePerformanceReport(array $filters): array
    {
        $from = CarbonImmutable::parse($filters['from'])->startOfDay();
        $to = CarbonImmutable::parse($filters['to'])->endOfDay();

        $decisions = Decision::query()
            ->with('institution:id,name')
            ->whereBetween('created_at', [$from, $to])
            ->get();

        $activities = Activity::query()
            ->with('direction.department.institution')
            ->whereBetween('created_at', [$from, $to])
            ->get();

        $updates = OperationalUpdate::query()
            ->whereBetween('report_date', [$from->toDateString(), $to->toDateString()])
            ->get();

        $validations = ValidationRequest::query()
            ->whereBetween('created_at', [$from, $to])
            ->get();

        $deliverables = Deliverable::query()
            ->whereBetween('created_at', [$from, $to])
            ->get();

        $institutions = collect()
            ->merge($decisions->map(fn (Decision $d) => $d->institution?->name))
            ->merge($activities->map(fn (Activity $a) => $a->direction?->department?->institution?->name))
            ->filter()
            ->unique()
            ->values();

        $rows = $institutions->map(function (string $institutionName) use ($decisions, $activities, $updates, $validations, $deliverables): array {
            $institutionDecisions = $decisions->filter(fn (Decision $d) => ($d->institution?->name ?? null) === $institutionName);
            $institutionActivities = $activities->filter(fn (Activity $a) => ($a->direction?->department?->institution?->name ?? null) === $institutionName);

            $decisionsProgress = round((float) ($institutionDecisions->avg('progress_rate') ?? 0), 2);
            $activitiesProgress = round((float) ($institutionActivities->avg('progress_rate') ?? 0), 2);

            $delayedActivities = $institutionActivities->filter(fn (Activity $a) => $this->isActivityDelayed($a))->count();
            $activitiesCount = max(1, $institutionActivities->count());
            $delayRate = round(($delayedActivities / $activitiesCount) * 100, 2);

            $approvedValidations = $validations->where('status', 'approved')->count();
            $validationRate = round(($approvedValidations / max(1, $validations->count())) * 100, 2);

            $validatedDeliverables = $deliverables->where('status', 'validated')->count();
            $deliverableValidationRate = round(($validatedDeliverables / max(1, $deliverables->count())) * 100, 2);

            $criticalUpdates = $updates->whereIn('status', ['at_risk', 'blocked'])->count();
            $criticalRate = round(($criticalUpdates / max(1, $updates->count())) * 100, 2);

            $composite = round(
                ($decisionsProgress * 0.25)
                + ($activitiesProgress * 0.25)
                + ($validationRate * 0.2)
                + ($deliverableValidationRate * 0.15)
                + ((100 - $delayRate) * 0.1)
                + ((100 - $criticalRate) * 0.05),
                2
            );

            return [
                'institution' => $institutionName,
                'decisions_total' => $institutionDecisions->count(),
                'activities_total' => $institutionActivities->count(),
                'updates_total' => $updates->count(),
                'validations_total' => $validations->count(),
                'deliverables_total' => $deliverables->count(),
                'decisions_progress' => $decisionsProgress,
                'activities_progress' => $activitiesProgress,
                'validation_rate' => $validationRate,
                'deliverable_validation_rate' => $deliverableValidationRate,
                'delay_rate' => $delayRate,
                'critical_rate' => $criticalRate,
                'composite_score' => $composite,
            ];
        })->sortByDesc('composite_score')->values();

        return [
            'columns' => [
                'institution' => 'Institution',
                'decisions_total' => 'Decisions',
                'activities_total' => 'Activites',
                'updates_total' => 'Suivis',
                'validations_total' => 'Validations',
                'deliverables_total' => 'Livrables',
                'decisions_progress' => 'Avancement decisions (%)',
                'activities_progress' => 'Avancement activites (%)',
                'validation_rate' => 'Taux validations approuvees (%)',
                'deliverable_validation_rate' => 'Taux livrables valides (%)',
                'delay_rate' => 'Taux retard (%)',
                'critical_rate' => 'Taux criticite (%)',
                'composite_score' => 'Score global executif (%)',
            ],
            'rows' => $rows->all(),
            'kpis' => [
                ['label' => 'Institutions couvertes', 'value' => $rows->count()],
                ['label' => 'Score global moyen (%)', 'value' => round((float) ($rows->avg('composite_score') ?? 0), 2)],
                ['label' => 'Institution leader', 'value' => (string) ($rows->first()['institution'] ?? '-')],
            ],
        ];
    }

    private function isActivityDelayed(Activity $activity): bool
    {
        return $activity->end_date !== null
            && $activity->end_date->isPast()
            && ! in_array($activity->status, ['completed', 'cancelled'], true);
    }

    private function criticality(int $daysDelay): string
    {
        if ($daysDelay >= 60) {
            return 'high';
        }
        if ($daysDelay >= 30) {
            return 'medium';
        }

        return 'low';
    }

    private function appliedFilters(array $filters): array
    {
        return collect($filters)
            ->except(['report', 'per_page'])
            ->filter(fn ($value) => $value !== null && $value !== '')
            ->all();
    }
}
