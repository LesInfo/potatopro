

document.addEventListener('DOMContentLoaded', function() {
    // Inicializa todos os modais da página uma única vez
    M.Modal.init(document.querySelectorAll('.modal'));
    M.FormSelect.init(document.querySelectorAll('select'));

    document.addEventListener('click', function (e) {
        // Captura o clique na linha
        const linha = e.target.closest('.btn-editar-localidade');

        // Evita abrir se clicar no botão de excluir (secondary-content)
        if (linha && !e.target.closest('.secondary-content')) {

            const modalElement = document.getElementById('modal-gerenciar-localidade');
            if (!modalElement) return;

            const instance = M.Modal.getInstance(modalElement);
            if (instance) instance.open();

            const d = linha.dataset;
            const form = modalElement.querySelector('form');

            // 1. CORREÇÃO DO SALVAR: Rota Resource
            form.action = '/localidades/' + d.id;

            // 2. CORREÇÃO DO MÉTODO: Injeta o PUT
            const methodDiv = modalElement.querySelector('#method_container');
            if (methodDiv) {
                methodDiv.innerHTML = '<input type="hidden" name="_method" value="PUT">';
            }

            // 3. CORREÇÃO DA DESCRIÇÃO: Usa d.descricao (conforme seu Blade)
            const campoDesc = modalElement.querySelector('#edit_descricao');
            if (campoDesc) {
                campoDesc.value = d.desc || '';
            }

            // Preenche UF e Município
            modalElement.querySelector('#edit_uf').value = d.uf;
            buscarMunicipiosIBGE(d.uf, d.mun);

            // Atualiza visual do Materialize
            M.updateTextFields();
            M.FormSelect.init(modalElement.querySelector('#edit_uf'));

            // Se for textarea, ajusta a altura
            if (campoDesc) M.textareaAutoResize(campoDesc);
        }
    });
});

// 1. Função isolada para carregar os municípios
function buscarMunicipiosIBGE(uf, municipioSelecionado = null) {
    const munSelect = document.getElementById('edit_municipio');
    if (!uf) return;

    munSelect.disabled = true;
    munSelect.innerHTML = '<option value="" disabled selected>Carregando cidades...</option>';
    M.FormSelect.init(munSelect);

    fetch(`https://servicodados.ibge.gov.br/api/v1/localidades/estados/${uf}/municipios`)
        .then(response => response.json())
        .then(cidades => {
            let options = '<option value="" disabled selected>Escolha o município</option>';
            cidades.sort((a, b) => a.nome.localeCompare(b.nome));

            cidades.forEach(cidade => {
                const selected = (municipioSelecionado === cidade.nome) ? 'selected' : '';
                options += `<option value="${cidade.nome}" ${selected}>${cidade.nome}</option>`;
            });

            munSelect.innerHTML = options;
            munSelect.disabled = false;
            M.FormSelect.init(munSelect); // Reinicializa visual do Materialize
        });
}

// 2. No seu DOMContentLoaded existente
document.addEventListener('DOMContentLoaded', function() {
    const ufSelect = document.getElementById('edit_uf');

    // Mantém seu listener moderno para quando o usuário mudar manualmente
    ufSelect.addEventListener('change', function() {
        buscarMunicipiosIBGE(this.value);
    });

    // 3. NOVO: Listener de clique global (Delegação de Eventos)
    document.addEventListener('click', function (e) {
        const btnEditar = e.target.closest('.btn-editar-localidade');

        if (btnEditar) {
            const uf = btnEditar.dataset.uf;
            const municipio = btnEditar.dataset.mun;

            // Preenche a UF
            document.getElementById('edit_uf').value = uf;
            M.FormSelect.init(document.getElementById('edit_uf')); // Atualiza o select do Materialize

            // ACIONA O IBGE MANUALMENTE PARA A EDIÇÃO
            buscarMunicipiosIBGE(uf, municipio);

            // Restante da lógica (action do form, method PUT, etc)
            // ...
        }
    });
});


document.addEventListener('DOMContentLoaded', function () {
    // 1. Inicializa o modal
    var modalElem = document.getElementById('modal-acoes-localidades');
    var instance = M.Modal.init(modalElem);

    // 2. Referências dos elementos do modal
    const formInativar = document.getElementById('form-confirmar-inativar');
    const formExcluir = document.getElementById('form-confirmar-excluir');
    const nomeDisplay = document.getElementById('nome-item-modal');

    // 3. Escuta cliques em botões que tenham a classe .btn-preparar-modal
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-preparar-modal');

        if (btn) {
            // Pega os dados do botão clicado na linha da tabela
            const id = btn.getAttribute('data-id');
            const nome = btn.getAttribute('data-descricao');

            // 4. Alimenta os formulários com as rotas corretas usando o ID
            if (formInativar) {
                formInativar.action = "/localidades/inativar/" + id;
            }
            if (formExcluir) {
                formExcluir.action = "/localidades/" + id;
            }

            // 5. Atualiza o nome da localidade no texto do modal
            if (nomeDisplay) {
                nomeDisplay.innerText = descricao;
            }
        }
    });
});


// Script para o Modal de Exclusão de Localidades
document.addEventListener('DOMContentLoaded', function() {
    var elems = document.querySelectorAll('.modal');
    M.Modal.init(elems);

    const btnPreparar = document.querySelectorAll('.btn-preparar-modal');
    btnPreparar.forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const nome = this.getAttribute('data-nome');
            document.getElementById('nome-item-modal').innerText = nome;
            document.getElementById('form-confirmar-excluir').action = `/localidades/${id}`;
        });
    });
});



/* Funções de alguns componentes do sistema */

document.addEventListener('DOMContentLoaded', function() {
    const inputBusca = document.getElementById('busca-localidade');

    if (inputBusca) {
        inputBusca.addEventListener('keyup', function() {
            let filtro = this.value.toLowerCase();
            let itens = document.querySelectorAll('.item-descricao');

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

