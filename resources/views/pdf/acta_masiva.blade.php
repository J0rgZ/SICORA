<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acta de Asignación Masiva de Equipos de Comunicación</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11pt;
            line-height: 1.5;
            color: #333;
            margin: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #8A202F;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header img {
            max-height: 60px;
        }
        .header h1 {
            font-size: 16pt;
            color: #8A202F;
            margin: 10px 0 5px 0;
            text-transform: uppercase;
        }
        .header p {
            margin: 0;
            font-size: 10pt;
            font-weight: bold;
        }
        .info-section {
            margin-bottom: 20px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 4px;
            vertical-align: top;
        }
        .info-table .label {
            font-weight: bold;
            width: 150px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            margin-bottom: 30px;
        }
        .items-table th, .items-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-size: 10pt;
        }
        .items-table th {
            background-color: #f5f5f5;
            color: #333;
            font-weight: bold;
        }
        .signatures {
            margin-top: 60px;
            width: 100%;
            text-align: center;
        }
        .signatures table {
            width: 100%;
        }
        .signatures td {
            width: 50%;
            padding: 0 20px;
        }
        .signature-line {
            border-top: 1px solid #000;
            margin-bottom: 5px;
            padding-top: 5px;
            font-weight: bold;
        }
        .signature-role {
            font-size: 9pt;
            color: #666;
        }
        .footer {
            position: fixed;
            bottom: -20px;
            left: 0;
            right: 0;
            height: 30px;
            text-align: center;
            font-size: 8pt;
            color: #777;
            border-top: 1px solid #ddd;
            padding-top: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Acta de Asignación Masiva</h1>
        <p>OFICINA DE TECNOLOGÍA DE LA INFORMACIÓN - SICORA</p>
    </div>

    <div class="info-section">
        <p style="text-align: justify; margin-bottom: 15px;">
            En la ciudad de Tacna, con fecha <strong>{{ $transaccion->fecha_transaccion->format('d/m/Y') }}</strong>, 
            la Oficina de Tecnología de la Información hace entrega formal de los siguientes equipos de comunicación al área de destino especificada, 
            bajo la responsabilidad del destinatario, quien asume el compromiso de velar por su buen uso y conservación.
        </p>

        <table class="info-table">
            <tr>
                <td class="label">Área de Destino:</td>
                <td>{{ $transaccion->areaDestino->nombre ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Responsable (Receptor):</td>
                <td>{{ $transaccion->destino->nombres ?? 'N/A' }} {{ $transaccion->destino->apellidos ?? '' }} - DNI: {{ $transaccion->destino->dni ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Entregado por (OTI):</td>
                <td>{{ $transaccion->operador->nombres ?? 'N/A' }} {{ $transaccion->operador->apellidos ?? '' }}</td>
            </tr>
            <tr>
                <td class="label">Nro de Transacción:</td>
                <td>TRX-MASS-{{ str_pad($transaccion->id, 5, '0', STR_PAD_LEFT) }}</td>
            </tr>
        </table>
    </div>

    <h3 style="font-size: 12pt; border-bottom: 1px solid #eee; padding-bottom: 5px; margin-top: 25px;">Detalle de Equipos Asignados</h3>
    
    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 5%; text-align: center;">N°</th>
                <th style="width: 25%;">Cod. Patrimonial</th>
                <th style="width: 25%;">Nro. de Serie</th>
                <th style="width: 20%;">Marca</th>
                <th style="width: 15%;">Modelo</th>
                <th style="width: 10%; text-align: center;">Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaccion->movimientos as $index => $movimiento)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td style="font-family: monospace;">{{ $movimiento->radio->cod_patrimonial ?? 'S/C' }}</td>
                <td style="font-family: monospace; font-weight: bold;">{{ $movimiento->radio->nro_serie }}</td>
                <td>{{ $movimiento->radio->marca }}</td>
                <td>{{ $movimiento->radio->modelo }}</td>
                <td style="text-align: center;">{{ $movimiento->radio->estado_operativo }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="signatures">
        <table>
            <tr>
                <td>
                    <br><br><br><br>
                    <div class="signature-line">{{ $transaccion->destino->nombres ?? 'RECIBÍ CONFORME' }} {{ $transaccion->destino->apellidos ?? '' }}</div>
                    <div class="signature-role">Firma del Responsable (Receptor)</div>
                    <div class="signature-role">DNI: {{ $transaccion->destino->dni ?? '_________' }}</div>
                </td>
                <td>
                    <br><br><br><br>
                    <div class="signature-line">{{ $transaccion->operador->nombres ?? 'ENTREGUÉ CONFORME' }} {{ $transaccion->operador->apellidos ?? '' }}</div>
                    <div class="signature-role">Firma OTI (Emisor)</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Generado por SICORA - GORE Tacna | Fecha de impresión: {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>
