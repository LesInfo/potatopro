// Funções de mensagens personalizadas de alerta com Audio

const delay = ms => new Promise(res => setTimeout(res, ms)); // Variavel que faz o Delay (atraso) de um intervalo a outro

// Função do Bipe (Caso você ainda não tenha ela global)
function somErroDOS() {
    const context = new (window.AudioContext || window.webkitAudioContext)();
    const osc = context.createOscillator();
    osc.type = 'square'; // Som "quadrado" bem arcaico
    osc.frequency.setValueAtTime(440, context.currentTime); // Frequência do bipe
    osc.connect(context.destination);
    osc.start();
    osc.stop(context.currentTime + 0.15); // Bipe curto de 0.15 segundos
}


function falarAvisoSistema(texto,nome) {
    // Verifica se o navegador suporta voz
    if ('speechSynthesis' in window) {
        // Cancela falas anteriores para não sobrepor
        window.speechSynthesis.cancel();

        const mensagem = new SpeechSynthesisUtterance();
       // mensagem.text = `Atenção: Você está prestes a remover ${nome}`;
        mensagem.text = `${texto} ${nome}`;
        mensagem.lang = 'pt-BR'; // Define o idioma como Português
        mensagem.rate = 0.9;     // Velocidade levemente mais lenta para soar autoritário
        mensagem.pitch = 1;      // Tom de voz normal

        window.speechSynthesis.speak(mensagem);
    }
}

// --- CENTRAL DE ÁUDIO GLOBAL ---

/**
 * Bipe curto e seco estilo erro de BIOS/DOS
 * @param {number} freq - Frequência em Hz (440 é o padrão)
 * @param {number} duration - Duração em segundos
 */
function tocarBipe(freq = 440, duration = 0.15) {
    try {
        const context = new (window.AudioContext || window.webkitAudioContext)();
        const osc = context.createOscillator();
        const gain = context.createGain();

        osc.type = 'square'; // Som "quadrado" bem retrô
        osc.frequency.setValueAtTime(freq, context.currentTime);

        gain.gain.setValueAtTime(0.1, context.currentTime); // Volume baixo para não assustar
        gain.gain.exponentialRampToValueAtTime(0.01, context.currentTime + duration);

        osc.connect(gain);
        gain.connect(context.destination);

        osc.start();
        osc.stop(context.currentTime + duration);
    } catch (e) {
        console.error("Áudio bloqueado pelo navegador. Interaja com a página primeiro.");
    }
}

/**
 * Sintetizador de voz para alertas críticos
 * @param {string} texto - A frase que o sistema deve dizer
 */
function sistemaFala(texto) {
    if ('speechSynthesis' in window) {
        window.speechSynthesis.cancel(); // Para falas anteriores
        const msg = new SpeechSynthesisUtterance(texto);
        msg.lang = 'pt-BR';
        msg.rate = 1.0;
        window.speechSynthesis.speak(msg);
    }
}


async function alertaErroCpf(nomeFuncionario) {
    // 1. Toca o bipe do DOS imediatamente
    tocarBipe(440, 0.2);

    // 2. Aguarda 500ms (meio segundo) para o bipe terminar e o usuário processar
    await delay(1500);

    // 3. Dispara a voz do sistema
    sistemaFala(`Atenção! O CPF informado já pertence a ${nomeFuncionario}`);

    // 4. Aguarda mais um pouco antes de mostrar o Toast visual
    await delay(300);

   /* M.toast({
        html: 'Erro: CPF Duplicado!',
        classes: 'orange darken-4 rounded'
    });*/
}

//--------------------------------------------
// Função para Inativar ou Excluir Registros
//--------------------------------------------
document.addEventListener('DOMContentLoaded', function () {
    // 1. Inicializa os Modais do Materialize em qualquer página
    const modais = document.querySelectorAll('.modal');
    if (modais.length > 0) {
        M.Modal.init(modais);
    }

    // 2. Ouvinte de Clique Único para Preparar Modais (Funcionários, Cultivares, etc.)
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-preparar-modal');


        if (btn) {
            const id = btn.dataset.id;
            const nome = btn.dataset.nome;


            // Detecta se estamos em /funcionarios, /cultivares ou /localidades
           /* const modulo = window.location.pathname.split('/')[1];

            const fInativar = document.getElementById('form-confirmar-inativar');
            const fExcluir = document.getElementById('form-confirmar-excluir');
            const nomeDisplay = document.getElementById('nome-item-modal');

            // Configura as URLs dinamicamente
            if (fInativar) fInativar.action = `/${modulo}/inativar/${id}`;
            if (fExcluir) fExcluir.action = `/${modulo}/delete/${id}`;

            if (nomeDisplay) nomeDisplay.innerText = nome;

            // --- SOM DE ALERTA ARCAICO (Bipe do DOS) ---
            console.log(`[SISTEMA] Preparando ação para ${modulo} ID: ${id}`);
            if (typeof somErroDOS === "function") {
                somErroDOS();
            }*/
                 // Detecta se estamos em /funcionarios, /cultivares ou /localidades
                const modulo = window.location.pathname.split('/')[1];

                const fInativar = document.getElementById('form-confirmar-inativar');
                const fExcluir = document.getElementById('form-confirmar-excluir');
                const nomeDisplay = document.getElementById('nome-item-modal');

                if (fInativar) fInativar.action = `/${modulo}/inativar/${id}`;
                if (fExcluir) fExcluir.action = `/${modulo}/delete/${id}`;
                if (nomeDisplay) nomeDisplay.innerText = nome;

                console.log(`[SISTEMA] Preparando ação para ${modulo} ID: ${id}`);

                       // Exemplo de como proteger seu código
             if (fInativar) {
                fInativar.action = `/${modulo}/inativar/${id}`;
             }
             if (fExcluir) {
                fExcluir.action = `/${modulo}/delete/${id}`;
                //("Registro do funcionário", nome,"foi excluído com sucesso");
             }

                // --- OS ALERTAS DO SISTEMA ---
                // 1. O Bipe do DOS (Hardware)
                if (typeof somErroDOS === "function") somErroDOS();

                // 2. A Voz do Sistema (Software)
               // falarAvisoSistema("Atenção! Você está prestes a Inativar, ou Excluir o funcionário",nome);
            }

            /*if(!fExcluir){
                falarAvisoSistema("Registro do funcionário", nome,"foi excluído com sucesso");
            }*/
        });




});


