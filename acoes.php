<?php
    $css_especifico = 'acoes.css';
    $js_especifico = 'acoes.js';
    $titulo_pagina = 'Ações';
    $descricao_pagina = 'O que a LANDGG Technology realizou no 2º semestre de 2026 nas Escolas Lubavitch – Gani: 11 aulas de pensamento computacional desplugado, guiadas pela narrativa do Golem.';
    include_once 'src/components/head.php';
    include_once 'src/components/navbar.php';

    $modulos = [
        [
            'numero' => '01',
            'titulo' => 'Algoritmos, instruções e repetição',
            'resumo' => 'Os alunos deixam de apenas executar comandos e passam a criar, testar e simplificar as próprias instruções.',
            'aulas' => [
                ['01', '17/08', 'Ajudando o Golem na Vila', 'Sequência', 'Com cartões de comando, a turma ordena instruções para guiar o Golem por uma malha no chão, desviando de obstáculos.'],
                ['02', '24/08', 'Instruções que Funcionam', 'Precisão', 'Na missão “Mochila Pronta!”, os alunos escrevem o passo a passo. Executado ao pé da letra, ele revela ambiguidades e etapas esquecidas.'],
                ['03', '31/08', 'Precisamos Repetir Tudo?', 'Repetição (for)', 'Procurando padrões em sequências longas, a turma descobre como trocar comandos repetidos por uma única instrução de repetição.'],
            ],
        ],
        [
            'numero' => '02',
            'titulo' => 'Decisões e condições',
            'resumo' => 'Os algoritmos deixam de ser lineares e passam a reagir ao que encontram pelo caminho.',
            'aulas' => [
                ['04', '14/09', 'E se...?', 'Condicional (if/else)', 'Regras do tipo “se acontecer X, faça Y; senão, faça Z” mostram que o mesmo algoritmo pode agir diferente em cada situação.'],
                ['05', '05/10', 'Até Quando?', 'Repetição (while)', 'Na “Grande Missão do Golem”, os alunos comparam “repita 3 vezes” com “repita enquanto a condição for verdadeira”.'],
                ['06', '19/10', 'O Guardião do Portão', 'E, OU e NÃO', 'Desafios de classificação combinam condições com operadores lógicos para decidir quem pode entrar na vila.'],
            ],
        ],
        [
            'numero' => '03',
            'titulo' => 'Organização, informação e correção',
            'resumo' => 'Problemas maiores pedem divisão em partes, memória do que mudou e testes para encontrar erros.',
            'aulas' => [
                ['07', '26/10', 'A Grande Festa da Vila', 'Decomposição e funções', 'A preparação da festa é dividida em tarefas menores, que viram “funções” reutilizáveis.'],
                ['08', '09/11', 'Diário de Aventura do Golem', 'Variáveis e estado', 'Fichas registram energia, chaves e recursos. A turma percebe que as decisões dependem do estado atual do jogo.'],
                ['09', '16/11', 'O Golem Bugado!', 'Depuração', 'Os grupos recebem algoritmos com erros, encontram onde o resultado deixa de ser o esperado e corrigem as regras.'],
            ],
        ],
        [
            'numero' => '04',
            'titulo' => 'Revisão e missão final',
            'resumo' => 'Um encontro de encerramento integra tudo o que foi aprendido no semestre.',
            'aulas' => [
                ['10 e 11', '23/11', 'Operação Golem: a Vila em Perigo', 'Integração', 'Revisão e missão final em equipes, com quatro fases encadeadas e registro individual de cada aluno.'],
            ],
        ],
    ];

    $fases_missao = [
        ['Manual fragmentado', 'Combinar pistas, organizar e esclarecer instruções.'],
        ['Oficina de rotinas', 'Dividir tarefas, criar funções e escolher repetições.'],
        ['Central de estados', 'Controlar recursos e responder a condições variáveis.'],
        ['Caixa-preta', 'Testar um programa, localizar e corrigir falhas.'],
    ];

    $materiais = [
        ['plano-pedagogico', 'Plano Pedagógico', 'Proposta personalizada para as Escolas Lubavitch – Gani, alinhada à BNCC.'],
        ['aula01-cards-comando', 'Cartões de comando', 'Cartões para recortar e montar os algoritmos do Golem (Aula 01).'],
        ['aula01-ajudando-o-golem', 'Ajudando o Golem', 'Folha de atividade com mapa e comandos permitidos (Aula 01).'],
        ['aula03-desafie-o-golem', 'Desafie o Golem', 'Desafios de repetição com o comando REPITA (Aula 03).'],
        ['aula04-cards-se-entao', 'Cartões SE / ENTÃO', 'Regras e situações para a lógica condicional (Aula 04).'],
        ['aula06-guardiao-do-portao', 'O Guardião do Portão', 'Tabela de viajantes para praticar E, OU e NÃO (Aula 06).'],
        ['aula08-diario-do-golem', 'Diário do Golem', 'Registro de energia e chaves para trabalhar variáveis (Aula 08).'],
        ['aula11-operacao-golem', 'Operação Golem', 'Kit das equipes da missão final de encerramento (Aulas 10 e 11).'],
    ];

    $fotos = [
        ['comandos-no-quadro.jpg', 1000, 563, 'A equipe apresenta os cartões de comando no quadro: avançar, virar e pular um quadrado.', 'larga'],
        ['grupo-escrevendo-algoritmo.jpg', 562, 1000, 'Em grupo, as alunas escrevem o algoritmo da missão.', ''],
        ['quadro-atividade-1.jpg', 562, 1000, 'Algoritmo da “Mochila Pronta!” construído com a turma no quadro.', ''],
        ['malha-no-chao.jpg', 562, 1000, 'A malha de fita no chão vira o mapa da vila do Golem.', ''],
        ['escrevendo-instrucoes.jpg', 562, 1000, 'Cada instrução precisa ser clara o bastante para outra pessoa executar.', ''],
        ['quadro-atividade-2.jpg', 562, 1000, 'Segunda versão das instruções, mais precisa, depois do teste.', ''],
        ['materiais-na-mesa.jpg', 562, 1000, 'Material impresso da aula: atividades, cartões e fichas.', ''],
    ];
?>

<main class="page-content" id="conteudo">
    <div class="container">

        <!-- Apresentação -->
        <section class="acoes-hero animate-fade-up">
            <span class="eyebrow">Ações de extensão · 2º semestre de 2026</span>
            <h1>Programar <span class="highlight">sem telas</span>, aprendendo com o Golem</h1>
            <p class="acoes-lead">
                Neste semestre, a LANDGG levou o pensamento computacional para as
                <a href="demandante.php">Escolas Lubavitch – Gani</a>. Toda segunda-feira, das 15h às 16h,
                as turmas de 4º e 5º ano aprenderam os fundamentos da programação com cartões,
                papel, quadro e uma malha desenhada no chão.
            </p>

            <ul class="numeros" aria-label="O semestre em números">
                <li><strong>10</strong><span>encontros em sala</span></li>
                <li><strong>4</strong><span>módulos de conteúdo</span></li>
                <li><strong>2</strong><span>turmas: 4º e 5º ano</span></li>
                <li><strong>0</strong><span>telas usadas</span></li>
            </ul>
        </section>

        <!-- Narrativa do Golem -->
        <section class="golem section-margin" aria-labelledby="titulo-golem">
            <figure class="golem-foto">
                <button type="button" class="foto-ampliar" data-src="src/public/img/acoes/golem-na-malha.jpg" data-legenda="Vestindo a capa do Golem, uma aluna executa os comandos na malha desenhada no chão.">
                    <img src="src/public/img/acoes/golem-na-malha.jpg" alt="Aluna vestindo uma capa marrom em pé sobre a malha quadriculada de fita no chão da sala" width="562" height="1000" loading="lazy">
                </button>
            </figure>
            <div class="golem-texto">
                <span class="eyebrow">Nosso fio condutor</span>
                <h2 id="titulo-golem">Quem é o Golem?</h2>
                <p>
                    Todas as aulas acompanham o <strong>Golem</strong>, um ajudante bondoso da comunidade que
                    prepara a vila e a sinagoga para o Shabat e outras festividades. Ele faz exatamente o que
                    mandam, nem mais, nem menos. Por isso, as crianças precisam dar instruções claras,
                    ordenadas e precisas.
                </p>
                <p>
                    A narrativa foi criada para respeitar a tradição e o cotidiano da escola. Com ela, conceitos
                    abstratos como algoritmo, condição e repetição viram missões concretas: arrumar a mochila,
                    preparar a festa da vila ou abrir o portão.
                </p>
            </div>
        </section>

        <!-- Como trabalhamos -->
        <section class="processo section-margin" aria-labelledby="titulo-processo">
            <div class="titulo-secao">
                <h2 id="titulo-processo">Como trabalhamos</h2>
                <p>Cada aula passou por um ciclo de planejamento, produção e aplicação.</p>
            </div>
            <ol class="passos">
                <li>
                    <span class="passo-num">1</span>
                    <h3>Plano pedagógico</h3>
                    <p>Proposta personalizada para a escola, alinhada à BNCC e dividida em módulos.</p>
                </li>
                <li>
                    <span class="passo-num">2</span>
                    <h3>Planos de módulo e de aula</h3>
                    <p>Objetivos, tempo de cada etapa, materiais e forma de avaliação de cada encontro.</p>
                </li>
                <li>
                    <span class="passo-num">3</span>
                    <h3>Material autoral</h3>
                    <p>Atividades, cartões e kits criados pela equipe com a identidade da LANDGG.</p>
                </li>
                <li>
                    <span class="passo-num">4</span>
                    <h3>Aula na escola</h3>
                    <p>Duas equipes aplicaram as aulas: os meninos no 4º ano e as meninas no 5º ano.</p>
                </li>
            </ol>
        </section>

        <!-- Trilha do semestre -->
        <section class="trilha section-margin" aria-labelledby="titulo-trilha">
            <div class="titulo-secao">
                <h2 id="titulo-trilha">A trilha do semestre</h2>
                <p>De 17 de agosto a 23 de novembro, cada aula partiu do que a anterior construiu.</p>
            </div>

            <div class="modulos">
                <?php foreach ($modulos as $modulo): ?>
                    <article class="modulo">
                        <header class="modulo-cabecalho">
                            <span class="modulo-num">Módulo <?= $modulo['numero'] ?></span>
                            <h3><?= $modulo['titulo'] ?></h3>
                            <p><?= $modulo['resumo'] ?></p>
                        </header>
                        <ol class="aulas">
                            <?php foreach ($modulo['aulas'] as [$num, $data, $titulo, $conceito, $texto]): ?>
                                <li class="aula">
                                    <div class="aula-meta">
                                        <span class="aula-num">Aula <?= $num ?></span>
                                        <time><?= $data ?></time>
                                    </div>
                                    <div class="aula-corpo">
                                        <h4><?= $titulo ?></h4>
                                        <span class="aula-conceito"><?= $conceito ?></span>
                                        <p><?= $texto ?></p>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Missão final -->
        <section class="missao-final section-margin" aria-labelledby="titulo-missao">
            <div class="titulo-secao">
                <span class="eyebrow">Encerramento · 23/11</span>
                <h2 id="titulo-missao">Operação Golem: a Vila em Perigo</h2>
                <p>
                    No último encontro, a revisão e a missão final se juntaram em uma gincana. Em equipes,
                    os alunos avançaram por quatro fases e registraram individualmente o próprio raciocínio.
                </p>
            </div>
            <ol class="fases">
                <?php foreach ($fases_missao as $i => [$fase, $descricao]): ?>
                    <li>
                        <span class="fase-num">Fase <?= $i + 1 ?></span>
                        <h3><?= $fase ?></h3>
                        <p><?= $descricao ?></p>
                    </li>
                <?php endforeach; ?>
            </ol>
        </section>

        <!-- Galeria -->
        <section class="galeria-secao section-margin" aria-labelledby="titulo-galeria">
            <div class="titulo-secao">
                <h2 id="titulo-galeria">Nas aulas</h2>
                <p>Registros das aulas na escola. Para proteger as crianças, os rostos foram borrados.</p>
            </div>
            <ul class="galeria">
                <?php foreach ($fotos as [$arquivo, $largura, $altura, $legenda, $classe]): ?>
                    <li class="<?= $classe ?>">
                        <figure>
                            <button type="button" class="foto-ampliar" data-src="src/public/img/acoes/<?= $arquivo ?>" data-legenda="<?= htmlspecialchars($legenda) ?>">
                                <img src="src/public/img/acoes/<?= $arquivo ?>" alt="<?= htmlspecialchars($legenda) ?>" width="<?= $largura ?>" height="<?= $altura ?>" loading="lazy">
                            </button>
                            <figcaption><?= $legenda ?></figcaption>
                        </figure>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <!-- Materiais -->
        <section class="materiais section-margin" aria-labelledby="titulo-materiais">
            <div class="titulo-secao">
                <h2 id="titulo-materiais">Material desenvolvido pela equipe</h2>
                <p>
                    Todo o material do semestre foi criado pela LANDGG: são mais de 50 arquivos entre planos,
                    atividades, cartões e kits. Abaixo, uma amostra.
                </p>
            </div>
            <ul class="materiais-grid">
                <?php foreach ($materiais as [$arquivo, $titulo, $descricao]): ?>
                    <li>
                        <button type="button" class="material foto-ampliar" data-src="src/public/img/acoes/materiais/<?= $arquivo ?>.jpg" data-legenda="<?= htmlspecialchars($titulo . ': ' . $descricao) ?>">
                            <span class="material-capa">
                                <img src="src/public/img/acoes/materiais/<?= $arquivo ?>.jpg" alt="Primeira página do material “<?= htmlspecialchars($titulo) ?>”" width="640" height="905" loading="lazy">
                            </span>
                            <span class="material-info">
                                <strong><?= $titulo ?></strong>
                                <span><?= $descricao ?></span>
                            </span>
                        </button>
                    </li>
                <?php endforeach; ?>
            </ul>
            <p class="materiais-nota">
                O material é autoral. Escolas e educadores interessados podem
                <a href="contatos.php">entrar em contato</a> para conhecer a proposta completa.
            </p>
        </section>

        <!-- Próximos passos e atalhos -->
        <aside class="proximos">
            <span class="eyebrow">Próximos passos</span>
            <h2>Em 2027, as mesmas missões ganham a tela</h2>
            <p>
                A proposta prevê uma segunda etapa com as mesmas turmas: os cenários e as missões vividos
                na sala de aula passam a ser programados no Scratch.
            </p>
            <div class="proximos-acoes">
                <a href="demandante.php" class="btn-cta">Conheça o demandante</a>
                <a href="contatos.php" class="btn-secundario">Fale com a gente</a>
            </div>
        </aside>
    </div>
</main>

<!-- Visualizador de imagens ampliadas -->
<dialog class="visualizador" aria-label="Imagem ampliada">
    <button type="button" class="visualizador-fechar" aria-label="Fechar">×</button>
    <figure>
        <img alt="">
        <figcaption></figcaption>
    </figure>
</dialog>

<?php include_once 'src/components/footer.php'; ?>
