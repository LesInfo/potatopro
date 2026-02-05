document.addEventListener('DOMContentLoaded', function() {
    // Inicializa os selects
    var selects = document.querySelectorAll('select');
    M.FormSelect.init(selects);

    // Escuta a mudança no select de veículos
    $('#select_veiculo').on('change', function() {
        // Busca a opção que foi selecionada
        var motorista = $(this).find(':selected').data('motorista');
        
        // Alvo onde o nome será exibido
        var campoDisplay = $('#nome_motorista_display');
        
        if (motorista) {
            campoDisplay.val(motorista);
            // Isso avisa o Materialize para mover o label para cima
            M.updateTextFields(); 
        } else {
            campoDisplay.val("Não informado");
        }
    });
});



// 1. Defina a função no escopo global para evitar o erro "not defined"
function atualizarMotorista() {
    const selectVeiculo = document.getElementById('select_veiculo');
    const displayMotorista = document.getElementById('nome_motorista_display');
    
    if (selectVeiculo && selectVeiculo.selectedIndex !== -1) {
        const selectedOption = selectVeiculo.options[selectVeiculo.selectedIndex];
        const motorista = selectedOption.getAttribute('data-motorista');
        
        // Atualiza o valor do input
        displayMotorista.value = motorista ? motorista : "Proprietário não informado";
        
        // ESSENCIAL: Avisa o Materialize que o valor mudou para o label não ficar em cima do texto
        M.updateTextFields();
    }
}

// 2. Inicialização correta do Materialize
document.addEventListener('DOMContentLoaded', function() {
    // Inicializa selects
    var selects = document.querySelectorAll('select');
    M.FormSelect.init(selects);

    // Inicializa Modais
    var modals = document.querySelectorAll('.modal');
    M.Modal.init(modals);
});


/*
function atualizarPorInput() {
    const input = document.getElementById('placa_input');
    const datalist = document.getElementById('lista_veiculos');
    const hiddenId = document.getElementById('frota_id_hidden');
    const displayMotorista = document.getElementById('nome_motorista_display');
    const displayModelo = document.getElementById('marca_veiculo_display');

    
    
    // Procura a opção no datalist que coincide com o que foi digitado
    const option = Array.from(datalist.options).find(opt => opt.value === input.value);
    
    if (option) {
        // Preenche o ID oculto e o nome do motorista
        hiddenId.value = option.getAttribute('data-id');
        displayMotorista.value = option.getAttribute('data-motorista');
        displayModelo.value = option.getAttribute('data-veiculo-marca');
        M.updateTextFields(); // Faz o Materialize ajustar os labels
    } else {
        hiddenId.value = "";
        displayMotorista.value = "Aguardando placa válida...";
    }
}*/

function atualizarPorInput() {
    const inputPlaca = document.getElementById('placa_input'); // ID do seu input de texto
    const datalist = document.getElementById('lista_veiculos');
    const displayModelo = document.getElementById('marca_veiculo_display');

    // Alvos onde salvaremos os IDs para a Controller
    const hiddenFrota = document.getElementById('frota_id_hidden');
    const hiddenFunc = document.getElementById('funcionario_id_hidden');
    
    // Alvos visuais (exibição apenas)
    const displayMotorista = document.getElementById('nome_motorista_display');
    //const displayMarca = document.getElementById('marca_modelo_display');

    // Busca a opção exata que o usuário digitou/selecionou
    const option = Array.from(datalist.options).find(opt => opt.value === inputPlaca.value);

    if (option) {
        // 1. Captura os IDs para salvar no banco
        hiddenFrota.value = option.getAttribute('data-id');
        hiddenFunc.value = option.getAttribute('data-id-func');
        displayModelo.value = option.getAttribute('data-veiculo-marca');

        // 2. Preenche os campos visuais
        displayMotorista.value = option.getAttribute('data-motorista');
        displayMarca.value = option.getAttribute('data-veiculo-marca');
        
        M.updateTextFields(); // Atualiza o Materialize
    } else {
        // Limpa se a placa for inválida
        hiddenFrota.value = "";
        hiddenFunc.value = "";
    }
}

function calcularTonelagem() {
    const qtdBags = document.getElementById('qtde_bags').value;
    const campoTon = document.getElementById('peso_total');
    
    // Configuração do peso do Bag (pode vir de uma variável do sistema depois)
    const pesoPorBagKg = 300; 
    const kgParaTon = 1000;

    if (qtdBags > 0) {
        // Cálculo: (Quantidade * 300) / 1000
        const totalTon = (qtdBags * pesoPorBagKg) / kgParaTon;
        
        //toFixed(3) para mostrar 3 casas decimais (ex: 0.900 Ton)
        campoTon.value = totalTon.toFixed(3); 
    } else {
        campoTon.value = "";
    }

    // Avisa o Materialize que o valor mudou para o label não bugar
    M.updateTextFields();
}
