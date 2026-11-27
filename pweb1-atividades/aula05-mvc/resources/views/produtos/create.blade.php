@extends('layouts.app')

@section('titulo', 'Novo Produto')

@section('conteudo')
    <h1>Cadastrar Novo Produto</h1>

    <form method="POST" action="{{ route('produtos.store') }}" style="max-width: 400px;">
        @csrf <!-- Token de segurança contra CSRF -->
        
        <div style="margin-bottom: 10px;">
            <label>Nome do Produto</label><br>
            <input type="text" name="nome" value="{{ old('nome') }}" style="width: 100%; padding: 5px;">
            @error('nome') <p style="color: red; margin: 5px 0;">{{ $message }}</p> @enderror
        </div>

        <div style="margin-bottom: 10px;">
            <label>Preço (R$)</label><br>
            <input type="text" name="preco" value="{{ old('preco') }}" style="width: 100%; padding: 5px;">
            @error('preco') <p style="color: red; margin: 5px 0;">{{ $message }}</p> @enderror
        </div>

        <button type="submit" style="padding: 10px 20px; background: green; color: white; border: none;">Cadastrar</button>
        <a href="{{ route('produtos.index') }}" style="margin-left: 15px;">Voltar</a>
    </form>
@endsection