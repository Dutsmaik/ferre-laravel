<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index(Request $request)
    {
        $query = Categoria::withCount('productos');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nombre_categoria', 'like', "%{$search}%")
                    ->orWhere('descripcion', 'like', "%{$search}%");
            });
        }

        if ($request->has('estado') && $request->estado !== '') {
            $query->where('estado', (int) $request->estado);
        }

        $categorias = $query->orderBy('nombre_categoria')->paginate(12)->withQueryString();

        return view('admin.categorias.index', compact('categorias'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre_categoria' => 'required|string|max:100|unique:categorias,nombre_categoria',
            'descripcion' => 'nullable|string|max:255',
        ], [
            'nombre_categoria.required' => 'El nombre de la categoría es obligatorio.',
            'nombre_categoria.unique' => 'Ya existe una categoría con este nombre.',
        ]);

        Categoria::create([
            'nombre_categoria' => trim($validated['nombre_categoria']),
            'descripcion' => trim($validated['descripcion'] ?? ''),
            'estado' => 1,
        ]);

        return redirect()->route('categorias.index')->with('success', 'Categoría creada exitosamente.');
    }

    public function update(Request $request, $id)
    {
        $categoria = Categoria::findOrFail($id);

        $validated = $request->validate([
            'nombre_categoria' => 'required|string|max:100|unique:categorias,nombre_categoria,'.$categoria->id_categoria.',id_categoria',
            'descripcion' => 'nullable|string|max:255',
        ], [
            'nombre_categoria.required' => 'El nombre de la categoría es obligatorio.',
            'nombre_categoria.unique' => 'Ya existe una categoría con este nombre.',
        ]);

        $categoria->update([
            'nombre_categoria' => trim($validated['nombre_categoria']),
            'descripcion' => trim($validated['descripcion'] ?? ''),
            'estado' => 1,
        ]);

        return redirect()->route('categorias.index')->with('success', 'Categoría actualizada correctamente.');
    }

    public function toggle($id)
    {
        return redirect()->route('categorias.index')->with('warning', 'Las categorías no se pueden desactivar en el sistema.');
    }

    public function destroy($id)
    {
        $categoria = Categoria::withCount('productos')->findOrFail($id);

        if ($categoria->productos_count > 0) {
            return redirect()->route('categorias.index')->with('error', "No se puede eliminar la categoría '{$categoria->nombre_categoria}' porque contiene {$categoria->productos_count} productos.");
        }

        $categoria->delete();

        return redirect()->route('categorias.index')->with('success', 'Categoría eliminada exitosamente.');
    }
}
