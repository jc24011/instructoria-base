<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    protected $table = 'libros';

    protected $fillable = ['titulo', 'año_publicacion', 'id_categoria'];

    // Relación N:1 — Un libro pertenece a una categoría
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria');
    }

    // Relación N:N — Un libro puede tener muchos autores
    public function autores()
    {
        return $this->belongsToMany(Autor::class, 'libro_autor', 'id_libro', 'id_autor');
    }

    // Relación 1:N — Un libro puede aparecer en muchos detalles de préstamo
    public function detallesPrestamo()
    {
        return $this->hasMany(DetallePrestamo::class, 'id_libro');
    }
}
