<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mensaje extends Model
{
    protected $table = 'mensajes';

    protected $primaryKey = 'id_mensajes';

    protected $fillable = ['nombre', 'correo', 'telefono', 'tipo_comentario', 'mensaje'];
}
