@extends('layouts.app')
@section('titulo', $barraca['nome'])
@section('conteudo')
    <h1>{{ $barraca['nome'] }}</h1>
    <p>Dono: {{ $barraca['dono'] }}</p>
    <a href="{{ route('barracas.index') }}">Voltar</a>
@endsection