@extends('layouts.app')

@section('title', 'Panel de Estadísticas')
@section('page-title', 'Panel de Estadísticas')

@section('content')
<!-- ========== TARJETAS DE ESTADÍSTICAS ========== -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card h-100 border-0">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small text-uppercase fw-bold mb-1">Total Pacientes</p>
                        <h2 class="fw-bolder mb-0 text-primary">{{ $totalPacientes }}</h2>
                    </div>
                    <div class="icon-box bg-primary bg-opacity-10 text-primary">
                        <i class="fas fa-users fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card h-100 border-0">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small text-uppercase fw-bold mb-1">Historiales Clínicos</p>
                        <h2 class="fw-bolder mb-0 text-success">{{ $totalHistoriales }}</h2>
                    </div>
                    <div class="icon-box bg-success bg-opacity-10 text-success">
                        <i class="fas fa-notes-medical fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card h-100 border-0">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small text-uppercase fw-bold mb-1">Seguimientos</p>
                        <h2 class="fw-bolder mb-0 text-info">{{ $totalSeguimientos }}</h2>
                    </div>
                    <div class="icon-box bg-info bg-opacity-10 text-info">
                        <i class="fas fa-clipboard-list fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card h-100 border-0">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small text-uppercase fw-bold mb-1">Diagnósticos Registrados</p>
                        <h2 class="fw-bolder mb-0 text-warning">{{ \App\Models\Diagnostico::count() }}</h2>
                    </div>
                    <div class="icon-box bg-warning bg-opacity-10 text-warning">
                        <i class="fas fa-diagnoses fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========== TARJETAS DE GANANCIAS ========== -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card h-100 border-0">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small text-uppercase fw-bold mb-1">Total Facturado</p>
                        <h2 class="fw-bolder mb-0 text-primary">${{ number_format($totalFacturado, 2) }}</h2>
                    </div>
                    <div class="icon-box bg-primary bg-opacity-10 text-primary">
                        <i class="fas fa-file-invoice-dollar fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card h-100 border-0">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small text-uppercase fw-bold mb-1">Total Cobrado</p>
                        <h2 class="fw-bolder mb-0 text-success">${{ number_format($totalCobrado, 2) }}</h2>
                    </div>
                    <div class="icon-box bg-success bg-opacity-10 text-success">
                        <i class="fas fa-hand-holding-usd fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card h-100 border-0">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small text-uppercase fw-bold mb-1">Total Pendiente</p>
                        <h2 class="fw-bolder mb-0 text-warning">${{ number_format($totalPendiente, 2) }}</h2>
                    </div>
                    <div class="icon-box bg-warning bg-opacity-10 text-warning">
                        <i class="fas fa-hourglass-half fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card h-100 border-0">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small text-uppercase fw-bold mb-1">Citas (Pagadas / Pendientes)</p>
                        <h2 class="fw-bolder mb-0 text-info">{{ $citasPagadas }} / {{ $citasPendientes }}</h2>
                    </div>
                    <div class="icon-box bg-info bg-opacity-10 text-info">
                        <i class="fas fa-calendar-check fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Botón de Exportar a Excel -->
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('seguridad.dashboard.exportar') }}" class="btn btn-success">
        <i class="fas fa-file-excel me-1"></i> Exportar Estadísticas a Excel
    </a>
</div>

<!-- ========== GRÁFICOS PRINCIPALES - FILA 1 ========== -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card h-100 border-0">
            <div class="card-header bg-transparent py-3">
                <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-chart-line me-2 text-primary"></i> Evolución de Consultas</h6>
            </div>
            <div class="card-body p-4">
                <div style="height: 280px; position: relative;">
                    <canvas id="consultasChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card h-100 border-0">
            <div class="card-header bg-transparent py-3">
                <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-venus-mars me-2 text-primary"></i> Pacientes por Género</h6>
            </div>
            <div class="card-body p-4">
                <div style="height: 200px; position: relative;" class="mb-4">
                    <canvas id="generoChart"></canvas>
                </div>
                <div>
                    @foreach($pacientesGenero as $genero)
                        <div class="d-flex justify-content-between align-items-center mb-2 p-2 bg-light rounded">
                            <span class="fw-medium text-dark">
                                @if($genero->genero == 'Masculino' || $genero->genero == 'M')
                                    <i class="fas fa-mars text-primary me-2"></i> Masculino
                                @elseif($genero->genero == 'Femenino' || $genero->genero == 'F')
                                    <i class="fas fa-venus text-danger me-2"></i> Femenino
                                @else
                                    <i class="fas fa-genderless text-secondary me-2"></i> {{ $genero->genero ?: 'Otro' }}
                                @endif
                            </span>
                            <span class="badge bg-white text-dark border rounded-pill">
                                {{ $genero->total }} ({{ $genero->porcentaje ?? 0 }}%)
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========== GRÁFICOS - FILA 2 ========== -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card h-100 border-0">
            <div class="card-header bg-transparent py-3">
                <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-chart-area me-2 text-primary"></i> Pacientes por Mes</h6>
            </div>
            <div class="card-body p-4">
                <div style="height: 250px; position: relative;">
                    <canvas id="pacientesChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100 border-0">
            <div class="card-header bg-transparent py-3">
                <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-chart-bar me-2 text-primary"></i> Rangos de Edad</h6>
            </div>
            <div class="card-body p-4">
                <div style="height: 250px; position: relative;">
                    <canvas id="edadChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========== GRÁFICOS - FILA 3 ========== -->
<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="card h-100 border-0">
            <div class="card-header bg-transparent py-3">
                <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-diagnoses me-2 text-primary"></i> Top Diagnósticos</h6>
            </div>
            <div class="card-body p-4">
                <div style="height: 250px; position: relative;">
                    <canvas id="diagChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100 border-0">
            <div class="card-header bg-transparent py-3">
                <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-user-md me-2 text-primary"></i> Top Médicos</h6>
            </div>
            <div class="card-body p-4">
                <div style="height: 250px; position: relative;">
                    <canvas id="medicosChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100 border-0">
            <div class="card-header bg-transparent py-3">
                <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-code me-2 text-primary"></i> Top CIE-10</h6>
            </div>
            <div class="card-body p-4">
                <div style="height: 250px; position: relative;">
                    <canvas id="cie10Chart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========== GRÁFICO DE GANANCIAS ========== -->
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card h-100 border-0">
            <div class="card-header bg-transparent py-3">
                <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-chart-bar me-2 text-primary"></i> Ganancias por Mes (últimos 12 meses)</h6>
            </div>
            <div class="card-body p-4">
                <div style="height: 300px; position: relative;">
                    <canvas id="gananciasChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========== TABLAS: ÚLTIMOS PACIENTES Y ACTIVIDAD ========== -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card h-100 border-0">
            <div class="card-header bg-transparent py-3">
                <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-user-plus me-2 text-primary"></i> Últimos Pacientes</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light"><tr><th>Nombre</th><th>Cédula</th><th>Fecha</th></tr></thead>
                    <tbody>
                        @forelse($ultimosPacientes as $p)
                            <tr>
                                <td>{{ $p->nombre_completo }}</td>
                                <td>{{ $p->cedula }}</td>
                                <td>{{ $p->created_at->format('d/m/Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-muted text-center">Sin datos</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100 border-0">
            <div class="card-header bg-transparent py-3">
                <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-history me-2 text-primary"></i> Actividad Reciente</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light"><tr><th>Paciente</th><th>Fecha</th><th>Doctor</th></tr></thead>
                    <tbody>
                        @forelse($actividadReciente as $a)
                            <tr>
                                <td>{{ $a->paciente->nombre_completo ?? '—' }}</td>
                                <td>{{ $a->fecha_consulta?->format('d/m/Y') ?? '—' }}</td>
                                <td>{{ $a->doctor ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-muted text-center">Sin datos</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ========== TABLAS: CIUDAD Y PROVINCIA ========== -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card h-100 border-0">
            <div class="card-header bg-transparent py-3">
                <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-city me-2 text-primary"></i> Pacientes por Ciudad</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light"><tr><th>Ciudad</th><th class="text-end">Total</th><th class="text-end">%</th></tr></thead>
                    <tbody>
                        @forelse($pacientesPorCiudad as $c)
                            <tr>
                                <td>{{ $c->ciudad }}</td>
                                <td class="text-end">{{ $c->total }}</td>
                                <td class="text-end">{{ $c->porcentaje ?? 0 }}%</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-muted text-center">Sin datos</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100 border-0">
            <div class="card-header bg-transparent py-3">
                <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-map-marked-alt me-2 text-primary"></i> Pacientes por Provincia</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light"><tr><th>Provincia</th><th class="text-end">Total</th><th class="text-end">%</th></tr></thead>
                    <tbody>
                        @forelse($pacientesPorProvincia as $p)
                            <tr>
                                <td>{{ $p->provincia }}</td>
                                <td class="text-end">{{ $p->total }}</td>
                                <td class="text-end">{{ $p->porcentaje ?? 0 }}%</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-muted text-center">Sin datos</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ========== TABLA: CIE-10 POR DOCTOR ========== -->
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card h-100 border-0">
            <div class="card-header bg-transparent py-3">
                <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-user-md me-2 text-primary"></i> CIE-10 por Doctor</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table class="table table-sm mb-0">
                        <thead class="table-light"><tr><th>Doctor</th><th>CIE-10</th><th class="text-end">Total</th></tr></thead>
                        <tbody>
                            @forelse($cie10PorDoctor as $doctor => $items)
                                @foreach($items as $item)
                                    <tr>
                                        <td>{{ $doctor }}</td>
                                        <td>{{ $item->cie10_code }}</td>
                                        <td class="text-end">{{ $item->total }}</td>
                                    </tr>
                                @endforeach
                            @empty
                                <tr><td colspan="3" class="text-muted text-center">Sin datos</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // ===== CONSULTAS POR MES =====
    const consultasData = @json($consultasPorMes);
    const ctxConsultas = document.getElementById('consultasChart');
    if (ctxConsultas) {
        new Chart(ctxConsultas.getContext('2d'), {
            type: 'line',
            data: {
                labels: consultasData.map(c => `${c.mes}/${c.año}`),
                datasets: [{ label: 'Consultas', data: consultasData.map(c => c.total), borderColor: '#0d6efd', backgroundColor: 'rgba(13,110,253,0.1)', fill: true, tension: 0.3 }]
            },
            options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
        });
    }

    // ===== GÉNERO =====
    const generoData = @json($pacientesGenero);
    const ctxGenero = document.getElementById('generoChart');
    if (ctxGenero) {
        new Chart(ctxGenero.getContext('2d'), {
            type: 'doughnut',
            data: { labels: generoData.map(g => g.genero || 'Otro'), datasets: [{ data: generoData.map(g => g.total), backgroundColor: ['#0d6efd', '#dc3545', '#6c757d', '#ffc107', '#198754'] }] },
            options: { responsive: true, maintainAspectRatio: false }
        });
    }

    // ===== PACIENTES POR MES =====
    const pacientesData = @json($pacientesPorMes);
    const ctxPacientes = document.getElementById('pacientesChart');
    if (ctxPacientes) {
        new Chart(ctxPacientes.getContext('2d'), {
            type: 'line',
            data: { labels: pacientesData.map(p => `${p.mes}/${p.año}`), datasets: [{ label: 'Pacientes', data: pacientesData.map(p => p.total), borderColor: '#198754', backgroundColor: 'rgba(25,135,84,0.1)', fill: true, tension: 0.3 }] },
            options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
        });
    }

    // ===== EDAD =====
    const edadData = @json($edadesStats);
    const ctxEdad = document.getElementById('edadChart');
    if (ctxEdad) {
        new Chart(ctxEdad.getContext('2d'), {
            type: 'bar',
            data: { labels: edadData.map(e => e.rango_edad), datasets: [{ label: 'Pacientes', data: edadData.map(e => e.total), backgroundColor: 'rgba(255,193,7,0.6)', borderColor: '#ffc107', borderWidth: 1 }] },
            options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
        });
    }

    // ===== DIAGNÓSTICOS =====
    const diagData = @json($topDiagnosticos);
    const ctxDiag = document.getElementById('diagChart');
    if (ctxDiag) {
        new Chart(ctxDiag.getContext('2d'), {
            type: 'bar',
            data: { labels: diagData.map(d => d.descripcion), datasets: [{ label: 'Total', data: diagData.map(d => d.total), backgroundColor: 'rgba(13,110,253,0.6)', borderColor: '#0d6efd', borderWidth: 1 }] },
            options: { responsive: true, maintainAspectRatio: false, indexAxis: 'y', scales: { x: { beginAtZero: true } } }
        });
    }

    // ===== MÉDICOS =====
    const medData = @json($topMedicos);
    const ctxMed = document.getElementById('medicosChart');
    if (ctxMed) {
        new Chart(ctxMed.getContext('2d'), {
            type: 'bar',
            data: { labels: medData.map(m => m.doctor), datasets: [{ label: 'Total', data: medData.map(m => m.total), backgroundColor: 'rgba(25,135,84,0.6)', borderColor: '#198754', borderWidth: 1 }] },
            options: { responsive: true, maintainAspectRatio: false, indexAxis: 'y', scales: { x: { beginAtZero: true } } }
        });
    }

    // ===== CIE-10 =====
    const cieData = @json($topCie10);
    const ctxCie = document.getElementById('cie10Chart');
    if (ctxCie) {
        new Chart(ctxCie.getContext('2d'), {
            type: 'bar',
            data: { labels: cieData.map(c => c.cie10_code), datasets: [{ label: 'Total', data: cieData.map(c => c.total), backgroundColor: 'rgba(111,66,193,0.6)', borderColor: '#6f42c1', borderWidth: 1 }] },
            options: { responsive: true, maintainAspectRatio: false, indexAxis: 'y', scales: { x: { beginAtZero: true } } }
        });
    }

    // ===== GANANCIAS =====
    const gananciasData = @json($gananciasPorMes);
    const ctxGanancias = document.getElementById('gananciasChart');
    if (ctxGanancias) {
        new Chart(ctxGanancias.getContext('2d'), {
            type: 'bar',
            data: {
                labels: gananciasData.map(g => g.mes),
                datasets: [
                    { label: 'Facturado', data: gananciasData.map(g => parseFloat(g.facturado)), backgroundColor: 'rgba(13,110,253,0.6)', borderColor: '#0d6efd', borderWidth: 1 },
                    { label: 'Cobrado', data: gananciasData.map(g => parseFloat(g.cobrado)), backgroundColor: 'rgba(25,135,84,0.6)', borderColor: '#198754', borderWidth: 1 }
                ]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'top' } }, scales: { y: { beginAtZero: true, ticks: { callback: v => '$' + v } } } }
        });
    }
});
</script>
@endpush
