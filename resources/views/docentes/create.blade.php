@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h2 class="text-center fw-bold mb-4">Registrar Nuevo Docente</h2>

    <div class="card shadow-lg border-0">
        <div class="card-body">

            <form action="{{ route('docentes.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="fw-bold">Nombre:</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Apellido:</label>
                    <input type="text" name="apellido" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">CI:</label>
                    <input type="text" name="ci" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Profesión:</label>
                    <input type="text" name="profesion" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Carrera:</label>
                    <select name="carrera_id" class="form-control" required>
                        <option value="">Seleccione...</option>
                        @foreach($carreras as $car)
                        <option value="{{ $car->id }}">{{ $car->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Materia:</label>
                    <select name="materia_id" class="form-control" required>
                        <option value="">Seleccione...</option>
                        @foreach($materias as $mat)
                        <option value="{{ $mat->id }}">{{ $mat->nombre }} (Sem: {{ $mat->semestre }})</option>
                        @endforeach
                    </select>
                </div>

                <button class="btn btn-success w-100">Guardar</button>

            </form>

        </div>
    </div>
</div>
@endsection
