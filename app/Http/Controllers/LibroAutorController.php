<?php

namespace App\Http\Controllers;

use App\Models\LibroAutor;
use Illuminate\Http\Request;

class LibroAutorController extends Controller
{
    public function index()
    {
        // Esto te devuelve: "Libro: Harry Potter - Autor: J.K. Rowling" en vez de "1 - 1"
        return LibroAutor::with(['libro', 'autor'])->get();
    }

    // 2. Crear la unión (La patita de gallo)
    public function store(Request $request)
    {
        $request->validate([
            'id_libro' => 'required|exists:libros,id_libro',
            'id_autor' => 'required|exists:autores,id'
        ]);

        $union = LibroAutor::create($request->all());
        return response()->json($union, 201);
    }

    // 3. Ver una unión específica
    public function show($id)
    {
        return LibroAutor::findOrFail($id);
    }

    // 4. Eliminar la unión (Si te equivocaste de autor para un libro)
    public function destroy($id)
    {
        LibroAutor::destroy($id);
        return response()->json(['message' => 'Relación eliminada'], 204);
    }
}
