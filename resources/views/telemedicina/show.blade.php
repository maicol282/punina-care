@extends('layouts.app')

@section('title', 'Detalle de Teleconsulta')
@section('page-title', 'Detalle de Teleconsulta')

@section('content')
    <!-- AVISO DE USO DE TELECONSULTA -->
    <div class="alert alert-info alert-dismissible fade show shadow-sm border-0 rounded-3 mb-4" role="alert">
        <div class="d-flex">
            <div class="me-3">
                <i class="fas fa-info-circle fa-2x"></i>
            </div>
            <div>
                <h5 class="alert-heading fw-bold mb-1">¿Cómo funciona la Teleconsulta?</h5>
                <p class="mb-2 small">Siga estos pasos para una experiencia sin cortes:</p>
                <ol class="mb-0 small">
                    <li><strong>Inicie la videollamada:</strong> Haga clic en el botón verde. Se abrirá <strong>MiroTalk P2P</strong> en una pestaña nueva. Use Chrome o Edge para la ventana flotante.</li>
                    <li><strong>Sea el anfitrión:</strong> Usted será el moderador de la sala. Copie el enlace desde la app y envíeselo al paciente.</li>
                    <li><strong>Al terminar:</strong> Pulse <strong>Finalizar consulta</strong> para marcarla como completada.</li>
                </ol>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

    <div class="container-fluid px-0">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-video me-2 text-primary"></i>Consulta de Telemedicina #{{ $consulta->id }}</h5>
                <a href="{{ route('telemedicina.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Volver
                </a>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Paciente:</strong> {{ $consulta->paciente->nombre_completo ?? 'N/A' }}</p>
                        <p><strong>Médico:</strong> {{ $consulta->medico->name ?? 'N/A' }}</p>
                        <p><strong>Fecha:</strong> {{ $consulta->created_at->format('d/m/Y H:i') }}</p>
                        <p><strong>Estado:</strong>
                            @php
                                $estado = $consulta->estado;
                                $badge = match($estado) {
                                    'programada' => ['bg-info', 'Programada'],
                                    'en_curso' => ['bg-success', 'En Curso'],
                                    'completada', 'finalizada' => ['bg-secondary', 'Finalizada'],
                                    'cancelada' => ['bg-danger', 'Cancelada'],
                                    default => ['bg-secondary', ucfirst($estado)],
                                };
                            @endphp
                            <span class="badge {{ $badge[0] }}">{{ $badge[1] }}</span>
                        </p>

                        @if($consulta->fecha_inicio_real)
                            <p class="small text-muted"><strong>Inicio:</strong> {{ $consulta->fecha_inicio_real->format('d/m/Y H:i') }}</p>
                        @endif
                        @if($consulta->fecha_fin_real)
                            <p class="small text-muted"><strong>Fin:</strong> {{ $consulta->fecha_fin_real->format('d/m/Y H:i') }}</p>
                        @endif
                    </div>
                    <div class="col-md-6 text-end">
                        @if($estado !== 'completada' && $estado !== 'finalizada' && $estado !== 'cancelada')
                            <form action="{{ route('telemedicina.iniciar', $consulta) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-video me-2"></i> Iniciar Videollamada (MiroTalk)
                                </button>
                            </form>
                        @else
                            <div class="alert alert-info">
                                <i class="fas fa-check-circle me-1"></i> Esta consulta ya ha finalizado.
                            </div>
                        @endif
                    </div>
                </div>

                <!-- ENLACE PARA COMPARTIR CON EL PACIENTE -->
                <div class="mt-4 p-3 bg-light rounded border">
                    <h6 class="fw-bold text-primary mb-2"><i class="fas fa-link me-2"></i>Enlace para el Paciente</h6>
                    <div class="input-group">
                        <input type="text" class="form-control" readonly value="{{ $consulta->enlace_acceso }}">
                        <button class="btn btn-outline-secondary" type="button" onclick="navigator.clipboard.writeText('{{ $consulta->enlace_acceso }}'); alert('Enlace copiado al portapapeles');">
                            <i class="fas fa-copy"></i> Copiar
                        </button>
                    </div>
                    <small class="text-muted mt-2 d-block">Envía este enlace al paciente para que se una a la consulta.</small>
                </div>

                <!-- ACCIONES: FINALIZAR / CANCELAR -->
                @if($estado !== 'completada' && $estado !== 'finalizada' && $estado !== 'cancelada')
                    <div class="mt-4 d-flex gap-2">
                        <form action="{{ route('telemedicina.finalizar', $consulta) }}" method="POST" onsubmit="return confirm('¿Finalizar la consulta? Se marcará como completada.');">
                            @csrf
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="fas fa-check me-1"></i> Finalizar consulta
                            </button>
                        </form>
                        <form action="{{ route('telemedicina.cancelar', $consulta) }}" method="POST" onsubmit="return confirm('¿Cancelar la consulta?');">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="fas fa-times me-1"></i> Cancelar consulta
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="{{ asset('js/jitsi-pip.js') }}"></script>
@endpush
