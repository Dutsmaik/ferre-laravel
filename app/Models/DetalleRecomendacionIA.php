<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleRecomendacionIA extends Model
{
    protected $table = 'detalle_recomendacion_ia';

    protected $primaryKey = 'id_detalle_recomendacion';

    public $timestamps = false;

    protected $fillable = [
        'id_recomendacion',
        'id_mezcla',
        'id_producto',
        'porcentaje_confianza',
        'justificacion',
    ];

    protected function casts(): array
    {
        return [
            'porcentaje_confianza' => 'decimal:2',
        ];
    }

    public function recomendacion()
    {
        return $this->belongsTo(RecomendacionIA::class, 'id_recomendacion', 'id_recomendacion');
    }

    public function mezcla()
    {
        return $this->belongsTo(Mezcla::class, 'id_mezcla', 'id_mezcla');
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'id_producto', 'id_producto');
    }
}
