@extends('layouts.app')

@section('title', 'Citas Médicas')
@section('page-title', 'Citas Médicas')

@section('content')
<div class="container-fluid px-0">
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="mb-0"><i class="fas fa-calendar-check me-2 text-primary"></i> Citas Médicas</h5>
            <a href="{{ route('citas.medicas.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Nueva Cita
            </a>
        </div>
        <div class="card-body">
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

            <form method="GET" action="{{ route('citas.medicas.index') }}" class="row g-2 mb-3">
                <div class="col-md-2">
                    <select name="estado" class="form-select">
                        <option value="">Todos los estados</option>
                        @foreach($estados as $e)
                            <option value="{{ $e }}" {{ request('estado') == $e ? 'selected' : '' }}>{{ ucfirst($e) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="pagado" class="form-select">
                        <option value="">Pago: Todos</option>
                        <option value="1" {{ request('pagado') == '1' ? 'selected' : '' }}>Pagado</option>
                        <option value="0" {{ request('pagado') == '0' ? 'selected' : '' }}>Pendiente</option>
                    </select>
                </div>
                <div class="col-md-3"><input type="date" name="fecha_desde" class="form-control" value="{{ request('fecha_desde') }}"></div>
                <div class="col-md-3"><input type="date" name="fecha_hasta" class="form-control" value="{{ request('fecha_hasta') }}"></div>
                <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">Filtrar</button></div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Fecha</th><th>Paciente</th><th>Médico</th><th>Motivo</th>
                            <th class="text-end">Precio</th><th class="text-center">Estado</th>
                            <th class="text-center">Pago</th><th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($citas as $cita)
                            <tr>
                                <td>{{ $cita->fecha_hora->format('d/m/Y H:i') }}</td>
                                <td>{{ $cita->paciente->nombre_completo ?? '—' }}</td>
                                <td>{{ $cita->medico->name ?? '—' }}</td>
                                <td>{{ Str::limit($cita->motivo, 40) }}</td>
                                <td class="text-end">${{ number_format($cita->precio, 2) }}</td>
                                <td class="text-center"><span class="badge bg-{{ $cita->estado_color }}">{{ $cita->estado_label }}</span></td>
                                <td class="text-center">
                                    @if($cita->pagado)<span class="badge bg-success">Pagado</span>
                                    @else<span class="badge bg-warning text-dark">Pendiente</span>@endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('citas.medicas.show', $cita) }}" class="btn btn-sm btn-info text-white"><i class="fas fa-eye"></i></a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center text-muted py-4">No hay citas registradas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $citas->links() }}</div>
        </div>
    </div>
</div>
@endsection
