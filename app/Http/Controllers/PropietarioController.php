<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Caballo;

class PropietarioController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->role === 'propietario') {
            $propietarios = User::where('id', $user->id)->with('caballos')->get();
        } else {
            $query = User::where('role', 'propietario')->with('caballos');
            if ($request->filled('buscar')) {
                $b = $request->get('buscar');
                $query->where(function ($q) use ($b) {
                    $q->where('name', 'like', "%{$b}%")
                      ->orWhere('rancho', 'like', "%{$b}%")
                      ->orWhere('telefono', 'like', "%{$b}%");
                });
            }
            $propietarios = $query->orderBy('name')->get();
        }

        return view('propietarios.index', compact('propietarios'));
    }

    public function create()
    {
        if (!in_array(Auth::user()->role, ['admin', 'medico'])) {
            abort(403, 'No tiene permisos para registrar propietarios.');
        }
        return view('propietarios.create');
    }

    public function store(Request $request)
    {
        if (!in_array(Auth::user()->role, ['admin', 'medico'])) {
            abort(403, 'No tiene permisos para registrar propietarios.');
        }

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255', 'regex:/^[\pL\s]+$/u'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'telefono' => ['required', 'string', 'max:50'],
            'rancho'   => ['required', 'string', 'max:150'],
            'ciudad'   => ['nullable', 'string', 'max:100'],
        ], [
            'name.required'     => 'El nombre del propietario o titular es obligatorio.',
            'name.regex'        => 'El nombre solo debe contener letras, no se permiten números ni caracteres especiales.',
            'name.max'          => 'El nombre no puede tener más de 255 caracteres.',
            'email.required'    => 'El correo electrónico es obligatorio para el acceso al portal.',
            'email.email'       => 'Ingresa un formato de correo electrónico válido.',
            'email.unique'      => 'Este correo electrónico ya está registrado en el sistema.',
            'password.required' => 'Debe asignar una contraseña para que el cliente ingrese a su portal.',
            'password.min'      => 'La contraseña debe tener al menos 6 caracteres.',
            'rancho.required'   => 'El nombre del Rancho, Haras o Criadero es obligatorio.',
            'telefono.required' => 'El teléfono de contacto es obligatorio.',
        ]);

        $validated['role'] = 'propietario';
        $validated['password'] = bcrypt($validated['password']);

        User::create($validated);

        return redirect()->route('propietarios.index')->with('success', 'Propietario registrado exitosamente.');
    }

    public function edit($id)
    {
        $user = Auth::user();
        if ($user->role === 'propietario' && $user->id != $id) {
            abort(403, 'Acceso denegado.');
        }

        $propietario = User::where('role', 'propietario')->findOrFail($id);
        return view('propietarios.edit', compact('propietario'));
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        if ($user->role === 'propietario' && $user->id != $id) {
            abort(403, 'Acceso denegado.');
        }

        $propietario = User::where('role', 'propietario')->findOrFail($id);

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255', 'regex:/^[\pL\s]+$/u'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $propietario->id],
            'telefono' => ['required', 'string', 'max:50'],
            'rancho'   => ['required', 'string', 'max:150'],
            'ciudad'   => ['nullable', 'string', 'max:100'],
            'password' => ['nullable', 'string', 'min:6'],
        ], [
            'name.required'  => 'El nombre del propietario o titular es obligatorio.',
            'name.regex'     => 'El nombre solo debe contener letras, no se permiten números ni caracteres especiales.',
            'name.max'       => 'El nombre no puede tener más de 255 caracteres.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email'    => 'Ingresa un formato de correo electrónico válido.',
            'email.unique'   => 'Este correo electrónico ya está en uso por otro usuario.',
            'password.min'   => 'La contraseña debe tener al menos 6 caracteres.',
            'rancho.required'=> 'El nombre del Rancho o Haras es obligatorio.',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        $propietario->update($validated);

        return redirect()->route('propietarios.index')->with('success', 'Datos del propietario actualizados correctamente.');
    }
}