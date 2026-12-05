@extends('layouts.app')

@section('titulo', 'Página não encontrada')

@section('conteudo')
    <h1>404 - Página não encontrada</h1>
    <p>A página que você tentou acessar não existe no sistema da Feira Digital.</p>
    <a href="{{ route('inicio') }}">Voltar para o início</a>
@endsection