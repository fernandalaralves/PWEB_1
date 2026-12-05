# Respostas: Revisão Laravel (05/12/2026)

## Tarefa 01

a) Por que não copiar o vendor e o .env? O que fazem o composer install e o key:generate?
R: O `vendor` contém as dependências específicas da máquina anterior, e o `.env` tem configurações locais e chaves secretas. O `composer install` baixa as dependências corretas do `composer.json`, e o `key:generate` cria uma nova chave de criptografia para a aplicação.

b) Pelo rotas-antes.txt: quantas rotas o projeto tem? Quais são atendidas por closure e quais por controller?
R: O projeto tinha 9 rotas. Eram closures: `/status`, `/manutencao`, `/simular`, `/eco` e `/contato`. Eram controllers: `/` (inicio), `/produtos`, `/produtos/{indice}`. 

c) Se você precisou terminar algo do sábado, diga o quê.
R: Não foi necessário, pois as rotas e os controllers do sábado já estavam funcionando.

## Tarefa 02

a) As quatro saídas:
--method=POST: ANY inicio (RedirectController)
--name=produtos: produtos (index), produtos/{indice} (show)
--path=produtos: produtos (index), produtos/{indice} (show)
-v: Mostra as mesmas rotas, mas adiciona a coluna "Middleware" indicando `web` em todas.

b) Qual a diferença entre --name e --path?
R: O `--name` filtra pelo nome da rota (ex: `produtos.index`), enquanto o `--path` filtra pela URL (ex: `/produtos`). No caso atual, eles deram o mesmo resultado porque o padrão de URL e de nome da rota são os mesmos.

c) No -v, qual middleware aparece? Que três coisas dependem dele?
R: O middleware `web`. Ele é responsável por: 1. Sessão (usado no cadastro do sábado); 2. Proteção CSRF (erro 419); 3. Injeção de dependência (`Request`).

## Tarefa 03

a) curl -I de /catalogo e /inicio:
R: O `/catalogo` retorna **301 Moved Permanently** e o `/inicio` retorna **302 Found**. O 301 é usado para mudanças permanentes (o navegador guarda em cache), e o `/catalogo` merece pois o endereço antigo foi substituído definitivamente.

b) curl -i de /manutencao:
R: Retorna **503 Service Unavailable** e `Content-Type: text/html`. A diferença é que antes o Laravel devolvia texto puro (`text/plain`), agora devolve uma view HTML completa.

c) Quando usar Route::view e quando é preciso um controller?
R: Usa-se `Route::view` para páginas estáticas sem lógica. O controller é necessário quando há processamento, validação, regras de negócio ou busca de dados.

## Tarefa 04

a) Testes no terminal:
R: O `DELETE` retorna **405 Method Not Allowed** (a rota só aceita GET/POST). O `POST` retorna **302 Found** (redirecionou de volta para a página).

b) Testes no /eco:
R: O `GET` retorna **200 OK** com o JSON dos dados. O `PUT` retorna **419 unknown status** (CSRF Token Mismatch) ou **200 OK** se enviado com o token. O `any` aceita o verbo, mas a proteção do Laravel bloqueia se faltar o token.

c) Por que o DELETE deu um código e o POST outro?
R: O DELETE foi barrado (405) porque o `match` só permite GET e POST. O POST foi aceito (302) e a aplicação o processou, redirecionando em seguida.

## Tarefa 05

a) Resultados:
R: O `/simular` com quantidade 1 e 2.5 retornou a view HTML. Com `?formato=json` retornou o JSON. O `/simular` com indice 99 retornou erro 404.

b) Explique como cada pedaço da URL chegou a cada parâmetro.
R: O `$indice` e `$quantidade` vêm da URL (definidos na rota). O `$request` é injetado pelo Service Container do Laravel (por causa do middleware `web`).

c) Tire o = 1 do método. Copie o erro.
R: O erro é `Too few arguments to function...`. O parâmetro vira obrigatório e a rota não o envia.

## Tarefa 06

a) Saída do git diff --no-index:
R: O diff mostrou que as rotas de produtos mantiveram as mesmas URLs e nomes, apenas a estrutura do código-fonte ficou organizada.

b) O que deixou de se repetir no web.php?
R: Deixamos de repetir o nome do controller, o prefixo `/produtos` e o prefixo `produtos.` em cada linha. O arquivo ficou mais curto.

## Tarefa 07

a) Saída do route:list --path=admin:
R: Mostra as rotas `admin/`, `admin/limpar` e `admin/ajuda`, todas com o nome prefixado por `admin.`.

b) Cadastre dois itens, abra o painel, limpe e abra a lista.
R: O painel mostrou os 2 itens (contagem por tipo). Ao clicar em "Limpar", a sessão foi apagada e o painel voltou a mostrar 0.

c) Tire o ponto de name('admin.'). O que mudou?
R: As rotas passaram a se chamar `adminpainel` e `adminlimpar`. O menu que usa `route('admin.painel')` quebrou (deu erro de rota não definida).

## Tarefa 08

a) Sem o ->parameters, qual seria o nome do parâmetro?
R: O Laravel usaria o nome do recurso no singular (`{produto}`), e o nosso método `show(int $indice)` não funcionaria.

b) O link "Cadastrar" continuou funcionando. Por quê?
R: Porque usamos `route('produtos.create')`, que aponta para a rota nomeada. A URL pode mudar, mas o nome permanece.

c) O que apareceu em /produtos/abc antes e depois do Route::pattern?
R: Antes dava 404 e depois do pattern o Laravel bloqueia a requisição logo na entrada, impedindo que chegue ao controller.

d) Por que o redirecionamento de /produtos/novo precisa ficar acima do resource?
R: Porque o `resource` cria a rota `/produtos/{indice}`. Se o redirecionamento estiver abaixo, a URL `/novo` vai bater na rota de resource (interpretando "novo" como um índice) e dar erro 404, em vez de redirecionar.

## Tarefa 09

a) Saída do route:list --name=barracas:
R: Mostra as rotas `barracas.index` e `barracas.show`, apontando para o BarracaController.

b) Reescreva o only e except.
R: No 08, usamos `only(['index', 'create', 'store', 'show'])`. Poderíamos usar `except(['edit', 'update', 'destroy'])`. O `only` é mais curto quando se quer poucas rotas; o `except` é mais curto quando se quer quase todas.

c) Acesse /barracas/create. Qual rota atendeu?
R: A rota de fallback (404), pois não criamos a rota de create. Não deixamos as 7 rotas com métodos vazios para evitar expor funcionalidades que não existem e manter o código limpo.

## Tarefa 10

a) O que aconteceu com a rota nova antes e depois do route:clear?
R: A rota nova não aparecia no `route:list` e não funcionava. Após o `route:clear`, ela passou a funcionar. Não se deve usar cache durante o desenvolvimento para não perder tempo limpando cache a cada mudança.

b) O erro do nome repetido.
R: O Laravel não avisou porque sem cache ele sobrescreve o nome silenciosamente. O link do menu apontou para a última rota definida com aquele nome. O cache é bom porque ele valida a integridade e evita erros silenciosos.

c) Comparando rotas-antes e rotas-depois.
R: Havia 9 rotas e agora há 13 rotas (incluindo as do resource). As closures caíram de 5 para 2 (status e eco). Os endereços mudaram (novas rotas de admin, resource). Os nomes antigos (`produtos.index`, etc.) foram mantidos.

d) As 12 respostas.
1. **GET vs POST**: GET envia dados na URL, para buscar dados (ex: `/produtos`). POST envia no corpo, para criar dados (ex: formulário de cadastro).
2. **strict_types**: Obriga o PHP a respeitar o tipo exato. Passar `'12'` (string) para um `float` gera `TypeError`.
3. **Atributos private**: Garantem o encapsulamento. A view lê usando os getters (`getNome()`).
4. **Blade {{ }} vs {!! !!}**: O `{{ }}` escapa o HTML (mais seguro contra XSS). O `{!! !!}` renderiza HTML puro.
5. **Model, View, Controller**: Model está em `app/Domain/Feira`, View em `resources/views`, Controller em `app/Http/Controllers`.
6. **Rota abaixo do fallback**: Ela nunca será acessada, pois o fallback captura todas as requisições antes.
7. **Códigos 200, 302, 404, 419, 503**:
   - 200: OK (ex: `/produtos`).
   - 302: Found/Redirecionamento (ex: `/inicio`).
   - 404: Not Found (ex: `/produtos/99`).
   - 419: Page Expired/CSRF (ex: POST sem token).
   - 503: Service Unavailable (ex: `/manutencao`).