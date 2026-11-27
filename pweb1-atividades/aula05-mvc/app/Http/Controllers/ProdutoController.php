<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Domain\ProdutoUnitario;
use App\Domain\ProdutoPorPeso;

class ProdutoController extends Controller
{
    private function getProdutos() {
        return [
            new ProdutoUnitario('Queijo coalho', 35.00),
            new ProdutoPorPeso('Rapadura', 6.50),
            new ProdutoUnitario('Mel de abelha', 28.00),
            new ProdutoPorPeso('Carne de sol', 45.00),
        ];
    }

    public function index() {
        $produtos = $this->getProdutos();
        return view('produtos.index', ['produtos' => $produtos]);
    }

    public function show(int $id) {
        $produtos = $this->getProdutos();
        
        // Verifica se o índice existe (simulando um ID)
        if (!isset($produtos[$id])) {
            abort(404);
        }

        return "Detalhes do produto: " . $produtos[$id]->getNome();
    }
}