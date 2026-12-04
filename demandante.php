<?php
    $css_especifico = 'demandante.css';
    $titulo_pagina = 'Demandante';
    $descricao_pagina = 'Escolas Lubavitch – Gani: a escola parceira onde a LANDGG Technology realiza suas aulas de pensamento computacional desplugado.';
    include_once 'src/components/head.php';
    include_once 'src/components/navbar.php';
?>

<main class="page-content" id="conteudo">
    <div class="container">

        <!-- Apresentação -->
        <section class="demandante-hero animate-fade-up">
            <div class="demandante-hero-texto">
                <span class="eyebrow">Nosso demandante</span>
                <h1>Escolas <span class="highlight">Lubavitch – Gani</span></h1>
                <p class="demandante-lead">
                    As escolas parceiras onde a LANDGG leva, hoje, o pensamento computacional
                    para dentro da sala de aula, com turmas de meninos e de meninas.
                </p>
                <a href="https://www.lubavitchgani.org.br/" class="btn-cta" target="_blank" rel="noopener">
                    Visitar site da escola
                    <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M8 7h9v9"/></svg>
                </a>
            </div>
            <figure class="demandante-foto">
                <img src="src/public/img/escola-gani.jpg" alt="Fachada das Escolas Lubavitch – Gani, na Rua Talmud Thorá, em São Paulo" width="680" height="382" fetchpriority="high">
            </figure>
        </section>

        <!-- Quem é / Demanda / Ligação -->
        <section class="demandante-blocos section-margin" aria-label="Sobre a parceria">
            <article class="bloco">
                <span class="bloco-icone" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M5 21V8l7-5 7 5v13M9 21v-6h6v6"/></svg>
                </span>
                <h2>Quem é</h2>
                <p>
                    As Escolas <strong>Lubavitch</strong> (para meninos) e <strong>Gani</strong> (para meninas)
                    são instituições de ensino de São Paulo fundadas em 1960. Com mais de 65 anos de tradição,
                    seguem a proposta educativa judaica Chabad-Lubavitch.
                </p>
            </article>

            <article class="bloco">
                <span class="bloco-icone" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3M11 8v6M8 11h6"/></svg>
                </span>
                <h2>A demanda identificada</h2>
                <p>
                    Levar aos alunos os fundamentos da lógica de programação e do pensamento
                    computacional <strong>sem depender de telas</strong>, com atividades práticas
                    adequadas à faixa etária e à rotina da escola:
                </p>
                <ul class="lista-check">
                    <li>Algoritmos e sequência de instruções no papel e no quadro</li>
                    <li>Jogos de movimento em tabuleiro desenhado no chão</li>
                    <li>Resolução de problemas em grupo, com materiais simples</li>
                </ul>
            </article>

            <article class="bloco">
                <span class="bloco-icone" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7l-1.7 1.7"/><path d="M14 11a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7l1.7-1.7"/></svg>
                </span>
                <h2>Nossa ligação</h2>
                <p>
                    A parceria nasceu pelo <strong>Prof. Cleber Silva de Oliveira</strong>, do IFSP Câmpus
                    Guarulhos, que nos apresentou à escola e intermediou todo o contato. A escola se
                    interessou pela proposta e passou a receber as <a href="acoes.php">aulas da LANDGG</a> como parte do
                    projeto de extensão.
                </p>
            </article>
        </section>

        <!-- Organização das turmas -->
        <section class="demandante-turmas section-margin" aria-labelledby="titulo-turmas">
            <div class="titulo-secao">
                <h2 id="titulo-turmas">Como organizamos as aulas</h2>
                <p>
                    A escola escolheu turmas com a idade ideal para o projeto, cerca de
                    <strong>10 anos em média</strong>, e definiu as classes de acordo com a disponibilidade de cada uma.
                    Para respeitar a organização da escola, a LANDGG se dividiu em duas equipes.
                </p>
            </div>

            <div class="turmas-grid">
                <article class="turma">
                    <span class="turma-escola">Escola Lubavitch</span>
                    <h3>4º ano · meninos</h3>
                    <p>Aulas conduzidas pelos meninos da equipe LANDGG.</p>
                </article>
                <article class="turma">
                    <span class="turma-escola">Escola Gani</span>
                    <h3>5º ano · meninas</h3>
                    <p>Aulas conduzidas pelas meninas da equipe LANDGG.</p>
                </article>
            </div>
        </section>

        <!-- Contato e localização -->
        <section class="demandante-contato section-margin" aria-labelledby="titulo-contato-escola">
            <div class="titulo-secao">
                <h2 id="titulo-contato-escola">Contato e localização</h2>
                <p>Para falar diretamente com a escola, use os canais oficiais abaixo.</p>
            </div>

            <div class="contato-grid">
                <ul class="contato-lista">
                    <li>
                        <span class="info-icone" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg>
                        </span>
                        <span>
                            <strong>Endereço</strong>
                            Gani (meninas): Rua Talmud Thorá, 296<br>
                            Lubavitch (meninos): Rua Talmud Thorá, 296A<br>
                            São Paulo – SP
                        </span>
                    </li>
                    <li>
                        <span class="info-icone" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></svg>
                        </span>
                        <span><strong>Telefone</strong><a href="tel:+551133337700">(11) 3333-7700</a></span>
                    </li>
                    <li>
                        <span class="info-icone" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/></svg>
                        </span>
                        <span><strong>Site</strong><a href="https://www.lubavitchgani.org.br/" target="_blank" rel="noopener">lubavitchgani.org.br</a></span>
                    </li>
                    <li>
                        <span class="info-icone" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="0.8" fill="currentColor"/></svg>
                        </span>
                        <span>
                            <strong>Redes sociais</strong>
                            <span class="links-sociais">
                                <a href="https://www.instagram.com/escolasganilubavitch" target="_blank" rel="noopener">Instagram</a>
                                <a href="https://www.facebook.com/escolasganilubavitch" target="_blank" rel="noopener">Facebook</a>
                            </span>
                        </span>
                    </li>
                </ul>

                <div class="mapa-container">
                    <iframe
                        title="Mapa das Escolas Lubavitch – Gani"
                        src="https://maps.google.com/maps?q=Rua%20Talmud%20Thor%C3%A1%2C%20296%2C%20S%C3%A3o%20Paulo%20-%20SP&amp;z=16&amp;output=embed"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </section>

        <!-- Atalhos de volta para o site -->
        <aside class="demandante-atalhos">
            <h2>Continue conhecendo a LANDGG</h2>
            <div class="atalhos-grid">
                <a href="acoes.php" class="atalho">
                    <strong>Nossas ações</strong>
                    <span>As aulas do semestre na escola</span>
                </a>
                <a href="main.php" class="atalho">
                    <strong>Página inicial</strong>
                    <span>Missão, visão, valores e equipe</span>
                </a>
                <a href="quemsomos.php" class="atalho">
                    <strong>Quem somos</strong>
                    <span>Nossa história e ações de extensão</span>
                </a>
                <a href="contatos.php" class="atalho">
                    <strong>Fale com a gente</strong>
                    <span>Quer a LANDGG na sua escola?</span>
                </a>
            </div>
        </aside>
    </div>
</main>

<?php include_once 'src/components/footer.php'; ?>
