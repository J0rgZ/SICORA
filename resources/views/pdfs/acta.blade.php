<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acta de Entrega y Recepción de Equipos</title>
    <style>
        @page {
            margin: 40px 50px 40px 50px; /* Top, Right, Bottom, Left margins */
        }
        body { 
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; 
            font-size: 11px; 
            line-height: 1.3; 
            color: #000;
            margin: 0;
            padding: 0;
        }
        /* Header section */
        .header-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .header-logo {
            width: 25%;
            text-align: left;
            vertical-align: top;
        }
        .header-logo img {
            max-width: 140px;
        }
        .header-text {
            width: 75%;
            text-align: center;
            vertical-align: top;
            padding-top: 10px;
        }
        .header-text h2 {
            margin: 0;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .header-text h3 {
            margin: 4px 0 0 0;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .header-text h4 {
            margin: 4px 0 0 0;
            font-size: 13px;
            font-weight: bold;
            text-decoration: underline;
        }
        
        /* Info top bar */
        .info-bar {
            width: 100%;
            margin-bottom: 20px;
            font-weight: bold;
            font-size: 12px;
        }
        .info-bar td {
            vertical-align: middle;
        }
        .info-left { text-align: left; width: 50%; }
        .info-right { text-align: right; width: 50%; }
        
        /* Section headers */
        .section-header {
            background-color: #d9d9d9;
            font-weight: bold;
            padding: 4px 8px;
            margin-top: 15px;
            margin-bottom: 5px;
            font-size: 11px;
        }
        
        /* Data tables */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .data-table td {
            vertical-align: top;
            padding: 2px 8px;
        }
        .label-col {
            width: 28%;
            font-weight: normal;
        }
        .value-col {
            width: 72%;
        }

        /* Split Section 3 & 4 layout */
        .split-section {
            width: 100%;
            margin-bottom: 15px;
            border-collapse: collapse;
        }
        .split-section td {
            vertical-align: top;
        }
        .accessories-cell {
            width: 50%;
            padding-right: 15px;
        }
        .accessories-list {
            margin: 5px 0 0 10px;
            padding: 0;
            list-style-type: none;
        }
        .accessories-list li {
            margin-bottom: 3px;
        }
        .qr-cell {
            width: 50%;
            text-align: center;
            padding-top: 10px;
        }

        /* Clauses */
        .clauses p {
            margin: 0 0 8px 0;
            text-align: justify;
        }
        
        /* Signatures */
        .signatures {
            width: 100%;
            margin-top: 60px;
        }
        .signature-box {
            width: 50%;
            text-align: center;
            vertical-align: bottom;
            font-size: 11px;
        }
        .signature-line {
            width: 70%;
            border-top: 1px solid #000;
            margin: 0 auto 5px auto;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <table class="header-table">
        <tr>
            <td class="header-logo">
                <!-- Fallback text inside if image doesn't load/exists yet locally -->
                <div style="font-weight: bold; font-size: 24px; color: #a60000; font-family: sans-serif; display: flex; align-items: center;">
                    <div style="background-color: #a60000; width: 40px; height: 35px; border-radius: 8px 8px 4px 4px; display: inline-block; margin-right: 10px; position:relative;"></div>
                    TACNA
                </div>
                <div style="font-size:9px; font-weight:bold; margin-top:2px; margin-left: 2px;">
                    OTI<br>
                    <span style="font-weight:normal; font-size: 7px;">OFICINA DE<br>TECNOLOGÍAS DE LA<br>INFORMACIÓN</span>
                </div>
            </td>
            <td class="header-text">
                <h2>GOBIERNO REGIONAL DE TACNA</h2>
                <h3>OFICINA DE TECNOLOGÍA DE LA INFORMACIÓN</h3>
                <h4>ACTA DE ENTREGA Y RECEPCIÓN DE EQUIPOS</h4>
            </td>
        </tr>
    </table>

    <!-- Info Bar -->
    <table class="info-bar">
        <tr>
            @php
                $nroActa = $movimiento->documentos->where('tipo_documento', 'acta')->first()->nro_documento ?? '';
                // Format: ACTA-00001 -> 00001-2026-OTI/GRT
                $cleanedId = str_replace('ACTA-', '', $nroActa);
                $year = $movimiento->fecha_movimiento->format('Y');
                $formattedActa = $cleanedId . '-' . $year . '-OTI/GRT';
                
                // Spanish Date formatting
                setlocale(LC_TIME, 'es_ES.UTF-8', 'es_ES', 'Spanish_Spain');
                Carbon\Carbon::setLocale('es');
                $fechaTexto = $movimiento->fecha_movimiento->translatedFormat('l, d \d\e F \d\e Y');
            @endphp
            <td class="info-left">ACTA N° &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: {{ $formattedActa }}</td>
            <td class="info-right">{{ ucfirst($fechaTexto) }}</td>
        </tr>
    </table>

    <!-- Section 1 -->
    <div class="section-header">1. DATOS DEL USUARIO RECEPTOR</div>
    <table class="data-table">
        <tr>
            <td class="label-col">Nombres y Apellidos</td>
            <td class="value-col">: {{ ucwords(strtolower($movimiento->destino->nombres . ' ' . $movimiento->destino->apellidos)) }}</td>
        </tr>
        <tr>
            <td class="label-col">DNI N°</td>
            <td class="value-col">: {{ $movimiento->destino->dni }}</td>
        </tr>
        <tr>
            <td class="label-col">Cargo</td>
            <td class="value-col">: {{ ucwords(strtolower($movimiento->destino->cargo ?? '-')) }}</td>
        </tr>
        <tr>
            <td class="label-col">Unidad Orgánica</td>
            <td class="value-col">: {{ mb_convert_case($movimiento->areaDestino->nombre, MB_CASE_TITLE, "UTF-8") }}</td>
        </tr>
        <tr>
            <td class="label-col">Celular</td>
            <td class="value-col">: {{ $movimiento->destino->celular ?? '- ' }}</td>
        </tr>
    </table>

    <!-- Section 2 -->
    <div class="section-header">2. DESCRIPCIÓN DEL EQUIPO ASIGNADO</div>
    <table class="data-table">
        <tr>
            <td class="label-col">Marca</td>
            <td class="value-col">: {{ $movimiento->radio->marca }}</td>
        </tr>
        <tr>
            <td class="label-col">Modelo</td>
            <td class="value-col">: {{ $movimiento->radio->modelo }}</td>
        </tr>
        <tr>
            <td class="label-col">N° de Serie</td>
            <td class="value-col">: {{ current(explode(',', $movimiento->radio->nro_serie)) }}</td>
        </tr>
        <tr>
            <td class="label-col">Codigo Patrimonial</td>
            <td class="value-col">: {{ $movimiento->radio->cod_patrimonial ?? 'S/C' }}</td>
        </tr>
    </table>

    <!-- Section 3 and 4 side-by-side -->
    <table class="split-section">
        <tr>
            <td class="accessories-cell">
                <div class="section-header" style="margin-top:0;">3. RELACIÓN DE ACCESORIOS</div>
                <ul class="accessories-list">
                    <li>01 Radio</li>
                    <li>01 Batería</li>
                    <li>01 Antena</li>
                    <li>01 Cargador (Base)</li>
                    <li>01 Power supply</li>
                    <li>01 Belt clip</li>
                </ul>
            </td>
            <td class="qr-cell" style="vertical-align: top;">
                <div class="section-header" style="margin-top:0;">4. ACTUALIZAR ACTA (CLAUSULA 4)</div>
                <div style="margin-top: 15px;">
                    <img src="data:image/svg+xml;base64,{!! $qrCode !!}" width="120" height="120" alt="QR Code">
                </div>
            </td>
        </tr>
    </table>

    <!-- Section 5 -->
    <div class="section-header">5. CLÁUSULAS DE COMPROMISO Y RESPONSABILIDAD</div>
    <div class="clauses">
        <p><strong>1. Custodia:</strong> El usuario asume la responsabilidad total por la salvaguarda del equipo. En caso de pérdida, robo o daño por negligencia, deberá asumir el costo total de reposición.</p>
        
        <p><strong>2. Siniestros:</strong> Ante cualquier desperfecto o robo, el usuario deberá comunicarse de manera inmediata con la OTI para tomar las acciones correspondientes.</p>
        
        <p><strong>3. Devolución:</strong> Al finalizar la comisión o vínculo laboral, el equipo debe ser devuelto en óptimas condiciones, junto con todos los accesorios detallados en la sección 3.</p>
        
        <p><strong>4. Cambio de Responsable:</strong> Es obligación estricta del usuario notificar a la OTI cualquier cambio de área, rotación de puesto o cese de funciones. Para ello, deberá escanear el código QR ubicado en la sección 4 de la presente acta y completar el formulario virtual, a fin de generar la nueva acta de entrega al nuevo responsable.</p>
    </div>

    <!-- Signatures -->
    <table class="signatures">
        <tr>
            <td class="signature-box">
                <div class="signature-line"></div>
                ENTREGUÉ CONFORME (OTI)
            </td>
            <td class="signature-box">
                <div class="signature-line"></div>
                RECIBÍ CONFORME (Usuario)
            </td>
        </tr>
    </table>

</body>
</html>
