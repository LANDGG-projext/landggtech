<?php
    $titulo_completo = isset($titulo_pagina)
        ? $titulo_pagina . ' | LANDGG Technology'
        : 'LANDGG Technology | Pensamento computacional desplugado';

    $descricao_pagina = $descricao_pagina
        ?? 'LANDGG Technology: projeto de extensão do IFSP Câmpus Guarulhos que ensina pensamento computacional e lógica de programação para crianças, sem depender de telas.';

    $pagina_atual = basename($_SERVER['SCRIPT_NAME']);

    // Versiona os arquivos estáticos pela data de modificação (evita cache desatualizado)
    function asset_versao(string $caminho): string {
        return file_exists($caminho) ? $caminho . '?v=' . filemtime($caminho) : $caminho;
    }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo_completo) ?></title>
    <meta name="description" content="<?= htmlspecialchars($descricao_pagina) ?>">
    <meta name="theme-color" content="#000000">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="pt_BR">
    <meta property="og:site_name" content="LANDGG Technology">
    <meta property="og:title" content="<?= htmlspecialchars($titulo_completo) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($descricao_pagina) ?>">
    <meta property="og:image" content="src/public/img/logo.jpg">

    <link rel="icon" type="image/png" href="src/public/img/logo-icon.png">
    <link rel="apple-touch-icon" href="src/public/img/logo-icon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= asset_versao('src/public/css/style.css') ?>">
    <?php if (isset($css_especifico)): ?>
        <link rel="stylesheet" href="<?= asset_versao('src/public/css/' . $css_especifico) ?>">
    <?php endif; ?>
</head>
<body class="pagina-<?= htmlspecialchars(pathinfo($pagina_atual, PATHINFO_FILENAME)) ?>">
<a class="pular-conteudo" href="#conteudo">Pular para o conteúdo</a>
