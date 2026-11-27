@extends('layouts.app')

@section('titulo', 'Contato')

@section('conteudo')
    <h1>Contato</h1>
    <p>Entre em contato pelo e-mail: contato@feiradigital.com.br</p>
    <p><a href="{{ route('sobre') }}">Sobre o sistema</a></p>
@endsection