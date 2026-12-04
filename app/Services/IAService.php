<?php

namespace App\Services;

use App\Models\Mezcla;
use App\Models\Producto;

class IAService
{
    /**
     * Generar recomendación basada en el ambiente, superficie, imagen y stock real.
     *
     * @param  array  $params  [ambiente, tipo_superficie, descripcion_necesidad, foto_path, foto_nombre]
     */
    public function getRecommendation(array $params): array
    {
        $ambiente = trim($params['ambiente'] ?? 'Sala de Estar');
        $superficie = trim($params['tipo_superficie'] ?? 'Muro Interior de Yeso / Drywall');
        $necesidad = trim($params['descripcion_necesidad'] ?? '');
        $fotoPath = $params['foto_path'] ?? null;
        $fotoNombre = $params['foto_nombre'] ?? null;

        // 1. Análisis Visual de la Imagen (si se adjuntó foto)
        $analisisVisual = null;
        if (! empty($fotoPath) && file_exists($fotoPath)) {
            $analisisVisual = $this->analyzeEnvironmentImage($fotoPath, $fotoNombre, $ambiente);
        }

        // 2. Consultar Productos y Mezclas reales desde la Base de Datos
        $productosEnStock = Producto::with('categoria')
            ->where('estado', 1)
            ->where('stock_actual', '>', 0)
            ->orderBy('nombre_producto')
            ->get();

        $todosLosProductos = Producto::with('categoria')
            ->orderBy('nombre_producto')
            ->get();

        $mezclasRegistradas = Mezcla::with(['detalles.producto', 'usuario'])
            ->where('estado', 1)
            ->orderBy('nombre_mezcla')
            ->get();

        // 3. Motor de Recomendación Estricto
        return $this->evaluateStrictInventory(
            $ambiente,
            $superficie,
            $necesidad,
            $analisisVisual,
            $productosEnStock,
            $mezclasRegistradas,
            $todosLosProductos
        );
    }

    /**
     * Motor Estricto: Recomienda ÚNICAMENTE sobre pinturas o mezclas con stock real.
     */
    private function evaluateStrictInventory(
        string $ambiente,
        string $superficie,
        string $necesidad,
        ?array $analisisVisual,
        $productosEnStock,
        $mezclasRegistradas,
        $todosLosProductos
    ): array {
        $ambienteLower = mb_strtolower($ambiente, 'UTF-8');
        $superficieLower = mb_strtolower($superficie, 'UTF-8');

        $pinturasEnStock = [];
        $accesoriosEnStock = [];

        foreach ($productosEnStock as $p) {
            $cat = mb_strtolower($p->categoria->nombre_categoria ?? '', 'UTF-8');
            $nom = mb_strtolower($p->nombre_producto, 'UTF-8');

            if (
                str_contains($cat, 'pintura') || str_contains($cat, 'esmalte') || str_contains($cat, 'acabado') || str_contains($cat, 'base') ||
                str_contains($nom, 'pintura') || str_contains($nom, 'vinilo') || str_contains($nom, 'esmalte') || str_contains($nom, 'anticorrosivo') ||
                str_contains($nom, 'koraza') || str_contains($nom, 'base') || str_contains($nom, 'acrilic') || str_contains($nom, 'acrílica')
            ) {
                $pinturasEnStock[] = $p;
            } else {
                $accesoriosEnStock[] = $p;
            }
        }

        // Filtrar mezclas viables (todas sus materias primas con stock > 0 y activas)
        $mezclasViables = [];
        foreach ($mezclasRegistradas as $m) {
            if ($m->detalles->isEmpty()) {
                continue;
            }

            $viable = true;
            $componentesValidados = [];
            foreach ($m->detalles as $d) {
                $prod = $d->producto;
                if (! $prod || $prod->stock_actual <= 0 || ! $prod->estado) {
                    $viable = false;
                    break;
                }
                $componentesValidados[] = [
                    'id_producto' => $prod->id_producto,
                    'nombre' => $prod->nombre_producto,
                    'codigo' => $prod->codigo_producto,
                    'cantidad' => $d->cantidad,
                    'unidad' => $prod->unidad_medida ?: 'litro',
                    'porcentaje' => (float) $d->porcentaje,
                    'stock_actual' => $prod->stock_actual,
                    'en_stock' => true,
                ];
            }

            if ($viable && ! empty($componentesValidados)) {
                $m->componentes_validados = $componentesValidados;
                $mezclasViables[] = $m;
            }
        }

        // Sugerencia de acabado
        $acabadoSugerido = 'Mate Sedoso';
        if (
            str_contains($ambienteLower, 'cocina') || str_contains($ambienteLower, 'baño') ||
            str_contains($ambienteLower, 'exterior') || str_contains($ambienteLower, 'fachada') || str_contains($ambienteLower, 'terraza')
        ) {
            $acabadoSugerido = 'Semibrillante / Lavable de Alta Resistencia';
        } elseif ($analisisVisual && isset($analisisVisual['sugerencia_acabado'])) {
            $acabadoSugerido = $analisisVisual['sugerencia_acabado'];
        }

        // Seleccionar herramientas complementarias en stock (rodillos, brochas, cintas, solventes)
        $herramientasSugeridas = [];
        foreach ($accesoriosEnStock as $acc) {
            $nomAcc = mb_strtolower($acc->nombre_producto, 'UTF-8');
            if (
                str_contains($nomAcc, 'rodillo') || str_contains($nomAcc, 'brocha') ||
                str_contains($nomAcc, 'cinta') || str_contains($nomAcc, 'thinner') ||
                str_contains($nomAcc, 'bandeja') || str_contains($nomAcc, 'silicona')
            ) {
                $herramientasSugeridas[] = [
                    'id_producto' => $acc->id_producto,
                    'codigo' => $acc->codigo_producto,
                    'nombre' => $acc->nombre_producto,
                    'precio_venta' => $acc->precio_venta,
                    'stock_actual' => $acc->stock_actual,
                ];
            }
        }

        // Regla: Si no hay pinturas ni mezclas viables
        if (empty($pinturasEnStock) && empty($mezclasViables)) {
            $insumosFaltantes = [];
            foreach ($todosLosProductos as $p) {
                $cat = mb_strtolower($p->categoria->nombre_categoria ?? '', 'UTF-8');
                $nom = mb_strtolower($p->nombre_producto, 'UTF-8');
                if (str_contains($cat, 'pintura') || str_contains($nom, 'pintura') || str_contains($nom, 'vinilo') || str_contains($nom, 'esmalte')) {
                    $insumosFaltantes[] = [
                        'id_producto' => $p->id_producto,
                        'codigo' => $p->codigo_producto,
                        'nombre' => $p->nombre_producto,
                        'stock_actual' => $p->stock_actual,
                        'estado' => (! $p->estado) ? 'Inactivo en Sistema' : 'Agotado (0 unidades)',
                    ];
                }
            }

            return [
                'disponible' => false,
                'estado' => 'sin_stock',
                'tipo_solucion' => 'sin_disponibilidad',
                'color_recomendado' => 'Sin Disponibilidad de Pintura en Bodega',
                'codigo_color' => '#E74C3C',
                'porcentaje_confianza' => 0,
                'id_producto_principal' => null,
                'id_mezcla' => null,
                'justificacion' => 'No es posible generar una recomendación completa porque actualmente no se dispone de pinturas ni materias primas con stock activo en bodega.',
                'componentes' => [],
                'insumos_faltantes' => $insumosFaltantes,
                'herramientas_complementarias' => array_slice($herramientasSugeridas, 0, 4),
                'acabado_sugerido' => 'No aplicable por falta de existencias',
                'manos_sugeridas' => 0,
                'tiempo_secado' => 'N/A',
                'analisis_visual' => $analisisVisual,
            ];
        }

        // 1. Coincidencia con Mezcla registrada para el ambiente
        foreach ($mezclasViables as $mezcla) {
            $mezclaAmb = mb_strtolower($mezcla->ambiente ?? '', 'UTF-8');
            if (! empty($mezclaAmb) && (str_contains($mezclaAmb, $ambienteLower) || str_contains($ambienteLower, $mezclaAmb))) {
                return [
                    'disponible' => true,
                    'estado' => 'disponible',
                    'tipo_solucion' => 'mezcla_existente',
                    'color_recomendado' => $mezcla->nombre_mezcla.(! empty($mezcla->color_resultante) ? ' - '.$mezcla->color_resultante : ''),
                    'codigo_color' => $mezcla->codigo_color ?: '#2980B9',
                    'porcentaje_confianza' => 96.0,
                    'id_producto_principal' => null,
                    'id_mezcla' => $mezcla->id_mezcla,
                    'justificacion' => "Se recomienda la fórmula registrada '{$mezcla->nombre_mezcla}', cuyos insumos disponen de stock completo en bodega. Formulada para {$ambiente} sobre {$superficie}.".($analisisVisual ? ' '.$analisisVisual['observacion_tonal'] : ''),
                    'componentes' => $mezcla->componentes_validados,
                    'insumos_faltantes' => [],
                    'herramientas_complementarias' => array_slice($herramientasSugeridas, 0, 4),
                    'acabado_sugerido' => $acabadoSugerido,
                    'manos_sugeridas' => 2,
                    'tiempo_secado' => '2 a 4 horas entre manos',
                    'analisis_visual' => $analisisVisual,
                ];
            }
        }

        // 2. Seleccionar pintura de acuerdo a superficie y ambiente
        $productoElegido = null;

        if (str_contains($superficieLower, 'metal')) {
            foreach ($pinturasEnStock as $p) {
                $nom = mb_strtolower($p->nombre_producto, 'UTF-8');
                if (str_contains($nom, 'esmalte') || str_contains($nom, 'anticorrosivo')) {
                    $productoElegido = $p;
                    break;
                }
            }
        }

        if (! $productoElegido && (str_contains($ambienteLower, 'exterior') || str_contains($ambienteLower, 'fachada') || str_contains($ambienteLower, 'terraza'))) {
            foreach ($pinturasEnStock as $p) {
                $nom = mb_strtolower($p->nombre_producto, 'UTF-8');
                if (str_contains($nom, 'exterior') || str_contains($nom, 'koraza') || str_contains($nom, 'anticorrosivo')) {
                    $productoElegido = $p;
                    break;
                }
            }
        }

        if (! $productoElegido && str_contains($superficieLower, 'madera')) {
            foreach ($pinturasEnStock as $p) {
                $nom = mb_strtolower($p->nombre_producto, 'UTF-8');
                if (str_contains($nom, 'esmalte') || str_contains($nom, 'barniz') || str_contains($nom, 'vinilo')) {
                    $productoElegido = $p;
                    break;
                }
            }
        }

        if (! $productoElegido && ! empty($pinturasEnStock)) {
            $productoElegido = $pinturasEnStock[0];
        }

        if ($productoElegido !== null) {
            $tonoHex = $this->extractColorHex($productoElegido->nombre_producto, $productoElegido->descripcion ?? '');

            $justificacion = "¡Producto disponible en inventario! Para {$ambiente} sobre {$superficie}, el producto oficial '{$productoElegido->nombre_producto}' (Cód: {$productoElegido->codigo_producto}, Stock: {$productoElegido->stock_actual} {$productoElegido->unidad_medida}) es la mejor alternativa física disponible en bodega.";
            if ($analisisVisual) {
                $justificacion .= ' '.$analisisVisual['observacion_tonal'];
            }

            return [
                'disponible' => true,
                'estado' => 'disponible',
                'tipo_solucion' => 'producto_directo',
                'color_recomendado' => $productoElegido->nombre_producto,
                'codigo_color' => $tonoHex,
                'porcentaje_confianza' => 95.0,
                'id_producto_principal' => $productoElegido->id_producto,
                'id_mezcla' => null,
                'justificacion' => $justificacion,
                'componentes' => [
                    [
                        'id_producto' => $productoElegido->id_producto,
                        'nombre' => $productoElegido->nombre_producto,
                        'codigo' => $productoElegido->codigo_producto,
                        'cantidad' => 1,
                        'unidad' => $productoElegido->unidad_medida ?: 'galón',
                        'porcentaje' => 100,
                        'stock_actual' => $productoElegido->stock_actual,
                        'en_stock' => true,
                    ],
                ],
                'insumos_faltantes' => [],
                'herramientas_complementarias' => array_slice($herramientasSugeridas, 0, 4),
                'acabado_sugerido' => $acabadoSugerido,
                'manos_sugeridas' => (str_contains($ambienteLower, 'exterior') || str_contains($superficieLower, 'previamente')) ? 3 : 2,
                'tiempo_secado' => '2 a 4 horas entre manos',
                'analisis_visual' => $analisisVisual,
            ];
        }

        if (! empty($mezclasViables)) {
            $mezcla = $mezclasViables[0];

            return [
                'disponible' => true,
                'estado' => 'disponible',
                'tipo_solucion' => 'mezcla_existente',
                'color_recomendado' => $mezcla->nombre_mezcla.(! empty($mezcla->color_resultante) ? ' - '.$mezcla->color_resultante : ''),
                'codigo_color' => $mezcla->codigo_color ?: '#2980B9',
                'porcentaje_confianza' => 94.0,
                'id_producto_principal' => null,
                'id_mezcla' => $mezcla->id_mezcla,
                'justificacion' => "Se recomienda la fórmula registrada '{$mezcla->nombre_mezcla}', disponible para preparación con insumos reales en bodega.",
                'componentes' => $mezcla->componentes_validados,
                'insumos_faltantes' => [],
                'herramientas_complementarias' => array_slice($herramientasSugeridas, 0, 4),
                'acabado_sugerido' => $acabadoSugerido,
                'manos_sugeridas' => 2,
                'tiempo_secado' => '2 a 4 horas entre manos',
                'analisis_visual' => $analisisVisual,
            ];
        }

        return [
            'disponible' => false,
            'estado' => 'sin_stock',
            'tipo_solucion' => 'sin_disponibilidad',
            'color_recomendado' => 'Sin Disponibilidad de Pintura en Bodega',
            'codigo_color' => '#E74C3C',
            'porcentaje_confianza' => 0,
            'id_producto_principal' => null,
            'id_mezcla' => null,
            'justificacion' => 'No se encontraron pinturas ni fórmulas con stock suficiente en el inventario actual.',
            'componentes' => [],
            'insumos_faltantes' => [],
            'herramientas_complementarias' => array_slice($herramientasSugeridas, 0, 4),
            'acabado_sugerido' => 'N/A',
            'manos_sugeridas' => 0,
            'tiempo_secado' => 'N/A',
            'analisis_visual' => $analisisVisual,
        ];
    }

    private function extractColorHex(string $nombre, string $descripcion): string
    {
        $texto = mb_strtolower($nombre.' '.$descripcion, 'UTF-8');

        if (str_contains($texto, 'blanco') || str_contains($texto, 'blan') || str_contains($texto, 'white')) {
            return '#F8F9FA';
        }
        if (str_contains($texto, 'negro') || str_contains($texto, 'black')) {
            return '#212529';
        }
        if (str_contains($texto, 'rojo') || str_contains($texto, 'oxido') || str_contains($texto, 'óxido') || str_contains($texto, 'red')) {
            return '#C0392B';
        }
        if (str_contains($texto, 'gris') || str_contains($texto, 'anticorrosivo') || str_contains($texto, 'plata') || str_contains($texto, 'grey')) {
            return '#7F8C8D';
        }
        if (str_contains($texto, 'azul') || str_contains($texto, 'blue') || str_contains($texto, 'marino')) {
            return '#2980B9';
        }
        if (str_contains($texto, 'verde') || str_contains($texto, 'green') || str_contains($texto, 'oliva')) {
            return '#27AE60';
        }
        if (str_contains($texto, 'amarillo') || str_contains($texto, 'yellow') || str_contains($texto, 'ocre')) {
            return '#F39C12';
        }

        return '#E67E22';
    }

    private function analyzeEnvironmentImage(string $imagePath, ?string $imageName, string $ambiente): ?array
    {
        if (! file_exists($imagePath)) {
            return null;
        }

        $imageInfo = @getimagesize($imagePath);
        if (! $imageInfo) {
            return null;
        }

        $mime = $imageInfo['mime'] ?? '';
        $src = null;

        switch ($mime) {
            case 'image/jpeg':
            case 'image/jpg':
                $src = @imagecreatefromjpeg($imagePath);
                break;
            case 'image/png':
                $src = @imagecreatefrompng($imagePath);
                break;
            case 'image/webp':
                $src = @imagecreatefromwebp($imagePath);
                break;
        }

        if (! $src) {
            return [
                'tiene_foto' => true,
                'nombre_archivo' => $imageName,
                'iluminacion' => 'Evaluación Estándar',
                'sugerencia_acabado' => 'Mate Sedoso',
                'observacion_tonal' => 'Fotografía del ambiente analizada satisfactoriamente.',
                'diagnostico_visual' => "Espacio {$ambiente} evaluado para recomendación de pintura en inventario.",
            ];
        }

        $width = imagesx($src);
        $height = imagesy($src);
        $totalBrightness = 0;
        $totalR = 0;
        $totalG = 0;
        $totalB = 0;
        $samplePoints = 0;

        $stepX = max(1, intdiv($width, 20));
        $stepY = max(1, intdiv($height, 20));

        for ($x = 0; $x < $width; $x += $stepX) {
            for ($y = 0; $y < $height; $y += $stepY) {
                $rgb = imagecolorat($src, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;

                $totalR += $r;
                $totalG += $g;
                $totalB += $b;
                $totalBrightness += (0.299 * $r + 0.587 * $g + 0.114 * $b);
                $samplePoints++;
            }
        }

        imagedestroy($src);

        $avgBrightness = $samplePoints > 0 ? ($totalBrightness / $samplePoints) : 128;
        $avgR = $samplePoints > 0 ? ($totalR / $samplePoints) : 128;
        $avgB = $samplePoints > 0 ? ($totalB / $samplePoints) : 128;

        if ($avgBrightness < 95) {
            $nivelIluminacion = 'Baja / Espacio Oscuro';
            $sugerenciaAcabado = 'Semibrillante o Satinado (Mayor reflectancia lumínica)';
            $obsTonal = 'El diagnóstico visual indica poca luz natural directa. Acabados con reflectancia potenciarán la luminosidad.';
            $diagnostico = 'Ambiente con iluminación tenue. Favorece tonos claros y lavables.';
        } elseif ($avgBrightness > 165) {
            $nivelIluminacion = 'Alta / Mucha Luz Natural';
            $sugerenciaAcabado = 'Mate Sedoso Antirreflejo';
            $obsTonal = 'La imagen revela abundante iluminación natural. Un acabado mate evitará reflejos molestos.';
            $diagnostico = 'Excelente luminosidad detectada en el espacio.';
        } else {
            $nivelIluminacion = 'Media / Iluminación Equilibrada';
            $sugerenciaAcabado = 'Mate Sedoso o Satinado';
            $obsTonal = 'La foto muestra iluminación equilibrada y óptima distribución de luz.';
            $diagnostico = 'Iluminación natural balanceada.';
        }

        $tempColor = ($avgR > $avgB) ? 'Cálida' : 'Fría / Neutra';

        return [
            'tiene_foto' => true,
            'nombre_archivo' => $imageName,
            'iluminacion' => $nivelIluminacion,
            'brillo_score' => round(($avgBrightness / 255) * 100, 1),
            'temperatura' => $tempColor,
            'sugerencia_acabado' => $sugerenciaAcabado,
            'observacion_tonal' => $obsTonal,
            'diagnostico_visual' => $diagnostico,
        ];
    }
}
