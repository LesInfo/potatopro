document.addEventListener('DOMContentLoaded', function() {
    const inputBusca = document.getElementById('busca-veiculo');
    
    if (inputBusca) {
        inputBusca.addEventListener('keyup', function() {
            let valor = this.value.toLowerCase();
            let itens = document.querySelectorAll('.collection-item');

            itens.forEach(function(item) {
                // Puxa os dados dos atributos data- que colocamos no HTML
                let placa = item.getAttribute('data-placa') || '';
                let chassi = item.getAttribute('data-chassi') || '';

                if (placa.includes(valor) || chassi.includes(valor)) {
                    item.style.setProperty('display', 'block', 'important');
                } else {
                    item.style.setProperty('display', 'none', 'important');
                }
            });
        });
    }
});

$(document).ready(function() {
    // Quando clicar no item para editar
    $('.btn-editar').on('click', function() {
        const id = $(this).data('id');
        const placa = $(this).data('placa');
        const chassi = $(this).data('chassi');
        const marca = $(this).data('marca');
        const modelo = $(this).data('modelo');
        const tipo = $(this).data('tipo');
        const capacidade = $(this).data('capacidade');
        const cor = $(this).data('cor');
        const prop = $(this).data('proprietario');
        const data = $(this).data('data_cadastro');

        // Altera a rota do form para UPDATE
        const form = $('#modal-editar-veiculo').find('form');
        form.attr('action', '/veiculos/update/' + id);

        // Preenche os campos do modal
        $('#placa').val(placa);
        $('#chassi').val(chassi);
        $('#marca').val(marca);
        $('#modelo').val(modelo);
        $('#tipo_veiculo').val(tipo);
        $('#capacidade_kg').val(capacidade);
        $('#cor').val(cor);
        $('#proprietario').val(prop);
        $('#data_cadastro').val(data);

        // Re-inicializa os selects do Materialize para mostrar os valores novos
        $('select').formSelect();
        M.updateTextFields();
    });

    // Preparar modal de exclusão/inativação
    $('.btn-preparar-modal').on('click', function() {
        const id = $(this).data('id');
        const placa = $(this).data('placa');
        const hasVinculo = $(this).data('has-vinculo');

        $('#span-placa-veiculo').text(placa);
        
        // Define as rotas nos botões do modal de ações
        $('#form-inativar').attr('action', '/veiculos/status/' + id);
        $('#form-excluir').attr('action', '/veiculos/delete/' + id);

        // Se tiver vínculo, esconde o botão de excluir e mostra aviso
        if (hasVinculo) {
            $('#btn-excluir-real').hide();
            $('#aviso-vinculo').show();
        } else {
            $('#btn-excluir-real').show();
            $('#aviso-vinculo').hide();
        }
    });
});

document.addEventListener('DOMContentLoaded', function() {
    // Inicializa todas as modais do Materialize
    var modals = document.querySelectorAll('.modal');
    M.Modal.init(modals);
});

// Função para abrir a modal de ações preenchendo os dados
function abrirModalAcoes(id, placa) {
    document.getElementById('placa-item-modal').innerText = placa;
    document.getElementById('form-inativar').action = "/veiculos/inativar/" + id;
    document.getElementById('form-excluir').action = "/veiculos/delete/" + id;
    
    var instance = M.Modal.getInstance(document.getElementById('modal-acoes-veiculo'));
    instance.open();
}

document.addEventListener('DOMContentLoaded', function() {
        M.Modal.init(document.querySelectorAll('.modal'));
    });

    function abrirModalAcoes(id, placa) {
        document.getElementById('placa-item-modal').innerText = placa;
        
        // Ajusta as rotas dos formulários dentro da modal de ações
        document.getElementById('form-inativar').action = "/veiculos/" + id + "/inativar";
        document.getElementById('form-excluir').action = "/veiculos/" + id;

        var instance = M.Modal.getInstance(document.getElementById('modalAcoesVeiculo'));
        instance.open();
    }