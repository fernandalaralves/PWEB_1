@extends('layouts.app')

@section('titulo', 'Produtos')

@section('conteudo')
    <h1>Produtos da Feira</h1>
    <a href="{{ route('produtos.create') }}" style="display: inline-block; margin-bottom: 15px; padding: 10px; background: blue; color: white; text-decoration: none;">+ Novo Produto</a>
    <table border="1" style="width: 100%; text-align: left; border-collapse: collapse;">
        <thead>
            <tr style="background-color: #eee;">
                <th>Nome</th>
                <th>Tipo</th>
                <th>Preço</th>
                <th>Destaque</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produtos as $produto)
                <tr>
                    <!-- Como usamos classes, acessamos via getters e métodos -->
                    <td>{{ $produto->getNome() }}</td>
                    <td>{{ $produto->getDescricao() }}</td>
                    <td>R$ {{ number_format($produto->getPreco(), 2, ',', '.') }}</td>
                    <td>
                        @if ($produto->getPreco() > 30)
                            <strong style="color: red;">Destaque</strong>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Nenhum produto cadastrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection