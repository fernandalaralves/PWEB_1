<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaginaController extends Controller
{
    public function inicio() {
        return view('sobre'); // Reaproveitando a view
    }

    public function sobre() {
        return view('sobre');
    }

    public function contato() {
        return view('contato');
    }
}