<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Tratamiento;
use App\Models\Caballo;
use App\Models\Medicamento;
use App\Models\User;

class TratamientoController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Tratamiento::with(['caballo.propietario', 'veterinario', 'medicamento']);

        if ($user->role === 'propietario') {
            $misCaballosIds = Caballo::where('user_id', $user->id)->pluck('id');
            $query->whereIn('caballo_id', $misCaballosIds);
        }

        if ($request->filled('estado') && $request->estado !== 'todos') {
            $query->where('estado', $request->estado);
        }

        $tratamientos = $query->orderBy('created_at', 'desc')->get();

        return view('tratamientos.index', compact('tratamientos'));
    }

    public function create()
    {
        if (!in_array(Auth::user()->role, ['admin', 'medico'])) {
            abort(403, 'Solo el médico o administrador pueden prescribir tratamientos.');
        }

        $caballos = Caballo::orderBy('nombre')->get();
        $medicamentos = Medicamento::where('stock_actual', '>', 0)->orderBy('nombre')->get();

        return view('tratamientos.create', compact('caballos', 'medicamentos'));
    }

    public function store(Request $request)
    {
        if (!in_array(Auth::user()->role, ['admin', 'medico'])) {
            abort(403, 'No tiene permisos para prescribir tratamientos.');
        }

        $validated = $request->validate([
            'caballo_id' => ['required', 'exists:caballos,id'],
            'medicamento_id' => ['nullable', 'exists:medicamentos,id'],
            'medicamento_nombre' => ['required', 'string', 'max:150'],
            'dosis' => ['required', 'string', 'max:100'],
            'via' => ['required', 'string', 'max:100'],
            'frecuencia' => ['required', 'string', 'max:100'],
            'dias_totales' => ['required', 'integer', 'min:1'],
            'dias_aplicados' => ['required', 'integer', 'min:0'],
            'costo_total' => ['required', 'numeric', 'min:0'],
            'estado' => ['required', 'in:Activo,Crítico,En curso,Concluido'],
            'observaciones' => ['nullable', 'string'],
        ], [
            'caballo_id.required' => 'Debe seleccionar un paciente equino.',
            'medicamento_nombre.required' => 'El nombre del medicamento o fórmula es requerido.',
            'dosis.required' => 'La dosis es obligatoria.',
            'via.required' => 'La vía de administración es obligatoria.',
        ]);

        $validated['veterinario_id'] = Auth::id();

        // Si se ligó a un medicamento del stock, reducir stock
        if (!empty($validated['medicamento_id'])) {
            $med = Medicamento::find($validated['medicamento_id']);
            if ($med && $med->stock_actual > 0) {
                $med->decrement('stock_actual', 1);
            }
        }

        Tratamiento::create($validated);

        return redirect()->route('tratamientos.index')->with('success', 'Tratamiento farmacológico prescrito exitosamente.');
    }

    public function registrarDosis($id)
    {
        if (!in_array(Auth::user()->role, ['admin', 'medico'])) {
            abort(403, 'Solo el médico o administrador pueden registrar dosis aplicadas.');
        }

        $tratamiento = Tratamiento::findOrFail($id);
        if ($tratamiento->dias_aplicados < $tratamiento->dias_totales) {
            $tratamiento->increment('dias_aplicados', 1);
            if ($tratamiento->dias_aplicados >= $tratamiento->dias_totales) {
                $tratamiento->estado = 'Concluido';
            }
            $tratamiento->save();
        }

        return back()->with('success', 'Dosis aplicada registrada. Progreso actualizado para ' . $tratamiento->caballo->nombre);
    }
}