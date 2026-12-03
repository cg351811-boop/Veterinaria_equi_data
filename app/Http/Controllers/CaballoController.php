<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Caballo;
use App\Models\User;

class CaballoController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Caballo::with(['propietario', 'consultas']);

        // Aislamiento estricto de privacidad para propietarios
        if ($user->role === 'propietario') {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('buscar')) {
            $buscar = $request->get('buscar');
            $query->where(function ($q) use ($buscar) {
                $q->where('nombre', 'like', "%{$buscar}%")
                  ->orWhere('raza', 'like', "%{$buscar}%")
                  ->orWhere('microchip', 'like', "%{$buscar}%")
                  ->orWhereHas('propietario', function ($qp) use ($buscar) {
                      $qp->where('name', 'like', "%{$buscar}%");
                  });
            });
        }

        if ($request->filled('estado') && $request->estado !== 'todos') {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('procedencia') && $request->procedencia !== 'todas') {
            $query->where('procedencia', $request->procedencia);
        }

        $caballos = $query->orderBy('nombre', 'asc')->get();
        $propietarios = User::where('role', 'propietario')->orderBy('name')->get();

        return view('caballos.index', compact('caballos', 'propietarios'));
    }

    public function create()
    {
        if (!in_array(Auth::user()->role, ['admin', 'medico'])) {
            abort(403, 'Solo el médico o administrador pueden dar de alta pacientes.');
        }

        $propietarios = User::where('role', 'propietario')->orderBy('name')->get();
        return view('caballos.create', compact('propietarios'));
    }

    public function store(Request $request)
    {
        if (!in_array(Auth::user()->role, ['admin', 'medico'])) {
            abort(403, 'No tiene permisos para dar de alta caballos.');
        }

        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:150', 'regex:/^[\pL\s]+$/u'],
            'raza' => ['required', 'string', 'max:100', 'regex:/^[\pL\s\(\)\-]+$/u'],
            'capa' => ['required', 'string', 'max:50', 'regex:/^[\pL\s]+$/u'],
            'edad_anos' => ['required', 'string', 'max:20'],
            'sexo' => ['required', 'in:Macho,Hembra,Castrado'],
            'procedencia' => ['required', 'in:Nacional,Importado,Exportado'],
            'origen_detalle' => ['nullable', 'string', 'max:150'],
            'box' => ['required', 'string', 'max:30'],
            'pabellon' => ['nullable', 'string', 'max:50'],
            'microchip' => ['nullable', 'string', 'max:50', 'unique:caballos,microchip'],
            'estado' => ['required', 'in:Activo,En tratamiento,En revisión,Archivado'],
            'user_id' => ['required', 'exists:users,id'],
            'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
        ], [
            'nombre.required' => 'El nombre del caballo es obligatorio.',
            'nombre.regex' => 'El nombre del caballo solo debe contener letras, no se permiten números ni caracteres especiales.',
            'nombre.max' => 'El nombre no puede tener más de 150 caracteres.',
            'raza.required' => 'La raza o estirpe es obligatoria.',
            'raza.regex' => 'La raza solo debe contener letras y guiones.',
            'capa.required' => 'El color de capa es obligatorio.',
            'capa.regex' => 'La capa solo debe contener letras.',
            'edad_anos.required' => 'La edad o reseña de edad es obligatoria.',
            'box.required' => 'Debe asignar un Box o caballeriza al paciente.',
            'user_id.required' => 'Debe asociar el caballo a un propietario registrado.',
            'user_id.exists' => 'El propietario seleccionado no es válido.',
            'microchip.unique' => 'El número de microchip ya se encuentra registrado en otro ejemplar.',
            'foto.image' => 'El archivo debe ser una imagen válida.',
            'foto.mimes' => 'La fotografía debe ser de formato JPG, JPEG, PNG o WEBP.',
            'foto.max' => 'La imagen no puede pesar más de 4MB.',
        ]);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = 'horse_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/uploads'), $filename);
            $validated['foto'] = $filename;
        }

        Caballo::create($validated);

        return redirect()->route('caballos.index')->with('success', 'Paciente equino registrado exitosamente con su fotografía en Equidata.');
    }

    public function show($id)
    {
        $caballo = Caballo::with(['propietario', 'consultas.veterinario', 'tratamientos.veterinario'])->findOrFail($id);

        if (Auth::user()->role === 'propietario' && $caballo->user_id !== Auth::id()) {
            abort(403, 'No tiene autorización para ver el expediente de este equino.');
        }

        return view('caballos.show', compact('caballo'));
    }

    public function edit($id)
    {
        if (!in_array(Auth::user()->role, ['admin', 'medico'])) {
            abort(403, 'No cuenta con permisos de edición sobre pacientes.');
        }

        $caballo = Caballo::findOrFail($id);
        $propietarios = User::where('role', 'propietario')->orderBy('name')->get();

        return view('caballos.edit', compact('caballo', 'propietarios'));
    }

    public function update(Request $request, $id)
    {
        if (!in_array(Auth::user()->role, ['admin', 'medico'])) {
            abort(403, 'No cuenta con permisos de actualización.');
        }

        $caballo = Caballo::findOrFail($id);

        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:150', 'regex:/^[\pL\s]+$/u'],
            'raza' => ['required', 'string', 'max:100', 'regex:/^[\pL\s\(\)\-]+$/u'],
            'capa' => ['required', 'string', 'max:50', 'regex:/^[\pL\s]+$/u'],
            'edad_anos' => ['required', 'string', 'max:20'],
            'sexo' => ['required', 'in:Macho,Hembra,Castrado'],
            'procedencia' => ['required', 'in:Nacional,Importado,Exportado'],
            'origen_detalle' => ['nullable', 'string', 'max:150'],
            'box' => ['required', 'string', 'max:30'],
            'pabellon' => ['nullable', 'string', 'max:50'],
            'microchip' => ['nullable', 'string', 'max:50', 'unique:caballos,microchip,' . $caballo->id],
            'estado' => ['required', 'in:Activo,En tratamiento,En revisión,Archivado'],
            'user_id' => ['required', 'exists:users,id'],
            'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
        ], [
            'nombre.required' => 'El nombre del caballo es obligatorio.',
            'nombre.regex' => 'El nombre del caballo solo debe contener letras, no se permiten números ni caracteres especiales.',
            'nombre.max' => 'El nombre no puede tener más de 150 caracteres.',
            'raza.required' => 'La raza o estirpe es obligatoria.',
            'raza.regex' => 'La raza solo debe contener letras y guiones.',
            'capa.required' => 'El color de capa es obligatorio.',
            'capa.regex' => 'La capa solo debe contener letras.',
            'foto.image' => 'El archivo debe ser una imagen válida.',
            'foto.mimes' => 'La fotografía debe ser de formato JPG, JPEG, PNG o WEBP.',
            'foto.max' => 'La imagen no puede pesar más de 4MB.',
        ]);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = 'horse_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/uploads'), $filename);
            $validated['foto'] = $filename;
        }

        $caballo->update($validated);

        return redirect()->route('caballos.show', $caballo->id)->with('success', 'Ficha clínica e imagen del caballo actualizadas exitosamente en todos los módulos de Equidata.');
    }

    public function destroy($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Acción denegada: Solo el Administrador puede eliminar un caballo del sistema.');
        }

        $caballo = Caballo::findOrFail($id);
        $caballo->delete();

        return redirect()->route('caballos.index')->with('success', 'El caballo ha sido eliminado correctamente del padrón.');
    }
}