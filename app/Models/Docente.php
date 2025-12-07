<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Docente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre','apellido','ci','profesion','carrera_id','materia_id'
    ];

    public function carrera() {
        return $this->belongsTo(Carrera::class);
    }

    public function materia() {
        return $this->belongsTo(Materia::class);
    }
}
