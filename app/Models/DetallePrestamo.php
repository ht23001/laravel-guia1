<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Prestamo;
use App\Models\Libro;

class DetallePrestamo extends Model
{

    protected $table = 'detalle_prestamos';

    protected $primaryKey = 'id_detalle';

    protected $fillable = [
        'id_prestamo',
        'id_libro'
    ];

    // Relación: Un detalle pertenece a un préstamo
    public function prestamo()
    {
        return $this->belongsTo(Prestamo::class, 'id_prestamo');
    }

    // Relación: Un detalle pertenece a un libro
    public function libro()
    {
        return $this->belongsTo(Libro::class, 'id_libro', 'id_libro');
    }
}
