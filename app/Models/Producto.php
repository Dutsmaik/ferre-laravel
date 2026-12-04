<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';

    protected $primaryKey = 'id_producto';

    public $timestamps = false;

    const CREATED_AT = 'fecha_creacion';

    protected $fillable = [
        'id_categoria',
        'codigo_producto',
        'nombre_producto',
        'descripcion',
        'imagen',
        'marca',
        'unidad_medida',
        'precio_compra',
        'precio_venta',
        'stock_actual',
        'stock_minimo',
        'estado',
        'ubicacion',
    ];

    protected $appends = [
        'imagen_url',
        'stock_status',
    ];

    protected function casts(): array
    {
        return [
            'fecha_creacion' => 'datetime',
            'precio_compra' => 'decimal:2',
            'precio_venta' => 'decimal:2',
            'stock_actual' => 'integer',
            'stock_minimo' => 'integer',
            'estado' => 'boolean',
        ];
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria', 'id_categoria');
    }

    public function movimientos()
    {
        return $this->hasMany(MovimientoInventario::class, 'id_producto', 'id_producto');
    }

    public function detalleVentas()
    {
        return $this->hasMany(DetalleVenta::class, 'id_producto', 'id_producto');
    }

    public function detalleMezclas()
    {
        return $this->hasMany(DetalleMezcla::class, 'id_producto', 'id_producto');
    }

    public function scopeActivos($query)
    {
        return $query->where('estado', 1);
    }

    public function scopeBajoStock($query)
    {
        return $query->whereColumn('stock_actual', '<=', 'stock_minimo');
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->stock_actual <= 0) {
            return 'agotado';
        }
        if ($this->stock_actual <= $this->stock_minimo) {
            return 'bajo';
        }

        return 'disponible';
    }

    public function getStockBadgeClassAttribute(): string
    {
        return match ($this->stock_status) {
            'agotado' => 'bg-red-100 text-red-800 border-red-200',
            'bajo' => 'bg-amber-100 text-amber-800 border-amber-200',
            default => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        };
    }

    public function getImagenUrlAttribute(): ?string
    {
        if (empty($this->imagen)) {
            return null;
        }

        if (str_starts_with($this->imagen, 'http://') || str_starts_with($this->imagen, 'https://')) {
            return $this->imagen;
        }

        if (str_starts_with($this->imagen, 'uploads/')) {
            return asset($this->imagen);
        }

        if (file_exists(public_path('uploads/productos/'.$this->imagen))) {
            return asset('uploads/productos/'.$this->imagen);
        }

        return asset('storage/'.$this->imagen);
    }
}
