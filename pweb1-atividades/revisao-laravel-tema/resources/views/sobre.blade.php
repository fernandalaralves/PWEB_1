@extends('layouts.app')

@section('titulo', 'Sobre')

@section('conteudo')
    <h1>Sobre o Sistema</h1>
    <p>Esta é a Feira Digital do Sertão.</p>
    <p>Versão atual do sistema: <strong>{{ $versao }}</strong></p>
@endsection