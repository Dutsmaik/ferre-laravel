<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'usuarios';

    protected $primaryKey = 'id_usuario';

    public $timestamps = false;

    const CREATED_AT = 'fecha_creacion';

    const UPDATED_AT = 'updated_at';

    protected $fillable = [
        'id_rol',
        'nombre_completo',
        'correo',
        'password',
        'telefono',
        'direccion',
        'estado',
        'ultima_sesion',
        'remember_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'fecha_creacion' => 'datetime',
            'ultima_sesion' => 'datetime',
            'estado' => 'boolean',
        ];
    }

    // Accessors for Laravel Auth compatibility
    public function getNameAttribute(): string
    {
        return $this->nombre_completo ?? '';
    }

    public function setNameAttribute(string $value): void
    {
        $this->attributes['nombre_completo'] = $value;
    }

    public function getEmailAttribute(): string
    {
        return $this->correo ?? '';
    }

    public function setEmailAttribute(string $value): void
    {
        $this->attributes['correo'] = $value;
    }

    public function getAuthIdentifierName()
    {
        return 'id_usuario';
    }

    public function getAuthPassword()
    {
        return $this->password;
    }

    public function rol()
    {
        return $this->belongsTo(Rol::class, 'id_rol', 'id_rol');
    }

    public function ventas()
    {
        return $this->hasMany(Venta::class, 'id_usuario', 'id_usuario');
    }

    public function movimientos()
    {
        return $this->hasMany(MovimientoInventario::class, 'id_usuario', 'id_usuario');
    }

    public function mezclas()
    {
        return $this->hasMany(Mezcla::class, 'id_usuario', 'id_usuario');
    }

    public function recomendaciones()
    {
        return $this->hasMany(RecomendacionIA::class, 'id_usuario', 'id_usuario');
    }

    public function isAdmin(): bool
    {
        return (int) $this->id_rol === 1;
    }

    public function isTrabajador(): bool
    {
        return (int) $this->id_rol === 2;
    }

    public function getRoleNameAttribute(): string
    {
        if ($this->id_rol === 1) {
            return 'Administrador';
        }
        if ($this->id_rol === 2) {
            return 'Trabajador';
        }

        return $this->rol->nombre_rol ?? 'Usuario';
    }
}
