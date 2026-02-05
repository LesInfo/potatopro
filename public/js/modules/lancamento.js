/**
 * Lógica de Lançamentos de Colheita
 * Cálculos automáticos e Inicialização de Componentes Materialize
 */

document.addEventListener('DOMContentLoaded', function() {

    // 1. FUNÇÃO DE INICIALIZAÇÃO DOS COMPONENTES
    function inicializarComponentes() {
        // Inicializa os Selects (Funcionário e Localidade)
        var selects = document.querySelectorAll('select');
        M.FormSelect.init(selects);

        // Inicializa o Modal de Cadastro
        var modais = document.querySelectorAll('.modal');
        M.Modal.init(modais);

        // Garante que as labels não fiquem em cima do texto
        M.updateTextFields();
    }

    // Executa a inicialização
    inicializarComponentes();

    // 2. OUVINTES PARA CÁLCULOS (Bags e Financeiro)
    const camposCalculo = document.querySelectorAll('#qtde_sacas, #valor_saca');
    camposCalculo.forEach(campo => {
        campo.addEventListener('input', function() {
            calcularBagsEFinanceiro();
        });
    });

    // 3. OUVINTES PARA CÁLCULO DE TEMPO
    const camposTempo = document.querySelectorAll('#hora_inicial, #hora_final');
    camposTempo.forEach(campo => {
        campo.addEventListener('change', function() {
            calcularDiferencaTempo();
        });
    });
    

    /**
     * Calcula Bags (10 sacas cada), Sobra e Valor Total
     */
    function calcularBagsEFinanceiro() {
        const qtdeSacas = parseFloat(document.getElementById('qtde_sacas').value) || 0;
        const valorSaca = parseFloat(document.getElementById('valor_saca').value) || 0;

        // Lógica de Bags
        const bags = Math.floor(qtdeSacas / 10);
        const sobra = qtdeSacas % 10;
        const valorTotal = qtdeSacas * valorSaca;

        // Atualiza campos
        document.getElementById('qtde_total_bags').value = bags;
        document.getElementById('total_sacas_sobra').value = sobra;

        // Formata para Real R$
        document.getElementById('valor_total_sacas').value = valorTotal.toLocaleString('pt-BR', {
            style: 'currency',
            currency: 'BRL'
        });

        M.updateTextFields();
    }

    /**
     * Calcula a duração do trabalho
     */
    function calcularDiferencaTempo() {
        const hIni = document.getElementById('hora_inicial').value;
        const hFim = document.getElementById('hora_final').value;

        if (hIni && hFim) {
            const [h1, m1] = hIni.split(':').map(Number);
            const [h2, m2] = hFim.split(':').map(Number);

            let minInicio = h1 * 60 + m1;
            let minFim = h2 * 60 + m2;

            if (minFim < minInicio) minFim += 24 * 60; // Caso passe da meia-noite

            const diffMinutos = minFim - minInicio;
            const horas = Math.floor(diffMinutos / 60).toString().padStart(2, '0');
            const minutos = (diffMinutos % 60).toString().padStart(2, '0');

            document.getElementById('total_tempo').value = `${horas}:${minutos}`;
            M.updateTextFields();
        }
    }
});


$(document).ready(function() {
    // Função unificada para cálculos de produção e tempo
    function processarCalculos() {
        // 1. Cálculos de Produção
        let qtdeSacas = parseFloat($('#qtde_sacas').val()) || 0;
        let valorSaca = parseFloat($('#valor_saca').val()) || 0;

        if (qtdeSacas > 0) {
            let bags = Math.floor(qtdeSacas / 10);
            let sobra = qtdeSacas % 10;
            let valorTotal = qtdeSacas * valorSaca;

            $('#qtde_total_bags').val(bags);
            $('#total_sacas_sobra').val(sobra);
            $('#valor_total_sacas').val(valorTotal.toFixed(2));
        }

        // 2. Cálculos de Tempo (Diferença entre horas)
        let horaIni = $('#hora_inicial').val();
        let horaFim = $('#hora_final').val();

        if (horaIni && horaFim) {
            let inicio = new Date("1970-01-01 " + horaIni);
            let fim = new Date("1970-01-01 " + horaFim);

            if (fim > inicio) {
                let diffMs = fim - inicio;
                let diffHrs = Math.floor(diffMs / 3600000);
                let diffMins = Math.round(((diffMs % 3600000) / 60000));

                let tempoFormatado =
                    String(diffHrs).padStart(2, '0') + ":" +
                    String(diffMins).padStart(2, '0');

                $('#total_tempo').val(tempoFormatado);
            }
        }

        // Garante que os labels do Materialize não fiquem em cima dos valores
        M.updateTextFields();
    }

    // DISPARADORES: Executa ao mudar o foco (blur) ou alterar o valor
    $(document).on('blur change keyup', '#qtde_sacas, #valor_saca, #hora_inicial, #hora_final', function() {
        processarCalculos();
    });
});


$(document).ready(function() {
    // Quando clicar no botão (+) verde
    $('.btn-incluir-colheita').click(function() {
        // Limpa o formulário para um novo cadastro
        $('#formLancamento')[0].reset();

        // Define que o método será POST (Criação)
        $('#formMethod').val('POST');

        // Pega a URL do data-url do botão e coloca no action do form
        var url = $(this).data('url');
        $('#formLancamento').attr('action', url);

        // Reinicializa os selects do Materialize para não ficarem travados
        $('select').formSelect();
    });
});

document.addEventListener('DOMContentLoaded', function() {

    // --- LÓGICA DE EDIÇÃO (Clique na Linha) ---
    document.querySelectorAll('.linha-editavel').forEach(tr => {
        tr.addEventListener('click', function(e) {
            // Se clicar na lixeira, para a execução aqui
            if (e.target.closest('.btn-delete-area')) return;

            const dados = JSON.parse(this.getAttribute('data-json'));
            const form = document.getElementById('formLancamento');

            // AJUSTE AQUI: Rota manual de Update
            form.action = `/colheitas/update/${dados.id}`;

            // Preenche os campos do modal
            document.getElementById('funcionario_id').value = dados.funcionario_id;
            document.getElementById('localidade_id').value = dados.localidade_id;
            document.getElementById('cultivar_id').value = dados.cultivare_id;
            document.getElementById('qtde_sacas').value = dados.qtde_sacas;
            // ... preencha os outros campos aqui ...

            M.updateTextFields();
            M.Modal.getInstance(document.getElementById('modalLancamento')).open();
        });
    });

    /*
    // --- LÓGICA DE EXCLUSÃO (Botão Lixeira) ---
    document.querySelectorAll('.btn-confirm-delete').forEach(btn => {
        btn.addEventListener('click', function() {

            const btn = e.target.closest('.btn-preparar-modal');


            if (btn) {
                const id = btn.dataset.id;
                const nome = btn.dataset.nome;

            const id = this.getAttribute('data-id');
            const formDelete = document.getElementById('formDeleteDefinitivo');

            // AJUSTE AQUI: Rota manual de Delete
            formDelete.action = `/colheitas/delete/${id}`;

        });
    });

    */

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-confirm-delete');

        if (btn) {
            // CORREÇÃO AQUI: Use getAttribute ou dataset
            //const id = btn.getAttribute('data-id');
            const id = btn.dataset.id;

            const fExcluir = document.getElementById('formDeleteDefinitivo');

            if (fExcluir && id) {
                fExcluir.action = `/colheitas/delete/${id}`;
                console.log("ID capturado:", id); // Para você ver no F12

                // Suas funções de áudio e aviso
                if (typeof somErroDOS === "function") somErroDOS();
                falarAvisoSistema("Atenção!", "Você está prestes a excluir este lançamento.");
            }
        }
    });



});

