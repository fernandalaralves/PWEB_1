# Respostas: sábado letivo (28/11/2026)

Nome: Fernanda Lara
Tema: Feira Digital

## R02: Classes do domínio

### Saída do tinker
Psy Shell v0.12.24 (PHP 8.5.12 — cli) by Justin Hileman
New PHP manual is available (latest: 3.1.4). Update with doc --update-manual

$p = new App\Domain\Feira\ProdutoPorPeso('Feijão', 12.0);
= App\Domain\Feira\ProdutoPorPeso {#7450}

$p->calcularPreco(2.5);
= 30.0

$p->paraArray();
= [
"nome" => "Feijão",
"tipo" => "por kg",
"preco" => 12.0,
]

new App\Domain\Feira\ProdutoUnitario('Rapadura', 0);
InvalidArgumentException O preço deve ser maior que zero.

text

a) Saída colada acima.
b) Tabela de classes preenchida no README.md: SIM  
c) Devido ao padrão PSR-4 (usado pelo Composer). O framework usa o namespace para mapear onde o arquivo está. O namespace `App\Domain\Feira` aponta para a pasta `app/Domain/Feira`, e a classe `Produto` aponta para `Produto.php`. Se não bater, o autoload falha.

## R03: Rotas rápidas

### Saídas
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.12
Cache-Control: no-cache, private
Date: Sat, 05 Dec 2026 21:07:33 GMT
Content-Type: application/json
Set-Cookie: XSRF-TOKEN=...; laravel-session=...

{"sistema":"Feira Digital do Sert\u00e3o","tema":"Tema 01: venda de produtos da feira","autor":"Fernanda Lara","versao":"1.0"}

text

a) Content-Type do /status: application/json — Location do /inicio: http://127.0.0.1:8000
b) Acesse `/simular/abc`. Qual o status? Por que a closure nem chegou a rodar?
R: Status 404. A closure não rodou porque a restrição `->where('quantidade', '[0-9]+(\.[0-9]+)?')` no `routes/web.php` interceptou a requisição. Como "abc" não bate com a expressão regular, o Laravel barra antes de executar o código.
c) Em `/simular`, quais partes do MVC participaram? A classe do domínio é qual parte?
R: Participaram a Rota (Router), a Closure (que atua como Controller) e a classe `ProdutoPorPeso` (que atua como Model/Regra de Negócio).

## R04: Layout, menu e página inicial

a) Quais três arquivos o Blade juntou para montar a página inicial?
R: O layout (`layouts/app.blade.php`), o menu (`partials/menu.blade.php`) e a view de conteúdo (`inicio.blade.php`).
b) Por que os links do menu usam `route('inicio')` e não `href="/"`?
R: Porque a função `route()` gera a URL dinamicamente com base no nome da rota. Se a URL mudar no futuro, o link continua funcionando. Se usarmos `href="/"` fixo, o link quebra.

## R05: A lista pelo controller

a) Na view, a mesma linha `$produto->calcularPreco(2)` dá resultados calculados de formas diferentes. Explique por quê.
R: Por causa do **polimorfismo**. O controller envia uma lista de objetos de classes filhas diferentes (`ProdutoPorPeso` e `ProdutoUnitario`). Quando a view chama `calcularPreco(2)`, o PHP executa a implementação específica de cada classe filha.
b) Qual o caminho da requisição de `GET /produtos`? Onde entra a classe do domínio?
R: Navegador envia GET -> `routes/web.php` encontra a rota -> chama `ProdutoController@index` -> Controller instancia os objetos (classes do domínio) -> Envia para a view `produtos.index` -> A view gera o HTML. A classe do domínio entra na camada de Model, instanciada pelo Controller.

## R06: Detalhe, abort(404) e fallback

### Saídas
HTTP/1.1 404 Not Found
Content-Type: text/html; charset=utf-8

(Repetido para ambas as rotas)

text

a) Acesse `/produtos/99` e `/qualquer-coisa`. As duas dão 404, mas aparecem páginas diferentes. Quem respondeu em cada caso?
R: No `/produtos/99`, quem respondeu foi o método `show()` do controller, pois o `isset()` falhou e chamou `abort(404)`. No `/qualquer-coisa`, foi o `Route::fallback` no arquivo de rotas, pois a rota não existe.

## R07: JSON pelo controller

### Saídas
HTTP/1.1 200 OK
Content-Type: application/json

[{"nome":"Feijão","tipo":"por kg","preco":12},{"nome":"Rapadura","tipo":"por unidade","preco":5},{"nome":"Carne de Sol","tipo":"por kg","preco":45}]

text

b) Teste devolver `response()->json($this->itens())`, sem o `paraArray()`. O que aparece no JSON? Por quê?
R: A resposta vira um JSON vazio (`[{}, {}, {}]`) ou com os atributos protegidos. Isso acontece porque os atributos da classe são `private`, então o PHP não consegue serializá-los para JSON. Por isso o `paraArray()` é necessário.

## R08: Formulário de cadastro

a) Testes:
1. Enviar vazio: O Laravel barrou e mostrou a mensagem "The tipo field is required", "The nome field is required", etc.
2. Preço `abc`: O Laravel barrou com a mensagem "The preco field must be a number".
3. Preço `0`: A classe lançou exceção e o Laravel exibiu "O preço deve ser maior que zero".
4. Cadastro certo: Redirecionou para a lista com a mensagem verde "Feijão cadastrado!".

b) No teste (3), quem recusou: o validate ou a sua classe? Como a mensagem chegou até a tela?
R: Quem recusou foi a **sua classe** (`Produto`), dentro do método `criar()`. O `validate` do Laravel só checa se é numérico. A exceção lançada foi capturada pelo `try/catch` no controller, que redirecionou com `back()->withErrors()`.

c) Envie com `curl.exe -i -X POST http://127.0.0.1:8000/produtos` e cole a primeira linha.
HTTP/1.1 419 Page Expired

text
Por que o status é 419? R: Porque a requisição não enviou o token CSRF. O Laravel bloqueia POSTs sem o token para proteger contra ataques.

d) Por que a sessão guarda o array `$dados` e não o objeto `$produto`?
R: Porque o Laravel serializa a sessão em JSON. Objetos com atributos `private` não são serializados corretamente. Ao guardar o array, o método `criar()` reconstrói o objeto corretamente na próxima requisição.

e) Descreva, em texto, o caminho completo do teste (4).
R: Usuário preenche e clica em "Cadastrar" (POST) -> O Controller valida -> Cria o objeto -> Salva o array na sessão -> Redireciona (GET) para a lista -> A lista puxa os itens da sessão -> A view renderiza a mensagem de sucesso.

## R10: Testes finais e explicações

### route:list
GET|HEAD / .......................... inicio
GET|HEAD produtos ................... produtos.index
GET|HEAD produtos/json .............. produtos.json
GET|HEAD produtos/novo .............. produtos.create
POST produtos ................... produtos.store
GET|HEAD produtos/{indice} .......... produtos.show
GET|HEAD simular/{quantidade} .......
GET|HEAD status .....................
GET|HEAD sobre ......................
GET|HEAD manutencao .................

text

### Caminho de três requisições
1. Closure: GET /simular/2.5 -> Rota (web.php) -> Closure -> new ProdutoPorPeso -> Retorna texto com 200.
2. Controller e view: GET /produtos -> Rota -> ProdutoController@index -> View produtos.index -> HTML 200.
3. JSON: GET /produtos/json -> Rota -> ProdutoController@json -> paraArray() -> response()->json -> JSON 200.

### Perguntas de revisão
1. Qual a diferença entre uma requisição GET e uma POST? Dê um exemplo de cada no seu sistema.
R: GET envia dados pela URL e deve ser usada para leitura (ex: `/produtos`). POST envia dados no corpo da requisição e é usado para alterar estado/criar dados (ex: o formulário de cadastro).

2. O que o `declare(strict_types=1);` muda?
R: Ele força o PHP a checar os tipos exatamente como declarados. Se passar a string `'12'` para um parâmetro `float`, o PHP vai lançar um `TypeError` em vez de converter automaticamente.

3. Por que os atributos das suas classes são `private`? Como a view consegue mostrar o nome do item?
R: São `private` para garantir o **encapsulamento** e evitar alterações indevidas. A view consegue ler através dos métodos **getters** públicos (ex: `getNome()`).

4. Qual a diferença entre `{{ $x }}` e `{!! $x !!}` no Blade?
R: O `{{ }}` escapa os caracteres HTML (mais seguro contra XSS). O `{!! !!}` renderiza o HTML puro (perigoso se o dado vier do usuário).

5. No seu projeto, onde está o Model, a View e o Controller?
R: O **Model** está em `app/Domain/Feira` (nossas classes de domínio). O **Controller** está em `app/Http/Controllers`. A **View** está em `resources/views`.

6. O que acontece se uma rota nova for escrita abaixo do `Route::fallback`?
R: A rota nunca será acessada. O `fallback` captura qualquer requisição que não encontrou nenhuma rota acima dele, então rotas abaixo dele são ignoradas.

7. O que significam os códigos 200, 302, 404, 419 e 503?
R:
200 = OK (sucesso, ex: `/status`).
302 = Found (redirecionamento, ex: `/inicio`).
404 = Not Found (ex: `/produtos/99`).
419 = Page Expired (Token CSRF inválido, ex: POST sem token).
503 = Service Unavailable (ex: `/manutencao`).