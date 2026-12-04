# LANDGG Technology

Site institucional da **LANDGG Technology**, projeto de extensão de estudantes de Engenharia da Computação do IFSP Câmpus Guarulhos. A LANDGG ensina pensamento computacional e lógica de programação para crianças de forma desplugada, sem depender de telas.

## Páginas

| Arquivo | Conteúdo |
| --- | --- |
| `index.php` | Tela de entrada com o logo e o chamado para a página principal |
| `main.php` | Página principal: missão, visão, valores, ações, equipe e localização |
| `quemsomos.php` | História do projeto e detalhes de cada ação de extensão |
| `personas.php` | Perfis dos integrantes |
| `swot.php` | Análise SWOT da startup e diagnóstico individual de competências (`?aba=equipe` abre direto na aba de integrantes) |
| `contatos.php` | Formulário de contato |

## Estrutura

```
src/
├── components/      # head, navbar e footer incluídos em todas as páginas
└── public/
    ├── css/         # style.css (global) + um CSS por página
    ├── js/          # script.js (menu mobile) e swot.js (abas)
    └── img/         # logos, ícones e fotos (equipe/ = miniaturas 480×480)
```

Cada página define, antes de incluir `head.php`:

- `$css_especifico`: CSS da página (em `src/public/css/`)
- `$titulo_pagina`: título exibido na aba do navegador
- `$descricao_pagina` (opcional): descrição para buscadores e compartilhamento
- `$js_especifico` (opcional): script extra carregado no rodapé

## Rodando localmente

É preciso ter PHP 8 ou superior:

```bash
php -S localhost:8000
```

Depois, acesse <http://localhost:8000>.

No `localhost`, se o servidor não conseguir enviar e-mail, as mensagens do formulário de contato são gravadas em `mensagens_locais.txt`. Esse arquivo é ignorado pelo git e bloqueado para acesso público pelo `.htaccess`.
