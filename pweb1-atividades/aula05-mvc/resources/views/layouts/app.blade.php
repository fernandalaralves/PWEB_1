<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>@yield('titulo') | Feira Digital</title>
    <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">
</head>
<body>
    @include('partials.menu')
    <main>
        @if (session('sucesso'))
    <div style="background: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; border-radius: 5px;">
        {{ session('sucesso') }}
    </div>
@endif
        @yield('conteudo')
    </main>
    <footer style="margin-top: 50px; text-align: center; padding: 20px; background: #eee;">
        Programação Web I | IFCE Campus Boa Viagem
    </footer>
</body>
</html>