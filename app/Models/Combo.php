<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Combo extends Model
{
    use HasFactory;

    protected $table = 'combos';
    protected $primaryKey = 'id_combo';

    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'imagen',
        'estado',
    ];

    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'combo_productos', 'id_combo', 'id_producto');
    }
}
