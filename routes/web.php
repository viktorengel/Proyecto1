<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/saludo', function () {
    return 'Hola, bienvenido a Laravel!';
});

Route::get('/docs/{version}', function ($ver) {
    return "Hola, $ver!";
});