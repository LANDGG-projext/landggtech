document.addEventListener('DOMContentLoaded', () => {
    const botaoMenu = document.querySelector('.nav-mobile-btn');
    const menu = document.querySelector('.nav-links');
    const overlay = document.querySelector('.nav-overlay');

    if (!botaoMenu || !menu) return;

    const definirMenu = (aberto) => {
        botaoMenu.classList.toggle('active', aberto);
        menu.classList.toggle('active', aberto);
        document.body.classList.toggle('menu-aberto', aberto);
        botaoMenu.setAttribute('aria-expanded', String(aberto));
        botaoMenu.setAttribute('aria-label', aberto ? 'Fechar menu' : 'Abrir menu');
        if (overlay) overlay.hidden = !aberto;
    };

    botaoMenu.addEventListener('click', () => {
        definirMenu(!menu.classList.contains('active'));
    });

    overlay?.addEventListener('click', () => definirMenu(false));

    menu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => definirMenu(false));
    });

    document.addEventListener('keydown', (evento) => {
        if (evento.key === 'Escape' && menu.classList.contains('active')) {
            definirMenu(false);
            botaoMenu.focus();
        }
    });

    // Fecha o menu se a tela for redimensionada para o layout desktop
    window.matchMedia('(min-width: 1024px)').addEventListener('change', (mq) => {
        if (mq.matches) definirMenu(false);
    });
});
