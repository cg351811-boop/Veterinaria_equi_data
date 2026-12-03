<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Consulta;
use App\Models\Caballo;
use App\Models\User;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Consulta::with(['caballo.propietario', 'veterinario']);

        if ($user->role === 'propietario') {
            $caballosIds = Caballo::where('user_id', $user->id)->pluck('id');
            $query->whereIn('caballo_id', $caballosIds);
        }

        if ($request->filled('fecha_inicio')) {
            $query->whereDate('fecha', '>=', $request->fecha_inicio);
        }

        if ($request->filled('fecha_fin')) {
            $query->whereDate('fecha', '<=', $request->fecha_fin);
        }

        if ($request->filled('caballo_id') && $request->caballo_id !== 'todos') {
            $query->where('caballo_id', $request->caballo_id);
        }

        if ($request->filled('propietario_id') && $request->propietario_id !== 'todos') {
            $query->whereHas('caballo', function ($q) use ($request) {
                $q->where('user_id', $request->propietario_id);
            });
        }

        $consultas = $query->orderBy('fecha', 'desc')->get();
        $totalMonto = $consultas->sum('costo');
        $atencionesCount = $consultas->count();
        $caballosAtendidosCount = $consultas->pluck('caballo_id')->unique()->count();

        $caballos = ($user->role === 'propietario') 
            ? Caballo::where('user_id', $user->id)->orderBy('nombre')->get()
            : Caballo::orderBy('nombre')->get();

        $propietarios = User::where('role', 'propietario')->orderBy('name')->get();

        return view('reportes.index', compact(
            'consultas',
            'totalMonto',
            'atencionesCount',
            'caballosAtendidosCount',
            'caballos',
            'propietarios'
        ));
    }
}