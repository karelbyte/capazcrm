<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reporte de reparacion #{{ $report->id }}</title>
    <style>
        @page {
            size: A4;
            margin: 12mm;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            color: #111827;
            background: #ffffff;
        }

        .toolbar {
            display: flex;
            justify-content: flex-end;
            margin: 0 0 10px;
        }

        .toolbar button {
            border: 1px solid #d1d5db;
            background: #ffffff;
            border-radius: 6px;
            font-size: 14px;
            padding: 8px 12px;
            cursor: pointer;
        }

        .sheet {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 18px 22px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .title {
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .2px;
        }

        .logo {
            height: 34px;
            object-fit: contain;
        }

        .field {
            margin: 7px 0;
            font-size: 13px;
        }

        .line {
            display: inline-block;
            border-bottom: 1px solid #6b7280;
            min-height: 16px;
            line-height: 16px;
            vertical-align: bottom;
            margin-left: 6px;
            padding: 0 4px;
        }

        .w-xl { width: 75%; }
        .w-lg { width: 62%; }
        .w-md { width: 44%; }
        .w-sm { width: 28%; }

        .paragraph {
            border-bottom: 1px solid #6b7280;
            min-height: 22px;
            padding: 2px 4px;
            margin-top: 6px;
            font-size: 13px;
            word-break: break-word;
        }

        .service-type {
            display: flex;
            gap: 24px;
            align-items: center;
            margin: 14px 0;
            font-size: 13px;
        }

        .check {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 1px solid #374151;
            text-align: center;
            line-height: 16px;
            font-size: 12px;
            margin-left: 8px;
        }

        .signatures {
            margin-top: 38px;
            text-align: center;
            font-size: 12px;
        }

        .sign-lines {
            display: flex;
            justify-content: space-between;
            gap: 32px;
            margin-top: 26px;
        }

        .sign-box {
            flex: 1;
        }

        .sign-line {
            border-bottom: 1px solid #111827;
            margin-bottom: 8px;
            min-height: 22px;
            font-size: 12px;
            padding: 0 4px;
            display: flex;
            align-items: flex-end;
            justify-content: center;
        }

        @media print {
            .toolbar {
                display: none;
            }

            .sheet {
                border: 0;
                border-radius: 0;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <button type="button" onclick="window.print()">Imprimir</button>
    </div>

    <div class="sheet">
        <div class="header">
            <div class="title">Reporte de reparacion a unidades moviles</div>
            <img class="logo" src="{{ asset('Capaz-1536x475.png') }}" alt="Capaz">
        </div>

        <div class="field">
            Fecha y hora de entrada:
            <span class="line w-md">{{ optional($report->entry_at)->format('d/m/Y H:i') }}</span>
        </div>

        <div class="field">
            N. movil:
            <span class="line w-sm">{{ trim(($report->vehicle?->code ?? '').' - '.($report->vehicle?->license_plate ?? ''), ' -') }}</span>
        </div>

        <div class="field">
            Mecanico que recibe:
            <span class="line w-lg">{{ $report->receivingMechanic?->name }}</span>
        </div>

        <div class="field">
            Chofer:
            <span class="line w-lg">{{ $report->driver?->name }}</span>
        </div>

        <div class="field">Falla que reporta el chofer:</div>
        <div class="paragraph">{{ $report->reported_issue }}</div>

        <div class="service-type">
            <div>Tipo de servicio realizado:</div>
            <div>
                Preventivo
                <span class="check">{{ $report->service_type === 'preventive' ? 'X' : '' }}</span>
            </div>
            <div>
                Correctivo
                <span class="check">{{ $report->service_type === 'corrective' ? 'X' : '' }}</span>
            </div>
        </div>

        <div class="field">Revision:</div>
        <div class="paragraph">{{ $report->revision }}</div>

        <div class="field" style="margin-top: 22px;">Observaciones:</div>
        <div class="paragraph">{{ $report->observations }}</div>

        <div class="field" style="margin-top: 24px;">
            Fecha y hora de salida:
            <span class="line w-md">{{ optional($report->exit_at)->format('d/m/Y H:i') }}</span>
        </div>

        <div class="signatures">
            <strong>FIRMAN DE CONFORMIDAD</strong>
            <div class="sign-lines">
                <div class="sign-box">
                    <div class="sign-line">{{ $report->receivingMechanic?->name }}</div>
                    <div>NOMBRE Y FIRMA DEL MECANICO</div>
                </div>
                <div class="sign-box">
                    <div class="sign-line">{{ $report->driver?->name }}</div>
                    <div>NOMBRE Y FIRMA CHOFER</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
