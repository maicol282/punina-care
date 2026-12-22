<?php

namespace App\Http\Controllers;

use App\Models\HistorialClinico;
use App\Models\Seguimiento;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    public function index()
    {
        $historiales = HistorialClinico::with('paciente')
            ->latest('fecha_consulta')
            ->get()
            ->unique('paciente_id')
            ->values();

        return view('citas.index', compact('historiales'));
    }

    public function getEventos()
    {
        $citas = Seguimiento::with('historialClinico.paciente')
            ->whereNotNull('proxima_cita')
            ->get();

        $eventos = [];

        foreach ($citas as $cita) {
            if (!$cita->historialClinico || !$cita->historialClinico->paciente) {
                continue;
            }

            $eventos[] = [
                'id' => $cita->id,
                'title' => $cita->historialClinico->paciente->nombre_completo,
                'start' => $cita->proxima_cita->format('Y-m-d'),
                'url' => route('historial.show', $cita->historialClinico),
                'backgroundColor' => '#3498db',
                'borderColor' => '#2980b9',
                'extendedProps' => [
                    'fecha_iso' => $cita->proxima_cita->format('Y-m-d'),
                    'telefono' => $cita->historialClinico->paciente->telefono,
                    'diagnostico' => $cita->historialClinico->diagnostico,
                    'medicamento' => optional($cita->historialClinico->recetas->first())->medicamento ?? 'No especificado',
                    'evolucion' => $cita->evolucion,
                    'historial_url' => route('historial.show', $cita->historialClinico),
                    'paciente_url' => route('pacientes.show', $cita->historialClinico->paciente),
                ]
            ];
        }

        return response()->json($eventos);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'historial_clinico_id' => 'required|exists:historial_clinicos,id',
            'proxima_cita' => 'required|date',
            'evolucion' => 'nullable|string|max:1000',
            'recomendaciones' => 'nullable|string|max:1000',
        ]);

        $seguimiento = Seguimiento::create([
            'historial_clinico_id' => $validated['historial_clinico_id'],
            'fecha_seguimiento' => now()->toDateString(),
            'proxima_cita' => $validated['proxima_cita'],
            'evolucion' => !empty($validated['evolucion']) ? $validated['evolucion'] : 'Cita programada desde calendario',
            'recomendaciones' => !empty($validated['recomendaciones']) ? $validated['recomendaciones'] : 'Ninguna',
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Cita agendada correctamente.',
            'id' => $seguimiento->id,
        ]);
    }

    public function update(Request $request, Seguimiento $seguimiento)
    {
        $validated = $request->validate([
            'proxima_cita' => 'required|date',
            'evolucion' => 'nullable|string|max:1000',
        ]);

        $seguimiento->proxima_cita = $validated['proxima_cita'];
        if (array_key_exists('evolucion', $validated) && $validated['evolucion'] !== null && $validated['evolucion'] !== '') {
            $seguimiento->evolucion = $validated['evolucion'];
        }
        $seguimiento->save();

        return response()->json([
            'ok' => true,
            'message' => 'Cita reprogramada correctamente.',
        ]);
    }

    public function destroy(Seguimiento $seguimiento)
    {
        $seguimiento->proxima_cita = null;
        $seguimiento->save();

        return response()->json([
            'ok' => true,
            'message' => 'Cita eliminada del calendario.',
        ]);
    }
}