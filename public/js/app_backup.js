document.addEventListener('DOMContentLoaded', () => {

    initModals();
    initDeleteModal();
    initBusca();
    initToggleInativos();

});

/* ========= MODALS ========= */
function initModals() {
    M.Modal.init(document.querySelectorAll('.modal'));
}

/* ========= LIXEIRA + MODAL ========= */
function initDeleteModal() {

    document.querySelectorAll('.delete-btn-action').forEach(btn => {
        btn.addEventListener('click', e => {
            e.preventDefault();
            e.stopPropagation();

            const id = btn.dataset.deleteId;

            setDeleteAction(id);
            openModal('modal-inativar');
        });
    });

}

/* ========= SETA AÇÃO ========= */
function setDeleteAction(id) {

    const btnInativar = document.getElementById('btn-sim-inativar');
    const formExcluir = document.getElementById('formExcluir');

    if (btnInativar) btnInativar.dataset.id = id;
    if (formExcluir) formExcluir.action = `/cultivares/delete/${id}`;

}

/* ========= ABRIR MODAL ========= */
function openModal(id) {
    const modal = document.getElementById(id);
    const instance = M.Modal.getInstance(modal);
    if (instance) instance.open();
}

/* ========= BUSCA ========= */
function initBusca() {

    const input = document.getElementById('busca-cultivar');
    if (!input) return;

    input.addEventListener('keyup', () => {
        const filtro = input.value.toLowerCase();

        document.querySelectorAll('.item-batata').forEach(item => {
            item.style.display =
                item.dataset.nome.includes(filtro) ? 'block' : 'none';
        });
    });

}

/* ========= TOGGLE INATIVOS ========= */
function initToggleInativos() {

    const toggle = document.getElementById('toggle-inativos');
    if (!toggle) return;

    toggle.addEventListener('change', () => {
        window.location.href =
            "?incluir_inativos=" + (toggle.checked ? 1 : 0);
    });

}

/* ========= INATIVAR ========= */
document.getElementById('btn-sim-inativar')?.addEventListener('click', function () {
    const id = this.dataset.id;
    if (id) {
        window.location.href = `/cultivares/inativar/${id}`;
    }
});
