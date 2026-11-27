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

## Atividade 04
### O POST pelo curl devolveu 419. Que proteção é essa? Qual cookie da atividade 02 da aula anterior tem relação com ela?
É a proteção contra **CSRF (Cross-Site Request Forgery)**. Ela impede que sites maliciosos enviem requisições em nome do usuário. O cookie relacionado é o **`XSRF-TOKEN`** (ou `laravel_session`), que armazena o token de sessão. O Laravel exige que o formulário envie esse token junto com os dados para validar a requisição.

### Como um formulário da sua própria página consegue passar por essa proteção? (Vocêvai fazer isso na atividade 09.)
 Adicionando a diretiva **`@csrf`** dentro da tag `<form>`. Ela gera um campo oculto (`<input type="hidden" name="_token" value="...">`) com o token de segurança, que o Laravel valida automaticamente ao receber o POST.

## Atividade 05
### O HTML que o navegador recebeu (Ctrl+U) tem @extends ou @yield? Por quê? Quem transformou o Blade em HTML?
Não. O que aparece no navegador é apenas o HTML final e puro. O Blade é uma engine do lado do servidor (PHP). O Laravel processa todas as diretivas (@extends, @yield, @section) e gera o HTML estático antes de enviar a resposta para o navegador.

### Por que o CSS fica em public/css, e não em resources/views?
A pasta public é a única pasta do projeto acessível diretamente pelo navegador do usuário. Arquivos em resources são privados e precisam passar pelo processamento do PHP. Se o CSS ficasse lá, o navegador não conseguiria carregá-lo.

### O que acontece se você esquecer o @endsection?
O Laravel lança um erro de sintaxe (ParseError ou ViewException), pois a engine do Blade não consegue fechar o bloco da seção @section corretamente, interrompendo o carregamento da página.

## Atividade 06
### Qual a diferença entre {{ }} e {!! !!} ? Qual função da Aula 02 o {{ }} usa por baixo?
 O {{ }} escapa os caracteres especiais de HTML (como < e >), transformando-os em entidades seguras e evitando ataques XSS. O {!! !!} renderiza o conteúdo exatamente como foi digitado (HTML puro). Por baixo dos panos, o {{ }} usa a função nativa do PHP htmlspecialchars() (encapsulada no helper e() do Laravel).

### Por que usar @forelse em vez de @foreach com um @if separado?
 O @forelse já possui o bloco @empty embutido, permitindo tratar o caso de a lista estar vazia (mostrando uma mensagem amigável) sem precisar de um @if(count($produtos) > 0) antes do loop. Ele deixa o código mais limpo e legível.

## Atividade 07
### O que mudou na coluna de ação do route:list?
 Antes apareciam Closure (funções anônimas), agora aparecem os caminhos dos controllers (ex: App\Http\Controllers\PaginaController@inicio).

### Qual é o namespace do PaginaController? Por que ele bate com a pasta onde o arquivo está?
 O namespace é App\Http\Controllers. Ele bate com a pasta devido ao padrão PSR-4, onde o namespace reflete a estrutura de diretórios dentro de app/.

### O que acontece se você errar o nome do método na rota (por exemplo, 'sobr')?
 O Laravel lança um erro ReflectionException: Method App\Http\Controllers\PaginaController::sobr() does not exist.

## Atividade 08
### Na listagem, o mesmo método dá resultados diferentes para cada item. Que conceito da Aula 03 é esse?
 É o Polimorfismo. O método getDescricao() é chamado na listagem, mas cada classe filha (ProdutoUnitario, ProdutoPorPeso) retorna uma string diferente.

### O que o abort(404) faz? Qual status aparece no curl.exe -i de /produtos/99?
 O abort(404) interrompe a execução e renderiza a página de erro 404. No curl, o status retornado é 404 Not Found.

### Quem chama o seu controller? Descreva o caminho desde a URL até a view.
O usuário acessa a URL no navegador -> O arquivo public/index.php recebe a requisição -> O Kernel do Laravel processa e encontra a Rota -> A Rota chama o método do Controller -> O Controller prepara os dados e chama a View -> A View gera o HTML final.

## Atividade 09
### Quando a validação falha, por que os campos continuam preenchidos? Quem faz isso?
 Porque usamos a diretiva {{ old('nome') }} nos campos do formulário. Quando a validação falha, o Laravel devolve os dados da requisição anterior temporariamente na sessão (flash session). O helper old() recupera esses dados para que o usuário não precise digitar tudo de novo.

### Por que o store redireciona em vez de mostrar uma view diretamente?
Por causa do padrão Post/Redirect/Get (PRG). Se o store retornasse uma view direto, ao usuário apertar F5, o navegador tentaria reenviar o formulário (POST) novamente, duplicando o cadastro. O redirecionamento força o navegador a fazer um GET na página de listagem, evitando duplicidade.

### Os itens cadastrados continuam lá depois que você fecha o navegador? Por quê? O que vai resolver isso nas próximas aulas?
Não. Porque os dados estão salvos na sessão do PHP (no arquivo de sessão do servidor), que expira ao fechar o navegador ou após um tempo determinado. Para os dados persistirem, precisamos salvá-los em um Banco de Dados (utilizando Eloquent/Models), que é o tema das próximas aulas.