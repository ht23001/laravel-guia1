<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PrestamoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\DetallePrestamoController;
use App\Http\Controllers\AutorController;
use App\Http\Controllers\LibroAutorController;

// routes para simplificar las rutas de los metodos
Route::apiResource('usuarios', UserController::class);
Route::apiResource('prestamos',PrestamoController::class);
Route::apiResource('categorias', CategoriaController::class);
Route::apiResource('libros', LibroController::class);
Route::apiResource('detalles', DetallePrestamoController::class);
Route::apiResource('autores', AutorController::class);
Route::apiResource('autores', AutorController::class);
Route::apiResource('libro_autor', LibroAutorController::class);
