@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-center fw-bold mb-0">Listado de Materias</h2>
        <a href="{{ route('home') }}" class="btn btn-secondary">
            <i class="fas fa-home me-1"></i> Volver al Home
        </a>
    </div>

    <a href="{{ route('materias.create') }}" class="btn btn-primary mb-3">
        + Nueva Materia
    </a>

    <div class="card shadow-lg border-0">
        <div class="card-body">

            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Carrera</th>
                        <th>Semestre</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($materias as $mat)
                    <tr>
                        <td>{{ $mat->id }}</td>
                        <td>{{ $mat->nombre }}</td>
                        <td>{{ $mat->carrera->nombre ?? 'Sin asignar' }}</td>
                        <td>{{ $mat->semestre }}</td>

                        <td class="text-center">
                            <a href="{{ route('materias.edit', $mat->id) }}" class="btn btn-warning btn-sm">
                                Editar
                            </a>

                            <form action="{{ route('materias.destroy', $mat->id) }}" 
                                  method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('¿Eliminar materia?')">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">No hay materias registradas</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $materias->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
