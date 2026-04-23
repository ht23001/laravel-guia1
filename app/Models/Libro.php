<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Categoria;

class Libro extends Model
{
    protected $primaryKey = 'id_libro';
    protected $fillable = ['titulo', 'año_publicacion', 'id_categoria'];

    public function categoria() {
        return $this->belongsTo(Categoria::class, 'id_categoria');
    }
}
