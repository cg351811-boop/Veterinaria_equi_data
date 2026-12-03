<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Consulta;
use App\Models\Caballo;
use App\Models\User;

class ConsultaController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Consulta::with(['caballo.propietario', 'veterinario']);

        if ($user->role === 'propietario') {
            // Solo consultas de sus caballos
            $misCaballosIds = Caballo::where('user_id', $user->id)->pluck('id');
            $query->whereIn('caballo_id', $misCaballosIds);
        }

        if ($request->filled('categoria') && $request->categoria !== 'todas') {
            $query->where('categoria', $request->categoria);
        }

        if ($request->filled('estado') && $request->estado !== 'todos') {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('fecha_inicio')) {
            $query->whereDate('fecha', '>=', $request->fecha_inicio);
        }

        if ($request->filled('fecha_fin')) {
            $query->whereDate('fecha', '<=', $request->fecha_fin);
        }

        if ($request->filled('buscar')) {
            $buscar = $request->get('buscar');
            $query->where(function ($q) use ($buscar) {
                $q->where('folio', 'like', "%{$buscar}%")
                  ->orWhere('motivo', 'like', "%{$buscar}%")
                  ->orWhere('diagnostico', 'like', "%{$buscar}%")
                  ->orWhereHas('caballo', function ($qc) use ($buscar) {
                      $qc->where('nombre', 'like', "%{$buscar}%");
                  });
            });
        }

        $consultas = $query->orderBy('fecha', 'desc')->get();

        return view('consultas.index', compact('consultas'));
    }

    public function create()
    {
        // Solo administradores y médicos pueden atender o registrar consultas
        if (!in_array(Auth::user()->role, ['admin', 'medico'])) {
            abort(403, 'Solo el médico o administrador pueden registrar nuevas consultas.');
        }

        $caballos = Caballo::with('propietario')->where('estado', '!=', 'Archivado')->orderBy('nombre')->get();
        $veterinarios = User::whereIn('role', ['admin', 'medico'])->orderBy('name')->get();

        // Generar siguiente folio
        $ultimoId = Consulta::max('id') ?? 0;
        $siguienteFolio = 'C-' . (1080 + $ultimoId + 1);

        return view('consultas.create', compact('caballos', 'veterinarios', 'siguienteFolio'));
    }

    public function store(Request $request)
    {
        if (!in_array(Auth::user()->role, ['admin', 'medico'])) {
            abort(403, 'Permisos insuficientes para registrar atenciones médicas.');
        }

        $validated = $request->validate([
            'folio' => ['required', 'string', 'max:50', 'unique:consultas,folio'],
            'caballo_id' => ['required', 'exists:caballos,id'],
            'veterinario_id' => ['required', 'exists:users,id'],
            'fecha' => ['required', 'date'],
            'categoria' => ['required', 'string', 'max:80'],
            'motivo' => ['required', 'string', 'max:255'],
            'diagnostico' => ['nullable', 'string'],
            'tratamiento_indicado' => ['nullable', 'string'],
            'costo' => ['required', 'numeric', 'min:0'], // El médico da el precio de la consulta
            'estado' => ['required', 'in:Confirmada,En curso,Completada,Pendiente'],
            'proxima_revision' => ['nullable', 'date'],
            'frec_cardiaca' => ['nullable', 'integer', 'min:20', 'max:120'],
            'frec_respiratoria' => ['nullable', 'integer', 'min:5', 'max:60'],
            'temperatura' => ['nullable', 'numeric', 'min:34.0', 'max:43.0'],
            'peso' => ['nullable', 'numeric', 'min:50', 'max:1500'],
        ], [
            'folio.required' => 'El folio clínico es obligatorio.',
            'caballo_id.required' => 'Debe seleccionar un caballo paciente.',
            'costo.required' => 'Debe definir el precio u honorario de la consulta.',
            'costo.numeric' => 'El precio debe ser una cantidad numérica válida.',
            'fecha.required' => 'La fecha de atención médica es obligatoria.',
        ]);

        Consulta::create($validated);

        return redirect()->route('consultas.index')->with('success', 'Consulta médica y arancel registrados exitosamente.');
    }

    public function show($id)
    {
        $consulta = Consulta::with(['caballo.propietario', 'veterinario'])->findOrFail($id);

        if (Auth::user()->role === 'propietario' && $consulta->caballo->user_id !== Auth::id()) {
            abort(403, 'No tiene permiso para visualizar esta consulta médica.');
        }

        return view('consultas.show', compact('consulta'));
    }

    public function edit($id)
    {
        if (!in_array(Auth::user()->role, ['admin', 'medico'])) {
            abort(403, 'No puede editar consultas.');
        }

        $consulta = Consulta::findOrFail($id);
        $caballos = Caballo::orderBy('nombre')->get();
        $veterinarios = User::whereIn('role', ['admin', 'medico'])->orderBy('name')->get();

        return view('consultas.edit', compact('consulta', 'caballos', 'veterinarios'));
    }

    public function update(Request $request, $id)
    {
        if (!in_array(Auth::user()->role, ['admin', 'medico'])) {
            abort(403, 'No puede actualizar consultas.');
        }

        $consulta = Consulta::findOrFail($id);

        $validated = $request->validate([
            'caballo_id' => ['required', 'exists:caballos,id'],
            'veterinario_id' => ['required', 'exists:users,id'],
            'fecha' => ['required', 'date'],
            'categoria' => ['required', 'string', 'max:80'],
            'motivo' => ['required', 'string', 'max:255'],
            'diagnostico' => ['nullable', 'string'],
            'tratamiento_indicado' => ['nullable', 'string'],
            'costo' => ['required', 'numeric', 'min:0'],
            'estado' => ['required', 'in:Confirmada,En curso,Completada,Pendiente'],
            'proxima_revision' => ['nullable', 'date'],
            'frec_cardiaca' => ['nullable', 'integer'],
            'frec_respiratoria' => ['nullable', 'integer'],
            'temperatura' => ['nullable', 'numeric'],
            'peso' => ['nullable', 'numeric'],
        ]);

        $consulta->update($validated);

        return redirect()->route('consultas.show', $consulta->id)->with('success', 'Consulta actualizada correctamente.');
    }

    public function destroy($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Solo el administrador puede eliminar registros de consultas del historial.');
        }

        $consulta = Consulta::findOrFail($id);
        $consulta->delete();

        return redirect()->route('consultas.index')->with('success', 'Consulta eliminada del sistema.');
    }
}