<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetallePrestamo extends Model
{
    protected $table = 'detalle_prestamo';

    protected $fillable = ['id_prestamo', 'id_libro'];

    // Relación N:1 — Un detalle pertenece a un préstamo
    public function prestamo()
    {
        return $this->belongsTo(Prestamo::class, 'id_prestamo');
    }

    // Relación N:1 — Un detalle pertenece a un libro
    public function libro()
    {
        return $this->belongsTo(Libro::class, 'id_libro');
    }
}
