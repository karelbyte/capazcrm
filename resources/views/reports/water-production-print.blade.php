<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reporte de produccion de agua</title>
    <style>
        @page { size: A4 landscape; margin: 10mm; }
        body { margin: 0; font-family: Arial, sans-serif; color: #111827; background: #fff; font-size: 12px; }
        .toolbar { display: flex; justify-content: flex-end; margin-bottom: 10px; }
        .toolbar button { border: 1px solid #d1d5db; background: #fff; border-radius: 6px; font-size: 13px; padding: 8px 12px; cursor: pointer; }
        .title { font-size: 16px; font-weight: 700; margin-bottom: 4px; }
        .subtitle { font-size: 12px; color: #4b5563; margin-bottom: 12px; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; }
        .logo { height: 38px; width: auto; object-fit: contain; }
        table { width: 100%; border-collapse: collapse; font-size: 11px; }
        th, td { border: 1px solid #d1d5db; padding: 5px 6px; }
        th { background: #f3f4f6; text-align: left; }
        .text-right { text-align: right; }
        .source-row td { background: #eef2ff; font-weight: 700; }
        .subtotal-row td { background: #f9fafb; font-weight: 700; }
        .total-row td { background: #e5e7eb; font-weight: 700; }
        @media print { .toolbar { display: none; } }
    </style>
</head>
<body>
<div class="toolbar"><button type="button" onclick="window.print()">Imprimir</button></div>
<div class="header">
    <div>
        <div class="title">Reporte de produccion de agua por pozos</div>
        <div class="subtitle">
            Rango: {{ $waterProduction['date_from'] }} al {{ $waterProduction['date_to'] }}
            | Pozos: {{ $waterProduction['well_count'] }}
            | Mediciones: {{ $waterProduction['measurement_count'] }}
            | Total: {{ $waterProduction['grand_total'] }}
        </div>
    </div>
    <img class="logo" src="{{ asset('Capaz-1536x475.png') }}" alt="Capaz">
</div>
<table>
    <thead>
    <tr>
        <th>Pozo</th>
        @foreach ($waterProduction['days'] as $day)
            <th class="text-right">{{ $day['label'] }}</th>
        @endforeach
        <th class="text-right">Total</th>
    </tr>
    </thead>
    <tbody>
    @foreach ($waterProduction['groups'] as $group)
        <tr class="source-row">
            <td>{{ $group['source'] }} ({{ $group['well_count'] }} pozos)</td>
            @foreach ($waterProduction['days'] as $day)
                <td></td>
            @endforeach
            <td></td>
        </tr>
        @foreach ($group['rows'] as $row)
            <tr>
                <td>{{ $row['well'] }}</td>
                @foreach ($waterProduction['days'] as $day)
                    <td class="text-right">{{ $row['values'][$day['date']] ?? '-' }}</td>
                @endforeach
                <td class="text-right">{{ $row['total'] }}</td>
            </tr>
        @endforeach
        <tr class="subtotal-row">
            <td>Subtotal {{ $group['source'] }}</td>
            @foreach ($waterProduction['days'] as $day)
                <td class="text-right">{{ $group['subtotal_by_day'][$day['date']] }}</td>
            @endforeach
            <td class="text-right">{{ $group['subtotal_total'] }}</td>
        </tr>
    @endforeach
    <tr class="total-row">
        <td>Total diario</td>
        @foreach ($waterProduction['days'] as $day)
            <td class="text-right">{{ $waterProduction['totals_by_day'][$day['date']] }}</td>
        @endforeach
        <td class="text-right">{{ $waterProduction['grand_total'] }}</td>
    </tr>
    </tbody>
</table>
</body>
</html>
