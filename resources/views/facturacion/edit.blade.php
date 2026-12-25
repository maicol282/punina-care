@extends('layouts.app')

@section('title', 'Editar Facturación')
@section('page-title', 'Editar Facturación')

@section('content')
<div class="container-fluid px-0">
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-file-invoice-dollar me-2 text-primary"></i>
                Facturación de <strong>{{ $paciente->nombre_completo }}</strong>
                @if($paciente->fecha_nacimiento && $paciente->fecha_nacimiento->age < 18)
                    <span class="badge bg-info text-dark ms-2">Menor de edad</span>
                @endif
            </h5>
            <a href="{{ route('facturacion.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Volver
            </a>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('facturacion.update', $paciente) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- ¿Facturar a? -->
                <div class="card mb-3 border">
                    <div class="card-header bg-light">
                        <strong><i class="fas fa-user-tag me-2"></i> ¿A nombre de quién se factura?</strong>
                    </div>
                    <div class="card-body">
                        @php
                            $esMenor = $paciente->fecha_nacimiento && $paciente->fecha_nacimiento->age < 18;
                            $facturarA = old('facturar_a', $paciente->facturar_a ?? 'paciente');
                        @endphp
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="facturar_a" class="form-label">Facturar a</label>
                                <select name="facturar_a" id="facturar_a" class="form-select">
                                    <option value="paciente" {{ $facturarA == 'paciente' ? 'selected' : '' }}>Paciente</option>
                                    <option value="padre" {{ $facturarA == 'padre' ? 'selected' : '' }}>Padre</option>
                                    <option value="madre" {{ $facturarA == 'madre' ? 'selected' : '' }}>Madre</option>
                                    <option value="tutor" {{ $facturarA == 'tutor' ? 'selected' : '' }}>Tutor / Representante</option>
                                </select>
                                @if($esMenor)
                                    <small class="text-muted">Paciente menor de edad: puede facturar a los padres o tutor.</small>
                                @endif
                            </div>
                            <div class="col-md-4 campo-facturacion-tercero" style="{{ in_array($facturarA, ['padre','madre','tutor']) ? '' : 'display:none;' }}">
                                <label for="facturacion_nombre" class="form-label">Nombre de quien factura</label>
                                <input type="text" name="facturacion_nombre" id="facturacion_nombre"
                                       class="form-control" value="{{ old('facturacion_nombre', $paciente->facturacion_nombre) }}">
                            </div>
                            <div class="col-md-4 campo-facturacion-tercero" style="{{ in_array($facturarA, ['padre','madre','tutor']) ? '' : 'display:none;' }}">
                                <label for="facturacion_cedula" class="form-label">Cédula de quien factura</label>
                                <input type="text" name="facturacion_cedula" id="facturacion_cedula"
                                       class="form-control" maxlength="13" value="{{ old('facturacion_cedula', $paciente->facturacion_cedula) }}">
                            </div>
                            <div class="col-md-4 campo-facturacion-tercero" style="{{ in_array($facturarA, ['padre','madre','tutor']) ? '' : 'display:none;' }}">
                                <label for="facturacion_parentesco" class="form-label">Parentesco</label>
                                <input type="text" name="facturacion_parentesco" id="facturacion_parentesco"
                                       class="form-control" value="{{ old('facturacion_parentesco', $paciente->facturacion_parentesco) }}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Datos de facturación -->
                <div class="card mb-3" id="facturacion-card">
                    <div class="card-header bg-white">
                        <strong><i class="fas fa-file-invoice-dollar me-2 text-primary"></i> Datos de Facturación</strong>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="ruc" class="form-label">RUC</label>
                                <input type="text" class="form-control @error('ruc') is-invalid @enderror"
                                       id="ruc" name="ruc" value="{{ old('ruc', $paciente->ruc) }}"
                                       placeholder="13 dígitos" maxlength="13"
                                       oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                @error('ruc')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="razon_social" class="form-label">Razón Social / Nombres</label>
                                <input type="text" class="form-control @error('razon_social') is-invalid @enderror"
                                       id="razon_social" name="razon_social" value="{{ old('razon_social', $paciente->razon_social) }}">
                                @error('razon_social')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-12 mb-3">
                                <label for="direccion_fiscal" class="form-label">Dirección Fiscal</label>
                                <input type="text" class="form-control @error('direccion_fiscal') is-invalid @enderror"
                                       id="direccion_fiscal" name="direccion_fiscal" value="{{ old('direccion_fiscal', $paciente->direccion_fiscal) }}">
                                @error('direccion_fiscal')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="telefono_facturacion" class="form-label">Teléfono Facturación</label>
                                <input type="tel" class="form-control @error('telefono_facturacion') is-invalid @enderror"
                                       id="telefono_facturacion" name="telefono_facturacion" value="{{ old('telefono_facturacion', $paciente->telefono_facturacion) }}">
                                @error('telefono_facturacion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email_facturacion" class="form-label">Email Facturación</label>
                                <input type="email" class="form-control @error('email_facturacion') is-invalid @enderror"
                                       id="email_facturacion" name="email_facturacion" value="{{ old('email_facturacion', $paciente->email_facturacion) }}">
                                @error('email_facturacion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="obligado_contabilidad" id="obligado_contabilidad" value="1"
                                           {{ old('obligado_contabilidad', $paciente->obligado_contabilidad) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="obligado_contabilidad">Obligado a llevar contabilidad</label>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="contribuyente_especial" id="contribuyente_especial" value="1"
                                           {{ old('contribuyente_especial', $paciente->contribuyente_especial) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="contribuyente_especial">Contribuyente Especial</label>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="agente_retencion" id="agente_retencion" value="1"
                                           {{ old('agente_retencion', $paciente->agente_retencion) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="agente_retencion">Agente de Retención</label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="fecha_emision_factura" class="form-label">Fecha de Emisión de Factura</label>
                                <input type="date" class="form-control @error('fecha_emision_factura') is-invalid @enderror"
                                       id="fecha_emision_factura" name="fecha_emision_factura"
                                       value="{{ old('fecha_emision_factura', $paciente->fecha_emision_factura) }}">
                                @error('fecha_emision_factura')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="precio_consulta" class="form-label">Precio de Consulta</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" step="0.01" class="form-control @error('precio_consulta') is-invalid @enderror"
                                           id="precio_consulta" name="precio_consulta"
                                           value="{{ old('precio_consulta', $paciente->precio_consulta) }}" placeholder="0.00">
                                    @error('precio_consulta')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="pagado" id="pagado" value="1"
                                           {{ old('pagado', $paciente->pagado) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="pagado">Pagado</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('facturacion.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times me-1"></i> Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Guardar Facturación
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const select = document.getElementById('facturar_a');
    const campos = document.querySelectorAll('.campo-facturacion-tercero');
    function toggle() {
        const mostrar = ['padre', 'madre', 'tutor'].includes(select.value);
        campos.forEach(c => c.style.display = mostrar ? '' : 'none');
    }
    if (select) {
        select.addEventListener('change', toggle);
        toggle();
    }
});
</script>
@endpush
