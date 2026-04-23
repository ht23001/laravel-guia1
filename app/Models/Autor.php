<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Libro;

class Autor extends Model
{
    protected $table = 'autores';
    // No hace falta declarar primaryKey porque es 'id' por defecto
    protected $fillable = ['nombre'];

    // Relación Muchos a Muchos con Libros
    public function libros()
    {
        return $this->belongsToMany(Libro::class, 'libro_autor', 'id_autor', 'id_libro');
    }
}
