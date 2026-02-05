

function falarErroCPF($msg) {
    // Cria a mensagem de voz
    const mensagem = new SpeechSynthesisUtterance($msg);
    //const mensagem = new SpeechSynthesisUtterance("CPF Inválido. Verifique e tente novamente!");

    // Define o idioma para Português do Brasil
    mensagem.lang = 'pt-BR';

    // Ajusta a velocidade (1.0 é normal, 0.9 fica mais sério)
    mensagem.rate = 1.0;

    // Executa a fala
    window.speechSynthesis.speak(mensagem);
}


document.addEventListener('DOMContentLoaded', function () {
    // 1. INICIALIZAÇÃO DE COMPONENTES DO MATERIALIZE
    const modais = document.querySelectorAll('.modal');
    M.Modal.init(modais);

    const selects = document.querySelectorAll('select');
    M.FormSelect.init(selects);

    // ---------------------------------------------------------
    // 2. LÓGICA DE EDIÇÃO (Substitui o prepararEdicao global)
    // ---------------------------------------------------------
  /*
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-editar');

        const form = document.getElementById('formGerenciarFuncionario');
    const methodContainer = document.getElementById('method_container');

    // Define a rota de Update
    form.action = `/funcionarios/update/${id}`;

    // Injeta o campo @method('PUT') que o Laravel exige
    methodContainer.innerHTML = '<input type="hidden" name="_method" value="PUT">';

        if (btn) {
            // 1. Pesca os dados do HTML
            const id = btn.dataset.id;
            const nome = btn.dataset.nome; // Corresponde ao data-ref do HTML
            const cpf = btn.dataset.cpf;
            const rg = btn.dataset.rg;

            const foto = btn.dataset.foto;


            // 2. Localiza o formulário e define a rota
            const form = document.getElementById('formGerenciarFuncionario');
            document.getElementById('modal-title').innerText = "Editar Funcionário";

            // Preencher data atual automaticamente
            const hoje = new Date().toLocaleDateString('pt-BR');
            document.getElementById('edit_datacad').value = hoje;

            if (form) form.action = "/funcionarios/update/" + id;
            document.getElementById('edit_datacad').value = hoje;
            document.getElementById('edit_nome').value = nome || '';
            document.getElementById('edit_cpf').value = cpf || '';
            document.getElementById('edit_rg').value = rg || '';

            const imgPath = document.getElementById('edit_imagem_path');
            if (imgPath) imgPath.value = foto || '';

            // 4. Injeta o PUT
            document.getElementById('method_container_func').innerHTML = '<input type="hidden" name="_method" value="PUT">';

            // 5. Atualiza o Materialize
            M.updateTextFields();
        }
    });*/

     // ---------------------------------------------------------
    // 2. LÓGICA DE EDIÇÃO (Atualizado)
    // ---------------------------------------------------------
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-editar');

        if (btn) {
            // 1. Pesca os dados do HTML (dentro do IF para garantir que o ID exista)
            const id = btn.dataset.id;
            const nome = btn.dataset.nome;
            const cpf = btn.dataset.cpf;
            const rg = btn.dataset.rg;
            const foto = btn.dataset.foto;

            // 2. Localiza o formulário e os containers
            const form = document.getElementById('formGerenciarFuncionario');
            const methodContainer = document.getElementById('method_container'); // Use o ID correto do seu HTML
            const modalTitle = document.getElementById('modal-title');

            if (form) {
                // Define a rota de Update dinamicamente
                //form.action = `/funcionarios/update/${id}`;
                form.action = "/funcionarios/update/"+id;

                // 3. Título e Data
                if (modalTitle) modalTitle.innerText = "Editar Funcionário";
                const hoje = new Date().toLocaleDateString('pt-BR');
                document.getElementById('edit_datacad').value = hoje;

                // 4. Preenche os campos
                document.getElementById('edit_nome').value = nome || '';
                document.getElementById('edit_cpf').value = cpf || '';
                document.getElementById('edit_rg').value = rg || '';

                const imgPath = document.getElementById('edit_imagem_path');
                if (imgPath) imgPath.value = foto || '';

                // 5. Injeta o método PUT para o Laravel
                if (methodContainer) {
                    methodContainer.innerHTML = '<input type="hidden" name="_method" value="PUT">';
                }

                // 6. Toca o bip global (já que a função está no app.blade)
                if (typeof tocarBipe === 'function') tocarBipe(523, 0.1);

                // 7. Atualiza o Materialize (levanta as labels)
                M.updateTextFields();
            }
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

    document.addEventListener('DOMContentLoaded', function() {
        // --- 1. BUSCA EM TEMPO REAL ---
        const inputBuscaFunc = document.getElementById('busca-funcionario');
        if (inputBuscaFunc) {
            inputBuscaFunc.addEventListener('keyup', function() {
                let filtro = this.value.toLowerCase();
                let itens = document.querySelectorAll('.item-funcionario');

                itens.forEach(item => {
                    let nome = item.getAttribute('data-nome') || "";
                    let cpf = item.getAttribute('data-cpf') || "";

                    // Busca tanto por nome quanto por CPF
                    if (nome.includes(filtro) || cpf.includes(filtro)) {
                        item.style.display = 'flex';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        }
    });

//ATUAL
// LÓGICA DE INCLUSÃO (Limpeza do formulário)
document.addEventListener('click', function (e) {
    // Preencher data atual automaticamente
    const hoje = new Date().toLocaleDateString('pt-BR');
    document.getElementById('edit_datacad').value = hoje;

    const btn = e.target.closest('.btn-incluir-funcionario');

    if (btn) {
        const form = document.getElementById('formGerenciarFuncionario');
        const methodContainer = document.getElementById('method_container');
        document.getElementById('modal-title').innerText = "Novo Funcionário";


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

/*
document.addEventListener('DOMContentLoaded', function () {
    // 1. Inicializa todos os modais de uma vez
    M.Modal.init(document.querySelectorAll('.modal'));

    // 2. Ouvinte ÚNICO de clique (Delegação de evento)
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-preparar-modal');

        if (btn) {
            // Pega os dados (suporta tanto dataset quanto getAttribute)
            const id = btn.dataset.id || btn.getAttribute('data-id');
            const nome = btn.dataset.nome || btn.getAttribute('data-nome');

            // Busca os formulários dentro do momento do clique (mais seguro)
            const fInativar = document.getElementById('form-confirmar-inativar');
            // Verifique se o seu HTML usa 'form-confirmar-excluir' ou 'form-excluir'
            const fExcluir = document.getElementById('form-confirmar-excluir') || document.getElementById('form-excluir');
            const nomeDisplay = document.getElementById('nome-item-modal');

            // 3. Atualiza as Actions (Aqui matamos o erro 405)
            if (fInativar) {
                fInativar.action = "/funcionarios/inativar/" + id;
                console.log("Rota Inativar:", fInativar.action);
            }

            if (fExcluir) {
                fExcluir.action = "/funcionarios/delete/" + id;
                console.log("Rota Excluir:", fExcluir.action);
            }

            if (nomeDisplay) {
                nomeDisplay.innerText = nome;
            }

            // Toque Retrô: Bipe de sucesso ao carregar dados no modal
            if (typeof somErroDOS === "function") somErroDOS();
        }
    });
});

*/

/*
// Função Inativar / Excluir
document.addEventListener('click', function (e) {
    const btn = e.target.closest('.btn-preparar-modal');
    if (btn) {
        const id = btn.dataset.id;
        const nome = btn.dataset.nome;

        const fInativar = document.getElementById('form-confirmar-inativar');
        const fExcluir = document.getElementById('form-confirmar-excluir');

        if (fInativar) fInativar.action = "/funcionarios/inativar/" + id;
        if (fExcluir) fExcluir.action = "/funcionarios/delete/" + id;

        document.getElementById('nome-item-modal').innerText = nome;

        // Debug: Vai aparecer na tela a URL que o sistema montou
        console.log("URL de Inativação configurada: " + fInativar.action);
    }
});
*/

});




document.addEventListener('DOMContentLoaded', function() {
    const inputBusca = document.getElementById('busca-funcionario');

    if (inputBusca) {
        inputBusca.addEventListener('keyup', function() {
            let filtro = this.value.toLowerCase();
            let itens = document.querySelectorAll('.item-funcionario');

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


// Função de Validação de CPF (Algoritmo Oficial)
function testarCPF(strCPF) {
    let Soma = 0; let Resto;
    strCPF = strCPF.replace(/\D/g, ''); // Limpa pontos e traços
    if (strCPF == "00000000000") return false;
    for (i=1; i<=9; i++) Soma = Soma + parseInt(strCPF.substring(i-1, i)) * (11 - i);
    Resto = (Soma * 10) % 11;
    if ((Resto == 10) || (Resto == 11))  Resto = 0;
    if (Resto != parseInt(strCPF.substring(9, 10)) ) return false;
    Soma = 0;
    for (i = 1; i <= 10; i++) Soma = Soma + parseInt(strCPF.substring(i-1, i)) * (12 - i);
    Resto = (Soma * 10) % 11;
    if ((Resto == 10) || (Resto == 11))  Resto = 0;
    if (Resto != parseInt(strCPF.substring(10, 11) ) ) return false;
    return true;
}


document.addEventListener('input', function (e) {
    if (e.target.id === 'edit_cpf') {
        let v = e.target.value.replace(/\D/g, '');

        // Aplica Máscara
        v = v.replace(/(\d{3})(\d)/, '$1.$2');
        v = v.replace(/(\d{3})(\d)/, '$1.$2');
        v = v.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
        e.target.value = v.substring(0, 14);

        // Validação Completa (Algoritmo + Banco)
        if (v.length === 14) {
            if (testarCPF(v)) {

                // Pergunta ao servidor se o CPF já existe
                fetch(`/funcionarios/checar-cpf?cpf=${v}`)
                    .then(response =>{
                        if (!response.ok)throw new Error('Erro na rota');
                        return response.json();
                    })
                    .then(data => {
                        if (data.existe) {
                            e.target.classList.remove('valid');
                            e.target.classList.add('invalid');
                            M.toast({html: '⚠️ CPF já cadastrado!', classes: 'orange darken-4 rounded'});
                            somDOS();
                           //falarErroCPF("CPF já cadastrado no sistema"); // Implementado por Arildo

                            //tocarBipe(); // Um som mais grave para erro

                            //sistemaFala("Este CPF já está em uso.");

                           // tocarBipe();

                            alertaErroCpf();

                        } else {
                            e.target.classList.remove('invalid');
                            e.target.classList.add('valid');
                        }
                    });
            } else {
                // Alerta Visual no Campo
            e.target.classList.remove('valid');
            e.target.classList.add('invalid');
                // Alerta Sonoro

                tocarBipe();

                falarErroCPF();

                M.toast({html: '⚠️ CPF Inválido!', classes: 'red rounded'});
                // Alerta 2: Instrução de ajuda (o "alerta junto")
            M.toast({
                html: '<span>Verifique os números digitados</span><button class="btn-flat toast-action" onclick="this.parentElement.parentElement.remove()">OK</button>',
                displayLength: 6000,
                classes: 'blue-grey darken-3'
    });
            }
        } else {

            e.target.classList.remove('valid', 'invalid');
        }
    }
});
   /*     // VALIDAÇÃO QUANDO COMPLETAR 14 CARACTERES
        if (v.length === 14) {
            if (testarCPF(v)) {
                e.target.classList.remove('invalid');
                e.target.classList.add('valid');
            } else {

                // Alerta Visual no Campo
    e.target.classList.remove('valid');
    e.target.classList.add('invalid');

                    /*
                e.target.classList.remove('valid');
                e.target.classList.add('invalid');
                M.toast({html: 'CPF INVÁLIDO!', classes: 'red rounded'});
            }
        } else {
            // Se apagar um dígito, remove as classes de valid/invalid
            e.target.classList.remove('valid', 'invalid');
        }

        */


