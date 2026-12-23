<div class="card mb-4 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <span><i class="fas fa-users me-2 text-primary"></i> Antecedentes Familiares</span>
        <span class="badge bg-info text-dark">1er, 2do y 3er Grado</span>
    </div>
    <div class="card-body">
        <div class="alert alert-light border small py-2 mb-3">
            <strong>Primer grado:</strong> padres, hermanos e hijos &nbsp;|&nbsp;
            <strong>Segundo grado:</strong> abuelos, tíos y sobrinos &nbsp;|&nbsp;
            <strong>Tercer grado:</strong> primos hermanos
        </div>
        <div class="row g-3">
            <div class="col-md-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="familiares_no_refiere" id="familiares_no_refiere" value="1" {{ old('familiares_no_refiere', $historial->familiares_no_refiere ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label text-muted fw-semibold" for="familiares_no_refiere">No refiere antecedentes familiares</label>
                </div>
            </div>
            <div class="col-md-12">
                <textarea name="antecedentes_familiares" data-autocomplete="antecedentes_familiares" id="antecedentes_familiares" class="form-control" rows="3" placeholder="Escriba los antecedentes familiares indicando grado de consanguinidad y patología...">{{ old('antecedentes_familiares', $historial->antecedentes_familiares) }}</textarea>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const noRefiere = document.getElementById('familiares_no_refiere');
    const obs = document.getElementById('antecedentes_familiares');
    if (!noRefiere || !obs) return;
    noRefiere.addEventListener('change', function () {
        if (this.checked) {
            obs.value = 'No refiere';
            obs.readOnly = true;
        } else {
            if (obs.value === 'No refiere') obs.value = '';
            obs.readOnly = false;
        }
    });
});
</script>