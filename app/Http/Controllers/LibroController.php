<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use App\Models\Libro;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Throwable;

class LibroController extends Controller
{
    public function index()
    {
        $libros = Libro::with('autor')->orderBy('titulo')->get();

        return view('libro.index', compact('libros'));
    }

    public function create()
    {
        $autores = Autor::orderBy('apellidos')->orderBy('nombre')->get();

        return view('libro.create', compact('autores'));
    }

    public function store(Request $request)
    {
        $anioActual = date('Y');

        $datos = $request->validate([
            'autor_id'         => ['required', 'exists:autor,id'],
            'titulo'           => ['required', 'string', 'max:200'],
            'isbn'             => ['required', 'regex:/^(\d{10}|\d{13})$/', 'unique:libro,isbn'],
            'anio_publicacion' => ['required', 'integer', 'between:1000,' . $anioActual],
            'paginas'          => ['nullable', 'integer', 'min:1'],
            'sinopsis'         => ['nullable', 'string', 'max:2000'],
        ], [
            'autor_id.required'         => 'Tienes que elegir un autor.',
            'autor_id.exists'           => 'El autor elegido no existe.',
            'titulo.required'           => 'El título es obligatorio.',
            'titulo.max'                => 'El título no puede tener más de 200 caracteres.',
            'isbn.required'             => 'El ISBN es obligatorio.',
            'isbn.regex'                => 'El ISBN debe tener 10 o 13 dígitos, sin guiones.',
            'isbn.unique'               => 'Ya existe un libro con ese ISBN.',
            'anio_publicacion.required' => 'El año de publicación es obligatorio.',
            'anio_publicacion.integer'  => 'El año tiene que ser un número.',
            'anio_publicacion.between'  => "El año debe estar entre 1000 y $anioActual.",
            'paginas.integer'           => 'Las páginas tienen que ser un número.',
            'paginas.min'               => 'El libro tiene que tener al menos 1 página.',
            'sinopsis.max'              => 'La sinopsis no puede tener más de 2000 caracteres.',
        ]);

        try {
            Libro::create($datos);
        } catch (QueryException $e) {
            return back()->withInput()->with('error', 'No se ha podido guardar el libro en la base de datos.');
        } catch (Throwable $e) {
            return back()->withInput()->with('error', 'Ha ocurrido un error inesperado.');
        }

        return redirect()->route('libro.index')->with('success', 'Libro dado de alta correctamente.');
    }
}