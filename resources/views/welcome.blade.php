@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Sistema de Gestión de Clientes</h1>
</div>

<div class="row mt-5">
    <!-- Gestión de Clientes -->
    <div class="col-md-6 mb-4">
        <div class="card bg-primary text-white shadow-sm">
            <div class="card-body">
                <h5 class="card-title">
                    <i class="bi bi-people"></i> Gestión de Clientes
                </h5>
                <p class="card-text">Administra la información de tus clientes: agregar, editar, ver y eliminar.</p>
                <a href="{{ route('clientes.index') }}" class="btn btn-light">
                    Ir a Clientes
                </a>
            </div>
        </div>
    </div>

    <!-- Reportes -->
    <div class="col-md-6 mb-4">
        <div class="card bg-success text-white shadow-sm">
            <div class="card-body">
                <h5 class="card-title">
                    <i class="bi bi-bar-chart"></i> Reportes
                </h5>
                <p class="card-text">Genera reportes y estadísticas de tus clientes (próximamente).</p>
                <button class="btn btn-light" disabled>
                    Ver Reportes
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
