// Evento para carregar UFs e Municipios em seus Selects
document.addEventListener('DOMContentLoaded', function() {
    // Inicialização básica dos selects do Materialize
    var elems = document.querySelectorAll('select');
    var instances = M.FormSelect.init(elems);

    const ufSelect = document.getElementById('edit_uf');
    const munSelect = document.getElementById('edit_municipio');

    ufSelect.addEventListener('change', function() {
        const uf = this.value;

        // Resetar e desabilitar o select de município enquanto carrega
        munSelect.disabled = true;
        munSelect.innerHTML = '<option value="" disabled selected>Carregando cidades...</option>';
        M.FormSelect.init(munSelect); // Atualiza visual do Materialize

        // Chamada para a API do IBGE
        fetch(`https://servicodados.ibge.gov.br/api/v1/localidades/estados/${uf}/municipios`)
            .then(response => response.json())
            .then(cidades => {
                let options = '<option value="" disabled selected>Escolha o município</option>';

                // Ordena as cidades alfabeticamente
                cidades.sort((a, b) => a.nome.localeCompare(b.nome));

                cidades.forEach(cidade => {
                    options += `<option value="${cidade.nome}">${cidade.nome}</option>`;
                });

                munSelect.innerHTML = options;
                munSelect.disabled = false; // Habilita novamente

                // REINICIALIZA o componente do Materialize para refletir os novos itens
                M.FormSelect.init(munSelect);
            })
            .catch(error => {
                console.error('Erro ao buscar municípios:', error);
                munSelect.innerHTML = '<option value="" disabled selected>Erro ao carregar</option>';
                M.FormSelect.init(munSelect);
            });
    });
});

/*
// Função para configurar o Formulário Único como EDIÇÃO
function prepararEdicaoLocalidades(id, uf, municipio, descricao) {
    const form = document.getElementById('formLocalidade');
    if (!form) return;

    form.action = "/localidades/" + id;

    // Injeta o PUT
    document.getElementById('method_container').innerHTML = '<input type="hidden" name="_method" value="PUT">';

    // Preenche campos
    document.getElementById('edit_uf').value = uf;
    document.getElementById('edit_municipio').value = municipio;
    document.getElementById('edit_descricao').value = descricao;

    // Lógica da Imagem (Tratando o erro do else)
    const imgPath = document.getElementById('edit_imagem_path');
    if (imgPath) {
        imgPath.value = imagem ? imagem : '';
    }

    M.updateTextFields(); // Reorganiza os labels do Materialize
}
    */


/*
    // Função para preparar o Modal para NOVO cadastro
    function prepararCadastro() {
        const form = document.getElementById('formLocalidade');
        form.reset();

        // CORREÇÃO: No store (POST), a rota do resource é apenas o nome da entidade
        form.action = "/localidades";

        // Limpa o campo hidden do PUT para que o Laravel entenda como POST (Cadastro)
        document.getElementById('method_container').innerHTML = '';

        // Atualiza o título da Modal
        const title = document.getElementById('modal-title');
        if(title) title.innerText = "Nova Localidade";

        // Reseta os selects do Materialize para o estado "Selecione"
        const selects = form.querySelectorAll('select');
        selects.forEach(s => {
            s.value = ""; // Volta para a opção inicial
        });

        // Re-inicializa os componentes visuais do Materialize
        M.FormSelect.init(selects);
        M.updateTextFields();
    }
    /*
    // Função para preparar o Modal para EDIÇÃO
    function prepararEdicao(id, uf, municipio, descricao) {
        const form = document.getElementById('formLocalidade');
        form.action = `/localidades/${id}`; // URL padrão do Resource para UPDATE

        document.getElementById('method_container').innerHTML = '@method("PUT")';
        document.getElementById('modal-title').innerText = "Editar Localidade";

        document.getElementById('edit_uf').value = uf;
        document.getElementById('edit_municipio').value = municipio;
        document.getElementById('edit_descricao').value = descricao;

        M.updateTextFields();
        M.textareaAutoResize(document.getElementById('edit_descricao'));
    }*/



        window.prepararEdicaoLocalidades = function (id, uf, municipio, descricao) {
            const form = document.getElementById('formLocalidade');
            if (!form) return;

            // Ajusta a URL e o método
            form.action = `/localidades/${id}`;
            const methodContainer = document.getElementById('method_container');
            if(methodContainer) {
                methodContainer.innerHTML = '<input type="hidden" name="_method" value="PUT">';
            }

            document.getElementById('modal-title').innerText = "Editar Localidade";

            // Adicionamos um pequeno atraso para o preenchimento
            setTimeout(() => {
                // Preenche os valores
                const fieldUf = document.getElementById('edit_uf');
                const fieldMun = document.getElementById('edit_municipio');
                const fieldDesc = document.getElementById('edit_descricao');

                if (fieldUf) fieldUf.value = uf;
                if (fieldMun) fieldMun.value = municipio;
                if (fieldDesc) fieldDesc.value = descricao;

                // Avisa o Materialize para atualizar as labels
                M.updateTextFields();
                console.log("Campos preenchidos para a localidade ID:", id);
            }, 100); // 100 milissegundos são suficientes
        };


// Função específica para carregar a lista e já selecionar o município do banco
async function carregarCidadesParaEdicao(uf, municipioBanco) {
    const selectMun = document.getElementById('edit_municipio');

    // Mostra um estado de carregamento
    selectMun.innerHTML = '<option value="" disabled selected>Carregando municípios...</option>';
    M.FormSelect.init(selectMun);

    try {
        const response = await fetch(`https://servicodados.ibge.gov.br/api/v1/localidades/estados/${uf}/municipios`);
        const cidades = await response.json();

        // Ordena alfabeticamente
        cidades.sort((a, b) => a.nome.localeCompare(b.nome));

        let options = '<option value="" disabled>Escolha o município</option>';

        cidades.forEach(cidade => {
            // Se o nome da cidade da API for igual ao que veio do banco, marca como SELECTED
            let selected = (cidade.nome === municipioBanco) ? 'selected' : '';
            options += `<option value="${cidade.nome}" ${selected}>${cidade.nome}</option>`;
        });

        selectMun.innerHTML = options;
        selectMun.disabled = false;

        // REINICIALIZA o select de municípios para o Materialize renderizar o valor do banco
        M.FormSelect.init(selectMun);

    } catch (error) {
        console.error("Erro ao buscar cidades na edição:", error);
        selectMun.innerHTML = '<option value="" disabled>Erro ao carregar</option>';
        M.FormSelect.init(selectMun);
    }
}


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
