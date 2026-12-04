<?php

namespace App\Http\Controllers;

use App\Models\DetalleRecomendacionIA;
use App\Models\RecomendacionIA;
use App\Services\IAService;
use Exception;
use Illuminate\Http\Request;

class RecomendacionIAController extends Controller
{
    public function index(Request $request)
    {
        $historial = RecomendacionIA::with('usuario')->orderByDesc('fecha_recomendacion')->take(15)->get();
        $resultadoActivo = null;
        if ($request->filled('resultado_id')) {
            $resultadoActivo = RecomendacionIA::with(['usuario', 'detalles.producto', 'detalles.mezcla'])->find($request->resultado_id);
        }

        $view = $request->user()?->isAdmin() ? 'admin.ia.index' : 'trabajador.ia.index';

        return view($view, compact('historial', 'resultadoActivo'));
    }

    public function generar(Request $request, IAService $iaService)
    {
        $validated = $request->validate([
            'ambiente' => 'required|string|max:100',
            'tipo_superficie' => 'required|string|max:100',
            'color_deseado' => 'nullable|string|max:100',
            'descripcion_necesidad' => 'nullable|string',
            'foto_ambiente' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:8192',
        ], [
            'ambiente.required' => 'Debes indicar el ambiente o habitación a pintar.',
            'tipo_superficie.required' => 'Debes seleccionar el tipo de superficie.',
        ]);

        $fotoRelativa = null;
        $fotoAbsoluta = null;
        $fotoNombre = null;

        if ($request->hasFile('foto_ambiente')) {
            $file = $request->file('foto_ambiente');
            $fotoNombre = 'ambiente_'.uniqid().'_'.time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/ia_ambientes'), $fotoNombre);
            $fotoRelativa = 'uploads/ia_ambientes/'.$fotoNombre;
            $fotoAbsoluta = public_path($fotoRelativa);
        }

        try {
            $resultado = $iaService->getRecommendation([
                'ambiente' => $validated['ambiente'],
                'tipo_superficie' => $validated['tipo_superficie'],
                'descripcion_necesidad' => $validated['descripcion_necesidad'] ?? '',
                'foto_path' => $fotoAbsoluta,
                'foto_nombre' => $fotoRelativa,
            ]);

            // Guardar en la base de datos
            $rec = RecomendacionIA::create([
                'id_usuario' => $request->user()->id_usuario,
                'ambiente' => trim($validated['ambiente']),
                'color_deseado' => trim($validated['color_deseado'] ?? ''),
                'descripcion_necesidad' => trim($validated['descripcion_necesidad'] ?? ''),
                'foto_ambiente' => $fotoRelativa,
                'resultado_ia' => json_encode($resultado),
            ]);

            // Guardar detalle de recomendación si hay producto o mezcla
            DetalleRecomendacionIA::create([
                'id_recomendacion' => $rec->id_recomendacion,
                'id_mezcla' => $resultado['id_mezcla'] ?? null,
                'id_producto' => $resultado['id_producto_principal'] ?? null,
                'porcentaje_confianza' => $resultado['porcentaje_confianza'] ?? 90,
                'justificacion' => $resultado['justificacion'] ?? 'Recomendación generada por el motor de IA.',
            ]);

            return redirect()->route('ia.index', ['resultado_id' => $rec->id_recomendacion])->with('success', '¡Diagnóstico y recomendación generados con éxito!');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Error al generar recomendación: '.$e->getMessage());
        }
    }

    public function resultado(Request $request, $id)
    {
        if ($request->wantsJson()) {
            $recomendacion = RecomendacionIA::with(['usuario', 'detalles.producto', 'detalles.mezcla'])->findOrFail($id);

            return response()->json($recomendacion);
        }

        return redirect()->route('ia.index', ['resultado_id' => $id]);
    }

    public function historial(Request $request)
    {
        return redirect()->route('ia.index', ['tab' => 'historial']);
    }
}
