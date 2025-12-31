// app.js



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
        window.location.href = "/cultivares/delete/" + id;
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

    M.updateTextFields(); // Atualiza labels do Materialize
}



