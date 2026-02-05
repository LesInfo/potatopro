// app.js

/*
import './bootstrap';
import axios from 'axios';
window.axios = axios;
*/

$(document).on('click', '.btn-preparar-modal', function() {
    let id = $(this).data('id');
    let nome = $(this).data('nome');
    let temVinculo = $(this).data('has-vinculo'); // Pega o valor do data-attribute

    $('#nome-item-modal').text(nome);

    // Ajusta as rotas dos forms
    $('#form-confirmar-inativar').attr('action', '/cultivares/inativar/' + id);
    $('#form-confirmar-excluir').attr('action', '/cultivares/' + id);

    if (temVinculo === true || temVinculo === "true") {
        $('#form-confirmar-excluir').hide(); // Esconde o botão excluir
        $('#msg-vinculo').show();           // Mostra aviso de integridade
    } else {
        $('#form-confirmar-excluir').show(); // Mostra botão excluir
        $('#msg-vinculo').hide();
    }
});


$(document).ready(function() {
    // 1. QUANDO CLICAR PARA EDITAR (Na linha/item da lista)
    $(document).on('click', '.btn-editar', function() {
        let id = $(this).data('id');
        let nome = $(this).data('nome');
        let ref = $(this).data('ref');
        let desc = $(this).data('descricao');

        // Altera visual do modal
        $('#modal-title').text('Editar: ' + nome);
        $('#modal-icon').text('edit');

        // Define a Rota de Update e o Método PUT
        $('#formGerenciarCultivar').attr('action', '/cultivares/' + id);
        $('#method_container').html('<input type="hidden" name="_method" value="PUT">');

        // Preenche os campos
        $('#edit_nome').val(nome);
        $('#edit_codref').val(ref);
        $('#edit_descricao').val(desc);

        // Atualiza labels do Materialize
        M.updateTextFields();
        M.textareaAutoResize($('#edit_descricao'));
    });

    // 2. QUANDO CLICAR PARA INCLUIR (Botão Flutuante +)
    $(document).on('click', '.btn-incluir-cultivar', function() {
        $('#modal-title').text('Nova Cultivar');
        $('#modal-icon').text('add');

        // Define a Rota de Store e remove o método PUT
        $('#formGerenciarCultivar').attr('action', $(this).data('url'));
        $('#method_container').html('');

        // Limpa os campos
        $('#formGerenciarCultivar')[0].reset();
        M.updateTextFields();
    });
});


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
        const btn = e.target.closest('.btn-editar');
        if (btn) {
            // 1. Pesca os dados do HTML
            const id = btn.dataset.id;
            const ref = btn.dataset.ref; // Corresponde ao data-ref do HTML
            const nome = btn.dataset.nome;
            const desc = btn.dataset.descricao;
            const imagem = btn.dataset.imagem;

            // 2. Localiza o formulário e define a rota
            const form = document.getElementById('formGerenciarCultivar');
            if (form) form.action = "/cultivares/update/" + id;

            // 3. Preenche os campos do Modal (Onde o erro costuma estar)
            const inputCodRef = document.getElementById('edit_codref');
            if (inputCodRef) {
                inputCodRef.value = ref || ''; // Coloca o valor de 'ref' dentro do input 'edit_codref'
            }

            document.getElementById('edit_nome').value = nome || '';
            document.getElementById('edit_descricao').value = desc || '';

            const imgPath = document.getElementById('edit_imagem_path');
            if (imgPath) imgPath.value = imagem || '';

            // 4. Injeta o PUT
            document.getElementById('method_container').innerHTML = '<input type="hidden" name="_method" value="PUT">';

            // 5. Atualiza o Materialize
            M.updateTextFields();
        }
    });

    // ---------------------------------------------------------
    // 3. LÓGICA DO SWITCH (Mostrar Inativos)
    // ---------------------------------------------------------
    const switchInativos = document.getElementById('toggle-inativos');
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
    }

    // ---------------------------------------------------------
    // 4. LÓGICA DE BUSCA EM TEMPO REAL (Input de pesquisa)
    // ---------------------------------------------------------
    const inputBusca = document.getElementById('busca-cultivar');
    if (inputBusca) {
        inputBusca.addEventListener('keyup', function () {
            const valor = this.value.toLowerCase();
            const itens = document.querySelectorAll('.collection-item');

            itens.forEach(item => {
                const nome = item.getAttribute('data-nome') || '';
                if (nome.includes(valor)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    }
});

/*
// Função para configurar o Formulário Único como ADIÇÃO (Limpeza)
function prepararInclusao() {
    const form = document.getElementById('formGerenciarCultivar');
    if (!form) return;

    form.action = "{{ route('cultivares.store') }}"; // Rota de POST
    document.getElementById('method_container').innerHTML = ''; // Remove o PUT
    form.reset(); // Limpa todos os campos
    M.updateTextFields();
}*/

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
    }*/



//ATUAL
// LÓGICA DE INCLUSÃO (Limpeza do formulário)
document.addEventListener('click', function (e) {
    const btn = e.target.closest('.btn-incluir-cultivar');
    if (btn) {
        const form = document.getElementById('formGerenciarCultivar');
        const methodContainer = document.getElementById('method_container');

        if (!form) return;

        // PEGA A URL DO DATA-ATTRIBUTE (Em vez de escrever {{ route... }} aqui)
        form.action = btn.dataset.url;

        // Limpezas necessárias
        if (methodContainer) methodContainer.innerHTML = '';
        form.reset();

        // Se houver campo de preview de imagem, limpe-o também
        const imgPath = document.getElementById('edit_imagem_path');
        if (imgPath) imgPath.value = '';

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
            const nome = btn.dataset.nome;

            document.getElementById('form-confirmar-inativar').action = "/cultivares/inativar/" + id;
            document.getElementById('form-confirmar-excluir').action = "/cultivares/delete/" + id;
            document.getElementById('nome-item-modal').innerText = nome;
        }
    });
});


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
document.getElementById('toggle-inativos').addEventListener('change', function() {
    let mostrarTodos = this.checked ? 1 : 0;
    // Recarrega a página passando o filtro na URL
    window.location.href = "?incluir_inativos=" + mostrarTodos;
});*/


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


const video = document.getElementById('camera');
const canvas = document.getElementById('canvas');
const inputFoto = document.getElementById('foto_capturada');
const previa = document.getElementById('foto_previa');

// Inicia a câmera
navigator.mediaDevices.getUserMedia({ video: true })
    .then(stream => { video.srcObject = stream; })
    .catch(err => { console.log("Erro ao acessar câmera: " + err); });

function tirarFoto() {
    const context = canvas.getContext('2d');
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    
    // Desenha a imagem do vídeo no canvas
    context.drawImage(video, 0, 0, canvas.width, canvas.height);
    
    // Transforma em texto (Base64)
    const dataUrl = canvas.toDataURL('image/jpeg');
    
    // Coloca no input hidden para o Laravel receber
    inputFoto.value = dataUrl;
    
    // Mostra a prévia para o usuário
    previa.src = dataUrl;
}
