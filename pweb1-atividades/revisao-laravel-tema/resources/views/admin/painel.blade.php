@extends('layouts.app')
@section('titulo', 'Painel Admin')
@section('conteudo')
    <h1>Painel Administrativo</h1>
    <p>Total de produtos na sessão: <strong>{{ count($cadastrados) }}</strong></p>
    <ul>
        @foreach($porTipo as $tipo => $quantidade)
            <li>Tipo <strong>{{ $tipo }}</strong>: {{ $quantidade }}</li>
        @endforeach
    </ul>
    <form method="POST" action="{{ route('admin.limpar') }}">
        @csrf
        <button type="submit" style="background: red; color: white; padding: 10px;">Limpar Cadastros</button>
    </form>
    <p style="margin-top: 20px;">
        <a href="{{ route('admin.ajuda') }}">Ajuda</a>
    </p>
@endsection