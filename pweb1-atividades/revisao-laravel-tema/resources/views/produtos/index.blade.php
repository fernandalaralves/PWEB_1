@extends('layouts.app')
@section('titulo', 'Lista de Produtos')
@section('conteudo')
    <h1>Produtos</h1>
    <a href="{{ route('produtos.create') }}">Cadastrar Novo</a>
    <ul>
        @forelse ($produtos as $indice => $produto)
            <li>
                <a href="{{ route('produtos.show', $indice) }}">{{ $produto->getNome() }}</a> 
                ({{ $produto->tipo() }}) 
                - R$ {{ number_format($produto->calcularPreco(2), 2, ',', '.') }}
            </li>
        @empty
            <li>Nenhum produto cadastrado.</li>
        @endforelse
    </ul>
@endsection