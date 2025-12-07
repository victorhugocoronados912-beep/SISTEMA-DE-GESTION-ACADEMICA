@extends('layouts.app')

@section('content')
<div class="container mt-5">

    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white">
            <h4 class="fw-bold">Detalles del Docente</h4>
        </div>

        <div class="card-body">
            <p><strong>Nombre:</strong> {{ $docente->nombre }}</p>
            <p><strong>Apellido:</strong> {{ $docente->apellido }}</p>
            <p><strong>CI:</strong> {{ $docente->ci }}</p>
            <p><strong>Profesión:</strong> {{ $docente->profesion }}</p>
            <p><strong>Carrera:</strong> {{ $docente->carrera->nombre ?? 'Sin asignar' }}</p>
            <p><strong>Materia:</strong> {{ $docente->materia->nombre ?? 'Sin asignar' }} (Sem: {{ $docente->materia->semestre ?? '-' }})</p>

            <a href="{{ route('docentes.index') }}" class="btn btn-secondary mt-3">Volver</a>
        </div>
    </div>
</div>
@endsection
