<?php
    $css_especifico = 'quemsomos.css';
    $titulo_pagina = 'Quem Somos';
    $descricao_pagina = 'Conheça a história da LANDGG Technology e as ações de extensão que oferecemos: consultoria, capacitação, desenvolvimento de soluções desplugadas e projetos de engenharia.';
    include_once 'src/components/head.php';
    include_once 'src/components/navbar.php';

    $acoes = [
        [
            'id' => 'consultoria',
            'icone' => 'consultoria.svg',
            'titulo' => 'Consultoria',
            'texto' => 'Avaliamos a infraestrutura tecnológica atual da instituição e sugerimos melhorias em arquitetura de software, bancos de dados e integração de sistemas.',
        ],
        [
            'id' => 'capacitacao',
            'icone' => 'capacitacao.svg',
            'titulo' => 'Capacitação',
            'texto' => 'Ministramos oficinas e cursos rápidos de lógica de programação e ferramentas tecnológicas, voltados a escolas e instituições de ensino básico.',
        ],
        [
            'id' => 'solucao',
            'icone' => 'dev.svg',
            'titulo' => 'Desenvolvimento de Soluções',
            'texto' => 'Criamos materiais didáticos, jogos e dinâmicas desplugadas que traduzem conceitos de programação, como sequência, repetição e condição, para atividades físicas e lúdicas.',
        ],
        [
            'id' => 'projetos',
            'icone' => 'engenharia.svg',
            'titulo' => 'Projetos de Engenharia',
            'texto' => 'Desenvolvemos projetos completos que unem hardware e software, do levantamento de requisitos à entrega final da solução validada em laboratório.',
        ],
    ];
?>

<main class="page-content" id="conteudo">
    <div class="container">

        <section class="historia-startup animate-fade-up">
            <span class="eyebrow">Quem somos</span>
            <h1>A história da <span class="highlight">LANDGG Technology</span></h1>
            <div class="historia-texto">
                <p>A LANDGG nasceu da união de estudantes de Engenharia da Computação. O projeto faz parte da curricularização da extensão do IFSP Câmpus Guarulhos e tem como objetivo levar o conhecimento acadêmico à comunidade externa.</p>
                <p>Nossa atuação principal é o ensino do <strong>pensamento computacional</strong> e da <strong>lógica de programação desplugada</strong> para crianças. Queremos mostrar que é possível aprender os fundamentos da tecnologia antes mesmo de sentar na frente de um computador.</p>
            </div>
        </section>

        <section class="detalhes-acoes" aria-labelledby="titulo-ajuda">
            <div class="titulo-secao">
                <h2 id="titulo-ajuda">Como podemos ajudar nossos demandantes</h2>
                <p>Quatro frentes de atuação para escolas, instituições e comunidade. Hoje, nosso demandante são as <a href="demandante.php">Escolas Lubavitch – Gani</a>.</p>
            </div>

            <div class="lista-acoes">
                <?php foreach ($acoes as $acao): ?>
                    <article id="<?= $acao['id'] ?>" class="acao-detalhe">
                        <span class="acao-icone">
                            <img src="src/public/img/<?= $acao['icone'] ?>" alt="" width="28" height="28">
                        </span>
                        <div>
                            <h3><?= $acao['titulo'] ?></h3>
                            <p><?= $acao['texto'] ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <aside class="cta-final">
            <h2>Quer levar a LANDGG para a sua escola?</h2>
            <p>Conte para a gente o que a sua instituição precisa.</p>
            <a href="contatos.php" class="btn-cta">Entrar em contato</a>
        </aside>
    </div>
</main>

<?php include_once 'src/components/footer.php'; ?>
