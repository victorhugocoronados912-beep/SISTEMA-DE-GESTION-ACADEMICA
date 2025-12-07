<?php

namespace App\Http\Controllers;

use App\Models\Docente;
use App\Models\Carrera;
use App\Models\Materia;
use Illuminate\Http\Request;

class DocenteController extends Controller
{
    public function index()
    {
        $docentes = Docente::with(['carrera','materia'])->orderBy('id','asc')->paginate(10);
        return view('docentes.index', compact('docentes'));
    }

    public function create()
    {
        $carreras = Carrera::orderBy('nombre')->get();
        $materias = Materia::orderBy('nombre')->get();
        return view('docentes.create', compact('carreras','materias'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'ci' => 'required|string|max:20',
            'profesion' => 'required|string|max:255',
            'carrera_id' => 'required|exists:carreras,id',
            'materia_id' => 'required|exists:materias,id',
        ]);

        Docente::create($data);

        return redirect()->route('docentes.index')->with('success','Docente creado correctamente.');
    }

    public function edit(Docente $docente)
    {
        $carreras = Carrera::orderBy('nombre')->get();
        $materias = Materia::orderBy('nombre')->get();
        return view('docentes.edit', compact('docente','carreras','materias'));
    }

    public function update(Request $request, Docente $docente)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'ci' => 'required|string|max:20',
            'profesion' => 'required|string|max:255',
            'carrera_id' => 'required|exists:carreras,id',
            'materia_id' => 'required|exists:materias,id',
        ]);

        $docente->update($data);

        return redirect()->route('docentes.index')->with('success','Docente actualizado correctamente.');
    }

    public function destroy(Docente $docente)
    {
        $docente->delete();
        return redirect()->route('docentes.index')->with('success','Docente eliminado correctamente.');
    }
}
