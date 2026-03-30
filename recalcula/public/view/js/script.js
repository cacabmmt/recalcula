/**
 * script.js — StreamVault
 * Funções de interação da interface
 */

/**
 * confirmarExclusao
 * Exibe um diálogo de confirmação antes de excluir uma série.
 * @returns {boolean} true para confirmar a exclusão, false para cancelar
 */
function confirmarExclusao() {
    return confirm(
        'Deseja realmente excluir esta série?\nEsta ação não pode ser desfeita.'
    );
}

/**
 * Ao carregar a página:
 * 1. Remove automaticamente as mensagens de feedback após 4 segundos
 * 2. Rola a página até o formulário se houver uma série sendo editada (?id=X)
 */
document.addEventListener('DOMContentLoaded', function () {

    /* ── Auto-remover mensagens de feedback ── */
    const mensagens = document.querySelectorAll('.mensagem');

    mensagens.forEach(function (elemento) {
        setTimeout(function () {
            elemento.style.transition = 'opacity 0.6s ease, max-height 0.5s ease, margin 0.5s ease, padding 0.5s ease';
            elemento.style.overflow   = 'hidden';
            elemento.style.opacity    = '0';
            elemento.style.maxHeight  = '0';
            elemento.style.margin     = '0';
            elemento.style.padding    = '0';

            setTimeout(function () { elemento.remove(); }, 600);
        }, 2000);
    });

    /* ── Rolar até o formulário quando estiver em modo de edição ── */
    const urlParams  = new URLSearchParams(window.location.search);
    const idEditar   = urlParams.get('id');
    const formulario = document.getElementById('formulario-serie');

    if (idEditar && formulario) {
        formulario.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

});
