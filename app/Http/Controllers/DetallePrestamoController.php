<?php

namespace App\Http\Controllers;

use App\Models\DetallePrestamo;
use Illuminate\Http\Request;

class DetallePrestamoController extends Controller
{
    // Listar todos los detalles con su info relacionada
    public function index()
    {
        return DetallePrestamo::with(['libro', 'prestamo.usuario'])->get();
    }

    // Crear un nuevo detalle (El que estabas probando)
    public function store(Request $request)
    {
        $detalle = DetallePrestamo::create($request->all());
        return response()->json($detalle, 201);
    }

    // Ver un detalle específico por ID
    public function show($id)
    {
        return DetallePrestamo::with(['libro', 'prestamo.usuario'])->findOrFail($id);
    }

    // Actualizar un detalle
    public function update(Request $request, $id)
    {
        $detalle = DetallePrestamo::findOrFail($id);
        $detalle->update($request->all());
        return response()->json($detalle);
    }

    // Borrar un detalle
    public function destroy($id)
    {
        DetallePrestamo::destroy($id);
        return response()->json(['message' => 'Detalle eliminado'], 204);
    }
}
