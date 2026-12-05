<!DOCTYPE html>
<html>
<body>
    <h1>Contato</h1>
    @if(session('sucesso'))
        <p style="color: green;">{{ session('sucesso') }}</p>
    @endif
    <form method="POST" action="{{ route('contato') }}">
        @csrf
        <textarea name="mensagem"></textarea>
        <button>Enviar</button>
    </form>
</body>
</html>