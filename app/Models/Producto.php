<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_producto';

    protected $fillable = ['nombre', 'precio', 'imagen', 'categoria', 'tag'];

    public function combos()
    {
        return $this->belongsToMany(Combo::class, 'combo_productos', 'id_producto', 'id_combo');
    }
}
