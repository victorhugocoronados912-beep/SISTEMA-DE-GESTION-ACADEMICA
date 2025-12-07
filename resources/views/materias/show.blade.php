@extends('layouts.app')

@section('content')
<div class="container mt-5">

    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white">
            <h4 class="fw-bold">Detalles de Materia</h4>
        </div>

        <div class="card-body">
            <p><strong>Nombre:</strong> {{ $materia->nombre }}</p>
            <p><strong>Carrera:</strong> {{ $materia->carrera->nombre ?? 'Sin asignar' }}</p>
            <p><strong>Semestre:</strong> {{ $materia->semestre }}</p>

            <a href="{{ route('materias.index') }}" class="btn btn-secondary mt-3">Volver</a>
        </div>
    </div>
</div>
@endsection
