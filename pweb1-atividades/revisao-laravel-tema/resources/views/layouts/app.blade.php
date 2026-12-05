<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>@yield('titulo') | Feira Digital</title>
</head>
<body>
    @include('partials.menu')
    
    <!-- Mensagem de sucesso global -->
    @if(session('sucesso'))
        <div style="color: green; font-weight: bold; padding: 10px; background: #e8f5e9;">
            {{ session('sucesso') }}
        </div>
    @endif

    <main style="padding: 20px;">
        @yield('conteudo')
    </main>

    <footer style="margin-top: 50px; text-align: center; padding: 20px; background: #eee;">
        Feito por Fernanda Lara | IFCE Campus Boa Viagem
    </footer>
</body>
</html>