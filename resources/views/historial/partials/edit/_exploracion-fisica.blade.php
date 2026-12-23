@php
    $regionales = [
        ['id' => 'piel',                 'label' => 'Piel – faneras',       'icono' => '🧴', 'gemelo' => null],
        ['id' => 'cabeza',               'label' => 'Cabeza',               'icono' => '🧠', 'gemelo' => null],
        ['id' => 'ojos',                 'label' => 'Ojos',                 'icono' => '👁️', 'gemelo' => null],
        ['id' => 'oidos',                'label' => 'Oídos',                'icono' => '👂', 'gemelo' => null],
        ['id' => 'nariz',                'label' => 'Nariz',                'icono' => '👃', 'gemelo' => null],
        ['id' => 'boca',                 'label' => 'Boca',                 'icono' => '👄', 'gemelo' => null],
        ['id' => 'orofaringe',           'label' => 'Oro-faringe',          'icono' => '🗣️', 'gemelo' => null],
        ['id' => 'cuello',               'label' => 'Cuello',               'icono' => '🦴', 'gemelo' => null],
        ['id' => 'axilas',               'label' => 'Axilas – mamas',       'icono' => '🫂', 'gemelo' => 'mamas'],
        ['id' => 'torax',                'label' => 'Tórax',                'icono' => '🫁', 'gemelo' => null],
        ['id' => 'abdomen',              'label' => 'Abdomen',              'icono' => '🫃', 'gemelo' => null],
        ['id' => 'columna',              'label' => 'Columna vertebral',    'icono' => '🦴', 'gemelo' => null],
        ['id' => 'pelvis',               'label' => 'Ingle – periné',       'icono' => '🫃', 'gemelo' => null],
        ['id' => 'miembros_superiores',  'label' => 'Miembros superiores',  'icono' => '💪', 'gemelo' => null],
        ['id' => 'miembros_inferiores',  'label' => 'Miembros inferiores',  'icono' => '🦵', 'gemelo' => null],
    ];

    $sistemicos = [
        ['id' => 'sist_oftalmologico',      'label' => 'Órganos de los sentidos', 'icono' => '👁️', 'gemelo' => 'sist_orl'],
        ['id' => 'sist_respiratorio',       'label' => 'Respiratorio',            'icono' => '🫁', 'gemelo' => null],
        ['id' => 'sist_cardiovascular',     'label' => 'Cardiovascular',          'icono' => '❤️', 'gemelo' => null],
        ['id' => 'sist_digestivo',          'label' => 'Digestivo-genital',       'icono' => '🫃', 'gemelo' => 'sist_genitourinario'],
        ['id' => 'sist_renal',              'label' => 'Urinario',                'icono' => '💧', 'gemelo' => 'sist_genitourinario'],
        ['id' => 'sist_musculoesqueletico', 'label' => 'Musculoesquelético',      'icono' => '🦴', 'gemelo' => null],
        ['id' => 'sist_endocrino',          'label' => 'Endocrino',               'icono' => '⚗️', 'gemelo' => null],
        ['id' => 'sist_hematologico',       'label' => 'Hemo-linfático',          'icono' => '🩸', 'gemelo' => 'sist_linfatico'],
        ['id' => 'sist_neurologico',        'label' => 'Neurológico',             'icono' => '🧠', 'gemelo' => null],
    ];
@endphp

<div class="card mb-4 shadow-sm">
    <div class="card-header bg-white py-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <i class="fas fa-stethoscope me-2 text-primary"></i>
                <span class="fw-semibold">Exploración Física – Regional</span>
                <span class="badge bg-secondary ms-2">SP = Sin evidencia patológica | CP = Con evidencia patológica</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span id="contador_cp_regional" class="badge bg-success">0 CP</span>
                <button type="button" id="btn_todos_sp_regional" class="btn btn-outline-success btn-sm py-0 px-2">
                    <i class="fas fa-check-double me-1"></i>Todos SP
                </button>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3">
            @foreach($regionales as $item)
                @php
                    $tipo = old($item['id'].'_tipo', $historial->{$item['id'].'_tipo'} ?? 'SP');
                    $valor = old($item['id'], $historial->{$item['id']} ?? '');
                    $valorGemelo = $item['gemelo'] ? old($item['gemelo'], $historial->{$item['gemelo']} ?? '') : '';
                    $isCP = $tipo === 'CP';
                @endphp
                <div class="col-md-6 col-lg-4">
                    <div class="border rounded-3 p-2" style="background: #fafcff; border-color: #e0e7ff !important;">
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-semibold small">{{ $item['icono'] }} {{ $item['label'] }}</span>
                            <div class="btn-group ms-auto" role="group" style="font-size: 11px;">
                                <input type="radio" class="btn-check exploracion-radio-regional"
                                       name="{{ $item['id'] }}_tipo" id="{{ $item['id'] }}_sp_edit" value="SP"
                                       data-target="obs_{{ $item['id'] }}_edit" {{ $isCP ? '' : 'checked' }}>
                                <label class="btn btn-outline-success btn-sm px-2 py-0" for="{{ $item['id'] }}_sp_edit">SP</label>

                                <input type="radio" class="btn-check exploracion-radio-regional"
                                       name="{{ $item['id'] }}_tipo" id="{{ $item['id'] }}_cp_edit" value="CP"
                                       data-target="obs_{{ $item['id'] }}_edit" {{ $isCP ? 'checked' : '' }}>
                                <label class="btn btn-outline-danger btn-sm px-2 py-0" for="{{ $item['id'] }}_cp_edit">CP</label>
                            </div>
                        </div>
                        <div class="mt-1">
                            <textarea name="{{ $item['id'] }}" id="obs_{{ $item['id'] }}_edit"
                                      class="form-control form-control-sm exploracion-obs-regional"
                                      rows="1" placeholder="Hallazgos..." style="display:{{ $isCP ? 'block' : 'none' }}; font-size:12px;">{{ $valor }}</textarea>
                            @if($item['gemelo'])
                                <input type="hidden" name="{{ $item['gemelo'] }}" id="gemelo_{{ $item['id'] }}_edit" value="{{ $valorGemelo }}">
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="card mb-4 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <i class="fas fa-heartbeat me-2 text-danger"></i>
            <span class="fw-semibold">Exploración Física – Sistémico</span>
            <span class="badge bg-secondary ms-2">SP / CP</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span id="contador_cp_sistemico" class="badge bg-success">0 CP</span>
            <button type="button" id="btn_todos_sp_sistemico" class="btn btn-outline-success btn-sm py-0 px-2">
                <i class="fas fa-check-double me-1"></i>Todos SP
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="accordion" id="accordionSistemico">
            <div class="accordion-item border rounded-3">
                <h2 class="accordion-header" id="headingSistemico">
                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSistemico" aria-expanded="false">
                        <i class="fas fa-list me-2"></i> Desplegar Exploración Sistémica (9 sistemas)
                    </button>
                </h2>
                <div id="collapseSistemico" class="accordion-collapse collapse" data-bs-parent="#accordionSistemico">
                    <div class="accordion-body">
                        <div class="row g-3">
                            @foreach($sistemicos as $item)
                                @php
                                    $tipo = old($item['id'].'_tipo', $historial->{$item['id'].'_tipo'} ?? 'SP');
                                    $valor = old($item['id'].'_obs', $historial->{$item['id'].'_obs'} ?? ($historial->{$item['id']} ?? ''));
                                    $valorGemelo = $item['gemelo'] ? old($item['gemelo'].'_obs', $historial->{$item['gemelo'].'_obs'} ?? '') : '';
                                    $isCP = $tipo === 'CP';
                                @endphp
                                <div class="col-md-6 col-lg-4">
                                    <div class="border rounded-3 p-2" style="background:#fff8f8; border-color:#f5c2c7 !important;">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="fw-semibold small">{{ $item['icono'] }} {{ $item['label'] }}</span>
                                            <div class="btn-group ms-auto" role="group" style="font-size:11px;">
                                                <input type="radio" class="btn-check exploracion-radio-sistemico"
                                                       name="{{ $item['id'] }}_tipo" id="{{ $item['id'] }}_sp_edit" value="SP"
                                                       data-target="obs_{{ $item['id'] }}_edit" {{ $isCP ? '' : 'checked' }}>
                                                <label class="btn btn-outline-success btn-sm px-2 py-0" for="{{ $item['id'] }}_sp_edit">SP</label>

                                                <input type="radio" class="btn-check exploracion-radio-sistemico"
                                                       name="{{ $item['id'] }}_tipo" id="{{ $item['id'] }}_cp_edit" value="CP"
                                                       data-target="obs_{{ $item['id'] }}_edit" {{ $isCP ? 'checked' : '' }}>
                                                <label class="btn btn-outline-danger btn-sm px-2 py-0" for="{{ $item['id'] }}_cp_edit">CP</label>
                                            </div>
                                        </div>
                                        <div class="mt-1">
                                            <textarea name="{{ $item['id'] }}_obs" id="obs_{{ $item['id'] }}_edit"
                                                      class="form-control form-control-sm exploracion-obs-sistemico"
                                                      rows="1" placeholder="Hallazgos..." style="display:{{ $isCP ? 'block' : 'none' }}; font-size:12px;">{{ $valor }}</textarea>
                                            @if($item['gemelo'])
                                                <input type="hidden" name="{{ $item['gemelo'] }}_obs" id="gemelo_{{ $item['id'] }}_edit" value="{{ $valorGemelo }}">
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4 shadow-sm">
    <div class="card-header bg-white py-3">
        <i class="fas fa-body me-2 text-info"></i>
        <span class="fw-semibold">Mapa Corporal (referencia visual)</span>
    </div>
    <div class="card-body text-center">
        <p class="small text-muted mb-2">Haga clic en una zona para marcarla como CP y enfocar el campo correspondiente.</p>
        <div class="d-flex justify-content-center gap-4 flex-wrap">
            <div>
                <div class="small fw-semibold mb-1">Vista anterior</div>
                <svg viewBox="0 0 120 260" width="140" height="300" class="mapa-corporal" id="mapaAnterior" style="cursor:pointer;">
                    <ellipse cx="60" cy="30" rx="18" ry="22" fill="#e9ecef" stroke="#6c757d" data-zona="cabeza" data-target="obs_cabeza_edit"/>
                    <rect x="42" y="52" width="36" height="70" rx="8" fill="#e9ecef" stroke="#6c757d" data-zona="torax" data-target="obs_torax_edit"/>
                    <rect x="42" y="122" width="36" height="40" rx="6" fill="#e9ecef" stroke="#6c757d" data-zona="abdomen" data-target="obs_abdomen_edit"/>
                    <rect x="20" y="52" width="18" height="70" rx="8" fill="#e9ecef" stroke="#6c757d" data-zona="miembros_superiores" data-target="obs_miembros_superiores_edit"/>
                    <rect x="82" y="52" width="18" height="70" rx="8" fill="#e9ecef" stroke="#6c757d" data-zona="miembros_superiores" data-target="obs_miembros_superiores_edit"/>
                    <rect x="46" y="162" width="12" height="80" rx="6" fill="#e9ecef" stroke="#6c757d" data-zona="miembros_inferiores" data-target="obs_miembros_inferiores_edit"/>
                    <rect x="62" y="162" width="12" height="80" rx="6" fill="#e9ecef" stroke="#6c757d" data-zona="miembros_inferiores" data-target="obs_miembros_inferiores_edit"/>
                </svg>
            </div>
            <div>
                <div class="small fw-semibold mb-1">Vista posterior</div>
                <svg viewBox="0 0 120 260" width="140" height="300" class="mapa-corporal" id="mapaPosterior" style="cursor:pointer;">
                    <ellipse cx="60" cy="30" rx="18" ry="22" fill="#e9ecef" stroke="#6c757d" data-zona="cabeza" data-target="obs_cabeza_edit"/>
                    <rect x="52" y="52" width="16" height="110" rx="6" fill="#e9ecef" stroke="#6c757d" data-zona="columna" data-target="obs_columna_edit"/>
                    <rect x="30" y="52" width="20" height="70" rx="8" fill="#e9ecef" stroke="#6c757d" data-zona="miembros_superiores" data-target="obs_miembros_superiores_edit"/>
                    <rect x="70" y="52" width="20" height="70" rx="8" fill="#e9ecef" stroke="#6c757d" data-zona="miembros_superiores" data-target="obs_miembros_superiores_edit"/>
                    <rect x="46" y="162" width="12" height="80" rx="6" fill="#e9ecef" stroke="#6c757d" data-zona="miembros_inferiores" data-target="obs_miembros_inferiores_edit"/>
                    <rect x="62" y="162" width="12" height="80" rx="6" fill="#e9ecef" stroke="#6c757d" data-zona="miembros_inferiores" data-target="obs_miembros_inferiores_edit"/>
                </svg>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const radiosReg = document.querySelectorAll('.exploracion-radio-regional');
    const contadorReg = document.getElementById('contador_cp_regional');
    const btnReg = document.getElementById('btn_todos_sp_regional');

    function actualizarReg() {
        let cp = 0;
        radiosReg.forEach(r => {
            if (!r.checked) return;
            const card = r.closest('.border.rounded-3');
            if (r.value === 'CP') {
                cp++;
                if (card) { card.style.borderColor = '#dc3545'; card.style.background = '#fff5f5'; }
            } else {
                if (card) { card.style.borderColor = '#e0e7ff'; card.style.background = '#fafcff'; }
            }
        });
        if (contadorReg) {
            contadorReg.textContent = cp + ' CP';
            contadorReg.className = cp > 0 ? 'badge bg-danger' : 'badge bg-success';
        }
    }
    radiosReg.forEach(r => r.addEventListener('change', actualizarReg));

    if (btnReg) {
        btnReg.addEventListener('click', function () {
            radiosReg.forEach(r => {
                if (r.value === 'SP') {
                    r.checked = true;
                    const t = document.getElementById(r.dataset.target);
                    if (t) { t.style.display = 'none'; t.value = ''; }
                }
            });
            actualizarReg();
        });
    }

    const radiosSis = document.querySelectorAll('.exploracion-radio-sistemico');
    const contadorSis = document.getElementById('contador_cp_sistemico');
    const btnSis = document.getElementById('btn_todos_sp_sistemico');

    function actualizarSis() {
        let cp = 0;
        radiosSis.forEach(r => {
            if (!r.checked) return;
            const card = r.closest('.border.rounded-3');
            if (r.value === 'CP') {
                cp++;
                if (card) { card.style.borderColor = '#dc3545'; card.style.background = '#fff5f5'; }
            } else {
                if (card) { card.style.borderColor = '#f5c2c7'; card.style.background = '#fff8f8'; }
            }
        });
        if (contadorSis) {
            contadorSis.textContent = cp + ' CP';
            contadorSis.className = cp > 0 ? 'badge bg-danger' : 'badge bg-success';
        }
    }
    radiosSis.forEach(r => r.addEventListener('change', actualizarSis));

    if (btnSis) {
        btnSis.addEventListener('click', function () {
            radiosSis.forEach(r => {
                if (r.value === 'SP') {
                    r.checked = true;
                    const t = document.getElementById(r.dataset.target);
                    if (t) { t.style.display = 'none'; t.value = ''; }
                }
            });
            actualizarSis();
        });
    }

    document.querySelectorAll('.exploracion-radio-regional, .exploracion-radio-sistemico').forEach(r => {
        r.addEventListener('change', function () {
            const t = document.getElementById(this.dataset.target);
            if (!t) return;
            t.style.display = this.value === 'CP' ? 'block' : 'none';
            if (this.value === 'SP') t.value = '';
        });
    });

    document.querySelectorAll('.exploracion-obs-regional, .exploracion-obs-sistemico').forEach(ta => {
        ta.addEventListener('input', function () {
            const base = ta.id.replace('obs_', '').replace('_edit', '');
            const gemelo = document.getElementById('gemelo_' + base + '_edit');
            if (gemelo) gemelo.value = ta.value;
        });
    });

    document.querySelectorAll('.mapa-corporal [data-zona]').forEach(zona => {
        zona.addEventListener('click', function () {
            const targetId = this.dataset.target;
            const cpRadio = document.getElementById(this.dataset.zona + '_cp_edit');
            const obs = document.getElementById(targetId);
            if (cpRadio) { cpRadio.checked = true; cpRadio.dispatchEvent(new Event('change')); }
            if (obs) { obs.style.display = 'block'; obs.focus(); }
            actualizarReg();
            actualizarSis();
        });
    });

    actualizarReg();
    actualizarSis();
});
</script>
