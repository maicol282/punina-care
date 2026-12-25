<div class="d-flex justify-content-end gap-3 mt-4 flex-wrap">
    @role('Enfermero')
        <div class="form-check form-switch me-auto">
            <input class="form-check-input" type="checkbox" name="facturacion_lista" id="facturacion_lista" value="1"
                   {{ old('facturacion_lista', $historial->facturacion_lista ?? false) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold text-warning" for="facturacion_lista">
                <i class="fas fa-file-invoice-dollar me-1"></i> Listo para facturación
            </label>
        </div>
        <a href="{{ route('pacientes.edit', $paciente) }}#facturacion-card" class="btn btn-outline-primary px-4 py-2">
            <i class="fas fa-file-invoice-dollar me-2"></i> Datos de facturación
        </a>
    @endrole
    <a href="{{ route('pacientes.show', $paciente) }}" class="btn btn-secondary px-4 py-2">
        <i class="fas fa-times me-2"></i> Cancelar
    </a>
    <button type="submit" class="btn btn-primary px-5 py-2">
        <i class="fas fa-save me-2"></i> Guardar Historial
    </button>
</div>
