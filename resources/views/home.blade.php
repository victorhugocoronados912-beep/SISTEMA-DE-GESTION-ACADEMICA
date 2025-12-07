@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="text-center mb-4">
        <h2 class="fw-bold">Panel de Gestión Académica</h2>
        <p class="text-muted">Bienvenido al sistema, selecciona una sección</p>
    </div>

    <div class="row g-4">

        {{-- CARRERAS --}}
        <div class="col-md-3">
            <a href="{{ route('carreras.index') }}" class="text-decoration-none">
                <div class="card shadow border-0 h-100 hover-card">
                    <div class="card-body text-center py-4">
                        <i class="fas fa-graduation-cap fa-3x text-primary mb-3"></i>
                        <h5 class="fw-bold text-dark">Carreras</h5>
                    </div>
                </div>
            </a>
        </div>

        {{-- MATERIAS --}}
        <div class="col-md-3">
            <a href="{{ route('materias.index') }}" class="text-decoration-none">
                <div class="card shadow border-0 h-100 hover-card">
                    <div class="card-body text-center py-4">
                        <i class="fas fa-book fa-3x text-danger mb-3"></i>
                        <h5 class="fw-bold text-dark">Materias</h5>
                    </div>
                </div>
            </a>
        </div>

        {{-- ESTUDIANTES --}}
        <div class="col-md-3">
            <a href="{{ route('estudiantes.index') }}" class="text-decoration-none">
                <div class="card shadow border-0 h-100 hover-card">
                    <div class="card-body text-center py-4">
                        <i class="fas fa-user-graduate fa-3x text-success mb-3"></i>
                        <h5 class="fw-bold text-dark">Estudiantes</h5>
                    </div>
                </div>
            </a>
        </div>

        {{-- DOCENTES --}}
        <div class="col-md-3">
            <a href="{{ route('docentes.index') }}" class="text-decoration-none">
                <div class="card shadow border-0 h-100 hover-card">
                    <div class="card-body text-center py-4">
                        <i class="fas fa-chalkboard-teacher fa-3x text-warning mb-3"></i>
                        <h5 class="fw-bold text-dark">Docentes</h5>
                    </div>
                </div>
            </a>
        </div>

        

                        
{{-- Estilo para animación --}}
<style>
    .hover-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border-radius: 15px;
    }
    .hover-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 0 20px rgba(0,0,0,0.15);
    }
</style>

@endsection
