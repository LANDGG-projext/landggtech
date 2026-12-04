/**
 * Abas acessíveis (padrão WAI-ARIA "tabs").
 * Cada grupo é um elemento [role="tablist"]; cada aba aponta para seu painel via aria-controls.
 * Setas, Home e End navegam entre as abas pelo teclado.
 */
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[role="tablist"]').forEach((lista) => {
        const abas = Array.from(lista.querySelectorAll('[role="tab"]'));

        const ativar = (aba, focar = false) => {
            abas.forEach((outra) => {
                const selecionada = outra === aba;
                outra.setAttribute('aria-selected', String(selecionada));
                outra.tabIndex = selecionada ? 0 : -1;
                outra.classList.toggle('active', selecionada);

                const painel = document.getElementById(outra.getAttribute('aria-controls'));
                if (painel) {
                    painel.hidden = !selecionada;
                    painel.classList.toggle('active', selecionada);
                }
            });

            if (focar) aba.focus();

            // No celular, a lista de integrantes rola na horizontal: mantém a aba visível
            aba.scrollIntoView({ block: 'nearest', inline: 'nearest' });
        };

        abas.forEach((aba, indice) => {
            aba.addEventListener('click', () => ativar(aba));

            // A lista de integrantes é vertical no desktop e horizontal no celular,
            // então as quatro setas funcionam em qualquer layout.
            aba.addEventListener('keydown', (evento) => {
                let alvo = null;

                if (evento.key === 'ArrowRight' || evento.key === 'ArrowDown') alvo = abas[(indice + 1) % abas.length];
                if (evento.key === 'ArrowLeft' || evento.key === 'ArrowUp') alvo = abas[(indice - 1 + abas.length) % abas.length];
                if (evento.key === 'Home') alvo = abas[0];
                if (evento.key === 'End') alvo = abas[abas.length - 1];

                if (alvo) {
                    evento.preventDefault();
                    ativar(alvo, true);
                }
            });
        });
    });
});
