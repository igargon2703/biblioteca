@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-3">Nuevo libro</h1>

    @if ($autores->isEmpty())
        <div class="alert alert-warning">
            Todavía no hay autores. Para dar de alta un libro, primero
            <a href="{{ route('autor.create') }}">crea un autor</a>.
        </div>
    @else
        <form method="POST" action="{{ route('libro.store') }}">
            @csrf

            <div class="mb-3">
                <label for="autor_id" class="form-label">Autor *</label>
                <select id="autor_id" name="autor_id"
                        class="form-select @error('autor_id') is-invalid @enderror">
                    <option value="">-- Elige un autor --</option>
                    @foreach ($autores as $autor)
                        <option value="{{ $autor->id }}" @selected(old('autor_id') == $autor->id)>
                            {{ $autor->apellidos }}, {{ $autor->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('autor_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="titulo" class="form-label">Título *</label>
                <input type="text" id="titulo" name="titulo" value="{{ old('titulo') }}"
                       class="form-control @error('titulo') is-invalid @enderror">
                @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="isbn" class="form-label">ISBN * (10 o 13 dígitos, sin guiones)</label>
                <input type="text" id="isbn" name="isbn" value="{{ old('isbn') }}"
                       class="form-control @error('isbn') is-invalid @enderror">
                @error('isbn') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="anio_publicacion" class="form-label">Año de publicación *</label>
                <input type="number" id="anio_publicacion" name="anio_publicacion" value="{{ old('anio_publicacion') }}"
                       class="form-control @error('anio_publicacion') is-invalid @enderror">
                @error('anio_publicacion') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="paginas" class="form-label">Páginas</label>
                <input type="number" id="paginas" name="paginas" value="{{ old('paginas') }}"
                       class="form-control @error('paginas') is-invalid @enderror">
                @error('paginas') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="sinopsis" class="form-label">Sinopsis</label>
                <textarea id="sinopsis" name="sinopsis" rows="4"
                          class="form-control @error('sinopsis') is-invalid @enderror">{{ old('sinopsis') }}</textarea>
                @error('sinopsis') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('libro.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    @endif
</div>
@endsection