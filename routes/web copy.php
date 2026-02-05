<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CultivarController;
use App\Http\Controllers\LocalidadeController;
use App\Http\Controllers\FuncionarioController;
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


Route::get('/cultivares', function () {
    return view('cultivares.index');
})->name('cultivares.index');

Route::get('/usuarios', function () {
    return view('usuarios.main');
})->name('usuarios.main');

Route::get('/login', function () {
    return view('usuarios.login');
})->name('usuarios.login');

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


// Rotas antes do Resource para evitar conflitos de ID)

//Rotas para Localidades
Route::put('/localidades/inativar/{id}', [LocalidadeController::class, 'inativar'])->name('localidades.inativar');
Route::put('/funcionarios/inativar/{id}', [FuncionarioController::class, 'inativar'])->name('funcionarios.inativar');
Route::put('/cultivares/inativar/{id}', [CultivarController::class, 'inativar'])->name('cultivares.inativar');

// ROTAS PADRÃO CONVENCIONAL PARA CULTIVARES //



// Rota para exibir a lista (GET)
Route::get('/cultivares', [CultivarController::class, 'index'])->name('cultivares.index');
// Rota para SALVAR novo (POST)
Route::post('/cultivares/store', [CultivarController::class, 'store'])->name('cultivares.store');
// Rota para ATUALIZAR existente (PUT)
// Rota para Excluir (Remoção física)
Route::delete('/cultivares/delete/{id}', [CultivarController::class, 'delete'])->name('cultivares.delete');
// Rota para Reativar (já deixando pronta para o botão verde)
Route::get('/cultivares/ativar/{id}', [CultivarController::class, 'ativar'])->name('cultivares.ativar');
// Rota para Inativar (Atualização de status)
Route::put('/cultivares/inativar/{id}', [CultivarController::class, 'inativar'])->name('cultivares.inativar');



// Padrão Resource - Uma linha para cada módulo completo
Route::resource('cultivares', CultivarController::class);
Route::resource('localidades', LocalidadeController::class);
Route::resource('funcionarios', FuncionarioController::class);


// Rotas de checagem, Fetchs, Apis
// ROTA PARA FUNCÃO DO AUTO-COMPLETE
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

//Rota Api de verificação no banco, se CPF já existe
Route::get('/funcionarios/checar-cpf', function (Illuminate\Http\Request $request) {
    // Remove pontos e traços para comparar apenas números
    $cpf = preg_replace('/\D/', '', $request->cpf);
    $existe = \App\Models\Funcionario::where('cpf', $cpf)->exists();
    return response()->json(['existe' => $existe]);
});
