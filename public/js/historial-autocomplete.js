/**
 * Autocompletado para campos del historial clínico.
 * Usa /autocompletado/search y /autocompletado/save.
 * Los campos deben tener: data-autocomplete="campo"
 */
document.addEventListener('DOMContentLoaded', function () {
    const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';

    function debounce(fn, ms) {
        let t;
        return function (...args) {
            clearTimeout(t);
            t = setTimeout(() => fn.apply(this, args), ms);
        };
    }

    function ensureDatalist(input, campo) {
        const id = 'dl_ac_' + campo + '_' + (input.name || Math.random().toString(36).slice(2));
        let dl = document.getElementById(id);
        if (!dl) {
            dl = document.createElement('datalist');
            dl.id = id;
            document.body.appendChild(dl);
            input.setAttribute('list', id);
        }
        return dl;
    }

    function attach(input) {
        const campo = input.dataset.autocomplete;
        if (!campo) return;
        const dl = ensureDatalist(input, campo);

        const buscar = debounce(async function () {
            const q = input.value.trim();
            if (q.length < 2) { dl.innerHTML = ''; return; }
            try {
                const r = await fetch(`/autocompletado/search?campo=${encodeURIComponent(campo)}&q=${encodeURIComponent(q)}`, {
                    headers: { 'Accept': 'application/json' }
                });
                if (!r.ok) return;
                const data = await r.json();
                dl.innerHTML = '';
                (data || []).forEach(t => {
                    const opt = document.createElement('option');
                    opt.value = t;
                    dl.appendChild(opt);
                });
            } catch (e) { /* silencioso */ }
        }, 300);

        input.addEventListener('input', buscar);

        input.addEventListener('blur', function () {
            const termino = input.value.trim();
            if (termino.length < 3) return;
            fetch('/autocompletado/save', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ campo, termino })
            }).catch(() => {});
        });
    }

    document.querySelectorAll('[data-autocomplete]').forEach(attach);
});
