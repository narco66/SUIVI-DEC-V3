<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $payload['title'] }}</title>
    <style>
        @page { margin: 22px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1f2937; }
        .header { border-bottom: 2px solid #0b5ed7; padding-bottom: 8px; margin-bottom: 10px; }
        .header-table { width: 100%; border-collapse: collapse; }
        .header-table td { border: 0; vertical-align: top; }
        .logo { width: 120px; }
        .title { font-size: 16px; font-weight: 700; color: #0b5ed7; margin-bottom: 4px; }
        .meta { font-size: 10px; color: #4b5563; }
        .kpi-box { margin: 10px 0; padding: 8px; background: #f8fafc; border: 1px solid #dbe4f0; }
        .kpi-item { display: inline-block; margin-right: 20px; margin-bottom: 4px; }
        .kpi-label { color: #6b7280; font-size: 9px; }
        .kpi-value { font-size: 13px; font-weight: 700; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        th, td { border: 1px solid #d1d5db; padding: 5px; text-align: left; }
        th { background: #f3f4f6; font-size: 9px; text-transform: uppercase; }
        td { font-size: 9px; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; font-size: 9px; color: #6b7280; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <table class="header-table">
            <tr>
                <td style="width: 130px;">
                    @if(file_exists($logoPath))
                        <img src="{{ $logoPath }}" class="logo" alt="Logo CEEAC">
                    @endif
                </td>
                <td>
                    <div class="title">SUIVI-DEC | {{ $payload['title'] }}</div>
                    <div class="meta">Periode: {{ $payload['period']['from'] }} au {{ $payload['period']['to'] }}</div>
                    <div class="meta">Genere le: {{ $payload['generated_at']->format('Y-m-d H:i') }} | Auteur: {{ $userName ?? 'Systeme' }}</div>
                    <div class="meta">
                        Filtres:
                        @if(empty($payload['applied_filters']))
                            Aucun
                        @else
                            {{ collect($payload['applied_filters'])->map(fn($value, $key) => $key.': '.$value)->implode(' | ') }}
                        @endif
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <div class="kpi-box">
        @foreach($payload['kpis'] as $kpi)
            <div class="kpi-item">
                <div class="kpi-label">{{ $kpi['label'] }}</div>
                <div class="kpi-value">{{ $kpi['value'] }}</div>
            </div>
        @endforeach
    </div>

    <table>
        <thead>
        <tr>
            @foreach($payload['columns'] as $label)
                <th>{{ $label }}</th>
            @endforeach
        </tr>
        </thead>
        <tbody>
        @forelse($payload['rows'] as $row)
            <tr>
                @foreach(array_keys($payload['columns']) as $key)
                    <td>{{ $row[$key] ?? '-' }}</td>
                @endforeach
            </tr>
        @empty
            <tr>
                <td colspan="{{ count($payload['columns']) }}">Aucune donnee disponible.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <div class="footer">
        Commission de la CEEAC - SUIVI-DEC - Rapport institutionnel
    </div>
</body>
</html>
