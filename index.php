<?php
    $css_especifico = 'index.css';
    include_once 'src/components/head.php';
?>
    <main class="page-wrapper" id="conteudo">
        <div class="container splash">

            <span class="mission-tag">Pensamento computacional</span>

            <h1 class="logo-wrapper">
                <img
                    src="src/public/img/logo-landgg.png"
                    alt="LANDGG Technology"
                    width="590"
                    height="507"
                    fetchpriority="high"
                >
            </h1>

            <div class="divider" aria-hidden="true"></div>

            <p class="description">
                Desplugue a tela, conecte a mente.<br>
                <strong>Educação tecnológica</strong> sem depender de telas.
            </p>

            <a href="main.php" class="btn-cta">
                Conheça nossa metodologia
                <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>

            <p class="footer-tag">
                <span>LANDGG</span>
                <span class="separator" aria-hidden="true">•</span>
                <span>Extensão IFSP</span>
                <span class="separator" aria-hidden="true">•</span>
                <span><?= date('Y') ?></span>
            </p>
        </div>
    </main>
</body>
</html>
