<?php

use App\Http\Controllers\PaginaController;
use Illuminate\Support\Facades\Route;

Route::get('/hola', function () {
    return view('welcome');
});

Route::get('/saludo', function () {
    return 'Hola, bienvenido a Laravel!';
});

Route::get('/docs/{version}', function ($ver) {
    return "Laravel version:, $ver!";
});

// return con view
Route::get('/nosotros', function () {
    return view('sobrenos');
});

Route::get('/contacto', function () {
    return view('micontacto');
});

Route::get('/productos', function () {
    return view('misproductos');
});

Route::get('/servicios', [PaginaController::class, 'MisServicios']);

Route::get('/', [PaginaController::class, 'inicio']);