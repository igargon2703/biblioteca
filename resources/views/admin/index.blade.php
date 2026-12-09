@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Panel de administración</h1>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card text-center">
                <div class="card-body">
                    <h2 class="display-4">{{ $totalAutores }}</h2>
                    <p>autores</p>
                    <a href="{{ route('autor.index') }}" class="btn btn-outline-primary">Ver autores</a>
                    <a href="{{ route('autor.create') }}" class="btn btn-primary">Nuevo autor</a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card text-center">
                <div class="card-body">
                    <h2 class="display-4">{{ $totalLibros }}</h2>
                    <p>libros</p>
                    <a href="{{ route('libro.index') }}" class="btn btn-outline-primary">Ver libros</a>
                    <a href="{{ route('libro.create') }}" class="btn btn-primary">Nuevo libro</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection