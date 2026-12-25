<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    use HasFactory;

    protected $table = 'citas';

    protected $fillable = [
        'paciente_id',
        'medico_id',
        'historial_clinico_id',
        'fecha_hora',
        'duracion',
        'motivo',
        'estado',
        'precio',
        'pagado',
        'fecha_pago',
        'metodo_pago',
        'notas',
    ];

    protected $casts = [
        'fecha_hora' => 'datetime',
        'fecha_pago' => 'datetime',
        'pagado' => 'boolean',
        'precio' => 'decimal:2',
    ];

    // ===== RELACIONES =====
    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }

    public function medico()
    {
        return $this->belongsTo(User::class, 'medico_id');
    }

    public function historialClinico()
    {
        return $this->belongsTo(HistorialClinico::class);
    }

    // ===== SCOPES =====
    public function scopeProgramadas($query)
    {
        return $query->whereIn('estado', ['programada', 'pagada', 'en_curso']);
    }

    public function scopePagadas($query)
    {
        return $query->where('pagado', true);
    }

    public function scopePendientes($query)
    {
        return $query->where(function ($q) {
            $q->where('pagado', false)->orWhereNull('pagado');
        });
    }

    // ===== ACCESSORS =====
    public function getEstadoLabelAttribute(): string
    {
        $labels = [
            'programada' => 'Programada',
            'pagada' => 'Pagada',
            'en_curso' => 'En curso',
            'completada' => 'Completada',
            'cancelada' => 'Cancelada',
        ];
        return $labels[$this->estado] ?? $this->estado;
    }

    public function getEstadoColorAttribute(): string
    {
        $colores = [
            'programada' => 'info',
            'pagada' => 'primary',
            'en_curso' => 'warning',
            'completada' => 'success',
            'cancelada' => 'danger',
        ];
        return $colores[$this->estado] ?? 'secondary';
    }

    public function getPuedeIniciarAttribute(): bool
    {
        return $this->pagado && in_array($this->estado, ['programada', 'pagada']);
    }
}
