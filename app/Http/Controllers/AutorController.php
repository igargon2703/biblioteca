<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class AutorController extends Controller
{
    public function index()
    {
        $autores = Autor::orderBy('apellidos')->orderBy('nombre')->get();

        return view('autor.index', compact('autores'));
    }

    public function create()
    {
        return view('autor.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => [
                'required', 'string', 'max:100',
                Rule::unique('autor')->where(fn ($q) => $q->where('apellidos', $request->input('apellidos'))),
            ],
            'apellidos'        => ['required', 'string', 'max:150'],
            'nacionalidad'     => ['nullable', 'string', 'max:60'],
            'fecha_nacimiento' => ['nullable', 'date', 'before:today'],
        ], [
            'nombre.required'         => 'El nombre es obligatorio.',
            'nombre.max'              => 'El nombre no puede tener más de 100 caracteres.',
            'nombre.unique'           => 'Ya existe un autor con ese nombre y apellidos.',
            'apellidos.required'      => 'Los apellidos son obligatorios.',
            'apellidos.max'           => 'Los apellidos no pueden tener más de 150 caracteres.',
            'nacionalidad.max'        => 'La nacionalidad no puede tener más de 60 caracteres.',
            'fecha_nacimiento.date'   => 'La fecha de nacimiento no es válida.',
            'fecha_nacimiento.before' => 'La fecha de nacimiento tiene que ser anterior a hoy.',
        ]);

        try {
            Autor::create($datos);
        } catch (QueryException $e) {
            return back()->withInput()->with('error', 'No se ha podido guardar el autor en la base de datos.');
        } catch (Throwable $e) {
            return back()->withInput()->with('error', 'Ha ocurrido un error inesperado.');
        }

        return redirect()->route('autor.index')->with('success', 'Autor dado de alta correctamente.');
    }
}