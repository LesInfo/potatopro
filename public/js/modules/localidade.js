
document.addEventListener('DOMContentLoaded', function () {
    // 1. INICIALIZAÇÃO DE COMPONENTES DO MATERIALIZE
    const modais = document.querySelectorAll('.modal');
    M.Modal.init(modais);

    const selects = document.querySelectorAll('select');
    M.FormSelect.init(selects);

    // ---------------------------------------------------------
    // 2. LÓGICA DE EDIÇÃO (Substitui o prepararEdicao global)
    // ---------------------------------------------------------

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-editar-localidade');
        if (btn) {
            // 1. Pesca os dados do HTML

        const id = btn.dataset.id;
        const uf = btn.dataset.uf;
        const municipio = btn.dataset.mun; // Deve bater com data-mun
        const desc = btn.dataset.desc;    // Deve bater com data-desc

            // 2. Localiza o formulário e define a rota
            const form = document.getElementById('formGerenciarLocalidade');
            if (form) form.action = "/localidades/update/" + id;

            const inputUf = document.getElementById('edit_uf');
            if (inputUf) {
                inputUf.value = uf || ''; // Coloca o valor de 'ref' dentro do input 'edit_codref'
            }

            document.getElementById('edit_municipio').value = municipio || '';
            document.getElementById('edit_descricao').value = desc || '';

            //const imgPath = document.getElementById('edit_imagem_path');
            //if (imgPath) imgPath.value = imagem || '';

            // 4. Injeta o PUT
            document.getElementById('method_container').innerHTML = '<input type="hidden" name="_method" value="PUT">';

            // 5. Atualiza o Materialize
            M.updateTextFields();
        }
    });


    // ---------------------------------------------------------
    // 4. LÓGICA DE BUSCA EM TEMPO REAL (Input de pesquisa)
    // ---------------------------------------------------------
    const inputBusca = document.getElementById('busca-localidade');
    if (inputBusca) {
        inputBusca.addEventListener('keyup', function () {
            const valor = this.value.toLowerCase();
            const itens = document.querySelectorAll('.collection-item');

            itens.forEach(item => {
                const desc = item.getAttribute('data-descricao') || '';
                if (desc.includes(valor)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    }
});


/* Antigo
    function prepararCadastro() {
        const form = document.getElementById('formGerenciarCultivar');
        if (form) {
            // Agora, como está no .blade.php, o Laravel vai transformar
            // isso em http://localhost:8000/cultivares/store automaticamente
            form.action = "{{ route('cultivares.store') }}";
            form.reset();

            const container = document.getElementById('method_container');
            if (container) container.innerHTML = '';

            console.log("Action configurado para: " + form.action);
        }
    }
*/



//ATUAL
// LÓGICA DE INCLUSÃO (Limpeza do formulário)
document.addEventListener('click', function (e) {
    const btn = e.target.closest('.btn-incluir-localidade');
    if (btn) {
        const form = document.getElementById('formGerenciarLocalidade');
        const methodContainer = document.getElementById('method_container');

        if (!form) return;

        // PEGA A URL DO DATA-ATTRIBUTE (Em vez de escrever {{ route... }} aqui)
        form.action = btn.dataset.url;

        // Limpezas necessárias
        if (methodContainer) methodContainer.innerHTML = '';
        form.reset();

        /* Se houver campo de preview de imagem, limpe-o também
        const imgPath = document.getElementById('edit_imagem_path');
        if (imgPath) imgPath.value = '';*/

        M.updateTextFields();
    }
});


// Ouvinte do Modal de Ações (Inativar/Excluir)
document.addEventListener('DOMContentLoaded', function () {
    M.Modal.init(document.querySelectorAll('.modal'));

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-preparar-modal');
        if (btn) {
            const id = btn.dataset.id;
            const desc = btn.dataset.desc;

            document.getElementById('form-confirmar-inativar').action = "/localidades/inativar/" + id;
            document.getElementById('form-confirmar-excluir').action = "/localidades/delete/" + id;
            document.getElementById('nome-item-modal').innerText = desc;
        }
    });
});


document.addEventListener('DOMContentLoaded', function() {
    const inputBusca = document.getElementById('busca-localidade');

    if (inputBusca) {
        inputBusca.addEventListener('keyup', function() {
            let filtro = this.value.toLowerCase();
            let itens = document.querySelectorAll('.item-localidade');

            itens.forEach(item => {
                let desc = item.getAttribute('data-descricao');
                // Lógica de filtro: mostra se o nome contiver o texto digitado
                if (desc.includes(filtro)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    }
});



document.addEventListener('DOMContentLoaded', function () {
    // 1. Inicializa o modal
    var modalElem = document.getElementById('modal-acoes-localidade');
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
            const desc = btn.getAttribute('data-descricao');

            // 4. Alimenta os formulários com as rotas corretas usando o ID
            if (formInativar) {
                formInativar.action = "/localidades/inativar/" + id;
            }
            if (formExcluir) {
                formExcluir.action = "/localidades/delete/" + id;
            }

            // 5. Atualiza o nome da cultivar no texto do modal
            if (nomeDisplay) {
                nomeDisplay.innerText = desc;
            }
        }
    });
});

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

// ---------------------------------------------------------
    // 3. LÓGICA DO SWITCH (Mostrar Inativos)
    // ---------------------------------------------------------
    /*const switchInativos = document.getElementById('toggle-inativos');
    if (switchInativos) {
        switchInativos.addEventListener('change', function () {
            const incluirInativos = this.checked ? 1 : 0;
            const url = new URL(window.location.href);

            if (incluirInativos) {
                url.searchParams.set('incluir_inativos', '1');
            } else {
                url.searchParams.delete('incluir_inativos');
            }

            window.location.href = url.toString();
        });
    }*/


    document.addEventListener('DOMContentLoaded', function() {
        // Inicializa o Switch (Materialize)
        const toggleInativos = document.getElementById('toggle-inativos');

        if (toggleInativos) {
            toggleInativos.addEventListener('change', function() {
                // Pega a URL atual
                let url = new URL(window.location.href);

                // Se estiver marcado, adiciona o parâmetro, se não, remove
                if (this.checked) {
                    url.searchParams.set('incluir_inativos', '1');
                } else {
                    url.searchParams.delete('incluir_inativos');
                }

                // Recarrega a página com o novo filtro
                window.location.href = url.href;
            });
        }
    });


   /* document.getElementById('toggle-inativos').addEventListener('change', function() {
    let mostrarTodos = this.checked ? 1 : 0;
    // Recarrega a página passando o filtro na URL
    window.location.href = "?incluir_inativos=" + mostrarTodos;
});*/
