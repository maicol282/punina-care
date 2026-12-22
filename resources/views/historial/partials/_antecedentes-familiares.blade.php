<div class="card mb-4 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <span><i class="fas fa-users me-2 text-primary"></i> Antecedentes Familiares</span>
        <span class="badge bg-info text-dark">Por Grado de Consanguinidad</span>
    </div>
    <div class="card-body">
        <div class="alert alert-light border small py-2 mb-3">
            <strong>1er grado:</strong> Padres, hijos, hermanos &nbsp;|&nbsp;
            <strong>2do grado:</strong> Abuelos, tíos, nietos, sobrinos &nbsp;|&nbsp;
            <strong>3er grado:</strong> Primos, bisabuelos
        </div>

        <div class="row g-3">
            @php
                $familiares = [
                    'familiar_hipertension' => 'Hipertensión Arterial',
                    'familiar_diabetes' => 'Diabetes Mellitus',
                    'familiar_cardiopatias' => 'Cardiopatías',
                    'familiar_cancer' => 'Cáncer',
                    'familiar_obesidad' => 'Obesidad',
                    'familiar_dislipidemia' => 'Dislipidemia',
                    'familiar_enfermedad_renal' => 'Enfermedad Renal',
                    'familiar_enfermedad_tiroidea' => 'Enfermedad Tiroidea',
                    'familiar_enfermedad_mental' => 'Enfermedad Mental',
                    'familiar_tuberculosis' => 'Tuberculosis',
                    'familiar_alcoholismo' => 'Alcoholismo',
                    'familiar_otras' => 'Otras'
                ];
            @endphp

            @foreach($familiares as $key => $label)
                <div class="col-md-4 col-sm-6">
                    <div class="border rounded p-2 h-100">
                        <div class="form-check">
                            <input class="form-check-input familiar-checkbox" type="checkbox" name="{{ $key }}" id="{{ $key }}" value="1" data-label="{{ $label }}">
                            <label class="form-check-label fw-semibold small" for="{{ $key }}">{{ $label }}</label>
                        </div>
                        <select class="form-select form-select-sm mt-1 familiar-grado d-none" data-for="{{ $key }}">
                            <option value="">-- Grado --</option>
                            <option value="1er grado">1er grado (padres/hijos/hermanos)</option>
                            <option value="2do grado">2do grado (abuelos/tíos/nietos/sobrinos)</option>
                            <option value="3er grado">3er grado (primos/bisabuelos)</option>
                        </select>
                    </div>
                </div>
            @endforeach

            <div class="col-md-12 mt-2">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="familiares_no_refiere" id="familiares_no_refiere" value="1">
                    <label class="form-check-label text-muted" for="familiares_no_refiere">No refiere antecedentes familiares</label>
                </div>
            </div>

            <div class="col-md-12">
                <label class="form-label fw-semibold">Observaciones de Antecedentes Familiares</label>
                <textarea name="antecedentes_familiares" id="antecedentes_familiares" class="form-control" rows="2" placeholder="Detalle adicional de antecedentes familiares (grado, parentesco, edad de inicio)..."></textarea>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const checkboxes = document.querySelectorAll('.familiar-checkbox');
    const grados = document.querySelectorAll('.familiar-grado');
    const noRefiere = document.getElementById('familiares_no_refiere');
    const obs = document.getElementById('antecedentes_familiares');

    checkboxes.forEach(cb => {
        cb.addEventListener('change', function () {
            const select = document.querySelector(`.familiar-grado[data-for="${this.id}"]`);
            if (select) {
                select.classList.toggle('d-none', !this.checked);
                if (!this.checked) select.value = '';
            }
            if (this.checked && noRefiere) noRefiere.checked = false;
        });
    });

    grados.forEach(sel => {
        sel.addEventListener('change', function () {
            if (!obs || !this.value) return;
            const cb = document.getElementById(this.dataset.for);
            const label = cb ? cb.dataset.label : this.dataset.for;
            const entrada = `${label} (${this.value})`;
            if (!obs.value.includes(entrada)) {
                obs.value = obs.value.trim() ? `${obs.value.trim()}; ${entrada}` : entrada;
            }
        });
    });

    if (noRefiere) {
        noRefiere.addEventListener('change', function () {
            if (this.checked) {
                checkboxes.forEach(cb => {
                    cb.checked = false;
                    const select = document.querySelector(`.familiar-grado[data-for="${cb.id}"]`);
                    if (select) {
                        select.classList.add('d-none');
                        select.value = '';
                    }
                });
            }
        });
    }
});
</script>
