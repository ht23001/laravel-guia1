<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use Illuminate\Http\Request;

class PrestamoController extends Controller
{

    public function index()
    {
        return Prestamo::with('usuario')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_usuario' => 'required|exists:usuarios,id',
            'fecha_prestamo' => 'required|date',
        ]);

        $prestamo = Prestamo::create($request->all());
        return response()->json($prestamo, 201);
    }


    public function show($id)
    {
        return Prestamo::with(['usuario', 'detalles.libro'])->findOrFail($id);
    }


    public function update(Request $request, $id)
    {
        $prestamo = Prestamo::findOrFail($id);
        $prestamo->update($request->all());
        return response()->json($prestamo);
    }


    public function destroy($id)
    {
        Prestamo::destroy($id);
        return response()->json(['message' => 'Préstamo eliminado'], 204);
    }
}
