@extends('layouts.app')
@section('titulo', $produto->getNome())
@section('conteudo')
    <h1>{{ $produto->getNome() }}</h1>
    <p>Tipo: {{ $produto->tipo() }}</p>
    <p>Preço Base: R$ {{ number_format($produto->getPreco(), 2, ',', '.') }}</p>
    <ul>
        <li>Para 1: R$ {{ number_format($produto->calcularPreco(1), 2, ',', '.') }}</li>
        <li>Para 2: R$ {{ number_format($produto->calcularPreco(2), 2, ',', '.') }}</li>
        <li>Para 5: R$ {{ number_format($produto->calcularPreco(5), 2, ',', '.') }}</li>
    </ul>
    
    <p>
        Simular: 
        <a href="{{ route('produtos.simular', ['indice' => $indice, 'quantidade' => 1]) }}">1</a> | 
        <a href="{{ route('produtos.simular', ['indice' => $indice, 'quantidade' => 2.5]) }}">2.5</a> | 
        <a href="{{ route('produtos.simular', ['indice' => $indice, 'quantidade' => 2.5, 'formato' => 'json']) }}">JSON</a>
    </p>
    <a href="{{ route('produtos.index') }}">Voltar</a>
@endsection