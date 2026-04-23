<?php

namespace App\Models;


use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\Prestamo;


class User extends Authenticatable
{

    protected $table = "usuarios";   // indicando que la tabla se va a llamar usuarios.

    protected $fillable = ['nombre', 'email', 'telefono'];

// incador de relacion entre usuario y prestamo.
    public function prestamos()
{
    // "Este usuario tiene muchos Préstamos usando la llave id_usuario"
    return $this->hasMany(Prestamo::class, 'id_usuario');
}

}
