<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reporte de hipoclorito</title>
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
        .total-row td { background: #e5e7eb; font-weight: 700; }
        @media print { .toolbar { display: none; } }
    </style>
</head>
<body>
<div class="toolbar"><button type="button" onclick="window.print()">Imprimir</button></div>
<div class="header">
    <div>
        <div class="title">Reporte de hipoclorito por pozos</div>
        <div class="subtitle">
            Rango: {{ $hypochloriteReport['date_from'] }} al {{ $hypochloriteReport['date_to'] }}
            | Pozos: {{ $hypochloriteReport['well_count'] }}
            | Mediciones: {{ $hypochloriteReport['measurement_count'] }}
            | Total: {{ $hypochloriteReport['grand_total'] }}
        </div>
    </div>
    <img class="logo" src="{{ asset('Capaz-1536x475.png') }}" alt="Capaz">
</div>
<table>
    <thead>
    <tr>
        <th>Pozo</th>
        @foreach ($hypochloriteReport['days'] as $day)
            <th class="text-right">{{ $day['label'] }}</th>
        @endforeach
        <th class="text-right">Total</th>
    </tr>
    </thead>
    <tbody>
    @foreach ($hypochloriteReport['rows'] as $row)
        <tr>
            <td>{{ $row['well'] }}</td>
            @foreach ($hypochloriteReport['days'] as $day)
                <td class="text-right">{{ $row['values'][$day['date']] ?? '-' }}</td>
            @endforeach
            <td class="text-right">{{ $row['total'] }}</td>
        </tr>
    @endforeach
    <tr class="total-row">
        <td>Total diario</td>
        @foreach ($hypochloriteReport['days'] as $day)
            <td class="text-right">{{ $hypochloriteReport['totals_by_day'][$day['date']] }}</td>
        @endforeach
        <td class="text-right">{{ $hypochloriteReport['grand_total'] }}</td>
    </tr>
    </tbody>
</table>
</body>
</html>
