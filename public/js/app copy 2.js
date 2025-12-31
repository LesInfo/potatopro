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

    const elemsAutocomplete = document.querySelectorAll('.autocomplete');

    // A variável 'options' não estava definida, o M.Autocomplete.init precisa de um objeto
    M.Autocomplete.init(elemsAutocomplete, {
        data: autocompleteData,
        limit: 5 // Limite de sugestões
    });

    // ------------------------------------------
    // 2. INICIALIZAÇÃO DA MODAL (para o clique do Editar)
    // ------------------------------------------

    // Inicializa TODAS as Modals na página
    const elemsModal = document.querySelectorAll('.modal');
    M.Modal.init(elemsModal);

    // ------------------------------------------
    // 3. LÓGICA DO BOTÃO EDITAR (O bloco que estava comentado)
    // ------------------------------------------

    const modalTriggerBtns = document.querySelectorAll('.modal-trigger');
    modalTriggerBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            // Se o botão não abrir, descomente o e.preventDefault()
            // e.preventDefault();

            const registroId = this.getAttribute('data-id');
            const registroTitulo = this.getAttribute('data-titulo');

            // Lógica para preencher o formulário
            const registroTituloSpan = document.getElementById('registro-titulo');
            if (registroTituloSpan) {
                registroTituloSpan.textContent = registroTitulo;
            }

            // Aqui você usaria o Axios para buscar os dados de edição
            console.log(`Modal acionada. Buscando dados para o ID: ${registroId}`);

            // Importante: Se a Modal não abrir, o M.Modal.init() acima
            // não está funcionando, verifique o Console!
        });
    });
});
*/

document.addEventListener('DOMContentLoaded', function() {

    // ... inicialização do Autocomplete ...

    // Antes: M.Modal.init(elemsModal);
    // Tente agora: Use window.M para garantir que o módulo veja a variável global
    const elemsModal = document.querySelectorAll('.modal');
    window.M.Modal.init(elemsModal);

    // ... restante da sua lógica ...
});

document.addEventListener('DOMContentLoaded', function() {

      // 1. Inicializa a Modal do Materialize
    const modalElement = document.getElementById('modal-inativar');
    M.Modal.init(modalElement);

    let itemIdToAct = null;

    // Listener para o botão 'Excluir' (Abre a Modal e Salva o ID)
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            itemIdToAct = this.getAttribute('data-delete-id');
        });
    });

    /*
    // ----------------------------------------------------------------------------------
    // 🛑 AÇÃO DE INATIVAÇÃO (Ao clicar em SIM na Modal)
    // ----------------------------------------------------------------------------------
    const btnSim = document.getElementById('btn-sim-inativar');
    btnSim.addEventListener('click', function() {

        if (itemIdToAct) {
            // Seletor corrigido para `.avatar`
            const listItem = document.querySelector(`.avatar[data-id="${itemIdToAct}"]`);

            if (listItem) {

                // 1. Inativa o visual do item e estrela
                const gradeIcon = listItem.querySelector('.grade-icon');
                if (gradeIcon) {
                    gradeIcon.style.color = '#BDBDBD'; // Cinza (Inativo)
                }
                listItem.classList.add('inativado');

                // 2. DESABILITA O BOTÃO "EDITAR" (SOMENTE AGORA)
                const editButton = listItem.querySelector('.edit-btn');
                if (editButton) {
                    editButton.classList.add('disabled');
                }

                // 3. TRANSFORMA o Botão "Excluir" em "Ativar"
                const deleteButton = listItem.querySelector('.delete-btn');
                if (deleteButton) {
                    deleteButton.classList.remove('delete-btn', 'red');
                    deleteButton.classList.add('activate-btn', 'green', 'accent-4');

                    const iconElement = deleteButton.querySelector('.material-icons');
                    if (iconElement) {
                        iconElement.textContent = 'restore';
                    }
                    deleteButton.textContent = 'Ativar';
                    deleteButton.prepend(iconElement);
                    deleteButton.removeAttribute('data-target');
                }

                M.toast({html: `Item ${itemIdToAct} Inativado. Ações bloqueadas.`});
            }
            itemIdToAct = null;
        }
    });*/

    /*

    // ----------------------------------------------------------------------------------
    // 🟢 AÇÃO DE REATIVAÇÃO (Ao clicar no botão "Ativar")
    // ----------------------------------------------------------------------------------
    document.addEventListener('click', function(e) {

        if (e.target.classList.contains('activate-btn')) {
             e.preventDefault();

             const activateButton = e.target;
             const listItem = activateButton.closest('.avatar'); // Busca o pai `.avatar`
             const itemId = listItem.getAttribute('data-id');

             // 1. Reabilita o visual do item e estrela
             const gradeIcon = listItem.querySelector('.grade-icon');
             if (gradeIcon) {
                 gradeIcon.style.color = '#FFD700'; // Amarelo (Ativo)
             }
             listItem.classList.remove('inativado');

             // 2. REABILITA O BOTÃO "EDITAR"
             const editButton = listItem.querySelector('.edit-btn');
             if (editButton) {
                 editButton.classList.remove('disabled');
             }

             // 3. TRANSFORMA o Botão "Ativar" de volta em "Excluir"
             activateButton.classList.remove('activate-btn', 'green', 'accent-4');
             activateButton.classList.add('delete-btn', 'red', 'modal-trigger');

             const iconElement = activateButton.querySelector('.material-icons');
             if (iconElement) {
                 iconElement.textContent = 'delete';
             }
             activateButton.textContent = 'Excluir';
             activateButton.prepend(iconElement);

             activateButton.setAttribute('data-target', 'modal-inativar');

             M.toast({html: `Item ${itemId} reativado! Botões de ação restaurados.`});
        }
    });
});
*/

document.addEventListener('DOMContentLoaded', function() {
    // Inicializa a modal do Materialize
    var modals = document.querySelectorAll('.modal');
    M.Modal.init(modals);

    // Seleciona todos os ícones de lixeira
    const deleteButtons = document.querySelectorAll('.delete-btn-action');

    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            // e.stopPropagation() impede que o clique na lixeira "ative" o link de edição da linha
            e.stopPropagation();

            // Pega o ID para usar na sua lógica de exclusão
            const idParaExcluir = this.getAttribute('data-delete-id');
            console.log("Preparando para inativar o ID:", idParaExcluir);

            // Aqui você pode passar o ID para o botão "SIM" da modal, se necessário
            document.getElementById('btn-sim-inativar').setAttribute('data-current-id', idParaExcluir);
        });
    });
});

/*
document.addEventListener('DOMContentLoaded', function () {
    // Inicializa os modais
    var modals = document.querySelectorAll('.modal');
    M.Modal.init(modals);

    // Ação ao clicar na linha para Editar
    document.querySelectorAll('.btn-editar').forEach(btn => {
        btn.addEventListener('click', function (e) {
            // Preenche o formulário da modal
            document.getElementById('edit_ref').value = this.dataset.ref;
            document.getElementById('edit_nome').value = this.dataset.nome;
            document.getElementById('edit_descricao').value = this.dataset.descricao;

            // Ajusta a URL do form (exemplo: /cultivares/A123)
            document.getElementById('formEditarUsuario').action = "/usuarios/" + this.dataset.ref;

            // Atualiza as labels do Materialize para não sobrepor o texto
            M.updateTextFields();
        });
    });

    // Ação da Lixeira (Impede que o clique "vaze" para a edição)
    document.querySelectorAll('.delete-btn-action').forEach(delBtn => {
        delBtn.addEventListener('click', function(e) {
            e.stopPropagation(); // IMPORTANTE: Impede de disparar o link de edição

            const idParaDeletar = this.dataset.deleteId;
            document.getElementById('btn-sim-inativar').setAttribute('data-id', idParaDeletar);
        });
    });
});
*/

/*
    document.addEventListener('DOMContentLoaded', function () {
        // Inicializa os modais
        var modals = document.querySelectorAll('.modal');
        M.Modal.init(modals);

        // Ação ao clicar em "Editar"
        document.querySelectorAll('.btn-editar').forEach(btn => {

            btn.addEventListener('click', function () {

                // Carrega os dados do card
                document.getElementById('edit_ref').value    = this.dataset.ref;
                document.getElementById('edit_nome').value  = this.dataset.nome;
                document.getElementById('edit_descricao').value = this.dataset.descricao;

                // Atualiza URL do form (ex: /usuarios/123)
                document.getElementById('formEditarUsuario')
                        .action = "/usuarios/" + this.dataset.id;

                // Atualiza labels do Materialize
                M.updateTextFields();
            });
        });
    }); */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Inicializa todos os modais e guarda a instância para uso manual
    var modals = document.querySelectorAll('.modal');
    var modalInstances = M.Modal.init(modals);

    // Seleciona a instância específica do modal de inativação
    // (O Materialize cria instâncias na ordem em que os modais aparecem no HTML)
    var modalInativarElem = document.getElementById('modal-inativar');
    var instanceInativar = M.Modal.getInstance(modalInativarElem);

    // 2. Ação da Lixeira
    document.querySelectorAll('.delete-btn-action').forEach(delBtn => {
        delBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation(); // Continua impedindo de abrir a edição

            const idParaDeletar = this.dataset.deleteId;
            console.log("Preparando para inativar o ID:", idParaDeletar);

            // 3. Vincula o ID ao botão "SIM" do modal para uso posterior
            document.getElementById('btn-sim-inativar').setAttribute('data-id', idParaDeletar);

            // 4. ABRE O MODAL MANUALMENTE
            instanceInativar.open();
        });
    });

    // 5. Ação ao clicar em "SIM" dentro do modal (Opcional, para você saber onde tratar)
    document.getElementById('btn-sim-inativar').addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        // Aqui você faz a sua chamada AJAX ou redirecionamento para excluir
        console.log("Executando inativação do ID:", id);

        // Exemplo de redirecionamento:
        // window.location.href = '/cultivares/inativar/' + id;
    });

  /*
    // Manter seu código existente da .btn-editar abaixo...
    document.querySelectorAll('.btn-editar').forEach(btn => {
        btn.addEventListener('click', function () {
          //  document.getElementById('edit_ref').value = this.dataset.ref;
            document.getElementById('edit_nome').value = this.dataset.nome;
            document.getElementById('edit_descricao').value = this.dataset.descricao;
            document.getElementById('formEditarUsuario').action = "/usuarios/" + this.dataset.ref;
            M.updateTextFields();
        });
    });*/
});



document.addEventListener('DOMContentLoaded', function() {
    // Inicializa os modais do Materialize
    var modals = document.querySelectorAll('.modal');
    M.Modal.init(modals);

    // Seleciona todos os botões de lixeira da sua lista
    document.querySelectorAll('.delete-btn-action').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation(); // Impede de disparar o clique de edição da linha

            // Pega o ID que você colocou no data-delete-id da lixeira
            const idParaInativar = this.getAttribute('data-delete-id');

            // Localiza o botão SIM dentro do modal e guarda o ID nele
            const btnConfirmar = document.getElementById('btn-sim-inativar');
            btnConfirmar.setAttribute('data-id', idParaInativar);

            // Abre o modal de confirmação
            var instance = M.Modal.getInstance(document.getElementById('modal-inativar'));
            instance.open();
        });
    });

    // Ação real ao clicar no SIM do modal
    document.getElementById('btn-sim-inativar').addEventListener('click', function() {
        const id = this.getAttribute('data-id');

        // Agora o sistema sabe qual ID inativar!
        // Redireciona para a sua rota de exclusão lógica
        window.location.href = "/cultivares/inactive/" + id;
    });

});

// Exemplo simplificado para o seu botão "Novo"
/* function prepararCadastro() {
    const form = document.getElementById('formGerenciarCultivar'); // ID do seu <form>
    form.action = "{{ route('cultivares.store') }}";
    form.method = "POST";
    // Remova o campo _method se ele existir (pois cadastro é POST puro)
    document.getElementById('method_container').innerHTML = '';
}*/

/* window.prepararCadastro = function() {
    // Forçamos a busca pelo ID exato que aparece na sua imagem
    const form = document.querySelector('#formGerenciarCultivar');

    if (form) {
        form.action = "{{ route('cultivares.store') }}";
        form.reset();

        // Limpa o método PUT se ele existir
        const container = document.getElementById('method_container');
        if (container) container.innerHTML = '';

        console.log("Action definido para: " + form.action);
    } else {
        console.error("Erro: Formulário #formGerenciarCultivar não encontrado!");
    }
}*/


// Exemplo para o botão "Editar"
function prepararEdicao(id, codref, nome, desc, imagem) {
    const form = document.getElementById('formGerenciarCultivar');

    form.action = "/cultivares/update/" + id;
    // Adiciona o @method('PUT') dinamicamente
    document.getElementById('method_container').innerHTML = '<input type="hidden" name="_method" value="PUT">';
    document.getElementById('edit_codref').value = codref;
    document.getElementById('edit_nome').value = nome;
    document.getElementById('edit_descricao').value = desc;

  // Preenche o nome do arquivo no campo visual do Materialize
  if (imagem) {
    document.getElementById('edit_imagem_path').value = imagem;
}
// else {
  //  document.getElementById('edit_imagem_path').value = '';
//}
    M.toast({html: 'Salvo com Sucesso!'});
    M.updateTextFields(); // Atualiza labels do Materialize

}

/*
document.addEventListener('DOMContentLoaded', function() {
    const inputBusca = document.getElementById('autocomplete-input');

    // 1. Busca os dados do seu banco
    fetch('/api/cultivares-list')
        .then(response => response.json())
        .then(data => {
            // 2. Inicializa o Autocomplete do Materialize
            M.Autocomplete.init(inputBusca, {
                data: data,
                limit: 5, // Limite de sugestões exibidas
                onAutocomplete: function(textoSelecionado) {
                    console.log("Você buscou por: " + textoSelecionado);
                    // Opcional: Redirecionar para uma busca real ou filtrar a lista
                }
            });
        });
});  */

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

/*
document.addEventListener('DOMContentLoaded', function() {
    const inputBusca = document.getElementById('busca-cultivar');

    if (inputBusca) {
        inputBusca.addEventListener('input', function() {
            let termo = this.value.toLowerCase().trim();
            // Pega todas as LIs que você marcou com a classe 'item-batata'
            let itens = document.querySelectorAll('.item-batata');

            itens.forEach(item => {
                let nome = item.getAttribute('data-nome') || '';
                // Se o termo estiver vazio ou contido no nome, mostra; senão, esconde
                if (termo === '' || nome.includes(termo)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    }
});*/

document.getElementById('toggle-inativos').addEventListener('change', function() {
    let mostrarTodos = this.checked ? 1 : 0;
    // Recarrega a página passando o filtro na URL
    window.location.href = "?incluir_inativos=" + mostrarTodos;
});

function prepararAcoes(id) {
    // Busca os formulários dentro do modal
    const formInativar = document.getElementById('formInativar');
    const formExcluir = document.getElementById('formExcluir');

    if (formInativar && formExcluir) {
        // Define as URLs batendo com as rotas do web.php
        formInativar.action = "/cultivares/inativar/" + id;
        formExcluir.action = "/cultivares/delete/" + id;

        console.log("Ação configurada para o ID: " + id);
    }
}


