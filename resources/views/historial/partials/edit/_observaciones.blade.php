        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-white py-3">
                <i class="fas fa-comment me-2 text-primary"></i> Observaciones
            </div>
            <div class="card-body">
                <textarea name="observaciones" data-autocomplete="observaciones" class="form-control" rows="2" placeholder="Observaciones adicionales...">{{ old('observaciones', $historial->observaciones) }}</textarea>
            </div>
        </div>

