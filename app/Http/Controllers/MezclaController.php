<?php

namespace App\Http\Controllers;

use App\Models\DetalleMezcla;
use App\Models\Mezcla;
use App\Models\Producto;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MezclaController extends Controller
{
    public function index(Request $request)
    {
        $query = Mezcla::with(['usuario', 'detalles.producto']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nombre_mezcla', 'like', "%{$search}%")
                    ->orWhere('color_resultante', 'like', "%{$search}%")
                    ->orWhere('codigo_color', 'like', "%{$search}%")
                    ->orWhere('descripcion', 'like', "%{$search}%");
            });
        }

        if ($request->filled('ambiente')) {
            $query->where('ambiente', $request->ambiente);
        }

        if ($request->has('estado') && $request->estado !== '') {
            $query->where('estado', (int) $request->estado);
        }

        $mezclas = $query->orderByDesc('fecha_creacion')->paginate(12)->withQueryString();

        $productos = Producto::where('estado', 1)
            ->where(function ($q) {
                $q->where('unidad_medida', 'like', '%gal%')
                    ->orWhere('unidad_medida', 'like', '%cuart%')
                    ->orWhere('unidad_medida', 'like', '%litr%');
            })
            ->orderBy('nombre_producto')
            ->get(['id_producto', 'nombre_producto', 'codigo_producto', 'unidad_medida', 'stock_actual'])
            ->map(function ($p) {
                $u = strtolower($p->unidad_medida);
                if (str_contains($u, 'gal')) {
                    $p->unidad_medida = 'Galón';
                    $p->unidad_key = 'galon';
                } elseif (str_contains($u, 'cuart')) {
                    $p->unidad_medida = 'Cuarto';
                    $p->unidad_key = 'cuarto';
                } elseif (str_contains($u, 'litr')) {
                    $p->unidad_medida = 'Litro';
                    $p->unidad_key = 'litro';
                } else {
                    $p->unidad_key = 'otro';
                }

                return $p;
            });

        $view = $request->user()?->isAdmin() ? 'admin.mezclas.index' : 'trabajador.mezclas.index';

        return view($view, compact('mezclas', 'productos'));
    }

    public function create()
    {
        return redirect()->route('mezclas.index', ['action' => 'create']);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre_mezcla' => 'required|string|max:200',
            'color_resultante' => 'nullable|string|max:100',
            'codigo_color' => 'required|string|max:50',
            'ambiente' => 'nullable|string|max:100',
            'cantidad_total' => 'required|numeric|min:0.1',
            'unidad_medida' => 'required|string|max:50',
            'descripcion' => 'nullable|string',
            'componentes' => 'required|array|min:1',
            'componentes.*.id_producto' => 'required|exists:productos,id_producto',
            'componentes.*.cantidad' => 'required|numeric|min:0.01',
            'componentes.*.porcentaje' => 'required|numeric|min:0.01',
            'componentes.*.observaciones' => 'nullable|string|max:255',
        ], [
            'nombre_mezcla.required' => 'El nombre de la mezcla es obligatorio.',
            'codigo_color.required' => 'Debes seleccionar el color resultante de la mezcla.',
            'componentes.required' => 'Debes agregar al menos un componente a la fórmula.',
        ]);

        try {
            DB::transaction(function () use ($validated, $request) {
                $mezcla = Mezcla::create([
                    'id_usuario' => $request->user()->id_usuario,
                    'nombre_mezcla' => trim($validated['nombre_mezcla']),
                    'color_resultante' => trim($validated['color_resultante'] ?? ''),
                    'codigo_color' => trim($validated['codigo_color']),
                    'descripcion' => trim($validated['descripcion'] ?? ''),
                    'ambiente' => trim($validated['ambiente'] ?? 'General'),
                    'cantidad_total' => $validated['cantidad_total'],
                    'unidad_medida' => trim($validated['unidad_medida']),
                    'estado' => 1,
                ]);

                foreach ($validated['componentes'] as $comp) {
                    DetalleMezcla::create([
                        'id_mezcla' => $mezcla->id_mezcla,
                        'id_producto' => $comp['id_producto'],
                        'cantidad' => $comp['cantidad'],
                        'porcentaje' => $comp['porcentaje'],
                        'observaciones' => trim($comp['observaciones'] ?? ''),
                    ]);
                }
            });

            return redirect()->route('mezclas.index')->with('success', 'Fórmula de mezcla guardada con éxito.');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Error al guardar fórmula: '.$e->getMessage());
        }
    }

    public function show(Request $request, $id)
    {
        $mezcla = Mezcla::with(['usuario', 'detalles.producto'])->findOrFail($id);
        if ($request->wantsJson()) {
            return response()->json($mezcla);
        }

        return redirect()->route('mezclas.index', ['action' => 'show', 'id' => $id]);
    }

    public function update(Request $request, $id)
    {
        $mezcla = Mezcla::findOrFail($id);

        // Normalizar comas decimales a puntos y fallback de unidad
        if ($request->has('cantidad_total')) {
            $request->merge([
                'cantidad_total' => str_replace(',', '.', (string) $request->cantidad_total),
            ]);
        }
        if (! $request->filled('unidad_medida')) {
            $request->merge(['unidad_medida' => $mezcla->unidad_medida ?: 'Galón']);
        }
        if ($request->has('componentes') && is_array($request->componentes)) {
            $componentes = $request->componentes;
            foreach ($componentes as $k => $c) {
                if (isset($c['cantidad'])) {
                    $componentes[$k]['cantidad'] = str_replace(',', '.', (string) $c['cantidad']);
                }
                if (isset($c['porcentaje'])) {
                    $componentes[$k]['porcentaje'] = str_replace(',', '.', (string) $c['porcentaje']);
                }
            }
            $request->merge(['componentes' => $componentes]);
        }

        $validated = $request->validate([
            'nombre_mezcla' => 'required|string|max:200',
            'color_resultante' => 'nullable|string|max:100',
            'codigo_color' => 'required|string|max:50',
            'ambiente' => 'nullable|string|max:100',
            'cantidad_total' => 'required|numeric|min:0.01',
            'unidad_medida' => 'required|string|max:50',
            'descripcion' => 'nullable|string',
            'componentes' => 'required|array|min:1',
            'componentes.*.id_producto' => 'required|exists:productos,id_producto',
            'componentes.*.cantidad' => 'required|numeric|min:0.001',
            'componentes.*.porcentaje' => 'required|numeric|min:0.01',
            'componentes.*.observaciones' => 'nullable|string|max:255',
        ], [
            'nombre_mezcla.required' => 'El nombre de la mezcla es obligatorio.',
            'codigo_color.required' => 'Debes seleccionar el color resultante de la mezcla.',
            'componentes.required' => 'Debes incluir al menos un insumo en la fórmula.',
        ]);

        try {
            DB::transaction(function () use ($mezcla, $validated) {
                $mezcla->update([
                    'nombre_mezcla' => trim($validated['nombre_mezcla']),
                    'color_resultante' => trim($validated['color_resultante'] ?? ''),
                    'codigo_color' => trim($validated['codigo_color']),
                    'descripcion' => trim($validated['descripcion'] ?? ''),
                    'ambiente' => trim($validated['ambiente'] ?? 'General'),
                    'cantidad_total' => $validated['cantidad_total'],
                    'unidad_medida' => trim($validated['unidad_medida']),
                ]);

                // Reemplazar componentes
                $mezcla->detalles()->delete();

                foreach ($validated['componentes'] as $comp) {
                    DetalleMezcla::create([
                        'id_mezcla' => $mezcla->id_mezcla,
                        'id_producto' => $comp['id_producto'],
                        'cantidad' => $comp['cantidad'],
                        'porcentaje' => $comp['porcentaje'],
                        'observaciones' => trim($comp['observaciones'] ?? ''),
                    ]);
                }
            });

            return redirect()->route('mezclas.index')->with('success', 'Fórmula de mezcla actualizada correctamente.');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Error al actualizar fórmula: '.$e->getMessage());
        }
    }

    public function destroy($id)
    {
        $mezcla = Mezcla::findOrFail($id);

        try {
            DB::transaction(function () use ($mezcla) {
                // Eliminar recomendaciones IA vinculadas si existen
                DB::table('detalle_recomendacion_ia')->where('id_mezcla', $mezcla->id_mezcla)->delete();
                // Eliminar detalles de la mezcla
                $mezcla->detalles()->delete();
                // Eliminar la mezcla
                $mezcla->delete();
            });

            return redirect()->route('mezclas.index')->with('success', 'Fórmula de mezcla eliminada correctamente.');
        } catch (Exception $e) {
            return back()->with('error', 'Error al eliminar la mezcla: '.$e->getMessage());
        }
    }
}
