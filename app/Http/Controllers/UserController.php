<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use PhpParser\Node\Stmt\TryCatch;

class UserController extends Controller
{


    /**
     * Display a listing of the resource.
     *//*
    public function index(Request $request)
    {

       // dd($request->get('current_page'));

        $currentPage = $request->get('current_page') ?? 1;
        $regsPerPage = 3;
        $skip = ($currentPage - 1) * $regsPerPage; //1 = 0, 2 = 3

        $users = User::skip($skip)->take($regsPerPage)->orderByDesc('id')->get();


       return response()->json($users->toResourceCollection(), 200);

    /*
    $users = User::all();
    return response()->json($users, 200);


     }*/


     public function index(Request $request)
{
    $currentPage = $request->get('current_page') ?? 1;
    $regsPerPage = 5;

    $skip = ($currentPage - 1) * $regsPerPage;

    // consulta paginada
    $users = User::orderByDesc('id')
                 ->skip($skip)
                 ->take($regsPerPage)
                 ->get();

    // total para paginação
    $totalUsers = User::count();

    return response()->json([
        'data' => $users->map(fn($u) => $u->toResource()),
        'infos' => [
            'total_users' => $totalUsers
        ]
    ], 200);
}


    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        //
        //dd($request->validated());
        $data = ($request->validated());

        try {
            $user = new User();
            $user->fill($data);
            $user->password = Hash::make(123);
            $user->save();

            dd($user);

            return response()->json($user->toResource(), 201);
        } catch (\Exception $ex) {
            return response()->json(array('message' => 'Falha ao inserir usuário!') , 400);


        }

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        try {
            $user = User::findOrFail($id);
            return response()->json($user->toResource(), 200);
        } catch (\Exception $ex) {
            return response()->json(array('message' => 'Falha ao buscar usuário!') , 404);

        }

        //return User::all();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, string $id)
    {
        //
        $data = ($request->validated());

        try {
            $user = User::findOrFail($id);
            $user->update($data);


            dd($user);

            return response()->json($user->toResource(), 200);
        } catch (\Exception $ex) {
            return response()->json(array('message' => 'Falha ao atualizar usuário!') , 400);


        }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        try {
           $removed = User::destroy($id);

           if(!$removed){
              throw new Exception();
           }
            return response()->json(null, 204);
        } catch (\Exception $ex) {
            return response()->json(array('message' => 'Falha ao remover usuário / ou não existe!') , 400);


        }
    }

    public function inactive($id)
{
    try {
        $user = User::findOrFail($id);
        $user->active = false;
        $user->save();

        return response()->json(['message' => 'Usuário inativado com sucesso', 'user' => $user], 200);

    } catch (\Exception $e) {
        return response()->json(['error' => 'Erro ao inativar usuário'], 500);
    }
}
}
