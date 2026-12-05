<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdutoController;
use App\Domain\Feira\ProdutoPorPeso;

// --- R03: Rotas Rápidas ---
Route::get('/sobre', function () {
    return 'Sistema da Feira Digital do Sertão';
});

Route::get('/status', function () {
    return [
        'sistema' => 'Feira Digital do Sertão',
        'tema' => 'Tema 01: venda de produtos da feira',
        'autor' => 'Fernanda Lara',
        'versao' => '1.0'
    ];
});

Route::get('/simular/{quantidade}', function (float $quantidade) {
    $feijao = new ProdutoPorPeso('Feijão', 12.0);
    $total = number_format($feijao->calcularPreco($quantidade), 2, ',', '.');
    return "{$quantidade} kg de {$feijao->getNome()} custam R$ {$total}";
})->where('quantidade', '[0-9]+(\.[0-9]+)?');

Route::get('/manutencao', function () {
    return response('Sistema em manutenção', 503);
});

Route::redirect('/inicio', '/');

// --- R04: Página Inicial ---
Route::get('/', function () {
    return view('inicio', [
        'sistema' => 'Feira Digital do Sertão',
        'tema' => 'Tema 01: venda de produtos da feira',
    ]);
})->name('inicio');

// --- R05 e R06: Rotas de Produtos ---
Route::get('/produtos', [ProdutoController::class, 'index'])->name('produtos.index');
Route::get('/produtos/{indice}', [ProdutoController::class, 'show'])->whereNumber('indice')->name('produtos.show');

// --- R06: Fallback 404 (DEVE SER A ÚLTIMA ROTA) ---
Route::fallback(function () {
    return response()->view('nao-encontrada', [], 404);
});