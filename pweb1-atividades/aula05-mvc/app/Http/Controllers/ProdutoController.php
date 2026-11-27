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
        // Pega a lista base e junta com os itens da sessão
        $produtos = array_merge($this->getProdutos(), session('cadastrados', []));
        return view('produtos.index', ['produtos' => $produtos]);
    }

    public function show(int $id) {
        $produtos = $this->getProdutos();
        if (!isset($produtos[$id])) {
            abort(404);
        }
        return "Detalhes do produto: " . $produtos[$id]->getNome();
    }

    // --- ADICIONE A PARTIR DAQUI (Atividade 09) ---

    public function create() {
        return view('produtos.create');
    }

    public function store(Request $request) {
        $dados = $request->validate([
            'nome' => 'required|min:3',
            'preco' => 'required|numeric|min:0.01',
        ], [
            'nome.required' => 'O nome é obrigatório.',
            'nome.min' => 'O nome deve ter pelo menos 3 letras.',
            'preco.required' => 'O preço é obrigatório.',
            'preco.numeric' => 'O preço deve ser um número.',
            'preco.min' => 'O preço deve ser maior que zero.',
        ]);

        $produto = new ProdutoUnitario($dados['nome'], (float) $dados['preco']);
        session()->push('cadastrados', $produto);

        return redirect()->route('produtos.index')
            ->with('sucesso', 'Produto cadastrado com sucesso!');
    }
}