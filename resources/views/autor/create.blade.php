@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-3">Nuevo autor</h1>

    <form method="POST" action="{{ route('autor.store') }}">
        @csrf

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre *</label>
            <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}"
                   class="form-control @error('nombre') is-invalid @enderror">
            @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="apellidos" class="form-label">Apellidos *</label>
            <input type="text" id="apellidos" name="apellidos" value="{{ old('apellidos') }}"
                   class="form-control @error('apellidos') is-invalid @enderror">
            @error('apellidos') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="nacionalidad" class="form-label">Nacionalidad</label>
            <input type="text" id="nacionalidad" name="nacionalidad" value="{{ old('nacionalidad') }}"
                   class="form-control @error('nacionalidad') is-invalid @enderror">
            @error('nacionalidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="fecha_nacimiento" class="form-label">Fecha de nacimiento</label>
            <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}"
                   class="form-control @error('fecha_nacimiento') is-invalid @enderror">
            @error('fecha_nacimiento') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="{{ route('autor.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
