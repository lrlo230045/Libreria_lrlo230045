<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
//Usar el modelo
use App\Models\Libro;

class LibroController extends Controller
{
    /**
     * Mostrar elementos de la BD
     */
    public function index()
    {
        //Obtener informacion de la BD
        $libros = Libro::all();

        return view('libros.index', compact('libros'));
    }

    /**
     * Funcion insertar
     */
    public function create()
    {
        return view('libros.create');
    }

    /**
     * Guardar informacion en la base de datos
     */
    public function store(Request $request)
    {
        //Usa el modelo para mandar la info a la BD
        Libro::create([
            // <NombreFormulario> => $request <NombreBD>
            'nombre' => $request->nombre,
            'autor' => $request->autor,
            'editorial' => $request->editorial,
            'precio' => $request->precio
        ]);
        //Redireccionar al usuario al formulario
        return redirect()->route('libros.create');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //ME GENERA DUDA CON LA DE MARCO
        //return redirect()->route('verlibros.create');
    }

    /**
     * Editar registro
     */
    public function edit(Libro $libro)
    {
        //Regresar datos del libro
        return view('libros.edit', compact('libro'));
    }

    /**
     * Actualizar registro
     */
    public function update(Request $request, Libro $libro)
    {
        $request->validate([
            'nombre' => 'required',
            'autor' => 'required',
            'editorial' => 'required',
            'precio' => 'required',
        ]);
        //Indicar actualizacion de todos los campos
        $libro->update($request->all());

        //Redirige al usuario a la vista principal
        return redirect()->route('libros.index')->with('success', 'Actualizacion exitosa');

    }

    /**
     * ELIMINAR
     */
    public function destroy(libro $libro)
    {
        //Funcion para eliminar 
        $libro -> delete();

        return redirect()->route('libros.index')->with('success', 'Libro eliminado');
    }
}