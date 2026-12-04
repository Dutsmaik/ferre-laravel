<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleMezcla extends Model
{
    protected $table = 'detalle_mezcla';

    protected $primaryKey = 'id_detalle_mezcla';

    public $timestamps = false;

    protected $fillable = [
        'id_mezcla',
        'id_producto',
        'cantidad',
        'porcentaje',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'cantidad' => 'decimal:2',
            'porcentaje' => 'decimal:2',
        ];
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
