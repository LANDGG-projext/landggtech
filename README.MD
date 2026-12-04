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
| `demandante.php` | Nosso demandante: Escolas Lubavitch – Gani |
| `acoes.php` | O que fizemos no semestre: trilha de aulas, missão final, fotos e amostra dos materiais |

## Estrutura

```
src/
├── components/      # head, navbar e footer incluídos em todas as páginas
├── materiais/       # material de aula completo do semestre (não é servido pelo site)
└── public/
    ├── css/         # style.css (global) + um CSS por página
    ├── js/          # script.js (menu mobile), swot.js (abas) e acoes.js (visualizador de imagens)
    └── img/         # logos, ícones e fotos (equipe/ = miniaturas 480×480; acoes/ = fotos das aulas e prévias dos materiais)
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

## Fotos das aulas e materiais

- As fotos em `src/public/img/acoes/` estão com os rostos das crianças borrados e sem metadados (EXIF). O Termo de Cooperação com a escola (Cláusula Sétima) exige autorização da escola e das famílias para o uso de imagens dos estudantes.
- `src/materiais/` guarda o material autoral completo. O `.htaccess` da pasta bloqueia o acesso pelo site (Apache), e a página de Ações mostra apenas prévias de baixa resolução.
