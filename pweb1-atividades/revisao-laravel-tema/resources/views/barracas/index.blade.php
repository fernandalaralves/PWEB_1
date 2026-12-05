@extends('layouts.app')
@section('titulo', 'Barracas')
@section('conteudo')
    <h1>Barracas da Feira</h1>
    <ul>
        @foreach($barracas as $indice => $barraca)
            <li>
                <a href="{{ route('barracas.show', $indice) }}">{{ $barraca['nome'] }}</a>
            </li>
        @endforeach
    </ul>
@endsection