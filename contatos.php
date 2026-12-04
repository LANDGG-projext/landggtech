<?php
    date_default_timezone_set('America/Sao_Paulo');

    // Processa o formulário ANTES de qualquer saída HTML, para permitir o redirecionamento após o envio.
    $email_destino = 'andggprojetodeextensao@gmail.com';

    $valores = ['nome' => '', 'email' => '', 'assunto' => '', 'conteudo' => ''];
    $erros = [];
    $status = $_GET['status'] ?? '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Remove quebras de linha de campos de uma linha só (evita injeção de cabeçalhos no e-mail)
        $limpar_linha = fn($texto) => trim(preg_replace('/[\r\n]+/', ' ', (string) $texto));
        // Conta caracteres UTF-8 sem depender da extensão mbstring
        $tamanho = fn($texto) => (int) preg_match_all('/./us', $texto);

        $valores['nome'] = $limpar_linha($_POST['nome'] ?? '');
        $valores['email'] = $limpar_linha($_POST['email'] ?? '');
        $valores['assunto'] = $limpar_linha($_POST['assunto'] ?? '');
        $valores['conteudo'] = trim((string) ($_POST['conteudo'] ?? ''));

        // Campo-isca invisível: pessoas não preenchem, robôs de spam sim
        $eh_spam = !empty($_POST['site']);

        if ($valores['nome'] === '' || $tamanho($valores['nome']) > 100) {
            $erros['nome'] = 'Informe seu nome.';
        }
        if (!filter_var($valores['email'], FILTER_VALIDATE_EMAIL)) {
            $erros['email'] = 'Informe um e-mail válido.';
        }
        if ($valores['assunto'] === '' || $tamanho($valores['assunto']) > 150) {
            $erros['assunto'] = 'Informe o assunto.';
        }
        if ($tamanho($valores['conteudo']) < 10) {
            $erros['conteudo'] = 'Escreva uma mensagem com pelo menos 10 caracteres.';
        }

        if ($eh_spam) {
            header('Location: contatos.php?status=enviado');
            exit;
        }

        if (empty($erros)) {
            $dominio = preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
            $dominio = preg_replace('/[^a-z0-9.\-]/i', '', $dominio);
            $remetente = 'no-reply@' . $dominio;

            $assunto_email = '=?UTF-8?B?' . base64_encode('[Site LANDGG] ' . $valores['assunto']) . '?=';
            $corpo = "Nome: {$valores['nome']}\n"
                   . "E-mail: {$valores['email']}\n"
                   . "Assunto: {$valores['assunto']}\n\n"
                   . "Mensagem:\n{$valores['conteudo']}\n";
            $cabecalhos = implode("\r\n", [
                "From: LANDGG Contato <{$remetente}>",
                "Reply-To: {$valores['email']}",
                'MIME-Version: 1.0',
                'Content-Type: text/plain; charset=UTF-8',
                'X-Mailer: PHP/' . phpversion(),
            ]);

            $email_enviado = @mail($email_destino, $assunto_email, $corpo, $cabecalhos);

            $is_localhost = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)
                || ($_SERVER['SERVER_NAME'] ?? '') === 'localhost';

            if (!$email_enviado && $is_localhost) {
                // Ambiente de teste: registra a mensagem em arquivo (protegido pelo .htaccess e ignorado pelo git)
                $registro = 'Data: ' . date('d/m/Y H:i:s') . "\n" . $corpo . "-----------------------\n";
                $email_enviado = file_put_contents(__DIR__ . '/mensagens_locais.txt', $registro, FILE_APPEND | LOCK_EX) !== false;
            }

            if ($email_enviado) {
                header('Location: contatos.php?status=enviado#formulario');
                exit;
            }

            $status = 'falha';
        }
    }

    $css_especifico = 'contatos.css';
    $titulo_pagina = 'Contato';
    $descricao_pagina = 'Fale com a LANDGG Technology: leve oficinas de lógica de programação desplugada para a sua escola ou instituição.';
    include_once 'src/components/head.php';
    include_once 'src/components/navbar.php';

    $v = fn($campo) => htmlspecialchars($valores[$campo], ENT_QUOTES, 'UTF-8');
?>

<main class="page-content" id="conteudo">
    <div class="container-contato animate-fade-up">

        <div class="contato-info">
            <span class="eyebrow">Contato</span>
            <h1>Fale com a <span class="highlight">LANDGG</span></h1>
            <p>Tem dúvidas sobre nossas capacitações ou quer levar a lógica desplugada para a sua instituição? Envie uma mensagem: nossa Scrum Master responde pessoalmente.</p>

            <ul class="info-detalhes">
                <li>
                    <span class="info-icone" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    </span>
                    <span><strong>Endereço</strong>IFSP Câmpus Guarulhos</span>
                </li>
                <li>
                    <span class="info-icone" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                    </span>
                    <span><strong>E-mail</strong><a href="mailto:<?= $email_destino ?>"><?= str_replace('@', '@<wbr>', $email_destino) ?></a></span>
                </li>
                <li>
                    <span class="info-icone" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    </span>
                    <span><strong>Atendimento</strong>Segunda a sexta, das 8h às 18h</span>
                </li>
            </ul>
        </div>

        <div class="contato-form-wrapper" id="formulario">
            <?php if ($status === 'enviado'): ?>
                <p class="alerta alerta-sucesso" role="status">Mensagem enviada com sucesso! Responderemos em breve.</p>
            <?php elseif ($status === 'falha'): ?>
                <p class="alerta alerta-erro" role="alert">Não foi possível enviar sua mensagem agora. Tente novamente ou escreva para <a href="mailto:<?= $email_destino ?>"><?= str_replace('@', '@<wbr>', $email_destino) ?></a>.</p>
            <?php elseif (!empty($erros)): ?>
                <p class="alerta alerta-erro" role="alert">Confira os campos destacados abaixo.</p>
            <?php endif; ?>

            <form action="contatos.php#formulario" method="POST" class="formulario-contato" novalidate>
                <div class="campo-duplo">
                    <div class="campo<?= isset($erros['nome']) ? ' campo-erro' : '' ?>">
                        <label for="nome">Nome</label>
                        <input type="text" id="nome" name="nome" placeholder="Seu nome" autocomplete="name" maxlength="100" value="<?= $v('nome') ?>" required<?= isset($erros['nome']) ? ' aria-invalid="true" aria-describedby="erro-nome"' : '' ?>>
                        <?php if (isset($erros['nome'])): ?><small id="erro-nome"><?= $erros['nome'] ?></small><?php endif; ?>
                    </div>

                    <div class="campo<?= isset($erros['email']) ? ' campo-erro' : '' ?>">
                        <label for="email">E-mail</label>
                        <input type="email" id="email" name="email" placeholder="seu@email.com" autocomplete="email" inputmode="email" value="<?= $v('email') ?>" required<?= isset($erros['email']) ? ' aria-invalid="true" aria-describedby="erro-email"' : '' ?>>
                        <?php if (isset($erros['email'])): ?><small id="erro-email"><?= $erros['email'] ?></small><?php endif; ?>
                    </div>
                </div>

                <div class="campo<?= isset($erros['assunto']) ? ' campo-erro' : '' ?>">
                    <label for="assunto">Assunto</label>
                    <input type="text" id="assunto" name="assunto" placeholder="Sobre o que você quer falar?" maxlength="150" value="<?= $v('assunto') ?>" required<?= isset($erros['assunto']) ? ' aria-invalid="true" aria-describedby="erro-assunto"' : '' ?>>
                    <?php if (isset($erros['assunto'])): ?><small id="erro-assunto"><?= $erros['assunto'] ?></small><?php endif; ?>
                </div>

                <div class="campo<?= isset($erros['conteudo']) ? ' campo-erro' : '' ?>">
                    <label for="conteudo">Mensagem</label>
                    <textarea id="conteudo" name="conteudo" rows="5" placeholder="Escreva sua mensagem aqui..." required<?= isset($erros['conteudo']) ? ' aria-invalid="true" aria-describedby="erro-conteudo"' : '' ?>><?= $v('conteudo') ?></textarea>
                    <?php if (isset($erros['conteudo'])): ?><small id="erro-conteudo"><?= $erros['conteudo'] ?></small><?php endif; ?>
                </div>

                <!-- Campo-isca anti-spam: escondido de pessoas -->
                <div class="campo-isca" aria-hidden="true">
                    <label for="site">Não preencha este campo</label>
                    <input type="text" id="site" name="site" tabindex="-1" autocomplete="off">
                </div>

                <button type="submit" class="btn-cta btn-enviar">Enviar mensagem</button>
            </form>
        </div>

    </div>
</main>

<?php include_once 'src/components/footer.php'; ?>
