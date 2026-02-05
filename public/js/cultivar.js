
    /*
    // --- FUNÇÃO PARA PREPARAR EDIÇÃO (Chamada no onclick da lista) ---
    window.prepararEdicao = function (id, codref, nome, descricao) {
        // Ajusta Action para Resource Update: /cultivares/{id}
        formGerenciar.action = "/cultivares/" + id;

        // Injeta o método PUT que o Laravel exige para Resources
        methodContainer.innerHTML = '<input type="hidden" name="_method" value="PUT">';

        // Altera Visual do Modal
        modalTitle.innerText = "Editar Cultivar";
        modalIcon.innerText = "edit";

        // Preenche os Campos
        document.getElementById('edit_codref').value = codref;
        document.getElementById('edit_nome').value = nome;
        document.getElementById('edit_descricao').value = descricao;

        // Atualiza labels do Materialize
        M.updateTextFields();
    }; */

    // --- FUNÇÃO PARA PREPARAR CADASTRO (Botão Flutuante) ---
    window.prepararCadastro = function () {
        // Ajusta Action para Resource Store: /cultivares
        formGerenciar.action = "/cultivares";

        // Remove o método PUT (Cadastro é POST puro)
        methodContainer.innerHTML = '';

        // Altera Visual do Modal
        modalTitle.innerText = "Cadastrar Nova Cultivar";
        modalIcon.innerText = "add";

        // Limpa o formulário
        formGerenciar.reset();
        M.updateTextFields();
    };

    // --- LÓGICA DO MODAL DE AÇÕES (Inativar / Excluir) ---
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-preparar-modal');

        if (btn) {
            const id = btn.getAttribute('data-id');
            const nome = btn.getAttribute('data-nome');

            // Define rota de Inativar (Manual)
            if (formInativar) {
                formInativar.action = "/cultivares/inativar/" + id;
            }

            // Define rota de Excluir (Resource Delete): /cultivares/{id}
            if (formExcluir) {
                formExcluir.action = "/cultivares/" + id;
            }

            // Atualiza nome no texto do modal
            if (nomeDisplay) {
                nomeDisplay.innerText = nome;
            }
        }
    });


/*
// Funções específicas do Módulo Cultivar
window.prepararEdicao = function(id, codref, nome, descricao) {
    const form = document.getElementById('formCultivar');
    const methodContainer = document.getElementById('method_container');

    if (!form) return;

    // Ajusta para a rota de Update do Resource
    form.action = "/cultivares/" + id;

    // Injeta o método PUT para o Laravel entender que é uma edição
    methodContainer.innerHTML = '<input type="hidden" name="_method" value="PUT">';

    // Preenche os campos (Certifique-se que os IDs no HTML batem com estes)
    document.getElementById('edit_codref').value = codref || '';
    document.getElementById('edit_nome').value = nome || '';
    document.getElementById('edit_descricao').value = descricao || '';

    // Muda o título e atualiza o Materialize
    document.getElementById('modal-title').innerText = "Editar Cultivar";
    M.updateTextFields();
};

*/

window.prepararCadastro = function() {
    const form = document.getElementById('formCultivar');
    const methodContainer = document.getElementById('method_container');

    if (!form) return;

    // Limpa o formulário e volta a rota para POST (Store)
    form.reset();
    form.action = "/cultivares";
    methodContainer.innerHTML = ''; // Remove o campo _method PUT

    document.getElementById('modal-title').innerText = "Nova Cultivar";
    M.updateTextFields();
};


window.prepararEdicao = function(id, codref, nome, descricao) {
    // 1. Buscamos o modal específico primeiro
    const modalEdicao = document.getElementById('modal-editar-cultivar');

    if (!modalEdicao) {
        console.error("Modal de edição não encontrado!");
        return;
    }

    // 2. Localizamos os elementos APENAS dentro deste modal
    const campoCod = modalEdicao.querySelector('#edit_codref');
    const campoNome = modalEdicao.querySelector('#edit_nome');
    const campoDesc = modalEdicao.querySelector('#edit_descricao');
    const form = modalEdicao.querySelector('#formCultivar');

    // 3. Preenchimento dos dados
    if (campoCod) campoCod.value = codref || '';
    if (campoNome) campoNome.value = nome || '';
    if (campoDesc) campoDesc.value = descricao || '';

    // 4. Ajuste da Rota do Form (Laravel)
    if (form) {
        form.action = "/cultivares/" + id;
        const container = modalEdicao.querySelector('#method_container');
        if (container) {
            container.innerHTML = '<input type="hidden" name="_method" value="PUT">';
        }
    }

    // 5. O segredo para não usar setTimeout:
    // Chamamos o updateTextFields para garantir que o Materialize reconheça o valor injetado
    M.updateTextFields();

    // Se houver textarea, ajustamos o tamanho automaticamente
    if (campoDesc && campoDesc.tagName === 'TEXTAREA') {
        M.textareaAutoResize(campoDesc);
    }
};
