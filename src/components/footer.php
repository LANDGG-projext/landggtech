<footer class="main-footer">
    <div class="footer-content">
        <div class="footer-brand">
            <a href="index.php" class="footer-logo">
                <img src="src/public/img/logo-landgg.png" alt="LANDGG Technology" width="96" height="82" loading="lazy">
            </a>
            <p>Desplugue a tela, conecte a mente. Educação tecnológica sem depender de telas.</p>
        </div>

        <nav class="footer-links" aria-label="Rodapé">
            <h2 class="footer-titulo">Navegação</h2>
            <ul>
                <li><a href="main.php">Início</a></li>
                <li><a href="quemsomos.php">Quem Somos</a></li>
                <li><a href="personas.php">Equipe</a></li>
                <li><a href="swot.php">Análise SWOT</a></li>
                <li><a href="contatos.php">Contato</a></li>
                <li><a href="demandante.php">Demandante</a></li>
                <li><a href="acoes.php">Ações</a></li>
            </ul>
        </nav>

        <div class="footer-info">
            <h2 class="footer-titulo">Projeto de Extensão</h2>
            <p>Engenharia da Computação<br>IFSP Câmpus Guarulhos</p>
            <p><a href="mailto:andggprojetodeextensao@gmail.com">andggprojetodeextensao@<wbr>gmail.com</a></p>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> LANDGG Technology. Todos os direitos reservados.</p>
    </div>
</footer>

<script src="<?= asset_versao('src/public/js/script.js') ?>"></script>
<?php if (!empty($js_especifico)): ?>
<script src="<?= asset_versao('src/public/js/' . $js_especifico) ?>"></script>
<?php endif; ?>
</body>
</html>
