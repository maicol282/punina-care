<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use Illuminate\Http\Request;

class FacturacionController extends Controller
{
    public function index(Request $request)
    {
        $query = Paciente::query()->orderBy('apellido')->orderBy('nombre');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nombre', 'like', "%{$s}%")
                  ->orWhere('apellido', 'like', "%{$s}%")
                  ->orWhere('cedula', 'like', "%{$s}%")
                  ->orWhere('razon_social', 'like', "%{$s}%");
            });
        }

        if ($request->filled('estado_facturacion')) {
            if ($request->estado_facturacion === 'pagado') {
                $query->where('pagado', true);
            } elseif ($request->estado_facturacion === 'pendiente') {
                $query->where(function ($q) {
                    $q->where('pagado', false)->orWhereNull('pagado');
                });
            }
        }

        $pacientes = $query->paginate(15)->withQueryString();

        return view('facturacion.index', compact('pacientes'));
    }

    public function edit(Paciente $paciente)
    {
        return view('facturacion.edit', compact('paciente'));
    }

    public function update(Request $request, Paciente $paciente)
    {
        $validated = $request->validate([
            'ruc' => 'nullable|string|max:13',
            'razon_social' => 'nullable|string|max:255',
            'direccion_fiscal' => 'nullable|string|max:255',
            'telefono_facturacion' => 'nullable|string|max:20',
            'email_facturacion' => 'nullable|email|max:100',
            'obligado_contabilidad' => 'nullable|boolean',
            'contribuyente_especial' => 'nullable|boolean',
            'agente_retencion' => 'nullable|boolean',
            'fecha_emision_factura' => 'nullable|date',
            'precio_consulta' => 'nullable|numeric|min:0',
            'pagado' => 'nullable|boolean',
            'facturar_a' => 'nullable|in:paciente,padre,madre,tutor',
            'facturacion_nombre' => 'nullable|string|max:255',
            'facturacion_cedula' => 'nullable|string|max:20',
            'facturacion_parentesco' => 'nullable|string|max:50',
        ]);

        foreach (['obligado_contabilidad', 'contribuyente_especial', 'agente_retencion', 'pagado'] as $cb) {
            $validated[$cb] = $request->boolean($cb);
        }

        if (in_array($validated['facturar_a'] ?? 'paciente', ['padre', 'madre', 'tutor'])) {
            if (empty($validated['facturacion_nombre']) || empty($validated['facturacion_cedula'])) {
                return back()->withErrors([
                    'facturacion_nombre' => 'Debe indicar el nombre de quien factura.',
                    'facturacion_cedula' => 'Debe indicar la cédula de quien factura.',
                ])->withInput();
            }
        }

        $paciente->update($validated);

        return redirect()->route('facturacion.edit', $paciente)
            ->with('success', 'Datos de facturación actualizados correctamente.');
    }
}
