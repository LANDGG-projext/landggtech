<?php
    $css_especifico = 'personas.css';
    $titulo_pagina = 'Equipe';
    $descricao_pagina = 'Conheça os seis estudantes de Engenharia da Computação do IFSP Câmpus Guarulhos que formam a LANDGG Technology.';
    include_once 'src/components/head.php';
    include_once 'src/components/navbar.php';

    $equipe = [
        [
            'id' => 'ana', 'foto' => 'ana.jpg', 'nome' => 'Ana Julia Pires Oliveira', 'papel' => 'Desenvolvedora',
            'texto' => 'Focada na implementação técnica de funcionalidades e na arquitetura de sistemas, transforma requisitos complexos em soluções digitais eficientes para a plataforma.',
        ],
        [
            'id' => 'gabriel-c', 'foto' => 'gabriel.jpg', 'nome' => 'Gabriel de Souza Costa', 'papel' => 'Desenvolvedor',
            'texto' => 'Atua no desenvolvimento da lógica de programação e na integração de sistemas, garantindo a robustez das funcionalidades e a estabilidade do ecossistema tecnológico.',
        ],
        [
            'id' => 'gabriel-f', 'foto' => 'feitoza.jpg', 'nome' => 'Gabriel Feitoza da Silva', 'papel' => 'Desenvolvedor',
            'texto' => 'Responsável pela construção de software e pela infraestrutura técnica, com foco em otimização de desempenho e suporte à escalabilidade do portal.',
        ],
        [
            'id' => 'lucas', 'foto' => 'lucas.jpg', 'nome' => 'Lucas Bento da Silva Batista', 'papel' => 'Desenvolvedor',
            'texto' => 'Desenvolvedor full-stack, aplica arquiteturas modernas na criação de interfaces responsivas e de sistemas integrados voltados à análise de dados.',
        ],
        [
            'id' => 'maria', 'foto' => 'duda.jpg', 'nome' => 'Maria Eduarda Alves Selvatti', 'papel' => 'Scrum Master Suplente',
            'texto' => 'Apoia diretamente a gestão ágil e o planejamento organizacional, assegurando a continuidade dos processos e a sintonia entre os requisitos pedagógicos e o desenvolvimento.',
        ],
        [
            'id' => 'nathalie', 'foto' => 'nath.jpg', 'nome' => 'Nathalie Gonçalves Xavier', 'papel' => 'Scrum Master',
            'texto' => 'Facilita as metodologias ágeis, conduz a gestão das sprints e remove impedimentos, garantindo eficiência e entrega de valor no projeto de pensamento computacional.',
        ],
    ];
?>

<main class="page-content" id="conteudo">
    <div class="container">
        <header class="titulo-pagina animate-fade-up">
            <span class="eyebrow">Equipe</span>
            <h1>Quem faz a <span class="highlight">LANDGG</span></h1>
            <p>Seis estudantes de Engenharia da Computação do IFSP Câmpus Guarulhos, unindo tecnologia e educação.</p>
        </header>

        <div class="lista-personas">
            <?php foreach ($equipe as $pessoa): ?>
                <article class="persona-perfil" id="<?= $pessoa['id'] ?>">
                    <img src="src/public/img/equipe/<?= $pessoa['foto'] ?>" alt="Foto de <?= $pessoa['nome'] ?>" width="480" height="480" loading="lazy">
                    <div class="persona-info">
                        <span class="persona-papel"><?= $pessoa['papel'] ?></span>
                        <h2><?= $pessoa['nome'] ?></h2>
                        <p><?= $pessoa['texto'] ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <p class="link-swot">
            Quer ver as competências de cada integrante?
            <a href="swot.php?aba=equipe">Veja a análise individual →</a>
        </p>
    </div>
</main>

<?php include_once 'src/components/footer.php'; ?>
