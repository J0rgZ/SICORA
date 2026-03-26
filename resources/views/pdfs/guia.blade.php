<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Guía de Desplazamiento - SICORA</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; line-height: 1.5; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .title { font-size: 18px; font-weight: bold; text-transform: uppercase; }
        .subtitle { font-size: 14px; color: #666; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .table th, .table td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        .table th { background-color: #f5f5f5; width: 30%; }
        .signatures { margin-top: 80px; width: 100%; text-align: center; }
        .signature-box { width: 45%; display: inline-block; vertical-align: top; }
        .signature-line { border-top: 1px solid #333; margin: 0 20px; padding-top: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Gobierno Regional de Tacna</div>
        <div class="subtitle">Oficina de Tecnologías de la Información (OTI)</div>
        <h3 style="margin-top:20px;">GUÍA DE DESPLAZAMIENTO INTERNO DE EQUIPO</h3>
    </div>

    <div class="content">
        <p>Autorización de desplazamiento de equipo de radiocomunicación dentro de las instalaciones de la Sede Institucional.</p>

        <table class="table">
            <tr>
                <th>Nro. de Guía</th>
                <td>{{ $movimiento->documentos->where('tipo_documento', 'guia')->first()->nro_documento ?? 'S/N' }}</td>
            </tr>
            <tr>
                <th>Fecha de Emisión</th>
                <td>{{ $movimiento->fecha_movimiento->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <th>Equipo</th>
                <td>Radio {{ $movimiento->radio->marca }} {{ $movimiento->radio->modelo }}</td>
            </tr>
            <tr>
                <th>Nro. de Serie</th>
                <td>{{ $movimiento->radio->nro_serie }}</td>
            </tr>
        </table>

        <h4>Detalle de Ruta:</h4>
        <table class="table">
            <tr>
                <th>Origen</th>
                <td>Almacén OTI</td>
            </tr>
            <tr>
                <th>Destino (Área Interna)</th>
                <td>{{ $movimiento->areaDestino->nombre }}</td>
            </tr>
            <tr>
                <th>Usuario Portador</th>
                <td>{{ $movimiento->destino->nombres }} {{ $movimiento->destino->apellidos }} (DNI: {{ $movimiento->destino->dni }})</td>
            </tr>
            <tr>
                <th>Motivo</th>
                <td>Asignación para cumplimiento de funciones.</td>
            </tr>
        </table>

        <div class="signatures" style="margin-top:100px;">
            <div class="signature-box">
                <div class="signature-line">
                    Autorizado por<br>
                    <strong>OTI - GRT</strong>
                </div>
            </div>
            <div class="signature-box">
                <div class="signature-line">
                    Control de Seguridad<br>
                    <strong>Firma y Sello</strong>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
