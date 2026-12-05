@extends('layouts.app')
@section('titulo', 'Simulação')
@section('conteudo')
    <h1>Simulação de Preço</h1>
    <p>Produto: {{ $produto->getNome() }}</p>
    <p>Quantidade: {{ $quantidade }}</p>
    <p>Total: R$ {{ number_format($total, 2, ',', '.') }}</p>
    <a href="{{ route('produtos.show', $indice) }}">Voltar</a>
@endsection