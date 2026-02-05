// app.js

/*
import './bootstrap';
import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

document.addEventListener('DOMContentLoaded', function() {

    // ------------------------------------------
    // 1. INICIALIZAÇÃO DO AUTOCOMPLETE (Vanilla JS)
    // ------------------------------------------

    // Dados para o Autocomplete
    const autocompleteData = {
        "Apple": null,
        "Microsoft": null,
        "Google": null
    };

 /*

}*/

/*
// Função para configurar o Formulário Único como EDIÇÃO
function prepararEdicao(id, codref, nome, desc, imagem) {
    const form = document.getElementById('formGerenciarCultivar');
    if (!form) return;

    form.action = `/cultivares/${id}`; // URL padrão do Resource para UPDATE


    // Injeta o PUT
    document.getElementById('method_container').innerHTML = '<input type="hidden" name="_method" value="PUT">';

    // Preenche campos
    document.getElementById('edit_codref').value = codref;
    document.getElementById('edit_nome').value = nome;
    document.getElementById('edit_descricao').value = desc;

    // Lógica da Imagem (Tratando o erro do else)
    const imgPath = document.getElementById('edit_imagem_path');
    if (imgPath) {
        imgPath.value = imagem ? imagem : '';
    }

    M.updateTextFields(); // Reorganiza os labels do Materialize
}*/

function prepararEdicaoCultivar(id, dados) {
    const form = document.getElementById('formCultivar');
    const methodContainer = document.getElementById('method_container');

    // 1. Define a Action no padrão Resource (sem a palavra /update)
    form.action = "/cultivares/" + id;

    // 2. Injeta o campo _method PUT para o Laravel reconhecer a edição
    methodContainer.innerHTML = '@method("PUT")';

    // Se preferir puro JS sem Blade:
    // methodContainer.innerHTML = '<input type="hidden" name="_method" value="PUT">';

    // 3. Preenche os campos
    document.getElementById('edit_codref').value = dados.codref;
    document.getElementById('edit_nome').value = dados.nome;
    document.getElementById('edit_descricao').value = dados.descricao;

    // 4. Atualiza os labels do Materialize (evita texto em cima do input)
    M.updateTextFields();

    // 5. Abre o modal
    var instance = M.Modal.getInstance(document.getElementById('modal-editar-cultivar'));
    instance.open();
}

// Função para configurar o Formulário Único como ADIÇÃO (Limpeza)
function prepararInclusao() {
    const form = document.getElementById('formGerenciarCultivar');
    if (!form) return;

    form.action = "{{ route('cultivares') }}"; // Rota de POST
    document.getElementById('method_container').innerHTML = ''; // Remove o PUT
    form.reset(); // Limpa todos os campos
    M.updateTextFields();
}

/*

// Ouvinte do Modal de Ações (Inativar/Excluir)
document.addEventListener('DOMContentLoaded', function () {
    M.Modal.init(document.querySelectorAll('.modal'));

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-preparar-modal');
        if (btn) {
            const id = btn.dataset.id;
            const nome = btn.dataset.nome;

            document.getElementById('form-confirmar-inativar').action = "/cultivares/inativar/" + id;
            document.getElementById('form-confirmar-excluir').action = "/cultivares/" + id;
            document.getElementById('nome-item-modal').innerText = nome;
        }
    });
}); */


document.addEventListener('DOMContentLoaded', function() {
    const inputBusca = document.getElementById('busca-cultivar');

    if (inputBusca) {
        inputBusca.addEventListener('keyup', function() {
            let filtro = this.value.toLowerCase();
            let itens = document.querySelectorAll('.item-batata');

            itens.forEach(item => {
                let nome = item.getAttribute('data-nome');
                // Lógica de filtro: mostra se o nome contiver o texto digitado
                if (nome.includes(filtro)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    }
});

document.getElementById('toggle-inativos').addEventListener('change', function() {
    let mostrarTodos = this.checked ? 1 : 0;
    // Recarrega a página passando o filtro na URL
    window.location.href = "?incluir_inativos=" + mostrarTodos;
});


document.addEventListener('DOMContentLoaded', function () {
    // 1. Inicializa o modal
    var modalElem = document.getElementById('modal-acoes');
    var instance = M.Modal.init(modalElem);

    // 2. Referências dos elementos do modal
    const formInativar = document.getElementById('form-inativar');
    const formExcluir = document.getElementById('form-excluir');
    const nomeDisplay = document.getElementById('nome-item-modal');

    // 3. Escuta cliques em botões que tenham a classe .btn-preparar-modal
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-preparar-modal');

        if (btn) {
            // Pega os dados do botão clicado na linha da tabela
            const id = btn.getAttribute('data-id');
            const nome = btn.getAttribute('data-nome');

            // 4. Alimenta os formulários com as rotas corretas usando o ID
            if (formInativar) {
                formInativar.action = "/cultivares/inativar/" + id;
            }
            if (formExcluir) {
                formExcluir.action = "/cultivares/delete/" + id;
            }

            // 5. Atualiza o nome da cultivar no texto do modal
            if (nomeDisplay) {
                nomeDisplay.innerText = nome;
            }
        }
    });
});




