/**
 * Visualizador de imagens: clicar em uma foto ou material abre a versão ampliada.
 * Usa <dialog>, que já fecha com Esc e mantém o foco dentro da janela.
 */
document.addEventListener('DOMContentLoaded', () => {
    const dialogo = document.querySelector('.visualizador');
    if (!dialogo || typeof dialogo.showModal !== 'function') return;

    const imagem = dialogo.querySelector('img');
    const legenda = dialogo.querySelector('figcaption');
    let origem = null;

    document.querySelectorAll('.foto-ampliar').forEach((botao) => {
        botao.addEventListener('click', () => {
            origem = botao;
            imagem.src = botao.dataset.src;
            imagem.alt = botao.querySelector('img')?.alt ?? '';
            legenda.textContent = botao.dataset.legenda ?? '';
            dialogo.showModal();
            document.body.classList.add('menu-aberto');
        });
    });

    const fechar = () => dialogo.close();

    dialogo.querySelector('.visualizador-fechar').addEventListener('click', fechar);

    // Clicar fora da imagem (no fundo escuro) também fecha
    dialogo.addEventListener('click', (evento) => {
        if (evento.target === dialogo) fechar();
    });

    dialogo.addEventListener('close', () => {
        document.body.classList.remove('menu-aberto');
        imagem.removeAttribute('src');
        origem?.focus();
    });
});
