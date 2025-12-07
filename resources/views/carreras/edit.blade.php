@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h2 class="mb-4 text-center fw-bold">Editar Carrera</h2>

    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white fw-bold">
            Modificar datos de la carrera
        </div>

        <div class="card-body">
            <form action="{{ route('carreras.update', $carrera->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- NOMBRE --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Nombre de la Carrera:</label>
                    <input type="text" 
                           name="nombre" 
                           class="form-control @error('nombre') is-invalid @enderror"
                           value="{{ old('nombre', $carrera->nombre) }}">

                    @error('nombre')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- DURACIÓN --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Duración (semestres):</label>
                    <input type="number" 
                           name="duracion" 
                           class="form-control @error('duracion') is-invalid @enderror"
                           value="{{ old('duracion', $carrera->duracion) }}">

                    @error('duracion')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- DESCRIPCIÓN --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Descripción:</label>
                    <textarea name="descripcion" 
                              class="form-control @error('descripcion') is-invalid @enderror" 
                              rows="4">{{ old('descripcion', $carrera->descripcion) }}</textarea>

                    @error('descripcion')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- BOTONES --}}
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('carreras.index') }}" class="btn btn-secondary px-4">
                        Cancelar
                    </a>

                    <button type="submit" class="btn btn-success px-4">
                        Guardar Cambios
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
