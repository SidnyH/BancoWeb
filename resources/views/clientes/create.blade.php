@extends('layouts.app')

@section('title', 'Crear Cliente')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Crear Nuevo Cliente</h1>
</div>

<form action="{{ route('clientes.store') }}" method="POST">
    @csrf
    
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="nombre" class="form-label">Nombre *</label>
            <input type="text" 
                   class="form-control @error('nombre') is-invalid @enderror" 
                   id="nombre" 
                   name="nombre" 
                   value="{{ old('nombre') }}" 
                   required>
            @error('nombre')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="telefono" class="form-label">Teléfono *</label>
            <input type="text" 
                   class="form-control @error('telefono') is-invalid @enderror" 
                   id="telefono" 
                   name="telefono" 
                   value="{{ old('telefono') }}" 
                   required>
            @error('telefono')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="DPI" class="form-label">DPI *</label>
            <input type="text" 
                   class="form-control @error('DPI') is-invalid @enderror" 
                   id="DPI" 
                   name="DPI" 
                   value="{{ old('DPI') }}" 
                   required>
            @error('DPI')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento *</label>
            <input type="date" 
                   class="form-control @error('fecha_nacimiento') is-invalid @enderror" 
                   id="fecha_nacimiento" 
                   name="fecha_nacimiento" 
                   value="{{ old('fecha_nacimiento') }}" 
                   required>
            @error('fecha_nacimiento')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </div>
</form>
@endsection
