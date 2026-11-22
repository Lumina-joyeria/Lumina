<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Usuario extends Authenticatable
{
    protected $table = 'usuarios';
    
    protected $authPasswordName = 'contrasena';
    
    public $timestamps = false;
    
    protected $fillable = [
        'nombre', 'correo', 'contrasena', 'id_rol',
    ];

    protected $hidden = ['contrasena', 'remember_token'];

    public function cliente(): HasOne
    {
        return $this->hasOne(Cliente::class, 'id_usuario', 'id');
    }

    public function esCliente(): bool
    {
        return $this->rol?->nombre === 'Cliente';
    }
    
    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'id_rol', 'id');
    }
}
