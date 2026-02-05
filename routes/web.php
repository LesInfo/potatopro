<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CultivarController;
use App\Http\Controllers\LocalidadeController;
use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\LancamentoColheitaController;
use App\Http\Controllers\LancamentoLogisticaController;
use App\Http\Controllers\RelatorioController;

/*
Route::get('/home', function () {
    return view('/home/home');
})->name('home');*/


Route::get('/home', function () {
    return view('home.home');
})->name('home.home');

Route::get('/sobre', function () {
    return view('home.sobre');
})->name('home.sobre');

Route::get('/contato', function () {
    return view('home.contato');
})->name('home.contato');

Route::get('/modal', function () {
    return view('usuarios.modal');
})->name('usuarios.modal');

/*
Route::get('/cultivares', function () {
    return view('cultivares.main');
})->name('cultivares.main');*/

Route::get('/usuarios', function () {
    return view('usuarios.main');
})->name('usuarios.main');

Route::get('/login', function () {
    return view('usuarios.login');
})->name('usuarios.login');


// Rotas Cultivares
// Rota para exibir a lista (GET)
Route::get('/cultivares', [CultivarController::class, 'index'])->name('cultivares.main');

// Rota para SALVAR novo (POST)
Route::post('/cultivares/store', [CultivarController::class, 'store'])->name('cultivares.store');

// Rota para ATUALIZAR existente (PUT)
Route::put('/cultivares/update/{id}', [CultivarController::class, 'update'])->name('cultivares.update');

// Rota para Excluir (Remoção física)
Route::delete('/cultivares/delete/{id}', [CultivarController::class, 'delete'])->name('cultivares.delete');


// Rotas Localidades
Route::get('/localidades', [LocalidadeController::class, 'index'])->name('localidades.main');

// Rota para SALVAR novo (POST)
Route::post('/localidades/store', [LocalidadeController::class, 'store'])->name('localidades.store');

// Rota para ATUALIZAR existente (PUT)
Route::put('/localidades/update/{id}', [CultivarController::class, 'update'])->name('localidades.update');

// Rota para Excluir (Remoção física)
Route::delete('/localidades/delete/{id}', [LocalidadeController::class, 'delete'])->name('localidades.delete');


// Rotas Funcionários
Route::get('/funcionarios', [FuncionarioController::class, 'index'])->name('funcionarios.main');

// Rota para SALVAR novo (POST)
Route::post('/funcionarios/store', [FuncionarioController::class, 'store'])->name('funcionarios.store');

// Rota para ATUALIZAR existente (PUT)
Route::put('/funcionarios/update/{id}', [FuncionarioController::class, 'update'])->name('funcionarios.update');

// Rota para Excluir (Remoção física)
Route::delete('/funcionarios/delete/{id}', [FuncionarioController::class, 'delete'])->name('funcionarios.delete');


// Rotas para Lançamentos de Colheitas

Route::get('/colheitas', [LancamentoColheitaController::class, 'index'])->name('colheitas.main');


// Rota para SALVAR novo (POST)
Route::post('/colheitas/store', [LancamentoColheitaController::class, 'store'])->name('colheitas.store');

// Rota para Atualizar (Update)
Route::post('/colheitas/update/{id}', [LancamentoColheitaController::class, 'update'])->name('colheitas.update');

// Rota para Excluir (Destroy)
Route::delete('/colheitas/delete/{id}', [LancamentoColheitaController::class, 'destroy'])->name('colheitas.destroy');


// Funções geração de relatorios
// Agrupando as rotas de colheita para organização
Route::prefix('colheitas')->group(function () {

    // Rota para a tela de Conferência (Visualização no App)
    Route::get('/conferir', [LancamentoColheitaController::class, 'conferir'])
        ->name('colheitas.conferir');

    // Rota para gerar o arquivo PDF
    Route::get('/relatorio-pdf', [LancamentoColheitaController::class, 'exportarPDF'])
        ->name('colheitas.pdf');

});


Route::prefix('relatorios')->group(function () {
    // Esta é a rota que carrega a tela de filtros
    Route::get('/colheitas', [RelatorioController::class, 'indexRelatorios'])->name('colheitas.relatorios.main');

    // Esta é a rota que gera o arquivo PDF
    Route::get('/colheitas/pdf', [RelatorioController::class, 'gerarPdfRelatorio'])->name('relatorios.pdf');
});


Route::get('/logistica', [LancamentoLogisticaController::class, 'index'])->name('logisticas.main');

Route::get('/relatorios', [RelatorioController::class, 'index'])->name('relatorios.main');



use App\Http\Controllers\VeiculoController;

// Listagem e Filtro
Route::get('/veiculos', [VeiculoController::class, 'index'])->name('veiculos.main');

// Cadastro e Edição
Route::post('/veiculos/store', [VeiculoController::class, 'store'])->name('veiculos.store');
Route::post('/veiculos/update/{id}', [VeiculoController::class, 'update'])->name('veiculos.update');

// Exclusão e Status
Route::delete('/veiculos/delete/{id}', [VeiculoController::class, 'destroy'])->name('veiculos.delete');
Route::post('/veiculos/status/{id}', [VeiculoController::class, 'toggleStatus'])->name('veiculos.status');


// --- ROTAS DE LOGÍSTICA ---

// 1. Tela principal (Listagem de cargas)
Route::get('/logistica', [LancamentoLogisticaController::class, 'index'])->name('logisticas.main');

// 2. Salvar novo lançamento (Saída da Localidade)
Route::post('/logistica/store', [LancamentoLogisticaController::class, 'store'])->name('logisticas.store');

// 3. Atualizar/Editar um lançamento existente
Route::post('/logistica/update/{id}', [LancamentoLogisticaController::class, 'update'])->name('logisticas.update');

// 4. Registrar a Chegada no destino (Baixa no Status)
Route::post('/logistica/confirmar-chegada/{id}', [LancamentoLogisticaController::class, 'registrarChegada'])->name('logistica.chegada');

// 5. Excluir registro (Opcional, com aquela trava de segurança)
Route::delete('/logistica/delete/{id}', [LancamentoLogisticaController::class, 'destroy'])->name('logistica.delete');

// Rota específica para o check-in rápido
Route::post('/logistica/{id}/checkin', [LancamentoLogisticaController::class, 'checkin'])->name('logisticas.checkin');


Route::get('/api/cultivares-list', function() {
    // Busca apenas nome e imagem para o autocomplete
    $cultivares = \App\Models\Cultivar::where('status', 1)->get();

    $data = [];
    foreach ($cultivares as $item) {
        // Formato: "Nome" => "URL da Imagem ou null"
        $data[$item->nome] = asset('images/variedades/' . ($item->imagem ?? 'default.jpg'));
    }

    return response()->json($data);
});

// Rota para Inativar (Edição lógica)
//Route::get('/cultivares/inativar/{id}', [CultivarController::class, 'inativar'])->name('cultivares.inativar');

// Rota para Reativar (já deixando pronta para o botão verde)
Route::get('/cultivares/ativar/{id}', [CultivarController::class, 'ativar'])->name('cultivares.ativar');

// Certifique-se de que o nome do método no Controller é 'delete'
//Route::delete('/cultivares/delete/{id}', [CultivarController::class, 'delete'])->name('cultivares.delete');


// Rota para Inativar (Atualização de status)
Route::put('/cultivares/inativar/{id}', [CultivarController::class, 'inativar'])->name('cultivares.inativar');

// Rota para Inativar (Atualização de status)
Route::put('/localidades/inativar/{id}', [LocalidadeController::class, 'inativar'])->name('localidades.inativar');

// Rota para Inativar (Atualização de status)
Route::put('/funcionarios/inativar/{id}', [FuncionarioController::class, 'inativar'])->name('funcionarios.inativar');


// Verificar se CPF digitado já existe no banco
//Route::get('/funcionarios/checar-cpf/{cpf}', [FuncionarioController::class, 'checarCpf']);



Route::get('/funcionarios/checar-cpf', [App\Http\Controllers\FuncionarioController::class, 'checarCpf']);

Route::get('/criar-conta',[UserController::class, 'create'])->name('create-account');
Route::post('/criar-conta',[UserController::class, 'store'])->name('create-account');

/*Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'loginAcess'])->name('auth');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');*/


//Rotas privadas
Route::middleware(['auth'])->group(function() {

    Route::get('/dashboard', function(){
        return 'bem vindo a dashboard';
  })->name('dashboard');

});


Route::get('/esqueceu-senha', function(){

})->name('forgot-password');


