<?php

namespace App\Http\Controllers;

use App\Models\Materia;
use App\Models\Carrera;
use Illuminate\Http\Request;

class MateriaController extends Controller
{
    public function index()
    {
        $materias = Materia::with('carrera')->orderBy('id','asc')->paginate(10);
        return view('materias.index', compact('materias'));
    }

    public function create()
    {
        $carreras = Carrera::orderBy('nombre')->get();
        return view('materias.create', compact('carreras'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'semestre' => 'required|string|max:50',
            'carrera_id' => 'required|exists:carreras,id',
        ]);

        Materia::create($data);

        return redirect()->route('materias.index')->with('success','Materia creada correctamente.');
    }

    public function edit(Materia $materia)
    {
        $carreras = Carrera::orderBy('nombre')->get();
        return view('materias.edit', compact('materia','carreras'));
    }

    public function update(Request $request, Materia $materia)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'semestre' => 'required|string|max:50',
            'carrera_id' => 'required|exists:carreras,id',
        ]);

        $materia->update($data);

        return redirect()->route('materias.index')->with('success','Materia actualizada correctamente.');
    }

    public function destroy(Materia $materia)
    {
        $materia->delete();
        return redirect()->route('materias.index')->with('success','Materia eliminada correctamente.');
    }
}
