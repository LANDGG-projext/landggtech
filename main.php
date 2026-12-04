<?php
    $css_especifico = 'main.css';
    $titulo_pagina = 'Início';
    include_once 'src/components/head.php';
    include_once 'src/components/navbar.php';

    $acoes = [
        ['id' => 'consultoria', 'icone' => 'consultoria.svg', 'titulo' => 'Consultoria',
         'texto' => 'Orientação técnica para escolas e instituições que querem tirar projetos de tecnologia do papel.'],
        ['id' => 'capacitacao', 'icone' => 'capacitacao.svg', 'titulo' => 'Capacitação',
         'texto' => 'Oficinas de lógica de programação e pensamento computacional para alunos e educadores.'],
        ['id' => 'solucao', 'icone' => 'dev.svg', 'titulo' => 'Desenvolvimento de Soluções',
         'texto' => 'Criação de materiais, jogos e dinâmicas para o ensino desplugado.'],
        ['id' => 'projetos', 'icone' => 'engenharia.svg', 'titulo' => 'Projetos de Engenharia',
         'texto' => 'Soluções completas que integram hardware e software.'],
    ];

    $equipe = [
        ['id' => 'ana',       'foto' => 'ana.jpg',     'nome' => 'Ana Julia Pires Oliveira',     'papel' => 'Desenvolvedora'],
        ['id' => 'gabriel-c', 'foto' => 'gabriel.jpg', 'nome' => 'Gabriel de Souza Costa',       'papel' => 'Desenvolvedor'],
        ['id' => 'gabriel-f', 'foto' => 'feitoza.jpg', 'nome' => 'Gabriel Feitoza da Silva',     'papel' => 'Desenvolvedor'],
        ['id' => 'lucas',     'foto' => 'lucas.jpg',   'nome' => 'Lucas Bento da Silva Batista', 'papel' => 'Desenvolvedor'],
        ['id' => 'maria',     'foto' => 'duda.jpg',    'nome' => 'Maria Eduarda Alves Selvatti', 'papel' => 'Scrum Master Suplente'],
        ['id' => 'nathalie',  'foto' => 'nath.jpg',    'nome' => 'Nathalie Gonçalves Xavier',    'papel' => 'Scrum Master'],
    ];

    $valores = [
        ['Educação com Propósito', 'Priorizar o aprendizado real acima das ferramentas tecnológicas.'],
        ['Criatividade "Fora da Caixa"', 'Enxergar tecnologia em conceitos, movimentos e lógica, não apenas em telas.'],
        ['Acessibilidade e Inclusão', 'Democratizar o ensino de programação em ambientes com ou sem recursos digitais.'],
        ['Colaboração', 'Valorizar o trabalho em equipe, entre amigos e com a escola, como motor da inovação.'],
        ['Ética e Infância', 'Respeitar o tempo e o desenvolvimento saudável da criança no contato com o mundo digital.'],
    ];
?>

<main class="page-content" id="conteudo">
    <div class="container">

        <!-- Hero -->
        <section class="hero section-margin animate-fade-up">
            <div class="hero-content">
                <span class="eyebrow">Projeto de Extensão · IFSP</span>
                <h1>Equipe <span class="highlight">LANDGG</span></h1>
                <p class="hero-lead">
                    Somos estudantes de Engenharia da Computação do IFSP Câmpus Guarulhos.
                    Levamos o pensamento computacional para crianças por meio de atividades
                    lúdicas e desplugadas, <strong>sem depender de telas</strong>.
                </p>
                <div class="hero-acoes">
                    <a href="contatos.php" class="btn-cta">Fale com a gente</a>
                    <a href="quemsomos.php" class="btn-secundario">Nossa história</a>
                </div>
            </div>
            <figure class="hero-foto">
                <img src="src/public/img/equipe-ifsp.jpeg" alt="Os seis integrantes da equipe LANDGG reunidos em frente a um mural no IFSP Câmpus Guarulhos" width="899" height="1085" fetchpriority="high">
            </figure>
        </section>

        <!-- Missão, Visão e Valores -->
        <section class="mvv section-margin" aria-labelledby="titulo-identidade">
            <div class="titulo-secao">
                <h2 id="titulo-identidade">Nossa Identidade</h2>
            </div>

            <div class="mvv-container">
                <article class="mvv-item">
                    <h3>Missão</h3>
                    <p>Transformar o aprendizado de tecnologia em uma experiência lúdica e acessível, ensinando os fundamentos da programação de forma desplugada para desenvolver o raciocínio crítico e criativo das crianças, independentemente de dispositivos digitais.</p>
                </article>
                <article class="mvv-item">
                    <h3>Visão</h3>
                    <p>Ser a startup de referência em educação tecnológica humanizada, provando que a lógica da inovação nasce na mente e na colaboração, e levar a escolas de todo o país métodos que conectam crianças ao futuro de forma saudável e inclusiva.</p>
                </article>
                <article class="mvv-item mvv-valores">
                    <h3>Valores</h3>
                    <ul class="lista-valores">
                        <?php foreach ($valores as [$nome, $descricao]): ?>
                            <li><strong><?= $nome ?></strong><span><?= $descricao ?></span></li>
                        <?php endforeach; ?>
                    </ul>
                </article>
            </div>
        </section>

        <!-- Ações -->
        <section class="acoes section-margin" aria-labelledby="titulo-acoes">
            <div class="titulo-secao">
                <h2 id="titulo-acoes">Nossas Ações de Extensão</h2>
                <p>Como a LANDGG atua junto às escolas e à comunidade. <a href="acoes.php">Veja o que fizemos neste semestre →</a></p>
            </div>

            <div class="cards-acoes">
                <?php foreach ($acoes as $acao): ?>
                    <a href="quemsomos.php#<?= $acao['id'] ?>" class="card-acao">
                        <span class="card-acao-icone">
                            <img src="src/public/img/<?= $acao['icone'] ?>" alt="" width="40" height="40" loading="lazy">
                        </span>
                        <h3><?= $acao['titulo'] ?></h3>
                        <p><?= $acao['texto'] ?></p>
                        <span class="card-link" aria-hidden="true">Saiba mais →</span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Demandante -->
        <section class="destaque-demandante section-margin" aria-labelledby="titulo-demandante">
            <img src="src/public/img/escola-gani.jpg" alt="" width="680" height="382" loading="lazy">
            <div class="destaque-demandante-texto">
                <span class="eyebrow">Nosso demandante</span>
                <h2 id="titulo-demandante">Escolas Lubavitch – Gani</h2>
                <p>É nas Escolas Lubavitch e Gani que levamos o pensamento computacional desplugado para a sala de aula, com turmas de 4º e 5º ano. Conheça a escola, a demanda que identificamos e como a parceria começou.</p>
                <a href="demandante.php" class="btn-secundario">Conheça a parceria →</a>
            </div>
        </section>

        <!-- Equipe -->
        <section class="equipe section-margin" aria-labelledby="titulo-equipe">
            <div class="titulo-secao">
                <h2 id="titulo-equipe">Nossa Equipe</h2>
                <p>Seis estudantes de Engenharia da Computação do IFSP Câmpus Guarulhos.</p>
            </div>

            <div class="cards-equipe">
                <?php foreach ($equipe as $pessoa): ?>
                    <a href="personas.php#<?= $pessoa['id'] ?>" class="card-persona">
                        <img src="src/public/img/equipe/<?= $pessoa['foto'] ?>" alt="" width="480" height="480" loading="lazy">
                        <h3><?= $pessoa['nome'] ?></h3>
                        <p><?= $pessoa['papel'] ?></p>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Localização -->
        <section class="localizacao section-margin" aria-labelledby="titulo-local">
            <div class="titulo-secao">
                <h2 id="titulo-local">Onde Estamos</h2>
                <address>
                    IFSP Câmpus Guarulhos<br>
                    Av. Salgado Filho, 3501 – Vila Rio de Janeiro, Guarulhos – SP, 07115-000
                </address>
            </div>
            <div class="mapa-container">
                <iframe
                    title="Mapa do IFSP Câmpus Guarulhos"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3660.5970564612244!2d-46.53953058990478!3d-23.438918658654174!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94cef51fbe5f8681%3A0x1f8cf929993dc97!2sInstituto%20Federal%20de%20Educa%C3%A7%C3%A3o%2C%20Ci%C3%AAncia%20e%20Tecnologia%20de%20S%C3%A3o%20Paulo%20IFSP%20Guarulhos!5e0!3m2!1spt-BR!2sbr!4v1776575060877!5m2!1spt-BR!2sbr"
                    allowfullscreen
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <p class="mapa-link">
                <a href="https://www.google.com/maps/dir/?api=1&amp;destination=IFSP+C%C3%A2mpus+Guarulhos" target="_blank" rel="noopener">Abrir rota no Google Maps ↗</a>
            </p>
        </section>
    </div>
</main>

<?php include_once 'src/components/footer.php'; ?>
