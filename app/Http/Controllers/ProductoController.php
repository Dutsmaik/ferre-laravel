<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $query = Producto::with('categoria');

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nombre_producto', 'like', "%{$search}%")
                    ->orWhere('codigo_producto', 'like', "%{$search}%")
                    ->orWhere('marca', 'like', "%{$search}%")
                    ->orWhere('descripcion', 'like', "%{$search}%")
                    ->orWhereHas('categoria', function ($cq) use ($search) {
                        $cq->where('nombre_categoria', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('id_categoria')) {
            $query->where('id_categoria', $request->id_categoria);
        }

        if ($request->has('estado') && $request->estado !== '') {
            $query->where('estado', (int) $request->estado);
        }

        if ($request->filled('stock_status')) {
            match ($request->stock_status) {
                'agotado' => $query->where('stock_actual', '<=', 0),
                'bajo' => $query->whereColumn('stock_actual', '<=', 'stock_minimo'),
                'disponible' => $query->whereColumn('stock_actual', '>', 'stock_minimo'),
                default => null,
            };
        }

        $productos = $query->orderByDesc('id_producto')->paginate(12)->withQueryString();
        $categorias = Categoria::where('estado', 1)->orderBy('nombre_categoria')->get();

        $view = $request->user()?->isAdmin() ? 'admin.productos.index' : 'trabajador.productos.index';

        return view($view, compact('productos', 'categorias'));
    }

    public function create()
    {
        return redirect()->route('productos.index', ['action' => 'create']);
    }

    public function store(Request $request, InventoryService $inventoryService)
    {
        $validated = $request->validate([
            'id_categoria' => 'nullable|exists:categorias,id_categoria',
            'codigo_producto' => 'required|string|max:50|unique:productos,codigo_producto',
            'nombre_producto' => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'marca' => 'nullable|string|max:100',
            'unidad_medida' => 'required|string|max:30',
            'precio_compra' => 'nullable|numeric|min:0',
            'precio_venta' => 'required|numeric|min:0',
            'stock_actual' => 'required|integer|min:0',
            'stock_minimo' => 'nullable|integer|min:0',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $imagenPath = null;
        if ($request->hasFile('imagen')) {
            $file = $request->file('imagen');
            $filename = 'prod_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/productos'), $filename);
            $imagenPath = 'uploads/productos/'.$filename;
        }

        $stockInicial = (int) $validated['stock_actual'];

        $producto = Producto::create([
            'id_categoria' => $validated['id_categoria'] ?? null,
            'codigo_producto' => trim($validated['codigo_producto']),
            'nombre_producto' => trim($validated['nombre_producto']),
            'descripcion' => trim($validated['descripcion'] ?? ''),
            'imagen' => $imagenPath,
            'marca' => trim($validated['marca'] ?? ''),
            'unidad_medida' => trim($validated['unidad_medida'] ?? 'unidad'),
            'precio_compra' => $validated['precio_compra'] ?? 0,
            'precio_venta' => $validated['precio_venta'],
            'stock_actual' => 0, // Se actualizará mediante el movimiento inicial
            'stock_minimo' => $validated['stock_minimo'] ?? 5,
            'estado' => 1,
        ]);

        // Registrar movimiento de stock inicial si aplica
        if ($stockInicial > 0) {
            $inventoryService->registrarMovimiento([
                'id_producto' => $producto->id_producto,
                'id_usuario' => $request->user()->id_usuario,
                'tipo_movimiento' => 'entrada',
                'cantidad' => $stockInicial,
                'motivo' => 'Stock inicial al registrar producto',
                'referencia' => 'PROD-REG-'.$producto->id_producto,
            ]);
        }

        return redirect()->route('productos.index')->with('success', 'Producto registrado correctamente con código '.$producto->codigo_producto);
    }

    public function show(Request $request, $id)
    {
        $producto = Producto::with(['categoria', 'movimientos.usuario'])->findOrFail($id);
        if ($request->wantsJson()) {
            return response()->json($producto);
        }

        return redirect()->route('productos.index', ['action' => 'show', 'id' => $id]);
    }

    public function edit($id)
    {
        return redirect()->route('productos.index', ['action' => 'edit', 'id' => $id]);
    }

    public function update(Request $request, $id, InventoryService $inventoryService)
    {
        $producto = Producto::findOrFail($id);

        $validated = $request->validate([
            'id_categoria' => 'nullable|exists:categorias,id_categoria',
            'codigo_producto' => 'required|string|max:50|unique:productos,codigo_producto,'.$producto->id_producto.',id_producto',
            'nombre_producto' => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'marca' => 'nullable|string|max:100',
            'unidad_medida' => 'required|string|max:30',
            'precio_compra' => 'nullable|numeric|min:0',
            'precio_venta' => 'required|numeric|min:0',
            'stock_actual' => 'nullable|integer|min:0',
            'stock_minimo' => 'nullable|integer|min:0',
            'ubicacion' => 'nullable|string|max:100',
            'estado' => 'required|boolean',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $imagenPath = $producto->imagen;
        if ($request->hasFile('imagen')) {
            // Eliminar imagen anterior si existe
            if ($producto->imagen && File::exists(public_path($producto->imagen))) {
                File::delete(public_path($producto->imagen));
            }

            $file = $request->file('imagen');
            $filename = 'prod_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/productos'), $filename);
            $imagenPath = 'uploads/productos/'.$filename;
        }

        $producto->update([
            'id_categoria' => $validated['id_categoria'] ?? null,
            'codigo_producto' => trim($validated['codigo_producto']),
            'nombre_producto' => trim($validated['nombre_producto']),
            'descripcion' => trim($validated['descripcion'] ?? ''),
            'imagen' => $imagenPath,
            'marca' => trim($validated['marca'] ?? ''),
            'unidad_medida' => trim($validated['unidad_medida'] ?? 'unidad'),
            'precio_compra' => $validated['precio_compra'] ?? 0,
            'precio_venta' => $validated['precio_venta'],
            'stock_minimo' => $validated['stock_minimo'] ?? 5,
            'ubicacion' => trim($validated['ubicacion'] ?? ''),
            'estado' => $validated['estado'],
        ]);

        // Si se envió un nuevo stock actual y es diferente al existente, registrar ajuste de inventario
        if (isset($validated['stock_actual'])) {
            $nuevoStock = (int) $validated['stock_actual'];
            if ($nuevoStock !== (int) $producto->stock_actual) {
                $inventoryService->registrarMovimiento([
                    'id_producto' => $producto->id_producto,
                    'id_usuario' => $request->user()?->id_usuario ?? 1,
                    'tipo_movimiento' => 'ajuste',
                    'cantidad' => $nuevoStock,
                    'motivo' => 'Ajuste manual de existencias desde edición del producto',
                    'referencia' => 'MOD-PROD-'.$producto->id_producto,
                    'fecha_movimiento' => now(),
                ]);
            }
        }

        return redirect()->route('productos.index')->with('success', '¡Producto "'.$producto->nombre_producto.'" actualizado correctamente!');
    }

    public function toggle($id)
    {
        $producto = Producto::findOrFail($id);
        $producto->estado = ! $producto->estado;
        $producto->save();

        $estadoStr = $producto->estado ? 'activado' : 'desactivado';

        return back()->with('success', "Producto {$estadoStr} exitosamente.");
    }

    public function destroy($id)
    {
        $producto = Producto::findOrFail($id);

        DB::transaction(function () use ($producto) {
            DB::table('detalle_recomendacion_ia')->where('id_producto', $producto->id_producto)->delete();
            DB::table('detalle_mezcla')->where('id_producto', $producto->id_producto)->delete();
            DB::table('movimientos_inventario')->where('id_producto', $producto->id_producto)->delete();
            DB::table('detalle_venta')->where('id_producto', $producto->id_producto)->delete();

            if ($producto->imagen && File::exists(public_path($producto->imagen))) {
                File::delete(public_path($producto->imagen));
            }

            $producto->delete();
        });

        return redirect()->route('productos.index')->with('success', 'Producto eliminado exitosamente.');
    }

    /**
     * AJAX Search for POS and Formula Mixer
     */
    public function search(Request $request)
    {
        $term = $request->get('q', '');

        $productos = Producto::with('categoria')
            ->where('estado', 1)
            ->where(function ($q) use ($term) {
                $q->where('nombre_producto', 'like', "%{$term}%")
                    ->orWhere('codigo_producto', 'like', "%{$term}%")
                    ->orWhere('marca', 'like', "%{$term}%");
            })
            ->take(15)
            ->get(['id_producto', 'id_categoria', 'codigo_producto', 'nombre_producto', 'marca', 'unidad_medida', 'precio_venta', 'stock_actual', 'imagen']);

        return response()->json($productos);
    }
}
