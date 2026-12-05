<?php

namespace App\Http\Controllers;

use App\Domain\Feira\Produto;
use App\Domain\Feira\ProdutoPorPeso;
use App\Domain\Feira\ProdutoUnitario;
use Illuminate\Http\Request;
use InvalidArgumentException;

class ProdutoController extends Controller
{
    // Cria o objeto da filha certa a partir de um array de dados.
    private function criar(array $dados): Produto
    {
        return match ($dados['tipo']) {
            'peso' => new ProdutoPorPeso($dados['nome'], (float) $dados['preco']),
            'unidade' => new ProdutoUnitario($dados['nome'], (float) $dados['preco']),
        };
    }

    // Monta a lista de objetos (itens base + itens cadastrados na sessão)
    private function itens(): array
    {
        $base = [
            new ProdutoPorPeso('Feijão', 12.0),
            new ProdutoUnitario('Rapadura', 5.0),
            new ProdutoPorPeso('Carne de Sol', 45.0),
        ];

        $cadastrados = session('produtos', []);
        foreach ($cadastrados as $dados) {
            $base[] = $this->criar($dados);
        }

        return $base;
    }

    // R05: Lista os produtos
    public function index()
    {
        return view('produtos.index', ['produtos' => $this->itens()]);
    }

    // R06: Detalhes do produto e abort(404)
    public function show(int $indice)
    {
        $produtos = $this->itens();
        if (!isset($produtos[$indice])) {
            abort(404);
        }
        return view('produtos.show', ['produto' => $produtos[$indice], 'indice' => $indice]);
    }

    // R07: Retorna a lista em JSON
    public function json()
    {
        $dados = array_map(fn ($produto) => $produto->paraArray(), $this->itens());
        return response()->json($dados);
    }

    // R08: Mostra o formulário de cadastro
    public function create()
    {
        return view('produtos.create');
    }

    // R08: Recebe os dados do formulário e salva na sessão
    public function store(Request $request)
    {
        $dados = $request->validate([
            'tipo' => 'required|in:peso,unidade',
            'nome' => 'required|min:3',
            'preco' => 'required|numeric',
        ]);

        try {
            $produto = $this->criar($dados); // A classe valida a regra de negócio (preço > 0)
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['preco' => $e->getMessage()])->withInput();
        }

        session()->push('produtos', $dados); // Guarda os dados na sessão

        return redirect()->route('produtos.index')
            ->with('sucesso', "{$produto->getNome()} cadastrado!");
    }
        public function simular(Request $request, int $indice, float $quantidade = 1)
    {
        $produtos = $this->itens();
        if (!isset($produtos[$indice])) {
            abort(404);
        }
        $produto = $produtos[$indice];
        $total = $produto->calcularPreco($quantidade);

        if ($request->query('formato') === 'json') {
            return response()->json([
                'produto' => $produto->getNome(),
                'quantidade' => $quantidade,
                'total' => $total,
            ]);
        }

        return view('produtos.simular', compact('produto', 'quantidade', 'total'));
    }
}