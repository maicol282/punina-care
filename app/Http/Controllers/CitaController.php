<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Paciente;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CitaController extends Controller
{
    public function index(Request $request)
    {
        $query = Cita::with(['paciente', 'medico'])->orderBy('fecha_hora', 'desc');

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }
        if ($request->filled('pagado')) {
            $query->where('pagado', $request->pagado === '1');
        }
        if ($request->filled('fecha_desde')) {
            $query->whereDate('fecha_hora', '>=', $request->fecha_desde);
        }
        if ($request->filled('fecha_hasta')) {
            $query->whereDate('fecha_hora', '<=', $request->fecha_hasta);
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($user->hasRole('medico')) {
            $query->where('medico_id', Auth::id());
        }

        $citas = $query->paginate(15)->withQueryString();
        $estados = ['programada', 'pagada', 'en_curso', 'completada', 'cancelada'];

        return view('citas.index', compact('citas', 'estados'));
    }

    public function create()
    {
        $pacientes = Paciente::orderBy('apellido')->orderBy('nombre')->get();
        $medicos = User::whereHas('roles', fn($q) => $q->where('name', 'medico'))->orderBy('name')->get();
        return view('citas.create', compact('pacientes', 'medicos'));
    }

    public function store(Request $request)
    {
        $tipoPaciente = $request->get('tipo_paciente', 'existente');

        $reglas = [
            'medico_id' => 'required|exists:users,id',
            'fecha_hora' => 'required|date',
            'duracion' => 'required|integer|min:15|max:120',
            'motivo' => 'nullable|string|max:500',
            'precio' => 'required|numeric|min:0',
            'notas' => 'nullable|string|max:1000',
        ];

        if ($tipoPaciente === 'existente') {
            $reglas['paciente_id'] = 'required|exists:pacientes,id';
        } else {
            $reglas['nuevo_paciente.nombre'] = 'required|string|max:255';
            $reglas['nuevo_paciente.apellido'] = 'required|string|max:255';
            $reglas['nuevo_paciente.cedula'] = 'required|string|max:20';
            $reglas['nuevo_paciente.fecha_nacimiento'] = 'required|date';
            $reglas['nuevo_paciente.genero'] = 'required|in:M,F,Otro';
            $reglas['nuevo_paciente.telefono'] = 'nullable|string|max:20';
            $reglas['nuevo_paciente.email'] = 'nullable|email|max:255';
        }

        $request->validate($reglas);

        DB::beginTransaction();
        try {
            if ($tipoPaciente === 'nuevo') {
                $datos = $request->input('nuevo_paciente');
                $paciente = Paciente::create([
                    'nombre' => $datos['nombre'],
                    'apellido' => $datos['apellido'],
                    'cedula' => $datos['cedula'],
                    'fecha_nacimiento' => $datos['fecha_nacimiento'],
                    'genero' => $datos['genero'],
                    'telefono' => $datos['telefono'] ?? '',
                    'email' => $datos['email'] ?? '',
                    'pais' => 'Ecuador',
                    'provincia' => 'Bolívar',
                    'ciudad' => 'Guaranda',
                    'ocupacion' => 'No especificada',
                ]);
            } else {
                $paciente = Paciente::findOrFail($request->paciente_id);
            }

            $cita = Cita::create([
                'paciente_id' => $paciente->id,
                'medico_id' => $request->medico_id,
                'fecha_hora' => $request->fecha_hora,
                'duracion' => $request->duracion,
                'motivo' => $request->motivo,
                'estado' => 'programada',
                'precio' => $request->precio,
                'pagado' => false,
                'notas' => $request->notas,
            ]);

            DB::commit();

            return redirect()->route('citas.show', $cita)
                ->with('success', 'Cita creada. Recuerde registrar el pago antes de iniciar la consulta.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al crear la cita: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Cita $cita)
    {
        $cita->load(['paciente', 'medico', 'historialClinico']);
        return view('citas.show', compact('cita'));
    }

    public function edit(Cita $cita)
    {
        $pacientes = Paciente::orderBy('apellido')->orderBy('nombre')->get();
        $medicos = User::whereHas('roles', fn($q) => $q->where('name', 'medico'))->orderBy('name')->get();
        return view('citas.edit', compact('cita', 'pacientes', 'medicos'));
    }

    public function update(Request $request, Cita $cita)
    {
        $request->validate([
            'medico_id' => 'required|exists:users,id',
            'fecha_hora' => 'required|date',
            'duracion' => 'required|integer|min:15|max:120',
            'motivo' => 'nullable|string|max:500',
            'precio' => 'required|numeric|min:0',
            'notas' => 'nullable|string|max:1000',
        ]);

        $cita->update($request->only(['medico_id', 'fecha_hora', 'duracion', 'motivo', 'precio', 'notas']));

        return redirect()->route('citas.show', $cita)->with('success', 'Cita actualizada.');
    }

    public function destroy(Cita $cita)
    {
        $cita->delete();
        return redirect()->route('citas.index')->with('success', 'Cita eliminada.');
    }

    public function cobrar(Request $request, Cita $cita)
    {
        $request->validate([
            'metodo_pago' => 'required|in:efectivo,transferencia,tarjeta,otro',
        ]);

        $cita->update([
            'pagado' => true,
            'fecha_pago' => now(),
            'metodo_pago' => $request->metodo_pago,
            'estado' => 'pagada',
        ]);

        return redirect()->route('citas.show', $cita)->with('success', 'Pago registrado. La consulta puede iniciarse.');
    }

    public function iniciar(Cita $cita)
    {
        if (!$cita->pagado) {
            return back()->with('error', 'Debe registrar el pago antes de iniciar la consulta.');
        }

        $cita->update(['estado' => 'en_curso']);

        // Redirigir a crear historial con el paciente precargado
        return redirect()->route('historial.create', $cita->paciente_id)
            ->with('success', 'Consulta iniciada. Complete el historial clínico.');
    }

    public function finalizar(Cita $cita)
    {
        $cita->update(['estado' => 'completada']);
        return redirect()->route('citas.show', $cita)->with('success', 'Cita finalizada.');
    }

    public function cancelar(Cita $cita)
    {
        $cita->update(['estado' => 'cancelada']);
        return redirect()->route('citas.show', $cita)->with('success', 'Cita cancelada.');
    }
}
