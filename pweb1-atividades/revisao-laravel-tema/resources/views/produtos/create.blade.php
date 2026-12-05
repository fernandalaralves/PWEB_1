@extends('layouts.app')
@section('titulo', 'Novo Produto')
@section('conteudo')
    <h1>Cadastrar Produto</h1>
    <form method="POST" action="{{ route('produtos.store') }}">
        @csrf
        <p>Tipo:
            <select name="tipo">
                <option value="peso" @selected(old('tipo') === 'peso')>Por kg</option>
                <option value="unidade" @selected(old('tipo') === 'unidade')>Por unidade</option>
            </select>
        </p>
        @error('tipo') <small>{{ $message }}</small> @enderror
        <p>Nome: <input name="nome" value="{{ old('nome') }}"></p>
        @error('nome') <small>{{ $message }}</small> @enderror
        <p>Preço: <input name="preco" value="{{ old('preco') }}"></p>
        @error('preco') <small>{{ $message }}</small> @enderror
        <p><button>Cadastrar</button></p>
    </form>
    <a href="{{ route('produtos.index') }}">Voltar</a>
@endsection