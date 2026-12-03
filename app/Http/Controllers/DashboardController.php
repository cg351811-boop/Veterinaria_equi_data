<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Caballo;
use App\Models\Consulta;
use App\Models\Tratamiento;
use App\Models\Medicamento;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'propietario') {
            // Un propietario SOLO ve información de sus caballos
            $misCaballos = Caballo::where('user_id', $user->id)->get();
            $caballosIds = $misCaballos->pluck('id');

            $consultas = Consulta::whereIn('caballo_id', $caballosIds)
                ->with(['caballo', 'veterinario'])
                ->orderBy('fecha', 'desc')
                ->take(5)
                ->get();

            $tratamientos = Tratamiento::whereIn('caballo_id', $caballosIds)
                ->with(['caballo', 'veterinario'])
                ->whereIn('estado', ['Activo', 'Crítico', 'En curso'])
                ->get();

            return view('dashboard.propietario', compact('user', 'misCaballos', 'consultas', 'tratamientos'));
        }

        // Si es Admin o Médico ve la visión clínica general
        $totalCaballos = Caballo::count();
        $totalPropietarios = User::where('role', 'propietario')->count();
        $totalConsultas = Consulta::count();
        $tratamientosActivos = Tratamiento::whereIn('estado', ['Activo', 'Crítico', 'En curso'])->count();

        $consultasRecientes = Consulta::with(['caballo.propietario', 'veterinario'])
            ->orderBy('fecha', 'desc')
            ->take(6)
            ->get();

        $prioridades = Tratamiento::with('caballo')
            ->whereIn('estado', ['Crítico', 'En curso', 'Activo'])
            ->take(4)
            ->get();

        return view('dashboard.index', compact(
            'user',
            'totalCaballos',
            'totalPropietarios',
            'totalConsultas',
            'tratamientosActivos',
            'consultasRecientes',
            'prioridades'
        ));
    }
}