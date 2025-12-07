<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carrera extends Model
{
    use HasFactory;

    protected $fillable = ['nombre','duracion','descripcion'];

    
public function materias()
{
    return $this->hasMany(Materia::class);
}

public function estudiantes()
{
    return $this->hasMany(Estudiante::class);
}



    public function docentes()
    {
        return $this->hasMany(Docente::class);
    }
}
