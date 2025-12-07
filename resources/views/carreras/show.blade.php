@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detalle Carrera</h1>

    <div class="card">
        <div class="card-body">
            <h4>{{ $carrera->nombre }}</h4>
            <p><strong>Duración:</strong> {{ $carrera->duracion }}</p>
            <p>{{ $carrera->descripcion }}</p>
            <a href="{{ route('carreras.index') }}" class="btn btn-secondary">Volver</a>
        </div>
    </div>
</div>
@endsection
