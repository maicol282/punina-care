@extends('layouts.app')

@section('title', 'Editar Receta Médica')
@section('page-title', 'Editar Receta Médica')

@section('content')

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-prescription me-2 text-primary"></i>
            Editar Receta Médica
        </h5>
    </div>
    <div class="card-body">
        <form action="{{ route('recetas.update', $receta) }}" method="POST">
            @csrf
            @method('PUT')

            @php
                $medicamentos = $receta->medicamentos_json ? json_decode($receta->medicamentos_json, true) : [];
                if (empty($medicamentos)) {
                    $medicamentos = [
                        [
                            'medicamento' => $receta->medicamento,
                            'presentacion' => $receta->presentacion,
                            'concentracion' => $receta->concentracion,
                            'dosis' => $receta->dosis,
                            'frecuencia' => $receta->frecuencia,
                            'duracion' => $receta->duracion,
                            'indicaciones' => $receta->indicaciones,
                        ]
                    ];
                }
            @endphp

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-primary mb-0">
                    <i class="fas fa-prescription me-2"></i> Medicamentos
                </h6>
                <button type="button" class="btn btn-sm btn-success" id="agregarMedicamento">
                    <i class="fas fa-plus me-1"></i> Agregar Medicamento
                </button>
            </div>
            
            <div id="medicamentosContainer">
                @foreach($medicamentos as $index => $med)
                    <div class="medicamento-row border rounded-3 p-3 mb-3" style="background: #f8faff; border-color: #e0e7ff !important;" data-index="{{ $index }}">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-semibold text-primary">Medicamento #{{ $index + 1 }}</span>
                            <button type="button" class="btn btn-sm btn-danger eliminar-medicamento" {{ count($medicamentos) <= 1 ? 'disabled' : '' }}>
                                <i class="fas fa-times me-1"></i> Eliminar
                            </button>
                        </div>
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Medicamento <span class="text-danger">*</span></label>
                                <input type="text" name="receta_medicamentos[{{ $index }}][medicamento]" class="form-control form-control-sm" value="{{ $med['medicamento'] ?? '' }}" placeholder="Ej: Paracetamol">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Presentación</label>
                                <input type="text" name="receta_medicamentos[{{ $index }}][presentacion]" class="form-control form-control-sm" value="{{ $med['presentacion'] ?? '' }}" placeholder="Ej: Tabletas">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Concentración</label>
                                <input type="text" name="receta_medicamentos[{{ $index }}][concentracion]" class="form-control form-control-sm" value="{{ $med['concentracion'] ?? '' }}" placeholder="Ej: 500mg">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Vía de Administración</label>
                                <select name="receta_medicamentos[{{ $index }}][via]" class="form-select form-select-sm">
                                    <option value="">Seleccione</option>
                                    <option value="Oral" {{ ($med['via'] ?? '') == 'Oral' ? 'selected' : '' }}>Oral</option>
                                    <option value="Intravenosa" {{ ($med['via'] ?? '') == 'Intravenosa' ? 'selected' : '' }}>Intravenosa</option>
                                    <option value="Intramuscular" {{ ($med['via'] ?? '') == 'Intramuscular' ? 'selected' : '' }}>Intramuscular</option>
                                    <option value="Subcutánea" {{ ($med['via'] ?? '') == 'Subcutánea' ? 'selected' : '' }}>Subcutánea</option>
                                    <option value="Intradérmica" {{ ($med['via'] ?? '') == 'Intradérmica' ? 'selected' : '' }}>Intradérmica</option>
                                    <option value="Tópica" {{ ($med['via'] ?? '') == 'Tópica' ? 'selected' : '' }}>Tópica</option>
                                    <option value="Sublingual" {{ ($med['via'] ?? '') == 'Sublingual' ? 'selected' : '' }}>Sublingual</option>
                                    <option value="Rectal" {{ ($med['via'] ?? '') == 'Rectal' ? 'selected' : '' }}>Rectal</option>
                                    <option value="Vaginal" {{ ($med['via'] ?? '') == 'Vaginal' ? 'selected' : '' }}>Vaginal</option>
                                    <option value="Ótica" {{ ($med['via'] ?? '') == 'Ótica' ? 'selected' : '' }}>Ótica</option>
                                    <option value="Oftálmica" {{ ($med['via'] ?? '') == 'Oftálmica' ? 'selected' : '' }}>Oftálmica</option>
                                    <option value="Nasal" {{ ($med['via'] ?? '') == 'Nasal' ? 'selected' : '' }}>Nasal</option>
                                    <option value="Inhalatoria" {{ ($med['via'] ?? '') == 'Inhalatoria' ? 'selected' : '' }}>Inhalatoria</option>
                                    <option value="Transdérmica" {{ ($med['via'] ?? '') == 'Transdérmica' ? 'selected' : '' }}>Transdérmica</option>
                                    <option value="Intraarticular" {{ ($med['via'] ?? '') == 'Intraarticular' ? 'selected' : '' }}>Intraarticular</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Dosis</label>
                                <input type="text" name="receta_medicamentos[{{ $index }}][dosis]" class="form-control form-control-sm" value="{{ $med['dosis'] ?? '' }}" placeholder="Ej: 1 tableta">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Frecuencia</label>
                                <input type="text" name="receta_medicamentos[{{ $index }}][frecuencia]" class="form-control form-control-sm" value="{{ $med['frecuencia'] ?? '' }}" placeholder="Ej: Cada 8 horas">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Duración</label>
                                <input type="text" name="receta_medicamentos[{{ $index }}][duracion]" class="form-control form-control-sm" value="{{ $med['duracion'] ?? '' }}" placeholder="Ej: 7 días">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Cantidad</label>
                                <div class="input-group input-group-sm">
                                    <input type="number" name="receta_medicamentos[{{ $index }}][cantidad]" class="form-control form-control-sm cantidad-numero" min="1" max="999" value="{{ $med['cantidad'] ?? '' }}" placeholder="Ej: 10">
                                    <span class="input-group-text cantidad-letras">—</span>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-semibold">Indicaciones específicas</label>
                                <input type="text" name="receta_medicamentos[{{ $index }}][indicaciones]" class="form-control form-control-sm" value="{{ $med['indicaciones'] ?? '' }}" placeholder="Instrucciones para este medicamento...">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Advertencias para este medicamento</label>
                                <input type="text" name="receta_medicamentos[{{ $index }}][advertencias]" class="form-control form-control-sm" value="{{ $med['advertencias'] ?? '' }}" placeholder="Ej: Tomar con alimentos, no conducir...">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Campos generales de la receta -->
            <div class="row g-3 mt-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Fecha de Emisión</label>
                    <input type="date" name="fecha_emision" required class="form-control" value="{{ $receta->fecha_emision->format('Y-m-d') }}">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Advertencias Generales</label>
                    <textarea name="receta_advertencias" class="form-control" rows="2">{{ $receta->advertencias }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Signos de Alarma</label>
                    <textarea name="receta_signos_alarma" class="form-control" rows="2">{{ $receta->signos_alarma }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Recomendaciones no farmacológicas</label>
                    <textarea name="receta_recomendaciones_no_farmacologicas" class="form-control" rows="2">{{ $receta->recomendaciones_no_farmacologicas }}</textarea>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Actualizar Receta
                </button>
                <a href="{{ route('historial.show', $receta->historial_clinico_id) }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
<datalist id="listaVias">
    <option value="Oral">
    <option value="Intravenosa">
    <option value="Intramuscular">
    <option value="Subcutánea">
    <option value="Tópica">
    <option value="Sublingual">
    <option value="Rectal">
    <option value="Inhalatoria">
    <option value="Intraósea">
    <option value="Ocular">
</datalist>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let medicamentoIndex = {{ count($medicamentos) }};

    // ===== AGREGAR MEDICAMENTO =====
    document.getElementById('agregarMedicamento')?.addEventListener('click', function() {
        const container = document.getElementById('medicamentosContainer');
        const newIndex = medicamentoIndex++;
        
        const row = document.createElement('div');
        row.className = 'medicamento-row border rounded-3 p-3 mb-3';
        row.style.cssText = 'background: #f8faff;';
        row.dataset.index = newIndex;
        
        row.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-semibold text-primary">Medicamento #${newIndex + 1}</span>
                <button type="button" class="btn btn-sm btn-danger eliminar-medicamento">
                    <i class="fas fa-times me-1"></i> Eliminar
                </button>
            </div>
            <div class="row g-2">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Medicamento <span class="text-danger">*</span></label>
                    <input type="text" name="receta_medicamentos[${newIndex}][medicamento]" class="form-control form-control-sm" placeholder="Ej: Paracetamol">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Presentación</label>
                    <input type="text" name="receta_medicamentos[${newIndex}][presentacion]" class="form-control form-control-sm" placeholder="Ej: Tabletas">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Concentración</label>
                    <input type="text" name="receta_medicamentos[${newIndex}][concentracion]" class="form-control form-control-sm" placeholder="Ej: 500mg">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Vía de Administración</label>
                    <select name="receta_medicamentos[${newIndex}][via]" class="form-select form-select-sm">
                        <option value="">Seleccione</option>
                        <option value="Oral">Oral</option>
                        <option value="Intravenosa">Intravenosa</option>
                        <option value="Intramuscular">Intramuscular</option>
                        <option value="Subcutánea">Subcutánea</option>
                        <option value="Intradérmica">Intradérmica</option>
                        <option value="Tópica">Tópica</option>
                        <option value="Sublingual">Sublingual</option>
                        <option value="Rectal">Rectal</option>
                        <option value="Vaginal">Vaginal</option>
                        <option value="Ótica">Ótica</option>
                        <option value="Oftálmica">Oftálmica</option>
                        <option value="Nasal">Nasal</option>
                        <option value="Inhalatoria">Inhalatoria</option>
                        <option value="Transdérmica">Transdérmica</option>
                        <option value="Intraarticular">Intraarticular</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Dosis</label>
                    <input type="text" name="receta_medicamentos[${newIndex}][dosis]" class="form-control form-control-sm" placeholder="Ej: 1 tableta">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Frecuencia</label>
                    <input type="text" name="receta_medicamentos[${newIndex}][frecuencia]" class="form-control form-control-sm" placeholder="Ej: Cada 8 horas">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Duración</label>
                    <input type="text" name="receta_medicamentos[${newIndex}][duracion]" class="form-control form-control-sm" placeholder="Ej: 7 días">
                </div>
                <div class="col-md-4">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Cantidad</label>
                    <div class="input-group input-group-sm">
                        <input type="number" name="receta_medicamentos[${newIndex}][cantidad]" class="form-control form-control-sm cantidad-numero" min="1" max="999" placeholder="Ej: 10">
                        <span class="input-group-text cantidad-letras">—</span>
                    </div>
                </div>
                    <label class="form-label fw-semibold">Indicaciones específicas</label>
                    <input type="text" name="receta_medicamentos[${newIndex}][indicaciones]" class="form-control form-control-sm" placeholder="Instrucciones para este medicamento...">
                </div>
                <div class="col-md-12">
                    <label class="form-label fw-semibold">Advertencias para este medicamento</label>
                    <input type="text" name="receta_medicamentos[${newIndex}][advertencias]" class="form-control form-control-sm" placeholder="Ej: Tomar con alimentos, no conducir...">
                </div>
            </div>
        `;
        
        container.appendChild(row);
        actualizarBotonesEliminar();
        actualizarNumeros();
    });

    // ===== ELIMINAR MEDICAMENTO =====
    document.addEventListener('click', function(e) {
        if (e.target.closest('.eliminar-medicamento')) {
            const btn = e.target.closest('.eliminar-medicamento');
            const row = btn.closest('.medicamento-row');
            if (document.querySelectorAll('.medicamento-row').length > 1) {
                row.remove();
                actualizarNumeros();
                actualizarBotonesEliminar();
            }
        }
    });

    function actualizarNumeros() {
        document.querySelectorAll('.medicamento-row').forEach((row, index) => {
            const label = row.querySelector('.fw-semibold');
            if (label) {
                label.textContent = `Medicamento #${index + 1}`;
            }
            // Actualizar nombres de inputs Y selects
            const inputs = row.querySelectorAll('input, select');
            inputs.forEach(input => {
                const name = input.getAttribute('name');
                if (name) {
                    const newName = name.replace(/\[\d+\]/, `[${index}]`);
                    input.setAttribute('name', newName);
                }
            });
        });
    }

    function actualizarBotonesEliminar() {
        const rows = document.querySelectorAll('.medicamento-row');
        const buttons = document.querySelectorAll('.eliminar-medicamento');
        buttons.forEach((btn) => {
            if (rows.length <= 1) {
                btn.disabled = true;
            } else {
                btn.disabled = false;
            }
        });
    }

    actualizarBotonesEliminar();
});

    // ===== NÚMERO A LETRAS (para cantidad) =====
    function numeroALetras(n) {
        const unidades = ['', 'uno', 'dos', 'tres', 'cuatro', 'cinco', 'seis', 'siete', 'ocho', 'nueve'];
        const decenas = ['', 'diez', 'veinte', 'treinta', 'cuarenta', 'cincuenta', 'sesenta', 'setenta', 'ochenta', 'noventa'];
        const especiales = ['diez', 'once', 'doce', 'trece', 'catorce', 'quince', 'dieciséis', 'diecisiete', 'dieciocho', 'diecinueve'];
        const veintis = ['veinte', 'veintiuno', 'veintidós', 'veintitrés', 'veinticuatro', 'veinticinco', 'veintiséis', 'veintisiete', 'veintiocho', 'veintinueve'];
        if (n === 0) return 'cero';
        if (n < 10) return unidades[n];
        if (n < 20) return especiales[n - 10];
        if (n < 30) return veintis[n - 20];
        if (n < 100) {
            const d = Math.floor(n / 10);
            const u = n % 10;
            return u === 0 ? decenas[d] : decenas[d] + ' y ' + unidades[u];
        }
        if (n === 100) return 'cien';
        if (n < 1000) {
            const c = Math.floor(n / 100);
            const resto = n % 100;
            const centenas = ['', 'ciento', 'doscientos', 'trescientos', 'cuatrocientos', 'quinientos', 'seiscientos', 'setecientos', 'ochocientos', 'novecientos'];
            return centenas[c] + (resto > 0 ? ' ' + numeroALetras(resto) : '');
        }
        return n.toString();
    }

    // Listener: al escribir cantidad, mostrar en letras
    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('cantidad-numero')) {
            const n = parseInt(e.target.value, 10);
            const span = e.target.closest('.input-group').querySelector('.cantidad-letras');
            if (span) {
                span.textContent = (n > 0) ? numeroALetras(n) : '—';
            }
        }
    });
</script>
@endpush