<?php

use Illuminate\Support\Facades\Route;
//use App\Domain\ProdutoUnitario;
//use App\Domain\ProdutoPorPeso;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\ProdutoController;


// Rotas de Páginas
Route::get('/', [PaginaController::class, 'inicio'])->name('inicio');
Route::get('/sobre', [PaginaController::class, 'sobre'])->name('sobre');
Route::get('/contato', [PaginaController::class, 'contato'])->name('contato');

// Rotas de Produtos
Route::get('/produtos', [ProdutoController::class, 'index'])->name('produtos.index');
Route::get('/produtos/create', [ProdutoController::class, 'create'])->name('produtos.create');
Route::post('/produtos', [ProdutoController::class, 'store'])->name('produtos.store');
Route::get('/produtos/{id}', [ProdutoController::class, 'show'])->name('produtos.show');

// Fallback
Route::fallback(function () {
    return response('Essa página não existe no sistema da Feira.', 404);
});

/*
Route::get('/', function () {
    return view('sobre');
})->name('inicio');
//---- Atividade 01 ---
Route::get('/sobre', function () {
    return view('sobre');
})->name('sobre');

Route::get('/contato', function () {
    return view('contato');
})->name('contato');

// --- Atividade 02 ---
Route::get('/produtos/{id}', function (int $id) {
    return "Detalhes do produto número {$id}";
})->whereNumber('id');

Route::get('/saudacao/{nome?}', function (string $nome = 'visitante') {
    return "Olá, {$nome}!";
});

// --- Atividade 03 ---
// Dando nome à rota da Atividade 01
Route::get('/sobre', function () {
    return 'Sistema da Feira Digital do Sertão';
})->name('sobre');

// Redirecionamento e 404
//Route::redirect('/inicio', '/');
Route::fallback(function () {
    return response('Essa página não existe no sistema da Feira.', 404);
});

// Rota para a view que vai atualizar
Route::get('/contato', function () {
    return view('contato');
})->name('contato');

//atividade 6
Route::get('/produtos', function () {
    $produtos = [
        new ProdutoUnitario('Queijo coalho', 35.00),
        new ProdutoPorPeso('Rapadura', 6.50),
        new ProdutoUnitario('Mel de abelha', 28.00),
        new ProdutoPorPeso('Carne de sol', 45.00),
    ];
    
    return view('produtos.index', ['produtos' => $produtos]);
})->name('produtos.index');
*/