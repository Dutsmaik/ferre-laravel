<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecomendacionIA extends Model
{
    protected $table = 'recomendaciones_ia';

    protected $primaryKey = 'id_recomendacion';

    public $timestamps = false;

    const CREATED_AT = 'fecha_recomendacion';

    protected $fillable = [
        'id_usuario',
        'ambiente',
        'color_deseado',
        'descripcion_necesidad',
        'foto_ambiente',
        'resultado_ia',
    ];

    protected function casts(): array
    {
        return [
            'fecha_recomendacion' => 'datetime',
        ];
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_usuario');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleRecomendacionIA::class, 'id_recomendacion', 'id_recomendacion');
    }

    public function getResultadoDecodedAttribute(): array
    {
        return json_decode($this->resultado_ia ?? '[]', true) ?: [];
    }
}
