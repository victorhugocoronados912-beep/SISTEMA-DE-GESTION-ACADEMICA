<?php

namespace App\Http\Controllers;

use App\Models\Carrera;
use Illuminate\Http\Request;

class CarreraController extends Controller
{
    public function index()
    {
        $carreras = Carrera::orderBy('id','asc')->paginate(10); // <-- orden ascendente
        return view('carreras.index', compact('carreras'));
    }

    public function create()
    {
        return view('carreras.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'duracion' => 'nullable|string|max:100',
            'descripcion' => 'nullable|string',
        ]);

        Carrera::create($data);

        return redirect()->route('carreras.index')->with('success','Carrera creada correctamente.');
    }

    public function show(Carrera $carrera)
    {
        return view('carreras.show', compact('carrera'));
    }

    public function edit(Carrera $carrera)
    {
        return view('carreras.edit', compact('carrera'));
    }

    public function update(Request $request, Carrera $carrera)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'duracion' => 'nullable|string|max:100',
            'descripcion' => 'nullable|string',
        ]);

        $carrera->update($data);

        return redirect()->route('carreras.index')->with('success','Carrera actualizada correctamente.');
    }

    public function destroy(Carrera $carrera)
    {
        $carrera->delete();
        return redirect()->route('carreras.index')->with('success','Carrera eliminada correctamente.');
    }
}
