<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserController extends Controller
{
    public function index(Request $request)
    {
        // Solo el administrador puede gestionar y asignar roles
        $query = User::query();

        if ($request->filled('buscar')) {
            $b = $request->get('buscar');
            $query->where(function ($q) use ($b) {
                $q->where('name', 'like', "%{$b}%")
                  ->orWhere('email', 'like', "%{$b}%")
                  ->orWhere('rancho', 'like', "%{$b}%");
            });
        }

        if ($request->filled('role') && $request->role !== 'todos') {
            $query->where('role', $request->role);
        }

        $usuarios = $query->orderBy('name')->get();

        return view('usuarios.index', compact('usuarios'));
    }

    public function editRole($id)
    {
        $usuario = User::findOrFail($id);
        return view('usuarios.edit_role', compact('usuario'));
    }

    public function updateRole(Request $request, $id)
    {
        $usuario = User::findOrFail($id);

        $validated = $request->validate([
            'role' => ['required', 'in:admin,medico,propietario'],
            'cedula' => ['nullable', 'string', 'max:50'],
        ], [
            'role.required' => 'Debe seleccionar un rol para el usuario.',
            'role.in' => 'El rol seleccionado no es válido.',
        ]);

        // Evitar que el admin actual se quite su propio rol de admin si es el único
        if ($usuario->id === Auth::id() && $validated['role'] !== 'admin') {
            return back()->with('error', 'No puedes quitarte el rol de Administrador a ti mismo.');
        }

        $usuario->role = $validated['role'];
        if ($request->filled('cedula')) {
            $usuario->cedula = $validated['cedula'];
        }
        $usuario->save();

        return redirect()->route('usuarios.index')->with('success', 'Rol y permisos de ' . $usuario->name . ' actualizados correctamente a [' . strtoupper($usuario->role) . '].');
    }
}