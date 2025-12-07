@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h3 class="fw-bold mb-3">Registrar Nueva Carrera</h3>

    <div class="card shadow border-0">
        <div class="card-body">

            <form action="{{ route('carreras.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nombre de la Carrera</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>
                <div class="mb-3">
    <label class="form-label">Duración (en semestres)</label>
    <input type="text" name="duracion" class="form-control">
</div>

<div class="mb-3">
    <label class="form-label">Descripción</label>
    <textarea name="descripcion" class="form-control"></textarea>
</div>

                <button type="submit" class="btn btn-success">Guardar</button>
                <a href="{{ route('carreras.index') }}" class="btn btn-secondary">Volver</a>

            </form>

        </div>
    </div>

</div>
@endsection
