<?php

namespace App\Exports;

use App\Models\OperationalUpdate;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class OperationalUpdatesReportExport implements FromCollection, WithHeadings
{
    public function __construct(
        private readonly string $from,
        private readonly string $to
    ) {
    }

    public function collection(): Collection
    {
        return OperationalUpdate::query()
            ->with(['reporter', 'assignment'])
            ->whereBetween('created_at', [$this->from.' 00:00:00', $this->to.' 23:59:59'])
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (OperationalUpdate $update) => [
                'id' => $update->id,
                'trackable' => class_basename((string) $update->trackable_type).'#'.$update->trackable_id,
                'status' => $update->status,
                'progress_rate' => $update->progress_rate,
                'validation_state' => $update->validation_state,
                'report_date' => optional($update->report_date)->format('Y-m-d'),
                'reporter' => $update->reporter?->name,
                'assignment_id' => $update->actor_assignment_id,
                'created_at' => optional($update->created_at)->format('Y-m-d H:i:s'),
            ]);
    }

    public function headings(): array
    {
        return [
            'ID',
            'Cible',
            'Statut',
            'Avancement',
            'Validation',
            'Date Rapport',
            'Rapporteur',
            'Affectation',
            'Cree le',
        ];
    }
}
