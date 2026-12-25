@extends('layouts.app')

@section('title', 'Detalle de Cita')
@section('page-title', 'Detalle de Cita')

@section('content')
<div class="container-fluid px-0">
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-calendar-check me-2 text-primary"></i> Cita #{{ $cita->id }}</h5>
            <a href="{{ route('citas.medicas.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Volver
            </a>
        </div>
        <div class="card-body">
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

            <div class="row">
                <div class="col-md-6">
                    <p><strong>Paciente:</strong> {{ $cita->paciente->nombre_completo ?? '—' }}</p>
                    <p><strong>Médico:</strong> {{ $cita->medico->name ?? '—' }}</p>
                    <p><strong>Fecha y hora:</strong> {{ $cita->fecha_hora->format('d/m/Y H:i') }}</p>
                    <p><strong>Duración:</strong> {{ $cita->duracion }} min</p>
                    <p><strong>Motivo:</strong> {{ $cita->motivo ?? '—' }}</p>
                    <p><strong>Estado:</strong> <span class="badge bg-{{ $cita->estado_color }}">{{ $cita->estado_label }}</span></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Precio:</strong> ${{ number_format($cita->precio, 2) }}</p>
                    <p><strong>Pagado:</strong>
                        @if($cita->pagado)
                            <span class="badge bg-success">Sí ({{ $cita->metodo_pago }})</span>
                            <br><small class="text-muted">{{ $cita->fecha_pago?->format('d/m/Y H:i') }}</small>
                        @else
                            <span class="badge bg-warning text-dark">Pendiente</span>
                        @endif
                    </p>
                </div>
            </div>

            <hr>

            <div class="d-flex flex-wrap gap-2">
                @if(!$cita->pagado && !in_array($cita->estado, ['completada','cancelada']))
                    <form action="{{ route('citas.medicas.cobrar', $cita) }}" method="POST" class="d-inline">
                        @csrf
                        <div class="input-group">
                            <select name="metodo_pago" class="form-select" required>
                                <option value="">Método de pago...</option>
                                <option value="efectivo">Efectivo</option>
                                <option value="transferencia">Transferencia</option>
                                <option value="tarjeta">Tarjeta</option>
                                <option value="otro">Otro</option>
                            </select>
                            <button type="submit" class="btn btn-success"><i class="fas fa-dollar-sign me-1"></i> Registrar pago</button>
                        </div>
                    </form>
                @endif

                @if($cita->puede_iniciar)
                    <form action="{{ route('citas.medicas.iniciar', $cita) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-primary"><i class="fas fa-play me-1"></i> Iniciar consulta</button>
                    </form>
                @elseif(!$cita->pagado && !in_array($cita->estado, ['completada','cancelada']))
                    <button class="btn btn-outline-secondary" disabled><i class="fas fa-lock me-1"></i> Debe registrar el pago para iniciar</button>
                @endif

                @if($cita->estado === 'en_curso')
                    <form action="{{ route('citas.medicas.finalizar', $cita) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Finalizar la cita?');">
                        @csrf
                        <button type="submit" class="btn btn-success"><i class="fas fa-check me-1"></i> Finalizar</button>
                    </form>
                @endif

                @if(!in_array($cita->estado, ['completada','cancelada']))
                    <form action="{{ route('citas.medicas.cancelar', $cita) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Cancelar la cita?');">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger"><i class="fas fa-times me-1"></i> Cancelar</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
