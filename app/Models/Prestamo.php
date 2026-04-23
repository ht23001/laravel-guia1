<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\DetallePrestamo;

class Prestamo extends Model
{

    protected $fillable = [
        'id_usuario',
        'fecha_prestamo',
        'fecha_devolucion'
    ];

    // Relación: Un préstamo pertenece a un Usuario
    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    // Relación: Un préstamo puede tener muchos detalles (libros asociados)
    public function detalles()
    {
        return $this->hasMany(DetallePrestamo::class, 'id_prestamo');
    }
}
