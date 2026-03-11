<?php

namespace App\Exports;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class InstitutionalReportExcelExport implements FromCollection, WithHeadings, WithTitle
{
    /**
     * @param  array<string, string>  $columns
     * @param  array<int, array<string, mixed>>  $rows
     */
    public function __construct(
        private readonly array $columns,
        private readonly array $rows,
        private readonly string $title
    ) {
    }

    public function collection(): Collection
    {
        $keys = array_keys($this->columns);

        return collect($this->rows)->map(function (array $row) use ($keys): array {
            return Arr::only($row, $keys);
        });
    }

    public function headings(): array
    {
        return array_values($this->columns);
    }

    public function title(): string
    {
        return mb_substr($this->title, 0, 31);
    }
}
