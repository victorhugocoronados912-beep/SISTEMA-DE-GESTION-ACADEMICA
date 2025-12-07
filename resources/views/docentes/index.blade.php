@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-center fw-bold mb-0">Listado de Docentes</h2>
        <a href="{{ route('home') }}" class="btn btn-secondary">
            <i class="fas fa-home me-1"></i> Volver al Home
        </a>
    </div>

    <a href="{{ route('docentes.create') }}" class="btn btn-primary mb-3">
        + Nuevo Docente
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
                        <th>Profesión</th>
                        <th>Carrera</th>
                        <th>Materia</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($docentes as $doc)
                    <tr>
                        <td>{{ $doc->id }}</td>
                        <td>{{ $doc->nombre }}</td>
                        <td>{{ $doc->apellido }}</td>
                        <td>{{ $doc->ci }}</td>
                        <td>{{ $doc->profesion }}</td>
                        <td>{{ $doc->carrera->nombre ?? 'Sin asignar' }}</td>
                        <td>{{ $doc->materia->nombre ?? 'Sin asignar' }} (Sem: {{ $doc->materia->semestre ?? '-' }})</td>

                        <td class="text-center">
                            <a href="{{ route('docentes.edit', $doc->id) }}" class="btn btn-warning btn-sm">
                                Editar
                            </a>

                            <form action="{{ route('docentes.destroy', $doc->id) }}" 
                                  method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('¿Eliminar docente?')">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">No hay docentes registrados</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $docentes->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
