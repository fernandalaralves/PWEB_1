# Respostas - Aula 05 (Laravel)

## Atividade 01
### Qual é o Content-Type da rota /sobre ? E da /contato ? Por que são iguais, se uma devolve texto e a outra uma view?
 O Content-Type de ambas é `text/html; charset=UTF-8`. Elas são iguais porque o Laravel, por padrão, envelopa todas as respostas HTTP (seja um texto puro retornado por uma closure ou o HTML processado de uma view) em um objeto `Response` que define o cabeçalho Content-Type como HTML.

### Na saída do route:list , o que significa cada coluna?
- **Method:** Os verbos HTTP que a rota aceita (GET, POST, etc).
- **URI:** O caminho da URL que será acessado (ex: /sobre).
- **Name:** O apelido (nome) da rota, usado para gerar URLs dinamicamente.
- **Action:** A ação que a rota executa, podendo ser uma função anônima (Closure) ou um método de um Controller (ex: PaginaController@sobre).
- **Middleware:** Os filtros que a requisição passa antes de chegar à rota (por padrão, o grupo `web`).

## Atividade 02
### Por que /produtos/abc devolve 404? Qual trecho do código causa isso?
Porque a rota exige um parâmetro do tipo numérico através da 
instrução ->whereNumber('id'). Quando passamos "abc", o Laravel não reconhece como um número válido e barra a requisição retornando 404.

### O que o ? em {nome?} muda? O que acontece se você tirar o = 'visitante' e acessar /saudacao ?
O ? torna o parâmetro opcional, permitindo acessar a rota sem informar o nome. Se retirarmos o valor padrão = 'visitante', ao acessar sem parâmetro, o Laravel acusará um erro de argumento faltando (Missing required parameter).

## Atividade 03
### Na saída de /inicio , qual é o status e qual cabeçalho diz para onde ir? Onde vimos isso na Aula 01?
O status é 302 (Found). O cabeçalho que indica o redirecionamento é o Location: http://127.0.0.1:8000. Vimos isso quando estudamos os códigos de status HTTP de redirecionamento.

### Por que o link continuou funcionando depois que a URL mudou?
Porque o link foi construído usando o helper route('sobre'), que busca a URL a partir do nome da rota e não da URL fixa. Como o nome da rota (->name('sobre')) não mudou, o Laravel consegue resolver o link correto dinamicamente.

## Atividade 05
...

## Atividade 06
...

## Atividade 07
...

## Atividade 08
...

## Atividade 09
...