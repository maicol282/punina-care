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
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // ===== CONSULTAS POR MES =====
    const consultasData = @json($consultasPorMes);
    const consultasLabels = consultasData.map(c => `${c.mes}/${c.año}`);
    const consultasTotales = consultasData.map(c => c.total);
    const ctxConsultas = document.getElementById('consultasChart');
    if (ctxConsultas) {
        new Chart(ctxConsultas.getContext('2d'), {
            type: 'line',
            data: {
                labels: consultasLabels,
                datasets: [{
                    label: 'Consultas',
                    data: consultasTotales,
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13, 110, 253, 0.1)',
                    fill: true,
                    tension: 0.3
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
        });
    }

    // ===== PACIENTES POR GÉNERO =====
    const generoData = @json($pacientesGenero);
    const generoLabels = generoData.map(g => g.genero || 'Otro');
    const generoTotales = generoData.map(g => g.total);
    const ctxGenero = document.getElementById('generoChart');
    if (ctxGenero) {
        new Chart(ctxGenero.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: generoLabels,
                datasets: [{
                    data: generoTotales,
                    backgroundColor: ['#0d6efd', '#dc3545', '#6c757d', '#ffc107', '#198754']
                }]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });
    }

    // ===== GANANCIAS POR MES =====
    const gananciasData = @json($gananciasPorMes);
    const gananciasLabels = gananciasData.map(g => g.mes);
    const gananciasFacturado = gananciasData.map(g => parseFloat(g.facturado));
    const gananciasCobrado = gananciasData.map(g => parseFloat(g.cobrado));
    const ctxGanancias = document.getElementById('gananciasChart');
    if (ctxGanancias) {
        new Chart(ctxGanancias.getContext('2d'), {
            type: 'bar',
            data: {
                labels: gananciasLabels,
                datasets: [
                    { label: 'Facturado', data: gananciasFacturado, backgroundColor: 'rgba(13, 110, 253, 0.6)', borderColor: '#0d6efd', borderWidth: 1 },
                    { label: 'Cobrado', data: gananciasCobrado, backgroundColor: 'rgba(25, 135, 84, 0.6)', borderColor: '#198754', borderWidth: 1 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'top' } },
                scales: { y: { beginAtZero: true, ticks: { callback: v => '$' + v } } }
            }
        });
    }
});
</script>
@endpush
