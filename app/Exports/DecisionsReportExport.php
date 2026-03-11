<?php

namespace App\Exports;

use App\Models\Decision;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DecisionsReportExport implements FromCollection, WithHeadings
{
    public function __construct(
        private readonly string $from,
        private readonly string $to
    ) {
    }

    public function collection(): Collection
    {
        return Decision::query()
            ->with(['session', 'type', 'institution'])
            ->whereBetween('created_at', [$this->from.' 00:00:00', $this->to.' 23:59:59'])
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (Decision $decision) => [
                'code' => $decision->code,
                'title' => $decision->title,
                'status' => (string) $decision->status,
                'priority' => $decision->priority,
                'progress_rate' => $decision->progress_rate,
                'session' => $decision->session?->code,
                'type' => $decision->type?->name,
                'institution' => $decision->institution?->name,
                'created_at' => optional($decision->created_at)->format('Y-m-d H:i:s'),
            ]);
    }

    public function headings(): array
    {
        return [
            'Code',
            'Titre',
            'Statut',
            'Priorite',
            'Avancement',
            'Session',
            'Type',
            'Institution',
            'Cree le',
        ];
    }
}
