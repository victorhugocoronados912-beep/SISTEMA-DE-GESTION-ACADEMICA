@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h2 class="text-center fw-bold mb-4">Editar Estudiante</h2>

    <div class="card shadow-lg border-0">
        <div class="card-body">

            <form action="{{ route('estudiantes.update', $estudiante->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="fw-bold">Nombre:</label>
                    <input type="text" name="nombre" class="form-control"
                           value="{{ $estudiante->nombre }}" required>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Apellido:</label>
                    <input type="text" name="apellido" class="form-control"
                           value="{{ $estudiante->apellido }}" required>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">CI:</label>
                    <input type="text" name="ci" class="form-control"
                           value="{{ $estudiante->ci }}" required>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Email:</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ $estudiante->email }}" required>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Carrera:</label>
                    <select name="carrera_id" class="form-control" required>
                        @foreach($carreras as $car)
                        <option value="{{ $car->id }}" 
                                {{ $car->id == $estudiante->carrera_id ? 'selected' : '' }}>
                            {{ $car->nombre }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Materia:</label>
                    <select name="materia_id" class="form-control" required>
                        @foreach($materias as $mat)
                        <option value="{{ $mat->id }}" 
                                {{ $mat->id == $estudiante->materia_id ? 'selected' : '' }}>
                            {{ $mat->nombre }} (Sem: {{ $mat->semestre }})
                        </option>
                        @endforeach
                    </select>
                </div>

                <button class="btn btn-success w-100">Actualizar</button>

            </form>

        </div>
    </div>
</div>
@endsection
