@extends('layouts.app')

@section('title', 'Nueva Cita')
@section('page-title', 'Nueva Cita Médica')

@section('content')
<div class="container-fluid px-0">
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0"><i class="fas fa-calendar-plus me-2 text-primary"></i> Nueva Cita Médica</h5>
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('citas.medicas.store') }}" method="POST">
                @csrf

                <!-- Tipo de paciente -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tipo de paciente</label>
                    <div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="tipo_paciente" id="tipo_existente" value="existente" {{ old('tipo_paciente', 'existente') == 'existente' ? 'checked' : '' }}>
                            <label class="form-check-label" for="tipo_existente">Paciente existente</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="tipo_paciente" id="tipo_nuevo" value="nuevo" {{ old('tipo_paciente') == 'nuevo' ? 'checked' : '' }}>
                            <label class="form-check-label" for="tipo_nuevo">Paciente nuevo</label>
                        </div>
                    </div>
                </div>

                <!-- Paciente existente -->
                <div id="bloqueExistente" class="mb-3">
                    <label for="paciente_id" class="form-label fw-semibold">Paciente</label>
                    <select name="paciente_id" id="paciente_id" class="form-select">
                        <option value="">Seleccione un paciente...</option>
                        @foreach($pacientes as $p)
                            <option value="{{ $p->id }}" {{ old('paciente_id') == $p->id ? 'selected' : '' }}>
                                {{ $p->nombre_completo }} — {{ $p->cedula }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Paciente nuevo -->
                <div id="bloqueNuevo" class="mb-3" style="display:none;">
                    <div class="card border">
                        <div class="card-header bg-light"><strong>Datos del paciente nuevo</strong></div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nombre</label>
                                    <input type="text" name="nuevo_paciente[nombre]" class="form-control" value="{{ old('nuevo_paciente.nombre') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Apellido</label>
                                    <input type="text" name="nuevo_paciente[apellido]" class="form-control" value="{{ old('nuevo_paciente.apellido') }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Cédula</label>
                                    <input type="text" name="nuevo_paciente[cedula]" class="form-control" maxlength="10" value="{{ old('nuevo_paciente.cedula') }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Fecha de nacimiento</label>
                                    <input type="date" name="nuevo_paciente[fecha_nacimiento]" class="form-control" value="{{ old('nuevo_paciente.fecha_nacimiento') }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Género</label>
                                    <select name="nuevo_paciente[genero]" class="form-select">
                                        <option value="">Seleccione</option>
                                        <option value="M" {{ old('nuevo_paciente.genero') == 'M' ? 'selected' : '' }}>Masculino</option>
                                        <option value="F" {{ old('nuevo_paciente.genero') == 'F' ? 'selected' : '' }}>Femenino</option>
                                        <option value="Otro" {{ old('nuevo_paciente.genero') == 'Otro' ? 'selected' : '' }}>Otro</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Teléfono</label>
                                    <input type="text" name="nuevo_paciente[telefono]" class="form-control" value="{{ old('nuevo_paciente.telefono') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="nuevo_paciente[email]" class="form-control" value="{{ old('nuevo_paciente.email') }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Datos de la cita -->
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="medico_id" class="form-label fw-semibold">Médico</label>
                        <select name="medico_id" id="medico_id" class="form-select" required>
                            <option value="">Seleccione...</option>
                            @foreach($medicos as $m)
                                <option value="{{ $m->id }}" {{ old('medico_id') == $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="fecha_hora" class="form-label fw-semibold">Fecha y hora</label>
                        <input type="datetime-local" name="fecha_hora" id="fecha_hora" class="form-control" value="{{ old('fecha_hora') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label for="duracion" class="form-label fw-semibold">Duración (min)</label>
                        <input type="number" name="duracion" id="duracion" class="form-control" value="{{ old('duracion', 30) }}" min="15" max="120" required>
                    </div>
                    <div class="col-md-6">
                        <label for="precio" class="form-label fw-semibold">Precio de la consulta</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" name="precio" id="precio" class="form-control" value="{{ old('precio') }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="motivo" class="form-label fw-semibold">Motivo</label>
                        <input type="text" name="motivo" id="motivo" class="form-control" value="{{ old('motivo') }}">
                    </div>
                    <div class="col-12">
                        <label for="notas" class="form-label fw-semibold">Notas</label>
                        <textarea name="notas" id="notas" class="form-control" rows="2">{{ old('notas') }}</textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('citas.medicas.index') }}" class="btn btn-secondary"><i class="fas fa-times me-1"></i> Cancelar</a>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Guardar Cita</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tipoExistente = document.getElementById('tipo_existente');
    const tipoNuevo = document.getElementById('tipo_nuevo');
    const bloqueExistente = document.getElementById('bloqueExistente');
    const bloqueNuevo = document.getElementById('bloqueNuevo');

    function toggle() {
        const esNuevo = tipoNuevo.checked;
        bloqueExistente.style.display = esNuevo ? 'none' : '';
        bloqueNuevo.style.display = esNuevo ? '' : 'none';
    }
    tipoExistente.addEventListener('change', toggle);
    tipoNuevo.addEventListener('change', toggle);
    toggle();
});
</script>
@endpush
