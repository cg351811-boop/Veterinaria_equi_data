<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Caballo;
use App\Models\Consulta;
use App\Models\Tratamiento;

class ExpedienteController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Caballo::with(['propietario', 'consultas.veterinario', 'tratamientos.veterinario']);

        if ($user->role === 'propietario') {
            $query->where('user_id', $user->id);
        }

        $caballos = $query->orderBy('nombre')->get();

        // Caballo seleccionado
        $caballoSeleccionado = null;
        if ($request->filled('caballo_id')) {
            $caballoSeleccionado = $caballos->firstWhere('id', $request->caballo_id);
        }

        if (!$caballoSeleccionado && $caballos->isNotEmpty()) {
            $caballoSeleccionado = $caballos->first();
        }

        return view('expedientes.index', compact('caballos', 'caballoSeleccionado'));
    }
}