@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h2 class="text-center fw-bold mb-4">Editar Materia</h2>

    <div class="card shadow-lg border-0">
        <div class="card-body">

            <form action="{{ route('materias.update', $materia->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="fw-bold">Nombre de la materia:</label>
                    <input type="text" name="nombre" class="form-control"
                           value="{{ $materia->nombre }}" required>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Carrera:</label>
                    <select name="carrera_id" class="form-control">
                        @foreach($carreras as $car)
                        <option value="{{ $car->id }}"
                                {{ $car->id == $materia->carrera_id ? 'selected' : '' }}>
                            {{ $car->nombre }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Semestre:</label>
                    <input type="number" name="semestre" class="form-control"
                           value="{{ $materia->semestre }}" min="1" required>
                </div>

                <button class="btn btn-success w-100">Actualizar</button>

            </form>

        </div>
    </div>
</div>
@endsection
