<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table = 'ventas';

    protected $primaryKey = 'id_venta';

    public $timestamps = false;

    const CREATED_AT = 'fecha_venta';

    protected $fillable = [
        'id_usuario',
        'fecha_venta',
        'subtotal',
        'total',
        'estado',
        'metodo_pago',
        'referencia_pago',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'fecha_venta' => 'datetime',
            'subtotal' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_usuario');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleVenta::class, 'id_venta', 'id_venta');
    }

    public function isCompletada(): bool
    {
        return $this->estado === 'completada';
    }

    public function isAnulada(): bool
    {
        return $this->estado === 'anulada';
    }
}
