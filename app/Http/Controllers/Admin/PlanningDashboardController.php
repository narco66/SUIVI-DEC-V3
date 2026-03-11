<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActionPlan;
use App\Models\Activity;
use App\Models\Deliverable;
use App\Models\Milestone;
use App\Models\PlanAction;
use App\Models\StrategicAxis;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PlanningDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:planning.manage');
    }

    /* ─────────────────────────────────────────────────────────
     | Tableau de bord — Hub de planification stratégique
     ───────────────────────────────────────────────────────── */
    public function dashboard(): View
    {
        // ── KPIs globaux ──
        $kpis = [
            'plans'        => ActionPlan::count(),
            'axes'         => StrategicAxis::count(),
            'actions'      => PlanAction::count(),
            'activities'   => Activity::count(),
            'milestones'   => Milestone::count(),
            'deliverables' => Deliverable::count(),
        ];

        // ── Progression globale ──
        $globalProgress       = round(Activity::avg('progress_rate') ?? 0, 1);
        $activitiesCompleted  = Activity::where('status', 'completed')->count();
        $activitiesBlocked    = Activity::where('status', 'blocked')->count();

        // ── Répartition activités par statut ──
        $activityByStatus = Activity::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        // ── Activités en retard ──
        $delayedActivities = Activity::query()
            ->where('end_date', '<', now())
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->with(['action.axis.actionPlan'])
            ->orderBy('end_date')
            ->limit(8)
            ->get();

        // ── Jalons imminents (14 prochains jours) ──
        $imminentMilestones = Milestone::query()
            ->whereBetween('expected_date', [now()->startOfDay(), now()->addDays(14)->endOfDay()])
            ->whereNotIn('status', ['achieved', 'cancelled'])
            ->with(['activity.action.axis'])
            ->orderBy('expected_date')
            ->limit(8)
            ->get();

        // ── Progression par axe ──
        $axesProgress = StrategicAxis::query()
            ->with('actions.activities')
            ->get()
            ->map(function (StrategicAxis $axis): array {
                $allProgress = $axis->actions->flatMap(
                    fn($action) => $action->activities->pluck('progress_rate')
                );
                $activitiesCount = $axis->actions->sum(fn($a) => $a->activities->count());

                return [
                    'title'      => Str::limit($axis->title, 45),
                    'code'       => $axis->code,
                    'progress'   => round($allProgress->avg() ?? 0, 1),
                    'activities' => $activitiesCount,
                ];
            })
            ->filter(fn (array $row): bool => $row['activities'] > 0)
            ->sortByDesc('activities')
            ->take(12)
            ->sortByDesc('progress')
            ->values();

        // ── Livrables par statut ──
        $deliverableStats = Deliverable::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        // ── Plans récents ──
        $recentPlans = ActionPlan::query()
            ->with('decision')
            ->withCount('axes')
            ->latest()
            ->limit(6)
            ->get();

        // ── Plans par statut (pour doughnut) ──
        $plansByStatus = ActionPlan::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return view('admin.planning.dashboard', compact(
            'kpis',
            'globalProgress',
            'activitiesCompleted',
            'activitiesBlocked',
            'activityByStatus',
            'delayedActivities',
            'imminentMilestones',
            'axesProgress',
            'deliverableStats',
            'recentPlans',
            'plansByStatus'
        ));
    }

    /* ─────────────────────────────────────────────────────────
     | Gantt — Diagramme de Gantt stratégique
     ───────────────────────────────────────────────────────── */
    public function gantt(Request $request): View
    {
        $plans = ActionPlan::query()
            ->with('decision')
            ->orderBy('title')
            ->get(['id', 'title', 'decision_id', 'status', 'start_date', 'end_date']);

        $selectedPlanId = $request->input('plan_id', $plans->first()?->id);

        $selectedPlan = ActionPlan::query()
            ->with(['axes.actions.activities', 'axes.actions.activities.milestones', 'decision'])
            ->find($selectedPlanId);

        // ── Données Gantt pour ApexCharts rangeBar ──
        $ganttSeries       = [];
        $ganttCategories   = [];
        $statusColors      = [
            'active'    => '#0d6efd',
            'completed' => '#198754',
            'blocked'   => '#dc3545',
            'cancelled' => '#adb5bd',
            'draft'     => '#fd7e14',
        ];

        if ($selectedPlan) {
            foreach ($selectedPlan->axes as $axis) {
                $seriesData = [];
                foreach ($axis->actions as $action) {
                    foreach ($action->activities as $activity) {
                        if (! $activity->start_date || ! $activity->end_date) {
                            continue;
                        }
                        $startTs = $activity->start_date->timestamp * 1000;
                        $endTs   = max(
                            $activity->end_date->timestamp,
                            $activity->start_date->copy()->addDay()->timestamp
                        ) * 1000;
                        $seriesData[] = [
                            'x'         => Str::limit($activity->title, 45),
                            'y'         => [$startTs, $endTs],
                            'fillColor' => $statusColors[$activity->status] ?? '#fd7e14',
                            'meta'      => [
                                'code'       => $activity->code,
                                'progress'   => $activity->progress_rate,
                                'status'     => $activity->status,
                                'action'     => Str::limit($action->title, 35),
                            ],
                        ];
                    }
                }
                if (! empty($seriesData)) {
                    $ganttSeries[] = [
                        'name' => Str::limit($axis->title, 40),
                        'data' => $seriesData,
                    ];
                }
            }
        }

        // ── Activités sans dates pour alerte ──
        $activitiesWithoutDates = $selectedPlan
            ? $selectedPlan->axes->flatMap(fn($a) => $a->actions)->flatMap(fn($a) => $a->activities)
                ->filter(fn($a) => ! $a->start_date || ! $a->end_date)
                ->count()
            : 0;

        return view('admin.planning.gantt', compact(
            'plans',
            'selectedPlan',
            'ganttSeries',
            'activitiesWithoutDates'
        ));
    }

    /* ─────────────────────────────────────────────────────────
     | Tableau analytique — Vue hiérarchique filtrée
     ───────────────────────────────────────────────────────── */
    public function tableau(Request $request): View
    {
        $query = Activity::query()
            ->with([
                'action.axis.actionPlan.decision',
                'action.axis',
                'action',
                'milestones',
                'deliverables',
                'direction',
            ]);

        // ── Filtres ──
        if ($request->filled('plan_id')) {
            $query->whereHas(
                'action.axis.actionPlan',
                fn($q) => $q->where('id', $request->plan_id)
            );
        }
        if ($request->filled('axis_id')) {
            $query->whereHas(
                'action.axis',
                fn($q) => $q->where('id', $request->axis_id)
            );
        }
        if ($request->filled('action_id')) {
            $query->where('action_id', $request->action_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('progress_min')) {
            $query->where('progress_rate', '>=', (float) $request->progress_min);
        }
        if ($request->filled('progress_max')) {
            $query->where('progress_rate', '<=', (float) $request->progress_max);
        }
        if ($request->boolean('delayed')) {
            $query->where('end_date', '<', now())
                ->whereNotIn('status', ['completed', 'cancelled']);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(fn($q) => $q
                ->where('title', 'like', "%{$search}%")
                ->orWhere('code', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
            );
        }

        // ── Tri ──
        $sort      = $request->input('sort', 'end_date');
        $direction = $request->input('dir', 'asc');
        $query->orderBy($sort, $direction);

        $activities = $query->paginate(25)->withQueryString();

        // ── Options filtres ──
        $plans   = ActionPlan::query()->orderBy('title')->get(['id', 'title']);
        $axes    = StrategicAxis::query()->orderBy('order')->get(['id', 'title', 'code', 'action_plan_id']);
        $actions = PlanAction::query()->orderBy('title')->get(['id', 'title', 'code', 'axis_id']);

        // ── Stats résumé (page courante) ──
        $stats = [
            'total'    => $activities->total(),
            'avg_prog' => round($activities->getCollection()->avg('progress_rate') ?? 0, 1),
        ];

        return view('admin.planning.tableau', compact(
            'activities',
            'plans',
            'axes',
            'actions',
            'stats'
        ));
    }
}
