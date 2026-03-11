<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $payload['title'] }}</title>
    <style>
        @page { margin: 24px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; }
        .header { border-bottom: 2px solid #0b5ed7; margin-bottom: 12px; padding-bottom: 8px; }
        .header-table { width: 100%; border-collapse: collapse; }
        .header-table td { border: 0; vertical-align: top; }
        .logo { width: 120px; }
        .title { font-size: 17px; font-weight: 700; color: #0b5ed7; margin-bottom: 3px; }
        .meta { color: #4b5563; font-size: 10px; }
        .section { margin-top: 14px; }
        .section h2 { font-size: 13px; margin: 0 0 6px 0; color: #0f172a; }
        .kpi-grid { width: 100%; border-collapse: collapse; }
        .kpi-grid td { width: 33%; border: 1px solid #dbe4f0; padding: 8px; background: #f8fafc; }
        .kpi-label { font-size: 10px; color: #6b7280; }
        .kpi-value { font-size: 16px; font-weight: 700; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d1d5db; padding: 6px; text-align: left; }
        th { background: #f3f4f6; font-size: 9px; text-transform: uppercase; }
        td { font-size: 10px; }
        ul { margin: 0; padding-left: 16px; }
        li { margin-bottom: 4px; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; text-align: center; color: #6b7280; font-size: 9px; }
    </style>
</head>
<body>
    <div class="header">
        <table class="header-table">
            <tr>
                <td style="width:130px;">
                    @if(file_exists($logoPath))
                        <img src="{{ $logoPath }}" class="logo" alt="Logo CEEAC">
                    @endif
                </td>
                <td>
                    <div class="title">Synthese executive - Performance institutionnelle</div>
                    <div class="meta">Periode: {{ $payload['period']['from'] }} au {{ $payload['period']['to'] }}</div>
                    <div class="meta">Genere le: {{ $payload['generated_at']->format('Y-m-d H:i') }} | Auteur: {{ $userName ?? 'Systeme' }}</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="section">
        <h2>Indicateurs de Synthese</h2>
        <table class="kpi-grid">
            <tr>
                @foreach($payload['kpis'] as $kpi)
                    <td>
                        <div class="kpi-label">{{ $kpi['label'] }}</div>
                        <div class="kpi-value">{{ $kpi['value'] }}</div>
                    </td>
                @endforeach
            </tr>
        </table>
    </div>

    <div class="section">
        <h2>Classement des 3 meilleures institutions</h2>
        <table>
            <thead>
            <tr>
                <th>Institution</th>
                <th>Score global (%)</th>
                <th>Taux de retard (%)</th>
                <th>Taux Criticite (%)</th>
            </tr>
            </thead>
            <tbody>
            @forelse(($executiveSummary['top3'] ?? []) as $row)
                <tr>
                    <td>{{ $row['institution'] ?? '-' }}</td>
                    <td>{{ $row['composite_score'] ?? '-' }}</td>
                    <td>{{ $row['delay_rate'] ?? '-' }}</td>
                    <td>{{ $row['critical_rate'] ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="4">Aucune donnee.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>Points d'Attention</h2>
        <p>
            Institution de tete: <strong>{{ $executiveSummary['leader']['institution'] ?? '-' }}</strong>
            (score {{ $executiveSummary['leader']['composite_score'] ?? '-' }}%).
            Institution a renforcer: <strong>{{ $executiveSummary['laggard']['institution'] ?? '-' }}</strong>
            (score {{ $executiveSummary['laggard']['composite_score'] ?? '-' }}%).
        </p>
        <table>
            <thead>
            <tr>
                <th>Institution a risque</th>
                <th>Score global</th>
                <th>Retard (%)</th>
                <th>Criticite (%)</th>
            </tr>
            </thead>
            <tbody>
            @forelse(($executiveSummary['high_risk'] ?? []) as $row)
                <tr>
                    <td>{{ $row['institution'] ?? '-' }}</td>
                    <td>{{ $row['composite_score'] ?? '-' }}</td>
                    <td>{{ $row['delay_rate'] ?? '-' }}</td>
                    <td>{{ $row['critical_rate'] ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="4">Aucune institution en zone de risque critique.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>Recommandations Prioritaires</h2>
        <ul>
            @foreach(($executiveSummary['recommendations'] ?? []) as $recommendation)
                <li>{{ $recommendation }}</li>
            @endforeach
        </ul>
    </div>

    <div class="footer">
        Commission de la CEEAC - SUIVI-DEC - Note executive de performance institutionnelle
    </div>
</body>
</html>
