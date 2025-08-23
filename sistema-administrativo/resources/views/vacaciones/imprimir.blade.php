<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitud de Vacaciones - {{ $vacacion->personal->nombre_completo }}</title>
    <style>
        @media print {
            body { margin: 0; }
            .no-print { display: none !important; }
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            margin: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 20px;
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
        
        .form-section {
            margin-bottom: 25px;
        }
        
        .section-title {
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 10px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
        }
        
        .form-row {
            display: flex;
            margin-bottom: 8px;
        }
        
        .form-group {
            flex: 1;
            margin-right: 20px;
        }
        
        .form-group:last-child {
            margin-right: 0;
        }
        
        .label {
            font-weight: bold;
            margin-bottom: 3px;
        }
        
        .value {
            border-bottom: 1px solid #000;
            padding: 2px 5px;
            min-height: 18px;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        
        .table th, .table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        
        .table th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        
        .signature-section {
            margin-top: 40px;
        }
        
        .signature-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        
        .signature-box {
            width: 200px;
            text-align: center;
        }
        
        .signature-line {
            border-bottom: 1px solid #000;
            height: 40px;
            margin-bottom: 5px;
        }
        
        .signature-label {
            font-size: 10px;
            font-weight: bold;
        }
        
        .footer {
            margin-top: 40px;
            font-size: 10px;
            text-align: center;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }
        
        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }
        
        .print-button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <button class="print-button no-print" onclick="window.print()">
        <i class="fas fa-print"></i> Imprimir
    </button>
    
    <div class="header">
        <div class="title">SOLICITUD DE VACACIONES</div>
        <div class="date">FECHA: {{ $vacacion->fecha_solicitud->format('d/m/Y') }}</div>
    </div>
    
    <!-- Información del Empleado -->
    <div class="form-section">
        <div class="section-title">INFORMACIÓN DEL EMPLEADO</div>
        <div class="form-row">
            <div class="form-group">
                <div class="label">APELLIDOS Y NOMBRES DEL EMPLEADO:</div>
                <div class="value">{{ $vacacion->personal->apellidos }} {{ $vacacion->personal->nombres }}</div>
            </div>
            <div class="form-group">
                <div class="label">CÉDULA:</div>
                <div class="value">{{ $vacacion->personal->cedula }}</div>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <div class="label">CARGO:</div>
                <div class="value">{{ $vacacion->personal->cargo }}</div>
            </div>
            <div class="form-group">
                <div class="label">EXTENSIÓN:</div>
                <div class="value">{{ $vacacion->personal->extension ?? 'N/A' }}</div>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <div class="label">GERENCIA GENERAL DE ADSCRIPCIÓN:</div>
                <div class="value">{{ $vacacion->personal->gerencia }}</div>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <div class="label">UNIDAD DE ADSCRIPCIÓN:</div>
                <div class="value">{{ $vacacion->personal->unidad_adscripcion }}</div>
            </div>
        </div>
    </div>
    
    <!-- Período Vacacional -->
    <div class="form-section">
        <div class="section-title">PERÍODO VACACIONAL</div>
        <table class="table">
            <thead>
                <tr>
                    <th>PERÍODO VACACIONAL SOLICITADO</th>
                    <th>PERÍODO A DISFRUTAR</th>
                    <th>TOTAL DÍAS A DISFRUTAR</th>
                    <th>FECHA DE REINTEGRO</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $vacacion->periodo_vacacional }}</td>
                    <td>
                        DESDE: {{ $vacacion->fecha_desde->format('d/m/Y') }}<br>
                        HASTA: {{ $vacacion->fecha_hasta->format('d/m/Y') }}
                    </td>
                    <td>{{ $vacacion->total_dias }}</td>
                    <td>{{ $vacacion->fecha_reintegro->format('d/m/Y') }}</td>
                </tr>
            </tbody>
        </table>
    </div>
    
    <!-- Información Económica -->
    <div class="form-section">
        <div class="section-title">SÓLO PARA USO DE LA GERENCIA GENERAL DE RECURSOS HUMANOS</div>
        <div class="form-row">
            <div class="form-group">
                <div class="label">FECHA DE INGRESO:</div>
                <div class="value">{{ $vacacion->personal->fecha_ingreso->format('d/m/Y') }}</div>
            </div>
            <div class="form-group">
                <div class="label">SUELDO ACTUAL:</div>
                <div class="value">${{ number_format($vacacion->personal->sueldo_actual, 2) }}</div>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <div class="label">ADELANTO DE QUINCENA:</div>
                <div class="value">
                    1era: ${{ number_format($vacacion->adelanto_quincena_1, 2) }}<br>
                    2da: ${{ number_format($vacacion->adelanto_quincena_2, 2) }}
                </div>
            </div>
            <div class="form-group">
                <div class="label">DÍAS HÁBILES:</div>
                <div class="value">{{ $vacacion->dias_habiles }}</div>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <div class="label">CANTIDAD DE LUNES DENTRO DEL PERÍODO:</div>
                <div class="value">{{ $vacacion->cantidad_lunes }}</div>
            </div>
            <div class="form-group">
                <div class="label">FERIADOS, SÁBADOS Y DOMINGOS DENTRO DEL PERÍODO:</div>
                <div class="value">{{ $vacacion->feriados_sabados_domingos }}</div>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <div class="label">PRIMA DE PROFESIONALIZACIÓN:</div>
                <div class="value">${{ number_format($vacacion->prima_profesionalizacion, 2) }}</div>
            </div>
            <div class="form-group">
                <div class="label">OTRAS PRIMAS:</div>
                <div class="value">${{ number_format($vacacion->otras_primas, 2) }}</div>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <div class="label">DESCUENTOS:</div>
                <div class="value">${{ number_format($vacacion->descuentos, 2) }}</div>
            </div>
            <div class="form-group">
                <div class="label">TOTAL:</div>
                <div class="value">${{ number_format($vacacion->total, 2) }}</div>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <div class="label">OBSERVACIONES:</div>
                <div class="value">{{ $vacacion->observaciones ?? 'Ninguna' }}</div>
            </div>
        </div>
    </div>
    
    <!-- Firmas -->
    <div class="signature-section">
        <div class="section-title">AUTORIZACIÓN DE LA SOLICITUD</div>
        <div class="signature-row">
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-label">FIRMA DEL EMPLEADO</div>
            </div>
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-label">GERENTE DE LÍNEA</div>
            </div>
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-label">GERENTE GENERAL</div>
            </div>
        </div>
        
        <div class="signature-row">
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-label">ELABORADO POR</div>
            </div>
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-label">REVISADO POR</div>
            </div>
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-label">APROBADO GERENTE GENERAL DE RECURSOS HUMANOS</div>
            </div>
        </div>
    </div>
    
    <div class="footer">
        <strong>Form.- 161 (06-2009)</strong><br>
        <strong>Original:</strong> Gerencia General de Recursos Humanos<br>
        <strong>Duplicado:</strong> Archivo Unidad de Adscripción<br>
        <strong>Triplicado:</strong> Empleado
    </div>
</body>
</html>