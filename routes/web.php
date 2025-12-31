<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CultivarController;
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



// Rota para exibir a lista (GET)
Route::get('/cultivares', [CultivarController::class, 'index'])->name('cultivares.main');

// Rota para SALVAR novo (POST)
Route::post('/cultivares/store', [CultivarController::class, 'store'])->name('cultivares.store');

// Rota para ATUALIZAR existente (PUT)
Route::put('/cultivares/update/{id}', [CultivarController::class, 'update'])->name('cultivares.update');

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

// Rota para Excluir (Remoção física)
Route::delete('/cultivares/delete/{id}', [CultivarController::class, 'delete'])->name('cultivares.delete');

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


