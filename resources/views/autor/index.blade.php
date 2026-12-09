@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Autores</h1>
        <a href="{{ route('autor.create') }}" class="btn btn-primary">Nuevo autor</a>
    </div>

    @if ($autores->isEmpty())
        <p>Todavía no hay autores.</p>
    @else
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Apellidos</th>
                    <th>Nombre</th>
                    <th>Nacionalidad</th>
                    <th>Fecha de nacimiento</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($autores as $autor)
                    <tr>
                        <td>{{ $autor->apellidos }}</td>
                        <td>{{ $autor->nombre }}</td>
                        <td>{{ $autor->nacionalidad ?? '—' }}</td>
                        <td>{{ $autor->fecha_nacimiento ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection