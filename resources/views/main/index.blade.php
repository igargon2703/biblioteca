@extends('layouts.app')

@section('content')
<div class="container">
    <div class="p-5 bg-white rounded shadow-sm">
        <h1 class="display-5">Minibiblioteca del barrio</h1>
        <p class="fs-5">Bienvenido al catálogo de nuestra biblioteca.</p>

        @guest
            <a href="{{ route('login') }}" class="btn btn-primary">Iniciar sesión</a>
        @endguest
    </div>
</div>
@endsection