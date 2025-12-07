@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-center fw-bold mb-0">Listado de Estudiantes</h2>
        <a href="{{ route('home') }}" class="btn btn-secondary">
            <i class="fas fa-home me-1"></i> Volver al Home
        </a>
    </div>

    <a href="{{ route('estudiantes.create') }}" class="btn btn-primary mb-3">
        + Nuevo Estudiante
    </a>

    <div class="card shadow-lg border-0">
        <div class="card-body">

            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>CI</th>
                        <th>Email</th>
                        <th>Carrera</th>
                        <th>Materia</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($estudiantes as $est)
                    <tr>
                        <td>{{ $est->id }}</td>
                        <td>{{ $est->nombre }}</td>
                        <td>{{ $est->apellido }}</td>
                        <td>{{ $est->ci }}</td>
                        <td>{{ $est->email }}</td>
                        <td>{{ $est->carrera->nombre ?? 'Sin asignar' }}</td>
                        <td>{{ $est->materia->nombre ?? 'Sin asignar' }}</td>

                        <td class="text-center">
                            <a href="{{ route('estudiantes.edit', $est->id) }}" class="btn btn-warning btn-sm">
                                Editar
                            </a>

                            <form action="{{ route('estudiantes.destroy', $est->id) }}" 
                                  method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('¿Eliminar estudiante?')">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">No hay estudiantes registrados</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $estudiantes->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
