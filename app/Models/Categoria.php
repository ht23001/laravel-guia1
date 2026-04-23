<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Libro;

class Categoria extends Model
{
    protected $primaryKey = 'id_categoria'; // <--- Avisamos que no es 'id'
    protected $fillable = ['nombre'];

    public function libros() {
        return $this->hasMany(Libro::class, 'id_categoria');
    }
}
