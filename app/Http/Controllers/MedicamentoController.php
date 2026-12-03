<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Medicamento;

class MedicamentoController extends Controller
{
    public function index(Request $request)
    {
        // Los medicamentos y el inventario pueden ser consultados por admin y médicos
        $user = Auth::user();

        $query = Medicamento::query();

        if ($request->filled('buscar')) {
            $b = $request->get('buscar');
            $query->where(function ($q) use ($b) {
                $q->where('nombre', 'like', "%{$b}%")
                  ->orWhere('codigo', 'like', "%{$b}%")
                  ->orWhere('principio_activo', 'like', "%{$b}%");
            });
        }

        if ($request->get('filtro') === 'stock_bajo') {
            $query->whereColumn('stock_actual', '<=', 'stock_minimo');
        }

        $medicamentos = $query->orderBy('nombre')->get();
        $totalMedicamentos = Medicamento::count();
        $stockBajoCount = Medicamento::whereColumn('stock_actual', '<=', 'stock_minimo')->count();

        return view('medicamentos.index', compact('medicamentos', 'totalMedicamentos', 'stockBajoCount'));
    }

    public function create()
    {
        // Admin y Médicos pueden registrar fármacos
        return view('medicamentos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'codigo' => ['required', 'string', 'max:50', 'unique:medicamentos,codigo'],
            'nombre' => ['required', 'string', 'max:150'],
            'principio_activo' => ['nullable', 'string', 'max:150'],
            'presentacion' => ['required', 'string', 'max:100'],
            'stock_actual' => ['required', 'integer', 'min:0'],
            'stock_minimo' => ['required', 'integer', 'min:0'],
            'precio_unitario' => ['required', 'numeric', 'min:0'],
            'unidad_medida' => ['required', 'string', 'max:30'],
            'fecha_caducidad' => ['nullable', 'date'],
            'indicaciones' => ['nullable', 'string'],
        ], [
            'codigo.required' => 'El código de medicamento es obligatorio.',
            'codigo.unique' => 'Ya existe un medicamento registrado con ese código.',
            'nombre.required' => 'El nombre comercial del medicamento es obligatorio.',
            'stock_actual.required' => 'Debe ingresar la existencia actual de stock.',
            'precio_unitario.required' => 'El precio unitario de venta/costo es obligatorio.',
        ]);

        Medicamento::create($validated);

        return redirect()->route('medicamentos.index')->with('success', 'Medicamento añadido al inventario correctamente.');
    }

    public function edit($id)
    {
        $medicamento = Medicamento::findOrFail($id);
        return view('medicamentos.edit', compact('medicamento'));
    }

    public function update(Request $request, $id)
    {
        $medicamento = Medicamento::findOrFail($id);

        $validated = $request->validate([
            'codigo' => ['required', 'string', 'max:50', 'unique:medicamentos,codigo,' . $medicamento->id],
            'nombre' => ['required', 'string', 'max:150'],
            'principio_activo' => ['nullable', 'string', 'max:150'],
            'presentacion' => ['required', 'string', 'max:100'],
            'stock_actual' => ['required', 'integer', 'min:0'],
            'stock_minimo' => ['required', 'integer', 'min:0'],
            'precio_unitario' => ['required', 'numeric', 'min:0'],
            'unidad_medida' => ['required', 'string', 'max:30'],
            'fecha_caducidad' => ['nullable', 'date'],
            'indicaciones' => ['nullable', 'string'],
        ]);

        $medicamento->update($validated);

        return redirect()->route('medicamentos.index')->with('success', 'Inventario de medicamento actualizado.');
    }

    public function destroy($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Solo el administrador puede dar de baja medicamentos del catálogo.');
        }

        $medicamento = Medicamento::findOrFail($id);
        $medicamento->delete();

        return redirect()->route('medicamentos.index')->with('success', 'Medicamento retirado del inventario.');
    }
}