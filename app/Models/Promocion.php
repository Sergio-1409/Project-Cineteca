<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promocion extends Model
{
    use HasFactory;

    protected $table = 'promociones';
    protected $primaryKey = 'id_promocion';
    public $timestamps = true;

    // Si quieres asignación masiva para estos campos:
    protected $fillable = [
        'nombre',
        'descripcion',
        'imagen',
        'descuento',
        'fecha_inicio',
        'fecha_fin',
        'estado'
    ];
}
