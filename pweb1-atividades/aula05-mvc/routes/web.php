<?php

use Illuminate\Support\Facades\Route;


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