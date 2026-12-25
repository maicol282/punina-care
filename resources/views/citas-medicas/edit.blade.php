@extends('layouts.app')

@section('title', 'Editar Cita')
@section('page-title', 'Editar Cita')

@section('content')
<div class="container-fluid px-0">
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0"><i class="fas fa-edit me-2 text-primary"></i> Editar Cita #{{ $cita->id }}</h5>
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('citas.medicas.update', $cita) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Médico</label>
                        <select name="medico_id" class="form-select" required>
                            @foreach($medicos as $m)
                                <option value="{{ $m->id }}" {{ $cita->medico_id == $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Fecha y hora</label>
                        <input type="datetime-local" name="fecha_hora" class="form-control"
                               value="{{ old('fecha_hora', $cita->fecha_hora->format('Y-m-d\TH:i')) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Duración (min)</label>
                        <input type="number" name="duracion" class="form-control"
                               value="{{ old('duracion', $cita->duracion) }}" min="15" max="120" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Precio</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" name="precio" class="form-control"
                                   value="{{ old('precio', $cita->precio) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Motivo</label>
                        <input type="text" name="motivo" class="form-control" value="{{ old('motivo', $cita->motivo) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Notas</label>
                        <textarea name="notas" class="form-control" rows="2">{{ old('notas', $cita->notas) }}</textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('citas.medicas.show', $cita) }}" class="btn btn-secondary">
                        <i class="fas fa-times me-1"></i> Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Guardar cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
