@extends('layouts.app')

@section('content')
<div class="container mt-5">

    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white">
            <h4 class="fw-bold">Detalles del Estudiante</h4>
        </div>

        <div class="card-body">
            <p><strong>Nombre:</strong> {{ $estudiante->nombre }}</p>
            <p><strong>Apellido:</strong> {{ $estudiante->apellido }}</p>
            <p><strong>CI:</strong> {{ $estudiante->ci }}</p>
            <p><strong>Email:</strong> {{ $estudiante->email }}</p>
            <p><strong>Carrera:</strong> {{ $estudiante->carrera->nombre ?? 'Sin asignar' }}</p>
            <p><strong>Materia:</strong> {{ $estudiante->materia->nombre ?? 'Sin asignar' }} (Sem: {{ $estudiante->materia->semestre ?? '-' }})</p>

            <a href="{{ route('estudiantes.index') }}" class="btn btn-secondary mt-3">Volver</a>
        </div>
    </div>
</div>
@endsection
