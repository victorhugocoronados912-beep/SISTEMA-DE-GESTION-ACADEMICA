<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use App\Models\Carrera;
use App\Models\Materia;
use Illuminate\Http\Request;

class EstudianteController extends Controller
{
    public function index()
    {
        $estudiantes = Estudiante::with(['carrera','materia'])->orderBy('id','asc')->paginate(10);
        return view('estudiantes.index', compact('estudiantes'));
    }

    public function create()
    {
        $carreras = Carrera::orderBy('nombre')->get();
        $materias = Materia::orderBy('nombre')->get();
        return view('estudiantes.create', compact('carreras','materias'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'ci' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'carrera_id' => 'required|exists:carreras,id',
            'materia_id' => 'required|exists:materias,id',
        ]);

        Estudiante::create($data);

        return redirect()->route('estudiantes.index')->with('success','Estudiante creado correctamente.');
    }

    public function edit(Estudiante $estudiante)
    {
        $carreras = Carrera::orderBy('nombre')->get();
        $materias = Materia::orderBy('nombre')->get();
        return view('estudiantes.edit', compact('estudiante','carreras','materias'));
    }

    public function update(Request $request, Estudiante $estudiante)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'ci' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'carrera_id' => 'required|exists:carreras,id',
            'materia_id' => 'required|exists:materias,id',
        ]);

        $estudiante->update($data);

        return redirect()->route('estudiantes.index')->with('success','Estudiante actualizado correctamente.');
    }

    public function destroy(Estudiante $estudiante)
    {
        $estudiante->delete();
        return redirect()->route('estudiantes.index')->with('success','Estudiante eliminado correctamente.');
    }
}
