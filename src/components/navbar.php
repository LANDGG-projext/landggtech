<?php
    $links_nav = [
        'main.php'      => 'Início',
        'quemsomos.php' => 'Quem Somos',
        'personas.php'  => 'Equipe',
        'swot.php'      => 'Análise SWOT',
        'contatos.php'  => 'Contato',
        'demandante.php' => 'Demandante',
        'acoes.php'     => 'Ações',
    ];
?>
<header class="navbar">
    <nav class="nav-container" aria-label="Navegação principal">
        <a href="index.php" class="nav-logo" aria-label="LANDGG Technology - página inicial">
            <img src="src/public/img/logo-icon.png" alt="" width="34" height="26">
            <span class="nav-logo-texto"><span>LAND</span>GG</span>
        </a>

        <button class="nav-mobile-btn" type="button" aria-label="Abrir menu" aria-expanded="false" aria-controls="menu-principal">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <ul class="nav-links" id="menu-principal">
            <?php foreach ($links_nav as $href => $rotulo): ?>
                <li>
                    <a href="<?= $href ?>"<?= $pagina_atual === $href ? ' class="ativo" aria-current="page"' : '' ?>><?= $rotulo ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
    <div class="nav-overlay" hidden></div>
</header>
