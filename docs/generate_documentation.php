<?php

$root = dirname(__DIR__);
$output = $root . DIRECTORY_SEPARATOR . 'docs' . DIRECTORY_SEPARATOR . 'Documentacao_Pokedex_Laravel_TCC.docx';

function x(string|int|float|null $value): string
{
    return htmlspecialchars((string) $value, ENT_XML1 | ENT_COMPAT, 'UTF-8');
}

function paragraph(string $text = '', string $style = 'Normal', array $options = []): string
{
    $align = $options['align'] ?? null;
    $pageBreak = $options['pageBreak'] ?? false;
    $spacingAfter = $options['after'] ?? null;

    $pPr = '<w:pPr>';

    if ($style !== 'Normal') {
        $pPr .= '<w:pStyle w:val="' . x($style) . '"/>';
    }

    if ($align) {
        $pPr .= '<w:jc w:val="' . x($align) . '"/>';
    }

    if ($spacingAfter !== null) {
        $pPr .= '<w:spacing w:after="' . (int) $spacingAfter . '"/>';
    }

    $pPr .= '</w:pPr>';

    $break = $pageBreak ? '<w:r><w:br w:type="page"/></w:r>' : '';

    return '<w:p>' . $pPr . $break . '<w:r><w:t xml:space="preserve">' . x($text) . '</w:t></w:r></w:p>';
}

function heading(string $text, int $level = 1): string
{
    return paragraph($text, 'Heading' . $level);
}

function codeBlock(string $text): string
{
    $xml = '';

    foreach (explode("\n", trim($text, "\n")) as $line) {
        $xml .= paragraph($line, 'CodeBlock', ['after' => 0]);
    }

    return $xml . paragraph('');
}

function tableXml(array $rows): string
{
    $xml = '<w:tbl><w:tblPr><w:tblStyle w:val="TableGrid"/><w:tblW w:w="0" w:type="auto"/><w:tblBorders>'
        . '<w:top w:val="single" w:sz="6" w:space="0" w:color="7F7F7F"/>'
        . '<w:left w:val="single" w:sz="6" w:space="0" w:color="7F7F7F"/>'
        . '<w:bottom w:val="single" w:sz="6" w:space="0" w:color="7F7F7F"/>'
        . '<w:right w:val="single" w:sz="6" w:space="0" w:color="7F7F7F"/>'
        . '<w:insideH w:val="single" w:sz="6" w:space="0" w:color="BFBFBF"/>'
        . '<w:insideV w:val="single" w:sz="6" w:space="0" w:color="BFBFBF"/>'
        . '</w:tblBorders></w:tblPr>';

    foreach ($rows as $rowIndex => $row) {
        $xml .= '<w:tr>';

        foreach ($row as $cell) {
            $style = $rowIndex === 0 ? 'TableHeader' : 'TableCell';
            $xml .= '<w:tc><w:tcPr><w:tcW w:w="3200" w:type="dxa"/></w:tcPr>' . paragraph((string) $cell, $style) . '</w:tc>';
        }

        $xml .= '</w:tr>';
    }

    return $xml . '</w:tbl>' . paragraph('');
}

$body = '';

$body .= paragraph('Sumário', 'Title');
$toc = [
    '1. INTRODUÇÃO ............................................................ 1',
    '2. SITUAÇÃO PROBLEMA ..................................................... 2',
    '3. LEVANTAMENTO DE REQUISITOS ............................................ 3',
    '3.1 REQUISITOS FUNCIONAIS ................................................ 3',
    '3.2 REQUISITOS NÃO FUNCIONAIS ............................................ 4',
    '3.3 REGRAS DE NEGÓCIO .................................................... 5',
    '3.4 HISTÓRIAS DE USUÁRIOS ................................................ 6',
    '4. METODOLOGIA .......................................................... 7',
    '5. PROTOTIPAGEM ......................................................... 8',
    '6. DIAGRAMAS ............................................................ 9',
    '6.1 DIAGRAMA DE CLASSE .................................................. 10',
    '6.2 DIAGRAMA DE SEQUÊNCIA ............................................... 11',
    '6.3 BANCO DE DADOS ...................................................... 12',
    '6.3.1 MODELO CONCEITUAL ................................................. 13',
    '6.3.2 MODELO LÓGICO ..................................................... 14',
    '7. CONCLUSÃO ........................................................... 15',
];

foreach ($toc as $line) {
    $body .= paragraph($line, preg_match('/^(3\.\d|6\.\d)/', $line) ? 'Toc2' : 'Toc1');
}

$body .= paragraph('', 'Normal', ['pageBreak' => true]);

$body .= heading('1. INTRODUÇÃO');
$body .= paragraph('Este documento apresenta a documentacao tecnica e academica da aplicacao Pokédex desenvolvida em Laravel. O sistema tem como finalidade consultar, cadastrar, editar, listar e visualizar Pokemon, integrando dados externos da PokeAPI com persistencia local em banco de dados relacional.');
$body .= paragraph('A aplicacao utiliza a arquitetura MVC do Laravel, separando responsabilidades entre Models, Controllers, Requests, Resources, Services, Views Blade, rotas web e rotas de API. O projeto tambem possui uma camada especifica de servico para comunicacao com a PokeAPI, armazenamento de imagens e cache local dos Pokemon consultados.');
$body .= paragraph('A interface foi projetada para remeter a uma Pokedex real, com tela de scanner, cards de catalogo, indicadores visuais, busca local, busca remota, Pokemon aleatorio, CRUD completo, upload de imagens, visualizacao de sprites normais e shiny e navegacao pela linha evolutiva.');

$body .= heading('2. SITUAÇÃO PROBLEMA');
$body .= paragraph("Durante a execucao do sistema foi identificado o erro SQL 1054: Unknown column 'abilities' in 'order clause'. Esse erro ocorre quando o MySQL recebe uma instrucao ORDER BY abilities, mas a tabela pokemons nao possui uma coluna fisica chamada abilities.");
$body .= paragraph('A analise do schema confirmou que a coluna correta no banco e habilidades. A aplicacao passou por uma padronizacao de nomes em portugues, mantendo aliases de compatibilidade no model para atributos em ingles, como abilities, types e evolution. O ponto de ordenacao do catalogo local esta no metodo PokemonController::index, onde o parametro sort da requisicao determina a coluna utilizada no orderBy.');
$body .= paragraph('A solucao aplicada foi centralizar e endurecer o mapeamento de ordenacao no metodo Pokemon::sortColumnFor(). Assim, valores externos como abilities, ability, habilidades ou habilidade sao sempre convertidos para a coluna real habilidades antes de chegar ao orderBy. Dessa forma, o sistema nao repassa nomes de parametros diretamente ao SQL e evita erros de coluna inexistente.');
$body .= tableXml([
    ['Item analisado', 'Resultado tecnico'],
    ['Tabela afetada', 'pokemons'],
    ['Coluna inexistente', 'abilities'],
    ['Coluna valida', 'habilidades'],
    ['Origem funcional', 'Filtro/ordenacao do catalogo local em PokemonController::index'],
    ['Correcao', 'Mapeamento seguro em Pokemon::sortColumnFor() antes do orderBy'],
    ['Validacao', 'Teste automatizado cobrindo /pokemon?sort=abilities sem erro SQL'],
]);

$body .= heading('3. LEVANTAMENTO DE REQUISITOS');
$body .= paragraph('O levantamento de requisitos foi realizado a partir das funcionalidades existentes, das necessidades de apresentacao academica e dos novos recursos solicitados para evolucao e shiny. Os requisitos foram separados em funcionais, nao funcionais, regras de negocio e historias de usuario.');

$body .= heading('3.1 REQUISITOS FUNCIONAIS', 2);
$body .= tableXml([
    ['Codigo', 'Requisito funcional'],
    ['RF01', 'Permitir listar Pokemon cadastrados no banco local com paginacao.'],
    ['RF02', 'Permitir buscar Pokemon por nome ou numero da Pokedex.'],
    ['RF03', 'Consultar a PokeAPI quando o Pokemon nao existir no banco local.'],
    ['RF04', 'Persistir Pokemon importados da PokeAPI no banco local.'],
    ['RF05', 'Permitir cadastro manual de Pokemon com validacao de campos.'],
    ['RF06', 'Permitir edicao e exclusao de Pokemon cadastrados.'],
    ['RF07', 'Permitir upload de imagem propria para um Pokemon.'],
    ['RF08', 'Exibir tipos, habilidades, descricao, altura, peso e status base.'],
    ['RF09', 'Exibir Pokemon aleatorio utilizando a PokeAPI como fonte.'],
    ['RF10', 'Disponibilizar endpoints JSON para consulta por nome, numero e aleatorio.'],
    ['RF11', 'Exibir sprite normal obtido de sprites.front_default.'],
    ['RF12', 'Exibir sprite shiny obtido de sprites.front_shiny quando disponivel.'],
    ['RF13', 'Alternar normal/shiny dinamicamente sem recarregar a pagina.'],
    ['RF14', 'Exibir a linha evolutiva completa em cards clicaveis.'],
    ['RF15', 'Permitir navegar entre evolucoes anteriores e proximas via chamadas AJAX.'],
]);

$body .= heading('3.2 REQUISITOS NÃO FUNCIONAIS', 2);
$body .= tableXml([
    ['Codigo', 'Requisito nao funcional'],
    ['RNF01', 'Utilizar Laravel 13, PHP 8.5 e padrao MVC.'],
    ['RNF02', 'Manter integracao com a PokeAPI sem remover funcionalidades existentes.'],
    ['RNF03', 'Evitar consultas externas desnecessarias quando o Pokemon ja esta no banco local.'],
    ['RNF04', 'Utilizar cache para informacoes estaveis, como a quantidade de especies.'],
    ['RNF05', 'Manter interface responsiva para desktop e dispositivos moveis.'],
    ['RNF06', 'Validar entradas de formulario por Form Requests.'],
    ['RNF07', 'Armazenar imagens de forma controlada e remover arquivos antigos na exclusao/substituicao.'],
    ['RNF08', 'Garantir fallback visual quando imagem ou sprite shiny nao estiver disponivel.'],
    ['RNF09', 'Evitar SQL dinamico inseguro em filtros e ordenacoes.'],
    ['RNF10', 'Manter cobertura por testes automatizados para fluxos criticos.'],
]);

$body .= heading('3.3 REGRAS DE NEGÓCIO', 2);
$body .= tableXml([
    ['Codigo', 'Regra de negocio'],
    ['RN01', 'O numero da Pokedex deve ser unico para cada Pokemon.'],
    ['RN02', 'Cada Pokemon deve possuir ao menos um tipo e no maximo dois tipos.'],
    ['RN03', 'Habilidades devem ser normalizadas em lista, aceitando entrada separada por virgula.'],
    ['RN04', 'Ao consultar a PokeAPI, o sistema deve salvar o resultado para reutilizacao local.'],
    ['RN05', 'Quando houver imagem enviada pelo usuario, ela deve ter prioridade sobre a imagem remota armazenada.'],
    ['RN06', 'A linha evolutiva deve preservar todos os Pokemon relacionados, inclusive evolucoes anteriores.'],
    ['RN07', 'Caso nao exista sprite shiny, o sistema deve permanecer no sprite normal e informar indisponibilidade.'],
    ['RN08', 'Ordenacoes vindas da requisicao devem ser convertidas para colunas reais do banco.'],
]);

$body .= heading('3.4 HISTÓRIAS DE USUÁRIOS', 2);
$body .= tableXml([
    ['Codigo', 'Historia de usuario'],
    ['HU01', 'Como usuario, quero buscar um Pokemon por nome ou numero para visualizar rapidamente seus dados.'],
    ['HU02', 'Como usuario, quero cadastrar Pokemon manualmente para complementar o banco local.'],
    ['HU03', 'Como usuario, quero editar informacoes e imagem para corrigir dados da Pokedex.'],
    ['HU04', 'Como usuario, quero ver a linha evolutiva completa para entender a progressao do Pokemon.'],
    ['HU05', 'Como usuario, quero clicar em uma evolucao para trocar o Pokemon exibido sem recarregar a pagina.'],
    ['HU06', 'Como usuario, quero alternar entre sprite normal e shiny para comparar as variantes visuais.'],
    ['HU07', 'Como apresentador do TCC, quero uma interface visualmente fiel a uma Pokedex para demonstrar o projeto.'],
]);

$body .= heading('4. METODOLOGIA');
$body .= paragraph('A metodologia adotada foi incremental, iniciando pela analise do erro critico de banco de dados, seguindo para refatoracao do contrato de dados, evolucao da interface e validacao por testes automatizados. O desenvolvimento preservou funcionalidades existentes e adicionou recursos sem quebrar a integracao com a PokeAPI.');
$body .= paragraph('Na camada backend, foram utilizadas migrations para evoluir o schema, Models para representar o dominio, Form Requests para validacao, Controllers para orquestracao web, Resources para padronizar respostas JSON e Services para concentrar regras de comunicacao externa e armazenamento de imagens.');
$body .= paragraph('A integracao com a PokeAPI ocorre por meio de requisicoes HTTP para /pokemon/{id ou nome}, /pokemon-species/{id} e evolution-chain. O sistema mapeia sprites.front_default, sprites.front_shiny, tipos, habilidades, status base, descricao, geracao e cadeia evolutiva. Quando o Pokemon e importado, os dados sao persistidos em pokemons, funcionando como cache local.');
$body .= paragraph('O cache tambem e utilizado no fluxo de Pokemon aleatorio para armazenar temporariamente a quantidade de especies disponiveis na PokeAPI. Essa estrategia reduz chamadas repetidas e melhora a resiliencia da aplicacao.');

$body .= heading('5. PROTOTIPAGEM');
$body .= paragraph('A prototipagem visual foi baseada em uma Pokedex fisica, com corpo vermelho, lente superior, tela escura, grade de scanner, linha de varredura, console lateral e botoes de acao. A tela principal prioriza a experiencia de consulta, enquanto a listagem inferior organiza os registros locais em cards.');
$body .= paragraph('A evolucao da interface incluiu cards de linha evolutiva, setas entre estagios, realce do Pokemon atual, botoes clicaveis para navegar por evolucoes e troca dinamica de dados por API. O recurso shiny recebeu botao dedicado, estado visual ativo, brilho especial e transicao suave de sprite.');
$body .= paragraph('As telas de CRUD seguem o mesmo sistema visual, mantendo consistencia de campos, botoes, mensagens e upload com preview de imagem. A ficha detalhada concentra os dados completos e tambem recebeu suporte a shiny e evolucoes navegaveis.');

$body .= heading('6. DIAGRAMAS');
$body .= paragraph('Os diagramas a seguir descrevem a estrutura de classes, a sequencia de consulta/importacao, o fluxo do sistema e a modelagem do banco de dados.');

$body .= heading('6.1 DIAGRAMA DE CLASSE', 2);
$body .= codeBlock(<<<'UML'
+---------------------+        +----------------------+
| PokemonController   |        | PokemonLookupController |
+---------------------+        +----------------------+
| index()             |        | show()               |
| show()              |        | random()             |
| store()             |        +----------+-----------+
| update()            |                   |
| destroy()           |                   v
+----------+----------+        +----------------------+
           |                   | PokeApiService       |
           |                   +----------------------+
           |                   | findOrImport()       |
           |                   | random()             |
           |                   | mapPokemon()         |
           |                   | evolutionChain()     |
           v                   +----------+-----------+
+---------------------+                   |
| Pokemon             |<------------------+
+---------------------+
| nome                |        +----------------------+
| numero_pokedex      |        | PokemonImageService  |
| habilidades         |        +----------------------+
| stats               |        | store()              |
| evolution_chain     |        | storeRemote()        |
| sprite_default_url  |        | replace()            |
| sprite_shiny_url    |        | delete()             |
+---------------------+        +----------------------+
UML);

$body .= heading('6.2 DIAGRAMA DE SEQUÊNCIA', 2);
$body .= codeBlock(<<<'SEQ'
Usuario -> Interface Blade/JS: informa nome, numero ou clica em evolucao
Interface -> API Laravel: GET /api/pokemon/{pokemon}
PokemonLookupController -> PokeApiService: findOrImport(pokemon)
PokeApiService -> Banco local: procura por numero ou nome
Banco local --> PokeApiService: retorna Pokemon existente ou vazio
alt Pokemon nao existe localmente
    PokeApiService -> PokeAPI: GET /pokemon/{pokemon}
    PokeApiService -> PokeAPI: GET /pokemon-species/{id}
    PokeApiService -> PokeAPI: GET /evolution-chain/{id}
    PokeApiService -> Banco local: updateOrCreate(payload)
end
PokeApiService --> PokemonLookupController: Pokemon
PokemonLookupController -> PokemonResource: serializa JSON
API Laravel --> Interface: dados, sprites e evolution_chain
Interface -> Usuario: atualiza tela sem reload
SEQ);

$body .= codeBlock(<<<'FLOW'
Fluxo de sistema:

[Entrada do usuario]
       |
       v
[Busca local / filtros / API]
       |
       +--> [Encontrou no banco] ----> [Renderiza dados]
       |
       +--> [Nao encontrou] ----------> [Consulta PokeAPI]
                                      |
                                      v
                              [Mapeia e persiste]
                                      |
                                      v
                              [Renderiza dados]

[Botao Shiny] -> [Verifica sprite_shiny_url] -> [Troca imagem ou exibe fallback]
[Card evolutivo] -> [GET /api/pokemon/{name}] -> [Atualiza ficha dinamicamente]
FLOW);

$body .= heading('6.3 BANCO DE DADOS', 2);
$body .= paragraph('O banco de dados principal da aplicacao e composto pela tabela pokemons, alem das tabelas padrao do Laravel para usuarios, cache, sessoes, jobs e controle de migrations. A tabela pokemons concentra os dados funcionais da Pokedex.');
$body .= tableXml([
    ['Coluna', 'Tipo / funcao'],
    ['id', 'Chave primaria autonumerica.'],
    ['nome', 'Nome do Pokemon.'],
    ['numero_pokedex', 'Numero unico da Pokedex, indexado por unicidade.'],
    ['descricao', 'Texto descritivo vindo da PokeAPI ou cadastro manual.'],
    ['generation', 'Geracao do Pokemon, usada em filtros.'],
    ['tipos', 'JSON com um ou dois tipos.'],
    ['habilidades', 'JSON com as habilidades normalizadas.'],
    ['altura', 'Altura em metros.'],
    ['peso', 'Peso em quilogramas.'],
    ['stats', 'JSON com status base: hp, attack, defense, special_attack, special_defense e speed.'],
    ['evolucao', 'Texto resumido da linha evolutiva.'],
    ['evolution_chain', 'JSON estruturado com nome, estagio, pai, numero e sprites das evolucoes.'],
    ['image_path', 'Caminho fisico da imagem armazenada.'],
    ['image_filename', 'Nome do arquivo gerenciado pelo sistema.'],
    ['image_url', 'URL de acesso a imagem principal.'],
    ['sprite_default_url', 'Sprite normal da PokeAPI.'],
    ['sprite_shiny_url', 'Sprite shiny da PokeAPI.'],
    ['created_at / updated_at', 'Controle temporal padrao do Laravel.'],
]);

$body .= heading('6.3.1 MODELO CONCEITUAL', 3);
$body .= codeBlock(<<<'ER'
+-------------------+
|     POKEMON       |
+-------------------+
| identifica especie|
| possui tipos      |
| possui habilidades|
| possui stats      |
| possui imagens    |
| possui evolucoes  |
+-------------------+

Relacionamentos conceituais:
POKEMON 1..N TIPOS          armazenado como JSON em tipos
POKEMON 0..N HABILIDADES    armazenado como JSON em habilidades
POKEMON 0..N STATUS_BASE    armazenado como JSON em stats
POKEMON 0..N EVOLUCOES      armazenado como JSON em evolution_chain
POKEMON 0..1 IMAGEM_UPLOAD  armazenado por image_path e image_filename
ER);

$body .= heading('6.3.2 MODELO LÓGICO', 3);
$body .= codeBlock(<<<'LOGIC'
pokemons(
    id BIGINT PK,
    nome VARCHAR(255) NOT NULL,
    numero_pokedex INT UNIQUE NOT NULL,
    descricao TEXT NULL,
    generation TINYINT UNSIGNED DEFAULT 1,
    tipos JSON NOT NULL,
    habilidades JSON NULL,
    altura DECIMAL(5,2) DEFAULT 0,
    peso DECIMAL(6,2) DEFAULT 0,
    stats JSON NULL,
    evolucao VARCHAR(255) NULL,
    evolution_chain JSON NULL,
    image_path VARCHAR(255) NULL,
    image_filename VARCHAR(255) NULL,
    image_url VARCHAR(255) NULL,
    sprite_default_url VARCHAR(255) NULL,
    sprite_shiny_url VARCHAR(255) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
)

Indices:
UNIQUE(numero_pokedex)
INDEX(nome, numero_pokedex)
INDEX(generation)
LOGIC);

$body .= heading('7. CONCLUSÃO');
$body .= paragraph('A refatoracao corrigiu o erro critico de banco de dados sem remover funcionalidades existentes. A coluna abilities nao existe no schema atual; por isso o sistema passou a converter aliases de ordenacao para colunas validas antes da execucao do orderBy, utilizando habilidades como coluna real.');
$body .= paragraph('A aplicacao foi ampliada com suporte completo a sprites normais e shiny, incluindo botao de alternancia, animacao suave, brilho visual e fallback quando o sprite shiny nao esta disponivel. A linha evolutiva tambem foi estruturada em JSON e exibida em cards navegaveis, permitindo trocar entre evolucoes dinamicamente pela API.');
$body .= paragraph('Com CRUD, upload de imagens, cache local, integracao com PokeAPI, busca aleatoria, API JSON, testes automatizados e documentacao tecnica, o sistema encontra-se organizado para apresentacao academica e evolucao futura.');

$document = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
    . '<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
    . '<w:body>' . $body
    . '<w:sectPr><w:pgSz w:w="11906" w:h="16838"/><w:pgMar w:top="1440" w:right="1440" w:bottom="1440" w:left="1440" w:header="708" w:footer="708" w:gutter="0"/></w:sectPr>'
    . '</w:body></w:document>';

$styles = <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
    <w:style w:type="paragraph" w:default="1" w:styleId="Normal">
        <w:name w:val="Normal"/>
        <w:qFormat/>
        <w:pPr><w:spacing w:after="160" w:line="360" w:lineRule="auto"/><w:jc w:val="both"/></w:pPr>
        <w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:sz w:val="24"/></w:rPr>
    </w:style>
    <w:style w:type="paragraph" w:styleId="Title">
        <w:name w:val="Title"/>
        <w:basedOn w:val="Normal"/>
        <w:qFormat/>
        <w:pPr><w:spacing w:after="260"/><w:jc w:val="left"/></w:pPr>
        <w:rPr><w:b/><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:sz w:val="36"/></w:rPr>
    </w:style>
    <w:style w:type="paragraph" w:styleId="Heading1">
        <w:name w:val="heading 1"/>
        <w:basedOn w:val="Normal"/>
        <w:next w:val="Normal"/>
        <w:qFormat/>
        <w:pPr><w:spacing w:before="420" w:after="180"/></w:pPr>
        <w:rPr><w:b/><w:rFonts w:ascii="Arial" w:hAnsi="Arial"/><w:sz w:val="28"/></w:rPr>
    </w:style>
    <w:style w:type="paragraph" w:styleId="Heading2">
        <w:name w:val="heading 2"/>
        <w:basedOn w:val="Normal"/>
        <w:next w:val="Normal"/>
        <w:qFormat/>
        <w:pPr><w:spacing w:before="320" w:after="160"/></w:pPr>
        <w:rPr><w:b/><w:i/><w:rFonts w:ascii="Arial" w:hAnsi="Arial"/><w:sz w:val="25"/></w:rPr>
    </w:style>
    <w:style w:type="paragraph" w:styleId="Heading3">
        <w:name w:val="heading 3"/>
        <w:basedOn w:val="Normal"/>
        <w:next w:val="Normal"/>
        <w:qFormat/>
        <w:pPr><w:spacing w:before="260" w:after="120"/></w:pPr>
        <w:rPr><w:b/><w:rFonts w:ascii="Arial" w:hAnsi="Arial"/><w:sz w:val="23"/></w:rPr>
    </w:style>
    <w:style w:type="paragraph" w:styleId="Toc1">
        <w:name w:val="TOC 1"/>
        <w:basedOn w:val="Normal"/>
        <w:pPr><w:spacing w:after="80"/></w:pPr>
        <w:rPr><w:b/><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:sz w:val="24"/></w:rPr>
    </w:style>
    <w:style w:type="paragraph" w:styleId="Toc2">
        <w:name w:val="TOC 2"/>
        <w:basedOn w:val="Normal"/>
        <w:pPr><w:ind w:left="360"/><w:spacing w:after="70"/></w:pPr>
        <w:rPr><w:i/><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:sz w:val="23"/></w:rPr>
    </w:style>
    <w:style w:type="paragraph" w:styleId="CodeBlock">
        <w:name w:val="Code Block"/>
        <w:basedOn w:val="Normal"/>
        <w:pPr><w:spacing w:after="0" w:line="260" w:lineRule="auto"/><w:shd w:val="clear" w:color="auto" w:fill="F3F4F6"/></w:pPr>
        <w:rPr><w:rFonts w:ascii="Consolas" w:hAnsi="Consolas"/><w:sz w:val="19"/></w:rPr>
    </w:style>
    <w:style w:type="paragraph" w:styleId="TableHeader">
        <w:name w:val="Table Header"/>
        <w:basedOn w:val="Normal"/>
        <w:pPr><w:spacing w:after="60"/></w:pPr>
        <w:rPr><w:b/><w:rFonts w:ascii="Arial" w:hAnsi="Arial"/><w:sz w:val="21"/></w:rPr>
    </w:style>
    <w:style w:type="paragraph" w:styleId="TableCell">
        <w:name w:val="Table Cell"/>
        <w:basedOn w:val="Normal"/>
        <w:pPr><w:spacing w:after="60"/></w:pPr>
        <w:rPr><w:rFonts w:ascii="Arial" w:hAnsi="Arial"/><w:sz w:val="20"/></w:rPr>
    </w:style>
</w:styles>
XML;

$contentTypes = <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
    <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
    <Default Extension="xml" ContentType="application/xml"/>
    <Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>
    <Override PartName="/word/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.styles+xml"/>
    <Override PartName="/word/settings.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.settings+xml"/>
</Types>
XML;

$rels = <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>
</Relationships>
XML;

$documentRels = <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
    <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/settings" Target="settings.xml"/>
</Relationships>
XML;

$settings = <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:settings xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
    <w:zoom w:percent="100"/>
    <w:defaultTabStop w:val="708"/>
    <w:characterSpacingControl w:val="doNotCompress"/>
</w:settings>
XML;

if (! is_dir(dirname($output))) {
    mkdir(dirname($output), 0775, true);
}

$zip = new ZipArchive();

if ($zip->open($output, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    throw new RuntimeException('Nao foi possivel criar o arquivo DOCX.');
}

$zip->addFromString('[Content_Types].xml', $contentTypes);
$zip->addFromString('_rels/.rels', $rels);
$zip->addFromString('word/document.xml', $document);
$zip->addFromString('word/styles.xml', $styles);
$zip->addFromString('word/settings.xml', $settings);
$zip->addFromString('word/_rels/document.xml.rels', $documentRels);

$closed = @$zip->close();

if (! $closed && ! file_exists($output)) {
    $candidates = glob($output . '.*') ?: [];
    usort($candidates, fn (string $a, string $b) => filemtime($b) <=> filemtime($a));

    if ($candidates !== []) {
        @rename($candidates[0], $output) || (@copy($candidates[0], $output) && @unlink($candidates[0]));
    }
}

if (! file_exists($output)) {
    throw new RuntimeException('O DOCX foi montado, mas nao foi possivel mover o arquivo temporario para o destino final.');
}

echo $output . PHP_EOL;
