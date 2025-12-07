@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h2 class="text-center fw-bold mb-4">Registrar Nueva Materia</h2>

    <div class="card shadow-lg border-0">
        <div class="card-body">

            <form action="{{ route('materias.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="fw-bold">Nombre de la materia:</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Carrera:</label>
                    <select name="carrera_id" class="form-control">
                        <option value="">Seleccione...</option>
                        @foreach($carreras as $car)
                        <option value="{{ $car->id }}">{{ $car->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Semestre:</label>
                    <input type="number" name="semestre" class="form-control" min="1" required>
                </div>

                <button class="btn btn-success w-100">Guardar</button>

            </form>

        </div>
    </div>
</div>
@endsection
