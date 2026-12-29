<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Historial Clínico - {{ $historial->paciente->nombre_completo }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            line-height: 1.5;
            margin: 20px;
            color: #1f2937;
            background: #fff;
        }
        .header {
            text-align: center;
            margin-bottom: 22px;
            border-bottom: 3px solid #1a5276;
            padding-bottom: 12px;
        }
        .header-brand {
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 3px;
            color: #1a5276;
            text-transform: uppercase;
            margin-bottom: 4px;
        }
        .header h1 {
            font-size: 22px;
            color: #1a5276;
            margin: 0;
            letter-spacing: 2px;
        }
        .header p {
            font-size: 10px;
            color: #64748b;
            margin-top: 4px;
        }
        .info-section {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 12px 16px;
            margin-bottom: 16px;
            border-radius: 8px;
        }
        .info-section h6 {
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #1a5276;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 4px;
        }
        .info-table { width: 100%; border-collapse: collapse; }
        .info-table td { padding: 5px 6px; vertical-align: top; }
        .label { font-weight: 700; width: 20%; color: #334155; }
        .section {
            margin-bottom: 18px;
            page-break-inside: avoid;
        }
        .section-title {
            background: #1a5276;
            color: #fff;
            padding: 6px 12px;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 10px;
            border-radius: 4px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .section-title-green { background: #27ae60; }
        .section-title-orange { background: #f39c12; }
        .section-title-red { background: #c0392b; }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            border-radius: 6px;
            overflow: hidden;
        }
        .data-table td {
            padding: 7px 8px;
            vertical-align: top;
            border: 1px solid #e2e8f0;
            background: #fff;
        }
        .data-table tr:nth-child(even) td { background: #f8fafc; }
        .grid-2, .grid-3, .grid-4 { width: 100%; border-collapse: collapse; }
        .grid-2 td { padding: 7px; vertical-align: top; width: 50%; border: 1px solid #e2e8f0; background: #fff; }
        .grid-3 td { padding: 7px; vertical-align: top; width: 33.33%; border: 1px solid #e2e8f0; background: #fff; }
        .grid-4 td { padding: 7px; vertical-align: top; width: 25%; border: 1px solid #e2e8f0; background: #fff; }
        .field-label {
            font-weight: 700;
            font-size: 9px;
            color: #64748b;
            display: block;
            margin-bottom: 3px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .field-value { font-size: 10px; color: #1f2937; word-break: break-word; }
        .firma {
            margin-top: 30px;
            text-align: center;
            border-top: 1px solid #e2e8f0;
            padding-top: 20px;
        }
        hr { margin: 10px 0; border: none; border-top: 1px solid #e2e8f0; }
        .badge {
            background: #1a5276;
            color: #fff;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 9px;
            display: inline-block;
            margin-bottom: 5px;
        }
        .badge-green { background: #d4edda; color: #155724; }
        .badge-red { background: #f8d7da; color: #721c24; }
        .badge-orange { background: #fff3cd; color: #856404; }
        .badge-blue { background: #d1ecf1; color: #0c5460; }
        .page-break { page-break-before: always; }
        .text-center { text-align: center; }
        .alert-danger {
            background: #fef2f2;
            border-left: 4px solid #c0392b;
            padding: 8px 12px;
            margin-bottom: 15px;
            border-radius: 4px;
        }
        .alert-danger strong { color: #c0392b; }
        .familiar-badge {
            display: inline-block;
            background: #d1ecf1;
            color: #0c5460;
            padding: 2px 10px;
            border-radius: 12px;
            font-size: 9px;
            margin: 2px 4px 2px 0;
        }
    </style>
</head>
</head>
<body>

<!-- ==================== HEADER ==================== -->
<div class="header">
    <div class="header-brand">PUNINA CARE</div>
    <h1>HISTORIAL CLÍNICO</h1>
    <p>Generado el {{ date('d/m/Y H:i:s') }} · Historial #{{ $historial->id }}</p>
</div>

<!-- ==================== DATOS DEL PACIENTE ==================== -->
<div class="info-section">
    <h6>[DATOS DEL PACIENTE]</h6>
    <table class="info-table">
        <tr>
            <td class="label">Nombre Completo:</td>
            <td>{{ $historial->paciente->nombre_completo }}</td>
            <td class="label">Edad:</td>
            <td>
                    @php
                        $nacimiento = \Carbon\Carbon::parse($historial->paciente->fecha_nacimiento);
                        $hoy = \Carbon\Carbon::now();
                        $años = floor($nacimiento->diffInYears($hoy));
                        $meses = floor($nacimiento->diffInMonths($hoy)) % 12;
                        $dias = floor($nacimiento->diffInDays($hoy)) % 30;
                    @endphp
                    {{ $años }} años, {{ $meses }} meses y {{ $dias }} días
                    @if($historial->esta_embarazada ?? false)
                        <br><small class="text-muted"><strong>Embarazo:</strong> Sí
                        @if($historial->fmu)
                            @php
                                $fmu = \Carbon\Carbon::parse($historial->fmu);
                                $diffDays = $fmu->diffInDays(\Carbon\Carbon::now());
                                $semanas = floor($diffDays / 7);
                                $diasEG = $diffDays % 7;
                            @endphp
                            ({{ $semanas }} semanas y {{ $diasEG }} días)
                        @endif
                        </small>
                    @endif
                </td>
        </tr>
        <tr>
            <td class="label">Cédula:</td>
            <td>{{ $historial->paciente->cedula ?? 'No Refiere' }}</td>
            <td class="label">Género:</td>
            <td>{{ $historial->paciente->genero == 'M' ? 'Masculino' : 'Femenino' }}</td>
        </tr>
        <tr>
            <td class="label">Teléfono:</td>
            <td>{{ $historial->paciente->telefono ?? 'No Refiere' }}</td>
            <td class="label">Email:</td>
            <td>{{ $historial->paciente->email ?? 'No Refiere' }}</td>
        </tr>
        <tr>
            <td class="label">Dirección:</td>
            <td colspan="3">{{ $historial->paciente->direccion ?? 'No Refiere' }}</td>
        </tr>
    </table>
</div>

<!-- ==================== ALERTA DE ALERGIAS ==================== -->
@if($historial->paciente->alergias)
<div class="alert-danger">
    <strong>⚠️ ALERTA DE ALERGIA:</strong> Este paciente presenta alergia a: {{ $historial->paciente->alergias }}
</div>
@endif

<!-- ==================== DATOS DE LA CONSULTA ==================== -->
<div class="info-section">
    <h6>[DATOS DE LA CONSULTA]</h6>
    <table class="info-table">
        <tr>
            <td class="label">Fecha Consulta:</td>
            <td>{{ $historial->fecha_consulta->format('d/m/Y') }}</td>
            <td class="label">Doctor:</td>
            <td>{{ $historial->doctor ?? 'No Refiere' }}</td>
        </tr>
        <tr>
            <td class="label">Motivo:</td>
            <td colspan="3">{{ $historial->motivo_consulta ?? 'No Refiere' }}</td>
        </tr>
    </table>
</div>



<!-- ==================== ANTECEDENTES PATOLÓGICOS ==================== -->
<div class="section">
    <div class="section-title">[ANTECEDENTES PERSONALES PATOLÓGICOS]</div>
    <table class="grid-2">
        <tr>
            <td><span class="field-label">Hospitalizaciones</span><span class="field-value">{{ $historial->hospitalizaciones ?? 'No Refiere' }}</span></td>
            <td><span class="field-label">Cardiovasculares</span><span class="field-value">{{ $historial->cardiovasculares ?? 'No Refiere' }}</span></td>
        </tr>
        <tr>
            <td><span class="field-label">Pulmonares</span><span class="field-value">{{ $historial->pulmonales ?? 'No Refiere' }}</span></td>
            <td><span class="field-label">Digestivos</span><span class="field-value">{{ $historial->digestivos ?? 'No Refiere' }}</span></td>
        </tr>
        <tr>
            <td><span class="field-label">Diabetes</span><span class="field-value">{{ $historial->diabetes ?? 'No Refiere' }}</span></td>
            <td><span class="field-label">Renales</span><span class="field-value">{{ $historial->renales ?? 'No Refiere' }}</span></td>
        </tr>
        <tr>
            <td><span class="field-label">Quirúrgicos</span><span class="field-value">{{ $historial->quirurgicos ?? 'No Refiere' }}</span></td>
            <td><span class="field-label">Transfusiones</span><span class="field-value">{{ $historial->transfusiones ?? 'No Refiere' }}</span></td>
        </tr>
        <tr>
            <td><span class="field-label">Alergias a medicamentos</span><span class="field-value">{{ $historial->alergias_patologicas ?? 'No Refiere' }}</span></td>
            <td><span class="field-label">Otros Patológicos</span><span class="field-value">{{ $historial->otros_patologicos ?? 'No Refiere' }}</span></td>
        </tr>
    </table>
</div>

<!-- ==================== ANTECEDENTES NO PATOLÓGICOS ==================== -->
<div class="section">
    <div class="section-title">[ANTECEDENTES PERSONALES NO PATOLÓGICOS]</div>
    <table class="grid-2">
        <tr>
            <td><span class="field-label">Alcohol</span><span class="field-value">{{ $historial->alcohol ?? 'No Refiere' }}</span></td>
            <td><span class="field-label">Tabaquismo</span><span class="field-value">{{ $historial->tabaquismo ?? 'No Refiere' }}</span></td>
        </tr>
        <tr>
            <td><span class="field-label">Drogas</span><span class="field-value">{{ $historial->drogas ?? 'No Refiere' }}</span></td>
            <td><span class="field-label">Inmunizaciones</span><span class="field-value">{{ $historial->inmunizaciones ?? 'No Refiere' }}</span></td>
        </tr>
        <tr>
            <td colspan="2"><span class="field-label">Otros No Patológicos</span><span class="field-value">{{ $historial->otros_no_patologicos ?? 'No Refiere' }}</span></td>
        </tr>
    </table>
</div>

<!-- ==================== ANTECEDENTES FAMILIARES ==================== -->
<div class="section">
    <div class="section-title">[ANTECEDENTES FAMILIARES]</div>
    @if($historial->familiares_no_refiere)
        <p><span class="field-label">No refiere antecedentes familiares</span></p>
    @else
        @php
            $familiares = [
                'familiar_hipertension' => 'Hipertensión Arterial',
                'familiar_diabetes' => 'Diabetes Mellitus',
                'familiar_cardiopatias' => 'Cardiopatías',
                'familiar_cancer' => 'Cáncer',
                'familiar_obesidad' => 'Obesidad',
                'familiar_dislipidemia' => 'Dislipidemia',
                'familiar_enfermedad_renal' => 'Enfermedad Renal',
                'familiar_enfermedad_tiroidea' => 'Enfermedad Tiroidea',
                'familiar_enfermedad_mental' => 'Enfermedad Mental',
                'familiar_tuberculosis' => 'Tuberculosis',
                'familiar_alcoholismo' => 'Alcoholismo',
                'familiar_otras' => 'Otras'
            ];
            $hayFamiliares = false;
        @endphp
        <div style="margin-bottom: 8px;">
            @foreach($familiares as $campo => $label)
                @if($historial->$campo)
                    @php $hayFamiliares = true; @endphp
                    <span class="familiar-badge">{{ $label }}</span>
                @endif
            @endforeach
            @if(!$hayFamiliares)
                <span class="field-value">No refiere antecedentes familiares</span>
            @endif
        </div>
        @if($historial->antecedentes_familiares)
            <table class="data-table">
                <tr><td><span class="field-label">Observaciones:</span> {{ $historial->antecedentes_familiares }}</td></tr>
            </table>
        @endif
    @endif
</div>

<!-- ==================== GINECO OBSTÉTRICOS ==================== -->
@if($historial->paciente->genero == 'F')
<div class="section">
    <div class="section-title">[ANTECEDENTES GINECO OBSTÉTRICOS]</div>
    <table class="grid-3">
        <tr>
            <td><span class="field-label">Menarquia</span><span class="field-value">{{ $historial->menarquia ?? 'No aplica' }}</span></td>
            <td><span class="field-label">Ritmo Menstrual</span><span class="field-value">{{ $historial->ritmo ?? 'No aplica' }}</span></td>
            <td><span class="field-label">F.M.U</span><span class="field-value">{{ $historial->fmu ? \Carbon\Carbon::parse($historial->fmu)->format('d/m/Y') : 'No Refiere' }}</span></td>
        </tr>
        <tr>
            <td><span class="field-label">G (Gestas)</span><span class="field-value">{{ $historial->gestas ?? '0' }}</span></td>
            <td><span class="field-label">P (Partos)</span><span class="field-value">{{ $historial->partos ?? '0' }}</span></td>
            <td><span class="field-label">A (Abortos)</span><span class="field-value">{{ $historial->abortos ?? '0' }}</span></td>
        </tr>
        <tr>
            <td><span class="field-label">C (Cesáreas)</span><span class="field-value">{{ $historial->cesareas ?? '0' }}</span></td>
            <td><span class="field-label">Hijos Vivos</span><span class="field-value">{{ $historial->hijos_vivos ?? '0' }}</span></td>
            <td><span class="field-label">N° Parejas Sexuales</span><span class="field-value">{{ $historial->num_parejas_sexuales ?? 'No aplica' }}</span></td>
        </tr>
        <tr>
            <td colspan="3"><span class="field-label">Menopausia</span><span class="field-value">{{ $historial->menopausia ?? 'No aplica' }}</span></td>
        </tr>
    </table>
    <hr>
    <table class="grid-2">
        <tr>
            <td><span class="field-label">Métodos Anticonceptivos</span><span class="field-value">{{ $historial->usa_anticonceptivos ? 'Sí' : 'No' }}</span></td>
            <td><span class="field-label">¿Cuáles?</span><span class="field-value">{{ $historial->cuales_anticonceptivos ?? 'Ninguno' }}</span></td>
        </tr>
    </table>
</div>
@endif

<!-- ==================== ENFERMEDAD ACTUAL ==================== -->
<div class="section">
    <div class="section-title">[ENFERMEDAD ACTUAL]</div>
    <table class="data-table">
        <tr><td>{{ $historial->enfermedad_actual ?? 'No Refiere' }}</td></tr>
    </table>
</div>


<!-- ==================== SIGNOS VITALES ==================== -->
<div class="section">
    <div class="section-title">[SIGNOS VITALES]</div>
    <table class="grid-3">
        <tr>
            <td><span class="field-label">Presión Arterial</span><span class="field-value">{{ $historial->presion_arterial ?? 'No Refiere' }}</span></td>
            <td><span class="field-label">FC (lpm)</span><span class="field-value">{{ $historial->fc ?? 'No Refiere' }}</span></td>
            <td><span class="field-label">Sat O2 (%)</span><span class="field-value">{{ $historial->sat ?? 'No Refiere' }}</span></td>
        </tr>
        <tr>
            <td><span class="field-label">FR (rpm)</span><span class="field-value">{{ $historial->fr ?? 'No Refiere' }}</span></td>
            <td><span class="field-label">Temperatura (°C)</span><span class="field-value">{{ $historial->temperatura ?? '36.5' }}</span></td>
            <td><span class="field-label">IMC (kg/m²)</span><span class="field-value">{{ $historial->imc ?? 'No calculado' }}</span></td>
        </tr>
        <tr>
            <td><span class="field-label">Peso (kg)</span><span class="field-value">{{ $historial->peso ?? 'No Refiere' }}</span></td>
            <td><span class="field-label">Talla (m)</span><span class="field-value">{{ $historial->altura ?? 'No Refiere' }}</span></td>
            <td><span class="field-label">Masa Corporal</span><span class="field-value">{{ $historial->masa_corporal ?? 'No calculado' }}</span></td>
        </tr>
    </table>
</div>


<!-- ==================== EXPLORACIÓN FÍSICA ==================== -->
<div class="section">
    <div class="section-title">[EXPLORACIÓN FÍSICA]</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 25%; background: #ecf0f1;">Región</th>
                <th style="width: 10%; background: #ecf0f1; text-align: center;">CP/SP</th>
                <th style="width: 65%; background: #ecf0f1;">Hallazgos</th>
            </tr>
        </thead>
        <tbody>
            @php
                $exploraciones = [
                    'cabeza' => 'Cabeza',
                    'cuello' => 'Cuello',
                    'torax' => 'Tórax',
                    'abdomen' => 'Abdomen',
                    'extremidades' => 'Extremidades',
                    'neurologico' => 'Neurológico',
                    'piel' => 'Piel',
                    'columna' => 'Columna',
                    'pelvis' => 'Pelvis',
                    'axilas' => 'Axilas',
                    'ojos' => 'Ojos',
                    'oidos' => 'Oídos',
                    'nariz' => 'Nariz',
                    'boca' => 'Boca',
                    'orofaringe' => 'Oro-faringe',
                    'miembros_superiores' => 'Miembros superiores',
                    'miembros_inferiores' => 'Miembros inferiores',
                    'mamas' => 'Mamas'
                ];
                $tieneHallazgos = false;
            @endphp
            @foreach($exploraciones as $campo => $label)
                @php
                    $valor = $historial->$campo;
                    $tipo = $historial->{$campo . '_tipo'} ?? 'SP';
                @endphp
                @if($valor || $tipo == 'CP')
                    @php $tieneHallazgos = true; @endphp
                    <tr>
                        <td>{{ $label }}</td>
                        <td style="text-align: center;">
                            <span class="badge {{ $tipo == 'CP' ? 'badge-red' : 'badge-green' }}">
                                {{ $tipo }}
                            </span>
                        </td>
                        <td>{{ $valor ?? 'Sin hallazgos' }}</td>
                    </tr>
                @endif
            @endforeach
            @if(!$tieneHallazgos)
                <tr>
                    <td colspan="3" style="text-align: center; color: #999;">No hay registros de exploración física</td>
                </tr>
            @endif
        </tbody>
    </table>
</div>

<!-- ========== REVISIÓN DE ÓRGANOS Y SISTEMAS ========== -->
@php
    $sistemas = [
        ['id' => 'cardiovascular', 'icono' => '❤️', 'label' => 'Cardiovascular'],
        ['id' => 'respiratorio', 'icono' => '🫁', 'label' => 'Respiratorio'],
        ['id' => 'digestivo', 'icono' => '🍽️', 'label' => 'Digestivo'],
        ['id' => 'renal', 'icono' => '💧', 'label' => 'Renal'],
        ['id' => 'neurologico', 'icono' => '🧠', 'label' => 'Neurológico'],
        ['id' => 'musculoesqueletico', 'icono' => '🦴', 'label' => 'Musculoesquelético'],
        ['id' => 'endocrino', 'icono' => '🧬', 'label' => 'Endocrino'],
        ['id' => 'hematologico', 'icono' => '🩸', 'label' => 'Hematológico'],
        ['id' => 'linfatico', 'icono' => '🔬', 'label' => 'Linfático'],
        ['id' => 'genitourinario', 'icono' => '⚥', 'label' => 'Genitourinario'],
        ['id' => 'piel', 'icono' => '🧴', 'label' => 'Piel y Anexos'],
        ['id' => 'oftalmologico', 'icono' => '👁️', 'label' => 'Oftalmológico'],
        ['id' => 'orl', 'icono' => '👂', 'label' => 'Otorrinolaringológico'],
        ['id' => 'psiquiatrico', 'icono' => '🧠', 'label' => 'Psiquiátrico'],
    ];
    
    $tieneCP = false;
    foreach ($sistemas as $sistema) {
        $campo = 'sist_' . $sistema['id'];
        if (($historial->$campo ?? 'SP') == 'CP') {
            $tieneCP = true;
            break;
        }
    }
@endphp

<div class="seccion">
    <div class="titulo-seccion">REVISIÓN DE ÓRGANOS Y SISTEMAS</div>
    <div style="margin-bottom: 8px; font-size: 11px;">
        <span style="color: #28a745; font-weight: bold;">SP</span> = Sin evidencia patológica | 
        <span style="color: #dc3545; font-weight: bold;">CP</span> = Con evidencia patológica
    </div>
    <table style="width: 100%; border-collapse: collapse; font-size: 11px;">
        <thead>
            <tr style="background: #f0f4ff;">
                <th style="border: 1px solid #ddd; padding: 6px; text-align: left; width: 25%;">Sistema</th>
                <th style="border: 1px solid #ddd; padding: 6px; text-align: center; width: 10%;">SP/CP</th>
                <th style="border: 1px solid #ddd; padding: 6px; text-align: left; width: 65%;">Observación</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sistemas as $sistema)
                @php
                    $campo = 'sist_' . $sistema['id'];
                    $obsCampo = $campo . '_obs';
                    $valor = $historial->$campo ?? 'SP';
                    $observacion = $historial->$obsCampo ?? '';
                    $esCP = $valor == 'CP';
                @endphp
                <tr>
                    <td style="border: 1px solid #ddd; padding: 5px; font-weight: bold;">
                        {{ $sistema['icono'] }} {{ $sistema['label'] }}
                    </td>
                    <td style="border: 1px solid #ddd; padding: 5px; text-align: center; font-weight: bold; {{ $esCP ? 'color: #dc3545;' : 'color: #28a745;' }}">
                        {{ $valor }}
                    </td>
                    <td style="border: 1px solid #ddd; padding: 5px;">
                        {{ $observacion ?: '-' }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    
    @if($historial->observaciones_sistemas)
        <div style="margin-top: 10px; padding: 8px; background: #f8f9fa; border-radius: 4px; font-size: 11px;">
            <strong>Observaciones adicionales:</strong> {{ $historial->observaciones_sistemas }}
        </div>
    @endif
</div>



<!-- ==================== DIAGNÓSTICOS ==================== -->
<div class="section">
    <div class="section-title">[DIAGNÓSTICOS]</div>
    @if($historial->diagnosticos->count() > 0)
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 5%; background: #ecf0f1; text-align: center;">#</th>
                    <th style="width: 45%; background: #ecf0f1;">Diagnóstico</th>
                    <th style="width: 30%; background: #ecf0f1;">Código CIE-10</th>
                    <th style="width: 20%; background: #ecf0f1; text-align: center;">Tipo</th>
                </tr>
            </thead>
            <tbody>
                @foreach($historial->diagnosticos as $index => $diag)
                    <tr>
                        <td style="text-align: center;">{{ $loop->iteration }}</td>
                        <td>{{ $diag->descripcion }}</td>
                        <td>{{ $diag->cie10_code ?? 'No Refiere' }}</td>
                        <td style="text-align: center;">
                            <span class="badge {{ $diag->tipo == 'PRE' ? 'badge-orange' : 'badge-blue' }}">
                                {{ $diag->tipo == 'PRE' ? 'Presuntivo' : 'Definitivo' }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No hay diagnósticos registrados</p>
    @endif
</div>

<!-- ==================== TRATAMIENTO Y RECOMENDACIONES ==================== -->
<div class="section">
    <div class="section-title">[TRATAMIENTO Y RECOMENDACIONES]</div>
    <table class="data-table">
        <tr>
            <td style="width: 20%;"><span class="field-label">Tratamiento</span></td>
            <td>{{ $historial->tratamiento ?? 'No Refiere' }}</td>
        </tr>
        <tr>
            <td style="width: 20%;"><span class="field-label">Recomendaciones</span></td>
            <td>{{ $historial->recomendaciones ?? 'No Refiere' }}</td>
        </tr>
    </table>
</div>

<!-- ==================== OBSERVACIONES ==================== -->
@if($historial->observaciones)
<div class="section">
    <div class="section-title">[OBSERVACIONES]</div>
    <table class="data-table">
        <tr><td>{{ $historial->observaciones }}</td></tr>
    </table>
</div>
@endif
<!-- ==================== RECETA MÉDICA ==================== -->
@if($historial->recetas && $historial->recetas->count() > 0)
    @foreach($historial->recetas as $receta)
    <div class="section" style="page-break-inside: avoid; margin-top: 20px;">
        <div class="section-title">[RECETA MÉDICA]</div>
        
        @php
            $medicamentos = $receta->medicamentos_json ? json_decode($receta->medicamentos_json, true) : [];
        @endphp
        
        @if(count($medicamentos) > 0)
            <table class="data-table" style="width: 100%;">
                <thead>
                    <tr>
                        <th style="width: 5%;">#</th>
                        <th style="width: 25%;">Medicamento</th>
                        <th style="width: 15%;">Presentación</th>
                        <th style="width: 15%;">Concentración</th>
                        <th style="width: 10%;">Vía</th>
                        <th style="width: 15%;">Dosis</th>
                        <th style="width: 15%;">Frecuencia</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($medicamentos as $index => $med)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $med['medicamento'] ?? 'No Refiere' }}</td>
                        <td>{{ $med['presentacion'] ?? 'No Refiere' }}</td>
                        <td>{{ $med['concentracion'] ?? 'No Refiere' }}</td>
                        <td>{{ $med['via'] ?? 'No Refiere' }}</td>
                        <td>{{ $med['dosis'] ?? 'No Refiere' }}</td>
                        <td>{{ $med['frecuencia'] ?? 'No Refiere' }}</td>
                    </tr>
                    @if(!empty($med['duracion']) || !empty($med['cantidad']) || !empty($med['indicaciones']) || !empty($med['advertencias']))
                    <tr>
                        <td colspan="7" style="font-size: 10px; padding: 4px 8px; background: #f8f9fa;">
                            @if(!empty($med['duracion'])) <strong>Duración:</strong> {{ $med['duracion'] }} | @endif
                            @if(!empty($med['cantidad'])) <strong>Cantidad:</strong> {{ $med['cantidad'] }} | @endif
                            @if(!empty($med['indicaciones'])) <strong>Indicaciones:</strong> {{ $med['indicaciones'] }} | @endif
                            @if(!empty($med['advertencias'])) <strong style="color: #c0392b;">Advertencias:</strong> {{ $med['advertencias'] }} @endif
                        </td>
                    </tr>
                    @endif
                    @endforeach
                </tbody>
            </table>
        @else
            <p>{{ $receta->medicamento ?? 'No Refiere' }} - {{ $receta->dosis ?? 'No Refiere' }} - {{ $receta->frecuencia ?? 'No Refiere' }}</p>
        @endif
        
        @if($receta->advertencias)
        <div style="margin-top: 8px; padding: 8px; background: #fdf2f2; border-left: 4px solid #c0392b; font-size: 10px;">
            <strong>Advertencias generales:</strong> {{ $receta->advertencias }}
        </div>
        @endif
        
        @if($receta->recomendaciones_no_farmacologicas)
        <div style="margin-top: 5px; padding: 8px; background: #f0f9ff; border-left: 4px solid #2980b9; font-size: 10px;">
            <strong>Recomendaciones no farmacológicas:</strong> {{ $receta->recomendaciones_no_farmacologicas }}
        </div>
        @endif
    </div>
    @endforeach
@endif

@include('partials.pdf._firmas')

<!-- ==================== FIRMA ==================== -->


</body>
</html>