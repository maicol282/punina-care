@extends('layouts.app')

@section('title', 'Facturación')
@section('page-title', 'Facturación')

@section('content')
<div class="container-fluid px-0">
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="mb-0">
                <i class="fas fa-file-invoice-dollar me-2 text-primary"></i> Facturación de Pacientes
            </h5>
            <a href="{{ route('pacientes.exportar-facturacion') }}" class="btn btn-outline-success btn-sm">
                <i class="fas fa-file-excel me-1"></i> Exportar a Excel
            </a>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('facturacion.index') }}" class="row g-2 mb-3">
                <div class="col-md-5">
                    <input type="text" name="search" class="form-control" placeholder="Buscar por nombre, cédula o razón social..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="estado_facturacion" class="form-select">
                        <option value="">Todos los estados</option>
                        <option value="pagado" {{ request('estado_facturacion') == 'pagado' ? 'selected' : '' }}>Pagado</option>
                        <option value="pendiente" {{ request('estado_facturacion') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-1"></i> Filtrar
                    </button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('facturacion.index') }}" class="btn btn-outline-secondary w-100">Limpiar</a>
                </div>
            </form>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Paciente</th>
                            <th>Cédula</th>
                            <th>RUC</th>
                            <th>Razón Social</th>
                            <th class="text-end">Precio Consulta</th>
                            <th class="text-center">Pagado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pacientes as $paciente)
                            <tr>
                                <td>
                                    <strong>{{ $paciente->nombre_completo }}</strong>
                                    @if($paciente->fecha_nacimiento && $paciente->fecha_nacimiento->age < 18)
                                        <span class="badge bg-info text-dark ms-1">Menor</span>
                                    @endif
                                </td>
                                <td>{{ $paciente->cedula ?? '—' }}</td>
                                <td>{{ $paciente->ruc ?? '—' }}</td>
                                <td>{{ $paciente->razon_social ?? '—' }}</td>
                                <td class="text-end">
                                    @if($paciente->precio_consulta)
                                        ${{ number_format($paciente->precio_consulta, 2) }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($paciente->pagado)
                                        <span class="badge bg-success">Pagado</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Pendiente</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('facturacion.edit', $paciente) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-edit me-1"></i> Editar facturación
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    No se encontraron pacientes.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $pacientes->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
