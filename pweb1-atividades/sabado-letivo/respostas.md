# Respostas: sábado letivo (28/11/2026)

Nome: Fernanda Lara
Tema: Feira Digital

## R02: Classes do domínio

### Saída do tinker
```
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
```

a) Saída colada acima.
b) Tabela de classes preenchida no README.md: SIM  
c)  Devido ao padrão PSR-4 (usado pelo Composer). O framework usa o namespace para mapear onde o arquivo está. O namespace `App\Domain\Feira` aponta para a pasta `app/Domain/Feira`, e a classe `Produto` aponta para `Produto.php`. Se não bater, o autoload falha.

## R03: Rotas rápidas

### Saídas
```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.12
Cache-Control: no-cache, private
Date: Sat, 05 Dec 2026 21:07:33 GMT
Content-Type: application/json
Set-Cookie: XSRF-TOKEN=eyJpdiI6IjZaR0RiOXVDMGpKNlNBYzFITWZObXc9PSIsInZhbHVlIjoid2JmTTlnV3lxb1IxbndDaU1nRnlENU1hWVgrN2loZDZTNzV0R3FBMnFVVHEwa25tQXMxR1lKRXdkTVlBV3JnYTdwd0ZJTk9WRGszNFNDbzZZeGE3WGYyL2sxeHVqaWdWWmVxc2tDNFBOMmNTOExtRFI0aFk0dWJwQ1hiYm5zekoiLCJtYWMiOiIzNWE4YWViODZhODA1YWRhYzA0MjdmNzQ2NmI5NWU2YjlmNzYxZGQ5ZmE2MmFjNDk0OGU1ZjY3ODA5ZWRiMjcyIiwidGFnIjoiIn0%3D; expires=Sat, 05 Dec 2026 23:07:33 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6InFpVFZmSmJMdzBBRlpwUHdNYWhYM0E9PSIsInZhbHVlIjoiVmMzcThybXU3eTg1YlhKSmNueFJJRVpXK1htbDhkSnNrSnI4cDU5YUdRSll2aURYandSN3lGdVFEZlJqQnRoV0N4clNxTzlHeGtPL01nbjd1eUt3Y3dhREozNWp3dGh3S3QrYndjQmUrL1Q1RHpNSnIwMmJlTTJkVUREd0RONkEiLCJtYWMiOiJhODc1YzdiMzhhOTc2MDZlNDdhNmZhY2E2YTMwY2VhODYyYjU0NWI3ZWFhMzdkN2FhMGE3YzNmNDJmYmIwZTNiIiwidGFnIjoiIn0%3D; expires=Sat, 05 Dec 2026 23:07:33 GMT; Max-Age=7200; path=/; httponly; samesite=lax

{"sistema":"Feira Digital do Sert\u00e3o","tema":"Tema 01: venda de produtos da feira","autor":"Fernanda Lara","versao":"1.0"}
```

a) Content-Type do /status: application/json — Location do /inicio: _(responda aqui)_
b) _(responda aqui)_
c) _(responda aqui)_

## R04: Layout, menu e página inicial

a) _(responda aqui)_
b) _(responda aqui)_

## R05: A lista pelo controller

a) _(responda aqui)_
b) _(responda aqui)_

## R06: Detalhe, abort(404) e fallback

### Saídas
```
(cole aqui o curl.exe -i de /produtos/99 e /qualquer-coisa: primeira linha e Content-Type)
```

a) _(responda aqui)_
b) Saídas coladas acima.

## R07: JSON pelo controller

### Saídas
```
(cole aqui o curl.exe -i de /produtos/json)
```

a) Saída colada acima.
b) _(responda aqui)_

## R08: Formulário de cadastro

a) Testes:
1. Enviar vazio: _(o que apareceu)_
2. Preço `abc`: _(o que apareceu)_
3. Preço `0`: _(o que apareceu)_
4. Cadastro certo: _(o que apareceu)_

b) _(responda aqui)_

c)
```
(cole aqui a primeira linha do curl.exe -i -X POST)
```
_(por que 419?)_

d) _(responda aqui)_

e) _(responda aqui)_

## R10: Testes finais e explicações

### route:list
```
(cole aqui a saída de php artisan route:list --except-vendor)
```

### Caminho de três requisições
1. Closure: _(ex.: GET /simular/2 -> rota (web.php) -> closure -> objeto ProdutoPorPeso -> texto 200)_
2. Controller e view: _(responda aqui)_
3. JSON: _(responda aqui)_

### Perguntas de revisão
1. Qual a diferença entre uma requisição GET e uma POST? Dê um exemplo de cada no seu sistema.
   _(responda aqui)_
2. O que o `declare(strict_types=1);` muda? O que aconteceria ao passar `'12'` (texto) para um parâmetro `float` com ele ligado?
   _(responda aqui)_
3. Por que os atributos das suas classes são `private`? Como a view consegue mostrar o nome do item?
   _(responda aqui)_
4. Qual a diferença entre `{{ $x }}` e `{!! $x !!}` no Blade? Qual é mais seguro e por quê?
   _(responda aqui)_
5. No seu projeto, onde está o Model, a View e o Controller? (Lembre: ainda não usamos banco de dados.)
   _(responda aqui)_
6. O que acontece se uma rota nova for escrita abaixo do `Route::fallback`?
   _(responda aqui)_
7. O que significam os códigos 200, 302, 404, 419 e 503? Em que parte do seu sistema cada um aparece?
   _(responda aqui)_
