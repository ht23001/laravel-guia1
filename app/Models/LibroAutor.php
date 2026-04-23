<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Libro;
use App\Models\Autor;

class LibroAutor extends Model
{
    protected $table = 'libro_autor';
    protected $primaryKey = 'id_libro_autor';
    protected $fillable = ['id_libro', 'id_autor'];

    // En app/Models/LibroAutor.php
    public function libro()
    {
        return $this->belongsTo(Libro::class, 'id_libro');
    }

    public function autor()
    {
        return $this->belongsTo(Autor::class, 'id_autor');
    }
}
