<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitud de Vacaciones</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .date {
            font-size: 14px;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .section-title {
            font-weight: bold;
            margin-top: 20px;
            margin-bottom: 10px;
        }
        .signature-section {
            margin-top: 40px;
        }
        .signature-line {
            border-top: 1px solid #000;
            width: 200px;
            display: inline-block;
            margin-top: 30px;
        }
        .footer {
            margin-top: 40px;
            font-size: 10px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">SOLICITUD DE VACACIONES</div>
        <div class="date">FECHA: {{ now()->format('d/m/Y') }}</div>
    </div>

    <table>
        <tr>
            <th>APELLIDOS Y NOMBRES DEL EMPLEADO:</th>
            <th>CÉDULA:</th>
            <th>CARGO:</th>
            <th>EXTENSIÓN:</th>
        </tr>
        <tr>
            <td>{{ $vacacion->empleado->nombre_completo }}</td>
            <td>{{ $vacacion->empleado->cedula }}</td>
            <td>{{ $vacacion->empleado->cargo }}</td>
            <td>{{ $vacacion->empleado->extension ?? 'N/A' }}</td>
        </tr>
    </table>

    <div class="section-title">GERENCIA GENERAL DE ADSCRIPCIÓN:</div>
    <p>{{ $vacacion->empleado->gerencia }}</p>
    <p>{{ $vacacion->empleado->unidad_adscripcion }}</p>

    <table>
        <tr>
            <th>PERÍODO VACACIONAL SOLICITADO</th>
            <th>PERÍODO A DISFRUTAR</th>
            <th>TOTAL DÍAS A DISFRUTAR</th>
            <th>FECHA DE REINTEGRO</th>
        </tr>
        <tr>
            <td>{{ $vacacion->periodo_vacacional }}</td>
            <td>
                DESDE: {{ $vacacion->fecha_desde->format('d/m/Y') }}<br>
                HASTA: {{ $vacacion->fecha_hasta->format('d/m/Y') }}
            </td>
            <td>{{ $vacacion->total_dias }}</td>
            <td>{{ $vacacion->fecha_reintegro->format('d/m/Y') }}</td>
        </tr>
    </table>

    <div class="section-title">AUTORIZACIÓN DE LA SOLICITUD</div>
    <div class="signature-section">
        <div style="display: inline-block; margin-right: 50px;">
            <div>FIRMA DEL EMPLEADO:</div>
            <div class="signature-line"></div>
        </div>
        <div style="display: inline-block; margin-right: 50px;">
            <div>GERENTE DE LINEA:</div>
            <div class="signature-line"></div>
        </div>
        <div style="display: inline-block;">
            <div>GERENTE GENERAL:</div>
            <div class="signature-line"></div>
        </div>
    </div>

    <div class="section-title">SÓLO PARA USO DE LA GERENCIA GENERAL DE RECURSOS HUMANOS</div>
    <table>
        <tr>
            <th>FECHA DE INGRESO</th>
            <th>SUELDO ACTUAL</th>
            <th>ADELANTO DE QUINCENA</th>
            <th>DÍAS HÁBILES</th>
        </tr>
        <tr>
            <td>{{ $vacacion->empleado->fecha_ingreso->format('d/m/Y') }}</td>
            <td>${{ number_format($vacacion->sueldo_actual, 2) }}</td>
            <td>
                0 1era: ${{ number_format($vacacion->adelanto_quincena_1, 2) }}<br>
                0 2da: ${{ number_format($vacacion->adelanto_quincena_2, 2) }}
            </td>
            <td>{{ $vacacion->dias_habiles }}</td>
        </tr>
    </table>

    <table>
        <tr>
            <th>CANTIDAD DE LUNES DENTRO DEL PERÍODO</th>
            <th>FERIADOS, SÁBADOS Y DOMINGOS DENTRO DEL PERÍODO:</th>
            <th>PRIMA DE PROFESIONALIZACIÓN:</th>
            <th>OBSERVACIONES:</th>
        </tr>
        <tr>
            <td>{{ $vacacion->cantidad_lunes }}</td>
            <td>{{ $vacacion->feriados_sabados_domingos }}</td>
            <td>${{ number_format($vacacion->prima_profesionalizacion, 2) }}</td>
            <td>{{ $vacacion->observaciones ?? 'N/A' }}</td>
        </tr>
    </table>

    <table>
        <tr>
            <th>OTRAS PRIMAS:</th>
            <th>DESCUENTOS:</th>
            <th>TOTAL:</th>
        </tr>
        <tr>
            <td>${{ number_format($vacacion->otras_primas, 2) }}</td>
            <td>${{ number_format($vacacion->descuentos, 2) }}</td>
            <td>${{ number_format($vacacion->total, 2) }}</td>
        </tr>
    </table>

    <div class="signature-section">
        <div style="display: inline-block; margin-right: 50px;">
            <div>ELABORADO POR:</div>
            <div class="signature-line"></div>
        </div>
        <div style="display: inline-block; margin-right: 50px;">
            <div>REVISADO POR:</div>
            <div class="signature-line"></div>
        </div>
        <div style="display: inline-block;">
            <div>APROBADO GERENTE GENERAL DE RECURSOS HUMANOS:</div>
            <div class="signature-line"></div>
        </div>
    </div>

    <div class="footer">
        <p>Form.- 161 (06-2009)</p>
        <p>Original: Gerencia General de Recursos Humanos</p>
        <p>Duplicado: Archivo Unidad de Adscripción</p>
        <p>Triplicado: Empleado</p>
    </div>
</body>
</html>