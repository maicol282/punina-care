<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\Paciente;
use App\Models\HistorialClinico;
use App\Models\Seguimiento;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // app/Http/Controllers/DashboardController.php

public function index()
{
    $totalPacientes = Paciente::count();
    $totalHistoriales = HistorialClinico::count();
    $totalSeguimientos = Seguimiento::count();
    
    // Pacientes por género
    $pacientesGenero = Paciente::select('genero', DB::raw('count(*) as total'))
        ->groupBy('genero')
        ->get();
    
    // Pacientes por rangos de edad (reemplaza a $sangreStats)
    $edadesStats = Paciente::selectRaw("
        CASE 
            WHEN TIMESTAMPDIFF(DAY, fecha_nacimiento, CURDATE()) <= 28 THEN 'Neonato / Recién nacido'
            WHEN TIMESTAMPDIFF(MONTH, fecha_nacimiento, CURDATE()) BETWEEN 1 AND 11 THEN 'Lactante menor'
            WHEN TIMESTAMPDIFF(MONTH, fecha_nacimiento, CURDATE()) BETWEEN 12 AND 23 THEN 'Lactante mayor'
            WHEN TIMESTAMPDIFF(YEAR, fecha_nacimiento, CURDATE()) BETWEEN 2 AND 5 THEN 'Preescolar'
            WHEN TIMESTAMPDIFF(YEAR, fecha_nacimiento, CURDATE()) BETWEEN 6 AND 11 THEN 'Escolar'
            WHEN TIMESTAMPDIFF(YEAR, fecha_nacimiento, CURDATE()) BETWEEN 12 AND 19 THEN 'Adolescente'
            WHEN TIMESTAMPDIFF(YEAR, fecha_nacimiento, CURDATE()) BETWEEN 20 AND 39 THEN 'Adulto joven'
            WHEN TIMESTAMPDIFF(YEAR, fecha_nacimiento, CURDATE()) BETWEEN 40 AND 59 THEN 'Adulto maduro / medio'
            ELSE 'Adulto mayor (Vejez)'
        END as rango_edad,
        COUNT(*) as total
    ")->groupBy('rango_edad')->get();
    
    // Próximas citas
    $proximasCitas = Seguimiento::with('historialClinico.paciente')
        ->whereBetween('proxima_cita', [now(), now()->addDays(7)])
        ->orderBy('proxima_cita')
        ->take(10)
        ->get();
    
    // Últimos pacientes
    $ultimosPacientes = Paciente::latest()->take(5)->get();
    
    // Consultas por mes
    $consultasPorMes = HistorialClinico::select(
            DB::raw('YEAR(fecha_consulta) as año'),
            DB::raw('MONTH(fecha_consulta) as mes'),
            DB::raw('count(*) as total')
        )
        ->where('fecha_consulta', '>=', now()->subMonths(12))
        ->groupBy('año', 'mes')
        ->orderBy('año', 'asc')
        ->orderBy('mes', 'asc')
        ->get();
    
    // Pacientes por mes
    $pacientesPorMes = Paciente::select(
            DB::raw('YEAR(created_at) as año'),
            DB::raw('MONTH(created_at) as mes'),
            DB::raw('count(*) as total')
        )
        ->where('created_at', '>=', now()->subMonths(12))
        ->groupBy('año', 'mes')
        ->orderBy('año', 'asc')
        ->orderBy('mes', 'asc')
        ->get();
    
    // Top médicos
    $topMedicos = HistorialClinico::select('doctor', DB::raw('count(*) as total'))
        ->whereNotNull('doctor')
        ->groupBy('doctor')
        ->orderBy('total', 'desc')
        ->take(5)
        ->get();
    
    // Top diagnósticos
    $topDiagnosticos = HistorialClinico::select('diagnostico', DB::raw('count(*) as total'))
        ->whereNotNull('diagnostico')
        ->groupBy('diagnostico')
        ->orderBy('total', 'desc')
        ->limit(5)
        ->get();
    
    // Consultas por especialidad
    $consultasPorEspecialidad = HistorialClinico::whereNotNull('doctor')
        ->join('users', 'historial_clinicos.doctor', '=', 'users.name')
        ->select('users.especialidad', DB::raw('count(*) as total'))
        ->whereNotNull('users.especialidad')
        ->groupBy('users.especialidad')
        ->orderBy('total', 'desc')
        ->get();
    
    // Top CIE-10 (con manejo de error)
$topCie10 = collect(); // colección vacía por defecto

try {
    $topCie10 = HistorialClinico::select('cie10_code as codigo', DB::raw('count(*) as total'))
        ->whereNotNull('cie10_code')
        ->groupBy('cie10_code')
        ->orderBy('total', 'desc')
        ->limit(5)
        ->get();
} catch (\Exception $e) {
    \Log::warning('Error al obtener top CIE-10: ' . $e->getMessage());
}

    // Pacientes por ciudad CON PORCENTAJE
    $pacientesPorCiudad = Paciente::select('ciudad', DB::raw('count(*) as total'))
        ->whereNotNull('ciudad')
        ->where('ciudad', '!=', '')
        ->groupBy('ciudad')
        ->orderBy('total', 'desc')
        ->get()
        ->map(function ($item) use ($totalPacientes) {
            $item->porcentaje = $totalPacientes > 0 ? round(($item->total / $totalPacientes) * 100, 1) : 0;
            return $item;
        });

    // Pacientes por provincia CON PORCENTAJE
    $pacientesPorProvincia = Paciente::select('provincia', DB::raw('count(*) as total'))
        ->whereNotNull('provincia')
        ->where('provincia', '!=', '')
        ->groupBy('provincia')
        ->orderBy('total', 'desc')
        ->get()
        ->map(function ($item) use ($totalPacientes) {
            $item->porcentaje = $totalPacientes > 0 ? round(($item->total / $totalPacientes) * 100, 1) : 0;
            return $item;
        });
    
        // ===== GANANCIAS =====
        $totalFacturado = Cita::sum('precio');
        $totalCobrado = Cita::where('pagado', true)->sum('precio');
        $totalPendiente = $totalFacturado - $totalCobrado;
        $citasPagadas = Cita::where('pagado', true)->count();
        $citasPendientes = Cita::where(function ($q) {
            $q->where('pagado', false)->orWhereNull('pagado');
        })->count();

        $gananciasPorMes = Cita::select(
            DB::raw('DATE_FORMAT(fecha_hora, "%Y-%m") as mes'),
            DB::raw('SUM(precio) as facturado'),
            DB::raw('SUM(CASE WHEN pagado = 1 THEN precio ELSE 0 END) as cobrado')
        )
            ->where('fecha_hora', '>=', now()->subMonths(12))
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();

        $gananciasPorMedico = Cita::select(
            'medico_id',
            DB::raw('COUNT(*) as citas'),
            DB::raw('SUM(precio) as facturado'),
            DB::raw('SUM(CASE WHEN pagado = 1 THEN precio ELSE 0 END) as cobrado')
        )
            ->with('medico')
            ->groupBy('medico_id')
            ->orderByDesc('facturado')
            ->limit(5)
            ->get();

    return view('dashboard', compact(
        'totalPacientes',
        'totalHistoriales',
        'totalSeguimientos',
        'pacientesGenero',
        'edadesStats',           
        'proximasCitas',
        'ultimosPacientes',
        'consultasPorMes',
        'pacientesPorMes',
        'topMedicos',
        'topDiagnosticos',
        'consultasPorEspecialidad',
        'topCie10',
        'pacientesPorCiudad',    
        'pacientesPorProvincia',
        'totalFacturado',
        'totalCobrado',
        'totalPendiente',
        'citasPagadas',
        'citasPendientes',
        'gananciasPorMes',
        'gananciasPorMedico'
    ));
}
}