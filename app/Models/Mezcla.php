<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mezcla extends Model
{
    protected $table = 'mezclas';

    protected $primaryKey = 'id_mezcla';

    public $timestamps = false;

    const CREATED_AT = 'fecha_creacion';

    protected $fillable = [
        'id_usuario',
        'nombre_mezcla',
        'color_resultante',
        'codigo_color',
        'descripcion',
        'ambiente',
        'cantidad_total',
        'unidad_medida',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'fecha_creacion' => 'datetime',
            'cantidad_total' => 'decimal:2',
            'estado' => 'boolean',
        ];
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_usuario');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleMezcla::class, 'id_mezcla', 'id_mezcla');
    }
}
