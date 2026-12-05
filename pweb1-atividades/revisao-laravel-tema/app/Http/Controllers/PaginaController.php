<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class PaginaController extends Controller
{
    public function inicio()
    {
        return view('inicio', [
            'sistema' => 'Feira Digital do Sertão',
            'tema' => 'Tema 01: venda de produtos da feira',
        ]);
    }

    public function contato(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate(['mensagem' => 'required|min:10']);
            return back()->with('sucesso', 'Mensagem recebida!');
        }
        return view('contato');
    }
}