<div class="card mb-4 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <span><i class="fas fa-notes-medical me-2 text-primary"></i> Antecedentes Personales Patológicos</span>
        <div class="form-check form-switch mb-0">
            <input class="form-check-input" type="checkbox" id="patologicos_no_refiere">
            <label class="form-check-label small text-muted" for="patologicos_no_refiere">No refiere</label>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Enfermedades crónicas o de base</label>
                <textarea name="otros_patologicos" data-autocomplete="otros_patologicos" class="form-control campo-pat-simple" rows="2" placeholder="Hipertensión, diabetes, asma, hipotiroidismo...">{{ old('otros_patologicos', $historial->otros_patologicos) }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Enfermedades infecciosas o de la infancia</label>
                <textarea name="pulmonales" data-autocomplete="pulmonales" class="form-control campo-pat-simple" rows="2" placeholder="Varicela, sarampión, hepatitis, COVID-19...">{{ old('pulmonales', $historial->pulmonales) }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Cirugías y hospitalizaciones</label>
                <textarea name="hospitalizaciones" data-autocomplete="hospitalizaciones" class="form-control campo-pat-simple" rows="2" placeholder="Describa cirugías o ingresos hospitalarios previos...">{{ old('hospitalizaciones', $historial->hospitalizaciones) }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Alergias</label>
                <textarea name="alergias_patologicas" data-autocomplete="alergias_patologicas" class="form-control campo-pat-simple" rows="2" placeholder="Medicamentos, alimentos, látex, ambientales...">{{ old('alergias_patologicas', $historial->alergias_patologicas) }}</textarea>
            </div>
            <div class="col-md-12">
                <label class="form-label fw-semibold">Traumatismos y transfusiones</label>
                <textarea name="transfusiones" data-autocomplete="transfusiones" class="form-control campo-pat-simple" rows="2" placeholder="Fracturas, accidentes, número y fecha de transfusiones...">{{ old('transfusiones', $historial->transfusiones) }}</textarea>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const noRef = document.getElementById('patologicos_no_refiere');
    const campos = document.querySelectorAll('.campo-pat-simple');
    if (!noRef) return;
    noRef.addEventListener('change', function () {
        campos.forEach(el => {
            if (this.checked) {
                el.value = 'No refiere';
                el.readOnly = true;
            } else {
                if (el.value === 'No refiere') el.value = '';
                el.readOnly = false;
            }
        });
    });
});
</script>