@extends('layouts.app')

@section('titulo', 'Início')

@section('conteudo')
    <h1>Bem-vindo ao {{ $sistema }}</h1>
    <p>{{ $tema }}</p>
@endsection