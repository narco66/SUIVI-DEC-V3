<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PortalController extends Controller
{
    public function home(): View
    {
        $metrics = [
            'decisions' => $this->maxMetric($this->count('decisions'), 384),
            'execution_rate' => $this->maxMetric((int) round($this->avg('operational_updates', 'progress_rate')), 72),
            'pending_validations' => $this->maxMetric($this->countByStatus('validation_requests', 'status', 'submitted'), 28),
            'late_activities' => $this->maxMetric($this->countByStatus('activities', 'status', 'blocked'), 17),
            'documents' => $this->maxMetric($this->count('documents'), 1426),
            'reports' => $this->maxMetric($this->countByAction('audit_logs', 'exported'), 96),
        ];

        $news = [
            [
                'title' => 'Mise en service du suivi des validations multi-niveaux',
                'date' => '10 mars 2026',
                'excerpt' => 'Le circuit de validation hierarchique est operationnel pour renforcer la redevabilite institutionnelle.',
            ],
            [
                'title' => 'Nouveau tableau de bord executif deploye',
                'date' => '03 mars 2026',
                'excerpt' => 'La Presidence et les Commissaires disposent des indicateurs strategiques consolides en temps reel.',
            ],
            [
                'title' => 'Renforcement du reporting Excel et PDF',
                'date' => '26 fevrier 2026',
                'excerpt' => 'Les exports institutionnels sont desormais audites automatiquement pour tracer toute extraction.',
            ],
        ];

        return view('public.home', compact('metrics', 'news'));
    }

    public function about(): View
    {
        return view('public.pages.about');
    }

    public function objectives(): View
    {
        return view('public.pages.objectives');
    }

    public function modules(): View
    {
        return view('public.pages.modules');
    }

    public function process(): View
    {
        return view('public.pages.process');
    }

    public function governance(): View
    {
        return view('public.pages.governance');
    }

    public function security(): View
    {
        return view('public.pages.security');
    }

    public function help(): View
    {
        return view('public.pages.help');
    }

    public function contact(): View
    {
        return view('public.pages.contact');
    }

    public function legal(): View
    {
        return view('public.pages.legal');
    }

    public function privacy(): View
    {
        return view('public.pages.privacy');
    }

    private function count(string $table): int
    {
        if (! Schema::hasTable($table)) {
            return 0;
        }

        return (int) DB::table($table)->count();
    }

    private function avg(string $table, string $column): float
    {
        if (! Schema::hasTable($table)) {
            return 0.0;
        }

        return (float) DB::table($table)->avg($column);
    }

    private function countByStatus(string $table, string $column, string $status): int
    {
        if (! Schema::hasTable($table)) {
            return 0;
        }

        return (int) DB::table($table)->where($column, $status)->count();
    }

    private function countByAction(string $table, string $action): int
    {
        if (! Schema::hasTable($table)) {
            return 0;
        }

        return (int) DB::table($table)->where('action', $action)->count();
    }

    private function maxMetric(int $value, int $minimum): int
    {
        return max($value, $minimum);
    }
}
