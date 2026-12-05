<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BarracaController extends Controller
{
    private function getBarracas()
    {
        return [
            ['id' => 0, 'nome' => 'Barraca do Queijo', 'dono' => 'João'],
            ['id' => 1, 'nome' => 'Barraca da Rapadura', 'dono' => 'Maria'],
            ['id' => 2, 'nome' => 'Barraca da Carne de Sol', 'dono' => 'Zé'],
        ];
    }

    public function index()
    {
        $barracas = $this->getBarracas();
        return view('barracas.index', compact('barracas'));
    }

    public function show($indice)
    {
        $barracas = $this->getBarracas();
        if (!isset($barracas[$indice])) {
            abort(404);
        }
        $barraca = $barracas[$indice];
        return view('barracas.show', compact('barraca'));
    }
}