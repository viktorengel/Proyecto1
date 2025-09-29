<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaginaController extends Controller
{
    //Funciones para las vistas
    public function inicio()
    {
        return view('miinicio');
    }

    public function acercadenosotros()
    {
        return view('sobrenos');
    }

    public function MisServicios()
    {
        return view('nuestrosservicios');
    }

    public function productos()
    {
        return view('misproductos');
    }

    public function login()
    {
        return view('login');
    }   
}
