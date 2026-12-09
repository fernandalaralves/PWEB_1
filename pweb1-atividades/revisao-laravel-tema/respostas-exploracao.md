# Respostas: Explorando o projeto Laravel

## Bloco A: o caminho de toda requisicao

### A1

O caminho completo da requisicao `GET /produtos` e:

1. O navegador envia a requisicao para o servidor.
2. O arquivo `public/index.php` recebe a requisicao e carrega o framework.
3. O Laravel consulta `routes/web.php`, encontra a rota correspondente e a direciona para o `ProdutoController`.
4. O metodo `index()` do `ProdutoController` e executado, busca os dados e os envia para a view.
5. A view `resources/views/produtos/index.blade.php` e renderizada.
6. A view `resources/views/layouts/app.blade.php` envolve o conteudo, incluindo o menu de `resources/views/partials/menu.blade.php`, e gera o HTML final enviado ao navegador.

### A2

O `public/index.php` carrega o autoload do Composer em `vendor/autoload.php` e o bootstrap do Laravel em `bootstrap/app.php`. No Laravel, a URL `/produtos` nao corresponde a um arquivo fisico `produtos.php`, pois o sistema usa um _front controller_ que intercepta todas as requisicoes e as encaminha pelo sistema de rotas.

### A3

**a)** A requisicao `/barraca/2` passa pela rota definida em `routes/web.php`. Ela nao usa controller nem view: o closure da rota retorna o HTML diretamente.

**b)** Isso nao segue o padrao recomendado do Laravel. Os principais problemas sao:

- Logica e apresentacao ficam misturadas no arquivo de rotas.
- Os dados nao possuem encapsulamento ou organizacao adequada.
- O HTML fica misturado com a logica da aplicacao.
- Com o crescimento do array, a rota se torna dificil de manter.

**c)** Ao acessar `/barraca/9`, ocorre um erro porque a chave `9` nao existe no array. Ao acessar `/barraca/abc`, ocorre um erro porque a chave `abc` nao existe.

**d)** No projeto, o trabalho equivalente e feito pela rota `/barracas/{barraca}` em `routes/web.php`, que aponta para o metodo `show()` do `BarracaController`. Esse metodo prepara os dados e retorna `resources/views/barracas/show.blade.php`.

### A4

O codigo-fonte das dez primeiras linhas da pagina `/sobre` e:

```html
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Sobre | Feira Digital</title>
</head>
<body>
    <nav style="background: #333; padding: 15px;">
        <a href="http://127.0.0.1:8000/" style="color: white; margin-right: 15px;">Inicio</a>
        <a href="http://127.0.0.1:8000/produtos" style="color: white; margin-right: 15px;">Produtos</a>
```

Os comandos `@extends`, `@section` e `@include` nao aparecem porque Blade os processa no servidor. O Laravel os compila e gera o HTML final recebido pelo navegador.

## Bloco B: criar e rodar um projeto Laravel

### B1

Ferramentas necessarias:

| Ferramenta | Finalidade | Comando de verificacao |
|---|---|---|
| PHP | Executar o Laravel | `php -v` |
| Composer | Gerenciar as dependencias | `composer -v` |
| Git | Controlar versoes | `git --version` |
| Node.js/NPM | Opcional para assets e Vite | `node -v` |

### B2

No `composer.json`, o PHP e exigido na secao `require`, por exemplo `"php": "^8.2"`, e o Laravel aparece como dependência `laravel/framework`. O comando `php artisan --version` mostra a versao instalada do Laravel. A versao do framework deve ser compatível com a versao exigida do PHP.

### B3

Para criar o projeto:

```bash
composer create-project laravel/laravel feira
```

O comando:

1. Baixa o esqueleto do Laravel.
2. Executa o `composer install`.
3. Cria o arquivo `.env.example`.
4. Gera uma chave de aplicacao.

Para iniciar o servidor local:

```bash
php artisan serve
```

Usamos dois terminais porque um fica ocupado com o servidor, enquanto o outro executa comandos Git, `route:list` e testes.

### B4

O `.env` guarda variaveis de ambiente:

- `APP_NAME`: nome do sistema;
- `APP_DEBUG`: ativa ou desativa a exibicao detalhada de erros;
- `APP_URL`: URL base da aplicacao.

O `.env` nao deve ser enviado ao GitHub porque o `.gitignore` impede seu rastreamento e ele pode conter chaves secretas. Um colega pode usar o `.env.example` como modelo para criar o proprio `.env`.

### B5

Comandos utilizados:

| Comando | Utilidade |
|---|---|
| `composer install` | Instala as dependencias |
| `composer require pacote` | Adiciona uma dependencia |
| `php artisan serve` | Inicia o servidor local |
| `php artisan route:list` | Lista as rotas |
| `php artisan make:controller NomeController` | Cria um controller |
| `php artisan make:model Nome` | Cria um model |
| `php artisan migrate` | Executa as migracoes |
| `php artisan tinker` | Abre o terminal interativo |
| `php artisan key:generate` | Gera a chave de criptografia |
| `php artisan route:cache` | Cria o cache de rotas |
| `php artisan route:clear` | Limpa o cache de rotas |
| `git add` | Prepara os arquivos |
| `git commit` | Registra as alteracoes |
| `git push` | Envia alteracoes ao repositorio |

## Bloco C: as pastas do Laravel

### C1

| Caminho | Uso | Interacao no projeto |
|---|---|---|
| `app/Http/Controllers` | Controllers | Controllers da aplicação foram criados |
| `app/Models` | Models Eloquent | Não foi usado diretamente; os dados do projeto ficam em `app/Domain/Feira` |
| `routes` | Rotas | Rotas alteradas em `routes/web.php` |
| `resources/views` | Views Blade | Layout, produtos, barracas e outras telas criadas |
| `public` | Raiz publica | CSS criado em `public/css` |
| `public/css` | Estilos publicos | Arquivo `style.css` criado |
| `vendor` | Dependencias do Composer | Nao alterado diretamente |
| `config` | Configuracoes | Nao alterado diretamente |
| `database` | Migracoes e banco | Migracoes executadas |
| `storage/logs` | Logs | Arquivo de log consultado |
| `bootstrap` | Inicializacao | Nao alterado diretamente |
| `tests` | Testes | Nao alterado |
| `.env` | Variaveis locais | Configurado |
| `.env.example` | Modelo do `.env` | Nao alterado |
| `artisan` | Interface CLI | Usado no terminal |
| `composer.json` | Dependencias | Nao alterado |

### C2

O arquivo de log e `storage/logs/laravel.log`. A primeira linha do erro mais recente contem data, mensagem principal e nivel de gravidade. Por exemplo: `Route [admin.painel] not defined`.

### C3

Os arquivos em `app/Models` herdam normalmente de `Illuminate\Database\Eloquent\Model`. `User.php` representa a tabela de usuarios. O projeto nao possui `Produto.php` nessa pasta porque os dados ficam em memoria, em arrays ou na sessao. As classes de dominio ficam em `app/Domain/Feira`.

### C4

O `style.css` fica em `public/css` porque `public` e a unica pasta acessivel diretamente pelo navegador. O helper `asset()` gera a URL publica do arquivo.

### C5

A view padrao de erro 404 fica em:

```text
vendor/laravel/framework/src/Illuminate/Foundation/Exceptions/views/404.blade.php
```

A pasta `vendor` nunca deve ser editada manualmente, pois e gerada pelo Composer e pode ser substituida.

### C6

No `bootstrap/app.php`, a rota de integridade (`health`) e definida na secao `withRouting`, normalmente apontando para `/up` ou `/health`, dependendo da versao.

## Bloco D: rotas

### D1

As rotas do site ficam em `routes/web.php`; `routes/console.php` e destinada a comandos de CLI. O projeto nao usa `routes/api.php` porque nao foi criado como uma API, mas como um frontend web.

### D2

Exemplo da rota Sobre:

```php
Route::view('/sobre', 'sobre', ['versao' => '2.0'])->name('sobre');
```

| Item | Valor |
|---|---|
| Verbo | `GET` |
| Endereco | `/sobre` |
| Acao | Exibe a view `sobre` |
| Nome | `sobre` |

`GET` envia dados pela URL. `POST` envia dados no corpo da requisicao, como em formularios.

### D3

```php
Route::get('/produto/{id}', function ($id) {
    // ...
})->whereNumber('id');
```

- `{id}` recebe o identificador da rota.
- `whereNumber('id')` aceita apenas numeros.
- `/produto/7` e atendida com sucesso.
- `/produto/abc` retorna `404`.
- `/produto` retorna `404` por faltar o parametro.

### D4

```php
Route::get('/saudacao/{nome?}', function ($nome = 'visitante') {
    return "Ola, {$nome}";
});
```

O `?` torna o parametro opcional. Sem o valor padrao, o Laravel reclama de argumento faltando ao acessar `/saudacao`.

### D5

`Route::view` e adequado para paginas estaticas. Controllers sao necessarios para regras, dados e processamento; `Route::redirect` cria um redirecionamento.

O teste com `curl -I` mostrou:

- `/loja`: `302`, redirecionamento temporario.
- `/mercado`: `301`, redirecionamento permanente.

### D6

`Route::match(['get', 'post'], '/formulario', ...)` aceita somente `GET` e `POST`.

- `GET`: `200 OK`.
- `POST` sem CSRF: `419 Page Expired`.
- `POST` com CSRF: `302 Found`.
- `DELETE`: `405 Method Not Allowed`.

`Route::any` aceitaria outros verbos HTTP.

### D7

O nome e definido com `->name('nome')`. Ele permite usar `route('nome')` para gerar URLs, preservando os links quando o endereco muda.

Ao mudar `/sobre` para `/quem-somos` e manter o nome `sobre`, o menu que usa `route('sobre')` continua funcionando.

### D8

No Tinker:

```php
route('saudacao', 'Ana')          // URL com Ana
route('saudacao')                 // URL sem parametros
route('soma', ['a' => 2, 'b' => 3])
route('barracas.show', 2)
```

O helper `route()` recebe o nome da rota e os parametros, monta a URL e usa `localhost` como URL base no ambiente local.

### D9

O `php artisan route:list` apresenta as colunas `Method`, `URI`, `Name`, `Action` e `Middleware`.

| Opcao | Finalidade |
|---|---|
| `--name=produtos` | Filtra pelo nome da rota |
| `--path=admin` | Filtra pela URL |
| `--method=POST` | Filtra pelo verbo HTTP |

### D10

`Route::controller(NomeController::class)` agrupa metodos de um mesmo controller. `prefix` adiciona um prefixo a todas as URLs e `name` adiciona um prefixo aos nomes das rotas. O ponto em `admin.` separa os segmentos dos nomes.

Sem o agrupamento, seriam necessarias rotas individuais com URLs e nomes completos.

### D11

O cache de rotas salva o mapa de rotas para tornar o carregamento mais rapido.

```bash
php artisan route:cache
php artisan route:clear
php artisan optimize:clear
```

O cache ajuda em producao, mas atrapalha o desenvolvimento porque alteraçoes podem nao aparecer ate o cache ser limpo. O arquivo gerado fica em `bootstrap/cache/routes-v7.php`.

## Bloco E: controllers

### E1

```bash
php artisan make:controller NomeController
```

O arquivo e criado em `app/Http/Controllers`. O namespace representa o caminho da classe. `class NomeController extends Controller` faz a classe herdar o controller base. A convencao de nome e `NomeController`.

### E2

Na rota, controller e metodo sao informados assim:

```php
[NomeController::class, 'metodo']
```

A classe precisa ser importada com `use` no inicio do arquivo. Sem o import ou sem o controller criado, o Laravel mostra `Target class [NomeController] does not exist`.

### E3

Em uma rota como `/soma/{a}/{b}`, os valores chegam como texto. O parametro recebido pode ser convertido para inteiro com declaracoes como `int $a`.

### E4

Dados sao enviados para a view assim:

```php
view('inicio', ['chave' => $valor])
```

A chave vira o nome da variavel recebida pela view. Se a view usar `$subtitulo` sem o controller enviá-lo, sera exibido `Undefined variable $subtitulo`.

### E5

O texto `Ana` em `/saudacao/Ana` percorre:

1. `routes/web.php`: recebe o parametro na rota.
2. `PaginaController.php`: envia o valor pelo metodo `saudacao`.
3. `resources/views/saudacao.blade.php`: renderiza a variavel `$nome`.

A view nao consegue ler a URL diretamente; ela depende dos dados enviados pelo controller.

### E6

```bash
php artisan make:controller NomeController --resource
```

Metodos gerados: `index`, `create`, `store`, `show`, `edit`, `update` e `destroy`.

Usamos `only(['index', 'show'])` nas barracas para restringir o recurso. Assim, `/barracas/create` nao existe e retorna `404`.

### E7

O metodo auxiliar `barracas()` e `private` porque somente o controller deve utiliza-lo. O metodo `show` usa `abort(404)` quando o indice nao existe.

### E8

No metodo `store`:

- `$request` contem os dados enviados pelo formulario.
- `validate` aplica as regras.
- `session()->push` adiciona o dado na sessao.
- `redirect()->route()->with()` redireciona com uma mensagem.

O metodo redireciona em vez de renderizar uma view para evitar o reenvio do formulario ao atualizar a pagina. Esse padrão e chamado Post/Redirect/Get.

## Bloco F: views e Blade

### F1

As views ficam em `resources/views` e usam a extensao `.blade.php`.

```bash
php artisan make:view barracas.show
```

O comando cria `resources/views/barracas/show.blade.php`; o ponto e convertido em barra. `view('produtos.index')` encontra `resources/views/produtos/index.blade.php`.

### F2

- `@extends`: define o layout pai.
- `@section`: cria uma area de conteudo.
- `@yield`: exibe o conteudo no layout.
- `@include`: insere um partial.

Se a pagina usa `@section('conteudo_errado')`, o layout com `@yield('conteudo')` nao encontra o bloco e deixa essa area vazia.

### F3

Para alterar o rodape de todas as paginas, edita-se `resources/views/layouts/app.blade.php`. Para alterar o menu, edita-se `resources/views/partials/menu.blade.php`. Todas as paginas usam esses arquivos compartilhados.

### F4

Para adicionar o campo `origem`:

1. Adicionar o input em `resources/views/produtos/create.blade.php`.
2. Validar e armazenar o campo em `ProdutoController@store`.
3. Exibir o campo em `resources/views/produtos/index.blade.php`.

Produtos antigos nao terao origem. Pode-se usar `old()` no formulario e o operador `??` na exibicao para mostrar um valor padrao.

### F5

```blade
{{ $nome }}
{!! $nome !!}
```

- `{{ }}` escapa o HTML e protege contra XSS.
- `{!! !!}` renderiza HTML sem escapar, portanto somente deve ser usado com conteudo confiavel.

### F6

`@forelse` percorre uma lista e possui `@empty` para o caso de lista vazia.

- `@empty`: exibe uma mensagem quando nao existem itens.
- `@if`: verifica o estado da quantidade, como mostrar “Esgotado”.

`@forelse` e conveniente porque resolve a verificacao da lista vazia sem uma estrutura separada.

### F7

- `action="{{ route('produtos.store') }}"`: define o destino do formulario.
- `@csrf`: gera o token de seguranca.
- `old('nome')`: preserva o valor apos erro de validacao.
- `@error('nome')`: exibe o erro do campo.

Sem `@csrf`, uma requisicao POST retorna `419 Page Expired`. Blade gera um campo oculto semelhante a:

```html
<input type="hidden" name="_token" value="...">
```

## Bloco G: convencoes

### G1

As convencoes principais sao:

- Controller: `NomeController`;
- View: `pasta/nome.blade.php`;
- Nome de rota: `nome.recurso.acao`;
- URL: plural do recurso;
- Metodos resource: `index`, `create`, `store`, `show`, `edit`, `update`, `destroy`;
- Parametro: singular do recurso.

Em `Route::resource('animais', Controller::class)`, o Laravel poderia gerar o parametro `{animai}` por erro de pluralizacao. Corrija com:

```php
->parameters(['animais' => 'animal'])
```

### G2

Seguir convencoes economiza codigo porque o framework sabe onde encontrar controllers, views e nomes de rotas. Por exemplo, `ProdutoController` indica que a view do recurso deve ficar em `resources/views/produtos`.

## Bloco H: os erros mais comuns

### H1

| Erro ou sintoma | Causa | Correcao |
|---|---|---|
| `php` nao reconhecido | PHP fora do `PATH` | Instalar o PHP e adicionar ao `PATH` |
| Falha ao ouvir `127.0.0.1:8000` | Porta em uso | Usar outra porta ou encerrar o processo anterior |
| `404 Not Found` | Rota ou arquivo inexistente | Criar/corrigir a rota ou view |
| `405 Method Not Allowed` | Verbo HTTP incorreto | Usar o verbo permitido |
| `419 Page Expired` | Token CSRF ausente | Adicionar `@csrf` |
| `Target class ... does not exist` | Controller/importacao incorreto | Verificar o `use` e o nome da classe |
| `Route ... not defined` | Rota nao nomeada | Definir o nome com `->name()` |
| Falta parametro obrigatorio | Parametro nao informado | Passar o parametro ou torna-lo opcional |
| `ArgumentCountError` | Argumento obrigatorio ausente | Passar o argumento ou definir valor padrao |
| `View ... not found` | Nome ou arquivo incorreto | Criar ou corrigir a view |
| `Undefined variable` | Variavel nao enviada | Enviar a variavel pelo controller |
| Pagina sem estilo | CSS nao carregado | Corrigir o caminho ou usar `asset()` |

### H2

Durante o estudo, os erros devem ser provocados, registrados e corrigidos. Em seguida, o projeto precisa voltar ao estado funcional.

## Bloco I: sintese

### I1

Passo a passo para criar a pagina Contato:

1. Criar a rota em `routes/web.php`:

```php
Route::get('/contato-feira', [PaginaController::class, 'contatoFeira'])
    ->name('contato-feira');
```

2. Criar o metodo no `PaginaController`:

```php
public function contatoFeira()
{
    return view('contato-feira', [
        'telefone' => '(88) 99999-9999',
    ]);
}
```

3. Criar `resources/views/contato-feira.blade.php`:

```blade
@extends('layouts.app')

@section('conteudo')
    <p>{{ $telefone }}</p>
@endsection
```

4. Adicionar o link em `resources/views/partials/menu.blade.php`:

```blade
<a href="{{ route('contato-feira') }}">Contato</a>
```

5. Testar o endereco `/contato-feira` no navegador.
