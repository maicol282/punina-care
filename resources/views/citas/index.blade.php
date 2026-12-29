@extends('layouts.app')

@section('title', 'Calendario de Citas')
@section('page-title', 'Calendario de Citas Médicas')

@section('content')
<style>
    /* ===== ESTILOS DEL CALENDARIO ===== */
    .fc-event {
        cursor: pointer;
        border-radius: 6px !important;
        border: none !important;
        padding: 3px 6px !important;
        font-size: 12px !important;
        font-weight: 500 !important;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .fc-event:hover {
        transform: scale(1.02);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .fc-day-today {
        background-color: #f0f7ff !important;
    }
    .fc-daygrid-day-number {
        font-weight: 600;
        color: #2c3e50;
        font-size: 14px;
    }
    .fc-col-header-cell-cushion {
        font-weight: 700;
        color: #2c3e50;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 0.5px;
    }
    .fc-toolbar-title {
        font-size: 22px !important;
        font-weight: 700 !important;
        color: #1a202c;
    }
    .fc-button-primary {
        background-color: #4f46e5 !important;
        border-color: #4f46e5 !important;
        border-radius: 8px !important;
        font-weight: 600 !important;
        padding: 8px 16px !important;
        transition: all 0.2s ease;
    }
    .fc-button-primary:hover {
        background-color: #4338ca !important;
        border-color: #4338ca !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }
    .fc-button-primary:focus {
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.4) !important;
    }
    .fc-button-primary:disabled {
        background-color: #a5b4fc !important;
        border-color: #a5b4fc !important;
    }
    .fc-button-active {
        background-color: #1e293b !important;
        border-color: #1e293b !important;
    }
    .fc-daygrid-day-frame {
        min-height: 80px;
        transition: background-color 0.2s ease;
    }
    .fc-daygrid-day-frame:hover {
        background-color: #f8fafc;
    }
    .fc-daygrid-day-events {
        min-height: 30px;
    }

    /* ===== TARJETA DEL CALENDARIO ===== */
    .calendar-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        overflow: hidden;
    }
    .calendar-card .card-header {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        padding: 16px 24px;
        border: none;
    }
    .calendar-card .card-header h5 {
        color: #fff;
        font-weight: 600;
        letter-spacing: 0.3px;
    }
    .calendar-card .card-header h5 i {
        color: rgba(255,255,255,0.8);
    }
    .calendar-card .card-body {
        padding: 20px;
    }

    /* ===== MODAL MEJORADO ===== */
    .modal-content {
        border: none;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        overflow: hidden;
    }
    .modal-header-custom {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        padding: 20px 24px;
        border: none;
    }
    .modal-header-custom h5 {
        color: #fff;
        font-weight: 600;
    }
    .modal-header-custom h5 i {
        color: rgba(255,255,255,0.8);
    }
    .modal-body-custom {
        padding: 24px;
    }
    .modal-footer-custom {
        padding: 16px 24px;
        border-top: 1px solid #f1f5f9;
        background-color: #fafbfc;
    }
    .btn-close-white {
        filter: brightness(0) invert(1);
        opacity: 0.8;
    }
    .btn-close-white:hover {
        opacity: 1;
    }

    /* ===== DETALLE DE LA CITA ===== */
    .detail-row {
        display: flex;
        align-items: flex-start;
        padding: 10px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .detail-row:last-child {
        border-bottom: none;
    }
    .detail-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-right: 14px;
        font-size: 14px;
    }
    .detail-icon-blue { background: #eef2ff; color: #4f46e5; }
    .detail-icon-green { background: #ecfdf5; color: #10b981; }
    .detail-icon-purple { background: #f5f3ff; color: #8b5cf6; }
    .detail-icon-orange { background: #fffbeb; color: #f59e0b; }
    .detail-icon-red { background: #fef2f2; color: #ef4444; }
    .detail-icon-gray { background: #f1f5f9; color: #64748b; }

    .detail-label {
        font-size: 12px;
        font-weight: 600;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 2px;
    }
    .detail-value {
        font-size: 15px;
        font-weight: 500;
        color: #1e293b;
    }
    .detail-value-sm {
        font-size: 13px;
        color: #334155;
    }

    /* ===== BADGES ===== */
    .badge-tipo {
        font-size: 11px;
        padding: 4px 12px;
        border-radius: 20px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .badge-tipo-consulta { background: #eef2ff; color: #4f46e5; }
    .badge-tipo-control { background: #ecfdf5; color: #10b981; }
    .badge-tipo-emergencia { background: #fef2f2; color: #ef4444; }
    .badge-tipo-seguimiento { background: #f5f3ff; color: #8b5cf6; }

    .badge-estado {
        font-size: 11px;
        padding: 4px 12px;
        border-radius: 20px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .badge-estado-programada { background: #fffbeb; color: #d97706; }
    .badge-estado-realizada { background: #ecfdf5; color: #059669; }
    .badge-estado-cancelada { background: #fef2f2; color: #dc2626; }

    /* ===== BOTONES ===== */
    .btn-outline-primary-custom {
        color: #4f46e5;
        border: 2px solid #4f46e5;
        border-radius: 10px;
        padding: 8px 18px;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .btn-outline-primary-custom:hover {
        background: #4f46e5;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
    }
    .btn-primary-custom {
        background: #4f46e5;
        border: none;
        border-radius: 10px;
        padding: 8px 18px;
        font-weight: 600;
        color: #fff;
        transition: all 0.2s ease;
    }
    .btn-primary-custom:hover {
        background: #4338ca;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        color: #fff;
    }
    .btn-success-custom {
        background: #10b981;
        border: none;
        border-radius: 10px;
        padding: 8px 18px;
        font-weight: 600;
        color: #fff;
        transition: all 0.2s ease;
    }
    .btn-success-custom:hover {
        background: #059669;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        color: #fff;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .fc-toolbar-title {
            font-size: 16px !important;
        }
        .fc-button-primary {
            padding: 6px 10px !important;
            font-size: 12px !important;
        }
        .modal-dialog {
            margin: 10px;
        }
        .detail-row {
            flex-direction: column;
            padding: 12px 0;
        }
        .detail-icon {
            margin-bottom: 8px;
        }
    }
</style>

<div class="row">
    <div class="col-12">
        <!-- ===== TARJETA DEL CALENDARIO ===== -->
        <div class="card calendar-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-calendar-alt me-2"></i>
                    Calendario de Citas Médicas
                    <span class="badge bg-white text-primary ms-2" id="totalCitas">0</span>
                </h5>
                <div>
                    <button type="button" class="btn btn-success btn-sm fw-semibold me-2" data-bs-toggle="modal" data-bs-target="#nuevaCitaModal">
                        <i class="fas fa-plus me-1"></i> Nueva Cita
                    </button>
                    <a href="{{ route('citas.index') }}" class="btn btn-light btn-sm text-primary fw-semibold">
                        <i class="fas fa-list me-1"></i> Ver Lista
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div id="calendar"></div>
            </div>
        </div>
    </div>
</div>

<!-- ===== MODAL MEJORADO ===== -->
<div class="modal fade" id="citaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <!-- HEADER -->
            <div class="modal-header-custom">
                <h5 class="modal-title">
                    <i class="fas fa-calendar-check me-2"></i>
                    Detalles de la Cita
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <!-- BODY -->
            <div class="modal-body-custom" id="modalBody">
                <!-- Contenido dinámico -->
            </div>

            <!-- FOOTER -->
            <div class="modal-footer-custom d-flex justify-content-between flex-wrap gap-2">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Cerrar
                </button>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="#" id="verPacienteBtn" class="btn btn-outline-primary-custom" target="_blank">
                        <i class="fas fa-user me-1"></i> Ver Paciente
                    </a>
                    <a href="#" id="verHistorialBtn" class="btn btn-primary-custom" target="_blank">
                        <i class="fas fa-notes-medical me-1"></i> Ver Historial
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===== MODAL NUEVA CITA ===== -->
<div class="modal fade" id="nuevaCitaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header-custom d-flex justify-content-between align-items-center">
                <h5 class="modal-title mb-0">
                    <i class="fas fa-calendar-plus me-2"></i> Agendar Nueva Cita
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formNuevaCita">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Paciente</label>
                        <select name="historial_clinico_id" id="nueva_historial_id" class="form-select" required>
                            <option value="">-- Seleccionar paciente --</option>
                            @foreach($historiales as $h)
                                @if($h->paciente)
                                    <option value="{{ $h->id }}">
                                        {{ $h->paciente->nombre_completo }} ({{ $h->paciente->cedula ?? 'S/C' }})
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Fecha de la Cita</label>
                        <input type="date" name="proxima_cita" id="nueva_proxima_cita" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Motivo / Nota</label>
                        <textarea name="evolucion" id="nueva_evolucion" class="form-control" rows="2" placeholder="Control, seguimiento, entrega de resultados..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="fas fa-save me-1"></i> Guardar Cita
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.8/main.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@6.1.8/main.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/@fullcalendar/timegrid@6.1.8/main.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/@fullcalendar/list@6.1.8/main.min.css" rel="stylesheet">
@endpush

@push('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.8/index.global.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@6.1.8/index.global.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/@fullcalendar/timegrid@6.1.8/index.global.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/@fullcalendar/interaction@6.1.8/index.global.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/@fullcalendar/list@6.1.8/index.global.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const calendarEl = document.getElementById('calendar');
        let totalCitas = 0;

        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'es',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
            },
            buttonText: {
                dayGridMonth: 'Mes',
                timeGridWeek: 'Semana',
                timeGridDay: 'Día',
                listWeek: 'Lista'
            },
            events: '{{ route("citas.eventos") }}',
            dateClick: function(info) {
                document.getElementById('nueva_proxima_cita').value = info.dateStr;
                new bootstrap.Modal(document.getElementById('nuevaCitaModal')).show();
            },
            eventClick: function(info) {
                const evento = info.event;
                const ext = evento.extendedProps || {};
                const modalBody = document.getElementById('modalBody');
                const verHistorialBtn = document.getElementById('verHistorialBtn');
                const verPacienteBtn = document.getElementById('verPacienteBtn');

                // Formatear fecha
                const fecha = evento.start ? new Date(evento.start).toLocaleDateString('es-ES', {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                }) : 'No disponible';

                // Determinar estado
                const hoy = new Date();
                const fechaCita = new Date(evento.start);
                let estado = 'Programada';
                let estadoClass = 'badge-estado-programada';
                if (fechaCita < hoy) {
                    estado = 'Realizada';
                    estadoClass = 'badge-estado-realizada';
                }

                // Íconos por tipo
                const iconosTipo = {
                    'consulta': 'fa-stethoscope',
                    'control': 'fa-check-circle',
                    'emergencia': 'fa-ambulance',
                    'seguimiento': 'fa-chart-line'
                };
                const tipoIcon = iconosTipo[ext.tipo] || 'fa-calendar';

                modalBody.innerHTML = `
                    <!-- Paciente -->
                    <div class="detail-row">
                        <div class="detail-icon detail-icon-blue">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <div class="detail-label">Paciente</div>
                            <div class="detail-value">${evento.title}</div>
                        </div>
                    </div>

                    <!-- Fecha -->
                    <div class="detail-row">
                        <div class="detail-icon detail-icon-purple">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div>
                            <div class="detail-label">Fecha de la Cita</div>
                            <div class="detail-value">${fecha}</div>
                        </div>
                    </div>

                    <!-- Teléfono -->
                    <div class="detail-row">
                        <div class="detail-icon detail-icon-green">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <div class="detail-label">Teléfono</div>
                            <div class="detail-value">${ext.telefono || 'No disponible'}</div>
                        </div>
                    </div>

                    <!-- Diagnóstico -->
                    <div class="detail-row">
                        <div class="detail-icon detail-icon-orange">
                            <i class="fas fa-stethoscope"></i>
                        </div>
                        <div>
                            <div class="detail-label">Diagnóstico</div>
                            <div class="detail-value">${ext.diagnostico || 'No Refiere'}</div>
                        </div>
                    </div>

                    <!-- Reprogramar / Quitar Cita -->
                    <hr class="my-3">
                    <div class="bg-light rounded-3 p-3">
                        <div class="fw-semibold small text-primary mb-2">
                            <i class="fas fa-edit me-1"></i> Reprogramar o Quitar Cita
                        </div>
                        <div class="row g-2 align-items-end">
                            <div class="col-md-6">
                                <label class="form-label small mb-1">Nueva fecha</label>
                                <input type="date" id="edit_proxima_cita" class="form-control form-control-sm" value="${ext.fecha_iso || ''}">
                            </div>
                            <div class="col-md-6 d-flex gap-2">
                                <button type="button" class="btn btn-primary-custom btn-sm flex-fill" onclick="window.reprogramarCita(${evento.id})">
                                    <i class="fas fa-save me-1"></i> Actualizar
                                </button>
                                <button type="button" class="btn btn-danger btn-sm" onclick="window.eliminarCita(${evento.id})" title="Quitar del calendario">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Medicamento -->
                    <div class="detail-row">
                        <div class="detail-icon detail-icon-red">
                            <i class="fas fa-prescription-bottle"></i>
                        </div>
                        <div>
                            <div class="detail-label">Medicamento</div>
                            <div class="detail-value">${ext.medicamento || 'No Refiere'}</div>
                        </div>
                    </div>

                    <!-- Estado -->
                    <div class="detail-row">
                        <div class="detail-icon detail-icon-gray">
                            <i class="fas fa-circle"></i>
                        </div>
                        <div>
                            <div class="detail-label">Estado</div>
                            <div>
                                <span class="badge-estado ${estadoClass}">${estado}</span>
                            </div>
                        </div>
                    </div>
                `;

                verHistorialBtn.href = evento.url || '#';
                verPacienteBtn.href = ext.paciente_url || '#';

                new bootstrap.Modal(document.getElementById('citaModal')).show();
            },
            eventDidMount: function(info) {
                totalCitas++;
                document.getElementById('totalCitas').textContent = totalCitas;

                // Tooltip con más información
                const ext = info.event.extendedProps || {};
                const tooltip = [
                    info.event.title,
                    ext.telefono ? '📞 ' + ext.telefono : '',
                    ext.diagnostico ? '🔬 ' + ext.diagnostico : ''
                ].filter(Boolean).join(' | ');
                info.el.setAttribute('title', tooltip);
            }
        });

        calendar.render();
    
        // Guardar nueva cita
        const formNueva = document.getElementById('formNuevaCita');
        if (formNueva) {
            formNueva.addEventListener('submit', function(e) {
                e.preventDefault();
                fetch('{{ route("citas.store") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        historial_clinico_id: document.getElementById('nueva_historial_id').value,
                        proxima_cita: document.getElementById('nueva_proxima_cita').value,
                        evolucion: document.getElementById('nueva_evolucion').value
                    })
                })
                .then(r => r.json())
                .then(data => {
                    if (data.ok) {
                        bootstrap.Modal.getInstance(document.getElementById('nuevaCitaModal')).hide();
                        formNueva.reset();
                        calendar.refetchEvents();
                    } else {
                        alert(data.message || 'No se pudo guardar la cita.');
                    }
                })
                .catch(() => alert('Error al agendar la cita.'));
            });
        }

        window.reprogramarCita = function(id) {
            const fecha = document.getElementById('edit_proxima_cita').value;
            if (!fecha) return alert('Seleccione una fecha válida.');
            fetch(`/citas/${id}`, {
                method: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ proxima_cita: fecha })
            })
            .then(r => r.json())
            .then(data => {
                if (data.ok) {
                    bootstrap.Modal.getInstance(document.getElementById('citaModal')).hide();
                    calendar.refetchEvents();
                } else {
                    alert(data.message || 'No se pudo actualizar la cita.');
                }
            })
            .catch(() => alert('Error al reprogramar la cita.'));
        };

        window.eliminarCita = function(id) {
            if (!confirm('¿Quitar esta cita del calendario?')) return;
            fetch(`/citas/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(r => r.json())
            .then(data => {
                if (data.ok) {
                    bootstrap.Modal.getInstance(document.getElementById('citaModal')).hide();
                    calendar.refetchEvents();
                } else {
                    alert(data.message || 'No se pudo eliminar la cita.');
                }
            })
            .catch(() => alert('Error al eliminar la cita.'));
        };
    });
</script>
@endpush