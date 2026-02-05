// Funções Cadastro de Funcionários
// 1. Preparar Cadastro (Resetar e Data Atual)
function prepararCadastroFuncionario() {
    const form = document.getElementById('formFuncionario');
    form.reset();
    form.action = "/funcionarios"; // Padrão Resource Store
    document.getElementById('method_container_func').innerHTML = '';
    document.getElementById('modal-title-func').innerText = "Novo Funcionário";

    // Preencher data atual automaticamente
    const hoje = new Date().toLocaleDateString('pt-BR');
    document.getElementById('edit_datacad_func').value = hoje;

    M.updateTextFields();
}

/*
function prepararEdicaoFuncionario(id, nome, cpf, rg, datacad) {
    // 1. Localiza o formulário
    const form = document.getElementById('formFuncionario');

    // 2. Define a rota correta de UPDATE (Resource)
    form.action = "/funcionarios/" + id;

    // 3. Injeta o método PUT para o Laravel entender que é uma Edição
    document.getElementById('method_container_func').innerHTML = '<input type="hidden" name="_method" value="PUT">';

    // 4. Muda o título do Modal
    document.getElementById('modal-title-func').innerText = "Editar Funcionário";
    document.getElementById('modal-icon-func').innerText = "edit";

    // 5. Preenche os campos
    document.getElementById('edit_nome_func').value = nome;
    document.getElementById('edit_cpf_func').value = cpf;
    document.getElementById('edit_rg_func').value = rg;

    // Converte a data do banco (YYYY-MM-DD) para o formato brasileiro se necessário
    if (datacad.includes('-')) {
        const partes = datacad.split('-');
        document.getElementById('edit_datacad_func').value = `${partes[2]}/${partes[1]}/${partes[0]}`;
    } else {
        document.getElementById('edit_datacad_func').value = datacad;
    }

    // 6. Atualiza os labels do Materialize para não sobrepor o texto
    M.updateTextFields();
}*/

function prepararEdicaoFuncionario(id, nome, cpf, rg, datacad) {
    const form = document.getElementById('formFuncionario');
    form.action = "/funcionarios/" + id;
    document.getElementById('method_container_func').innerHTML = '<input type="hidden" name="_method" value="PUT">';
    document.getElementById('modal-title-func').innerText = "Editar Funcionário";

    // Preenche os campos na ordem exata
    document.getElementById('edit_nome_func').value = nome;
    document.getElementById('edit_cpf_func').value = cpf;
    document.getElementById('edit_rg_func').value = rg;

    // Trata a data vinda do banco (YYYY-MM-DD) para o Modal (DD/MM/YYYY)
    if (datacad && datacad.includes('-')) {
        const partes = datacad.split('-');
        document.getElementById('edit_datacad_func').value = `${partes[2]}/${partes[1]}/${partes[0]}`;
    } else {
        document.getElementById('edit_datacad_func').value = datacad;
    }

    M.updateTextFields();
}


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
    if (e.target.id === 'edit_cpf_func') {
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
                    .then(response => response.json())
                    .then(data => {
                        if (data.existe) {
                            e.target.classList.remove('valid');
                            e.target.classList.add('invalid');
                            M.toast({html: '⚠️ CPF já cadastrado!', classes: 'orange darken-4 rounded'});
                        } else {
                            e.target.classList.remove('invalid');
                            e.target.classList.add('valid');
                        }
                    });
            } else {
                e.target.classList.remove('valid');
                e.target.classList.add('invalid');
                M.toast({html: 'CPF Inválido!', classes: 'red rounded'});
            }
        } else {
            e.target.classList.remove('valid', 'invalid');
        }
    }
});
        // VALIDAÇÃO QUANDO COMPLETAR 14 CARACTERES
        if (v.length === 14) {
            if (testarCPF(v)) {
                e.target.classList.remove('invalid');
                e.target.classList.add('valid');
            } else {
                e.target.classList.remove('valid');
                e.target.classList.add('invalid');
                M.toast({html: 'CPF INVÁLIDO!', classes: 'red rounded'});
            }
        } else {
            // Se apagar um dígito, remove as classes de valid/invalid
            e.target.classList.remove('valid', 'invalid');
        }


    document.addEventListener('DOMContentLoaded', function () {
        // 1. Inicializa o modal
        var modalElem = document.getElementById('modal-acoes-func');
        var instance = M.Modal.init(modalElem);

        // 2. Referências dos elementos do modal
        const formInativar = document.getElementById('form-confirmar-inativar');
        const formExcluir = document.getElementById('form-confirmar-excluir');
        const nomeDisplay = document.getElementById('nome-item-modal');

    // 3. Escuta cliques em botões que tenham a classe .btn-preparar-modal
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-preparar-modal-func');

        if (btn) {
            // Pega os dados do botão clicado na linha da tabela
            const id = btn.getAttribute('data-id');
            const nome = btn.getAttribute('data-nome');

            // 4. Alimenta os formulários com as rotas corretas usando o ID
            if (formInativar) {
                formInativar.action = "/funcionarios/inativar/" + id;

                console.log("Rota Inativar definida para: " + formInativar.action);

            }
            if (formExcluir) {
                formExcluir.action = "/funcionarios/" + id;
            }

            // 5. Atualiza o nome da localidade no texto do modal
            if (nomeDisplay) {
                nomeDisplay.innerText = nome;
            }
        }
    });

});


/* Funções para Funcionários*/
function prepararEdicaoFuncionario(id, nome, datacad, cpf, rg) {
    const form = document.getElementById('formFuncionario');

    // CORRETO PARA RESOURCE: sem o "/update/"
    form.action = "/funcionarios/" + id;

    // Injeta o método PUT para o Laravel entender que é uma edição
    document.getElementById('method_container_func').innerHTML = '<input type="hidden" name="_method" value="PUT">';

    // Preenche os campos...
   // Exemplo de como deve estar na função de edição
document.getElementById('edit_nome_func').value = nome; // Maria vai para o campo Nome
document.getElementById('edit_datacad_func').value = datacad; // A data vai para o campo Data
    document.getElementById('edit_cpf_func').value = cpf;
    document.getElementById('edit_rg_func').value = rg;

    M.updateTextFields();
}



/******* */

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

    // --- 2. TOGGLE DE INATIVOS (Recarga de página) ---
    const toggleFunc = document.getElementById('toggle-inativos-func');
    if (toggleFunc) {
        toggleFunc.addEventListener('change', function() {
            let mostrarTodos = this.checked ? 1 : 0;
            window.location.href = "?incluir_inativos=" + mostrarTodos;
        });
    }

    // --- 3. MÁSCARA DE CPF ---
    const cpfInput = document.getElementById('edit_cpf_func');
    if (cpfInput) {
        cpfInput.addEventListener('input', function(e) {
            let v = e.target.value.replace(/\D/g, ''); // Remove tudo que não é dígito
            if (v.length > 11) v = v.substring(0, 11);
            v = v.replace(/(\d{3})(\d)/, '$1.$2');
            v = v.replace(/(\d{3})(\d)/, '$1.$2');
            v = v.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
            e.target.value = v;
        });
    }
});

/*
// --- 4. FUNÇÕES GLOBAIS DO MÓDULO ---
function prepararCadastroFuncionario() {
    const form = document.getElementById('formFuncionario');
    form.reset();
    form.action = "/funcionarios";
    document.getElementById('method_container_func').innerHTML = '';
    document.getElementById('edit_datacad_func').value = new Date().toLocaleDateString('pt-BR');
    document.getElementById('modal-title-func').innerText = "Novo Funcionário";
    M.updateTextFields();
}

function prepararEdicaoFuncionario(id, nome, cpf, rg, datacad) {
    const form = document.getElementById('formFuncionario');
    form.action = "/funcionarios/" + id;
    document.getElementById('method_container_func').innerHTML = '<input type="hidden" name="_method" value="PUT">';

    document.getElementById('edit_nome_func').value = nome;
    document.getElementById('edit_cpf_func').value = cpf;
    document.getElementById('edit_rg_func').value = rg;
    document.getElementById('edit_datacad_func').value = datacad;

    document.getElementById('modal-title-func').innerText = "Editar Funcionário";
    M.updateTextFields();
}*/


/*
    // Lógica para abrir a modal de ações (Deletar/Inativar)
    const btnsAcoes = document.querySelectorAll('.btn-preparar-modal-func');
    btnsAcoes.forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const nome = this.getAttribute('data-nome');
            document.getElementById('nome-func-modal').innerText = nome;
            document.getElementById('form-inativar-func').action = `/funcionarios/${id}/inativar`;
            document.getElementById('form-excluir-func').action = `/funcionarios/${id}`;
        });
    });*/

    /*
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
    });*/
