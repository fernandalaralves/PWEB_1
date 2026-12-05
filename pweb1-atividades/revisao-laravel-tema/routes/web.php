<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\AdminController;
use Illuminate\Http\Request;
use App\Http\Controllers\BarracaController;

// --- Tarefa 03: Route::view e Redirecionamento 301 ---
Route::view('/sobre', 'sobre', ['versao' => '2.0'])->name('sobre');
Route::view('/manutencao', 'manutencao', [], 503);
Route::permanentRedirect('/catalogo', '/produtos');
Route::redirect('/inicio', '/');

// --- Tarefa 06: Páginas gerais ---
Route::controller(PaginaController::class)->group(function () {
    Route::get('/', 'inicio')->name('inicio');
    Route::match(['get', 'post'], '/contato', 'contato')->name('contato');
});

// --- Tarefa 06: Produtos (Apenas JSON e Simulação) ---
Route::controller(ProdutoController::class)
    ->prefix('produtos')
    ->name('produtos.')
    ->group(function () {
        Route::get('/json', 'json')->name('json');
        Route::get('/{indice}/simular/{quantidade?}', 'simular')
            ->whereNumber('indice')
            ->where('quantidade', '[0-9]+(\.[0-9]+)?')
            ->name('simular');
    });

// --- Tarefa 08: Resource de Produtos ---
// Redirecionamento do endereço antigo de cadastro para o novo (do resource)
Route::permanentRedirect('/produtos/novo', '/produtos/create');

Route::resource('produtos', ProdutoController::class)
    ->only(['index', 'create', 'store', 'show'])
    ->parameters(['produtos' => 'indice']);

// --- R03: Rotas Rápidas ---
Route::get('/status', function () {
    return [
        'sistema' => 'Feira Digital do Sertão',
        'tema' => 'Tema 01: venda de produtos da feira',
        'autor' => 'Fernanda Lara',
        'versao' => '1.0'
    ];
});

Route::any('/eco', function (Request $request) {
    return ['verbo' => $request->method(), 'dados' => $request->all()];
});

// --- Tarefa 07: Área Administrativa ---
Route::prefix('admin')->name('admin.')
    ->controller(AdminController::class)
    ->group(function () {
        Route::get('/', 'painel')->name('painel');
        Route::post('/limpar', 'limpar')->name('limpar');
        Route::view('/ajuda', 'admin.ajuda')->name('ajuda');
    });

Route::resource('barracas', BarracaController::class)
    ->except(['create', 'store', 'edit', 'update', 'destroy']);

// --- R06: Fallback 404 (DEVE SER A ÚLTIMA ROTA) ---
Route::fallback(function () {
    return response()->view('nao-encontrada', [], 404);
});