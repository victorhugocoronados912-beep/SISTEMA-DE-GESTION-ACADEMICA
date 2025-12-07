@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Listado de Carreras</h2>
        <a href="{{ route('home') }}" class="btn btn-secondary">
            <i class="fas fa-home me-1"></i> Volver al Home
        </a>
    </div>

    <a href="{{ route('carreras.create') }}" class="btn btn-primary mb-3">
        + Agregar Nueva Carrera
    </a>

    <div class="card shadow-sm">
        <div class="card-body">

            @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Duración</th>
                        <th>Descripción</th>
                        <th width="180">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($carreras as $carrera)
                    <tr>
                        <td>{{ $carrera->id }}</td>
                        <td>{{ $carrera->nombre }}</td>
                        <td>{{ $carrera->duracion ?? 'No definido' }}</td>
                        <td>{{ $carrera->descripcion ?? 'Sin descripción' }}</td>
                        <td>
                            <a href="{{ route('carreras.show', $carrera->id) }}" class="btn btn-info btn-sm">Ver</a>
                            <a href="{{ route('carreras.edit', $carrera->id) }}" class="btn btn-warning btn-sm">Editar</a>

                            <form action="{{ route('carreras.destroy', $carrera->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar carrera?');">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">No hay carreras registradas.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $carreras->links() }}

        </div>
    </div>

</div>
@endsection
