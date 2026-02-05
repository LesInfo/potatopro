<?php

namespace App\Http\Controllers;

use App\Models\Cultivar;
use Illuminate\Http\Request;

class CultivarController extends Controller
{


    /*
    // LISTAR com paginação (como Home.jsx)
    public function index(Request $request)
    {

         // 1. Busca todos os registros do banco de dados
    $cultivares = \App\Models\Cultivar::all();

    // 2. Retorna a view e "pendura" a variável nela usando compact()
    // O nome dentro do compact deve ser igual ao nome da variável (sem o $)
    return view('cultivares.lista', compact('cultivares'));
        $page = $request->current_page ?? 1;

        $data = Cultivar::where('status', 1)
            ->orderBy('id', 'desc')
            ->paginate(5, ['*'], 'page', $page);

        return response()->json([
            "data" => $data->items(),
            "infos" => [
                "total" => $data->total(),
                "current_page" => $data->currentPage()
            ]
        ]);
    }
*/

/*

public function index(Request $request)
{
    $page = $request->current_page ?? 1;

    $query = Cultivar::query();

    // O withCount cria uma propriedade chamada 'colheitas_count' em cada objeto
    $cultivares = Cultivar::withCount('colheitas')->get();
    return view('cultivares.main', compact('cultivares'));

    // Se o switch estiver marcado, ele traz tudo. Se não, apenas status = 1.
    if (!$request->has('incluir_inativos') || $request->incluir_inativos == 0) {
        $query->where('status', 1);
    }

    $cultivares = $query->orderBy('nome', 'asc')->get();

    return view('cultivares.main', compact('cultivares'));

    // Busca os dados (mantendo sua lógica de paginação)
    $cultivares = Cultivar::where('status', 1)
        ->orderBy('id', 'desc')
        ->paginate(5, ['*'], 'page', $page);

    // RETORNO CORRETO: Chama a main que você mencionou
    return view('cultivares.main', compact('cultivares'));
}*/


public function index(Request $request)
{
    // 1. Iniciamos a query com o contador de vínculos (regra do orientador)
    $query = Cultivar::withCount('colheitas');

    // 2. Lógica do Switch: Se NÃO marcar "incluir_inativos", filtramos apenas status = 1
    if (!$request->has('incluir_inativos') || $request->incluir_inativos == '0') {
        $query->where('status', 1);
    }

    // 3. Ordenação (Melhor por nome para facilitar a busca)
    $query->orderBy('nome', 'asc');

    // 4. Executa a busca (Pode usar get() ou paginate(10))
    $cultivares = $query->get();

    // 5. Único retorno para a sua view main
    return view('cultivares.main', compact('cultivares'));
}


    // EDITAR
    public function update(Request $request, $id)
    {

      try {
        $cultivar = Cultivar::findOrFail($id);

        $validated = $request->validate([
            'codref' => "required|string|unique:cultivares,codref,{$id}",
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'imagem' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // 2. Atualiza os campos de texto
         $cultivar->codref = $request->codref;
         $cultivar->nome = $request->nome;
         $cultivar->descricao = $request->descricao;

    // 3. Lógica para a Imagem
    if ($request->hasFile('imagem')) {
        // Cria nome único e move para a pasta
        $nomeImagem = time() . '.' . $request->imagem->extension();
        $request->imagem->move(public_path('images/variedades'), $nomeImagem);

        // Salva o novo nome no banco
        $cultivar->imagem = $nomeImagem;
    }

    $cultivar->save();

        // 4. Importante: Se você usa Blade, redirecione. Se usa AJAX, retorne JSON.
        return redirect()->route('cultivares.main')->with('status_mensagem', 'Cultivar atualizada!');

      } catch (\Exception $e) {
        return redirect()->back()->with('status_mensagem', 'Erro ao atualizar.');

      }



     /*   $cultivar->update($validated);

        return response()->json($cultivar, 200);*/
    }

    // Inativar um item da lista
    public function inativar($id)
    {
        $cultivar = Cultivar::findOrFail($id);
        $cultivar->update(['status' => 0]); // Atualiza no banco o status pra 0

       // return response()->json([
       //     "message" => "Cultivar.$id.inativado com sucesso."
       // ]);

        return redirect()->back()->with('status_mensagem', "A cultivar {$cultivar->nome} foi inativada!");
    }


    public function delete($id){

    try {
        $cultivar = Cultivar::findOrFail($id);

        $cultivar->delete();

        return redirect()->route('cultivares.main')->with('status_mensagem', 'Excluído com sucesso!');

   /* } catch (\Exception $e) {
        return redirect()->back()->with('status_mensagem', 'Erro ao excluir.');*/
    } catch (\Illuminate\Database\QueryException $e) {
        // O código 23000 é o padrão do SQL para violação de integridade (Restrict)
        if ($e->getCode() === "23000" || str_contains($e->getMessage(), '1451')) {
            return redirect()->back()->with('error_restrict', 'Ação bloqueada! Este registro está vinculado a colheitas e não pode ser removido do banco de dados.');
        }

       // return redirect()->back()->with('error', 'Ocorreu um erro inesperado ao tentar excluir.');
    
    }
}


    public function store(Request $request)
    {
        $item = new \App\Models\Cultivar();
        $item->nome = $request->nome;
        $item->descricao = $request->descricao;

        // CAPTURA O CODREF (Se vier do formulário)
        // Se não tiver o campo no form ainda, use: $item->codref = 'REF-' . time();
        $item->codref = $request->codref;

        $item->status = 1;

        if ($request->hasFile('imagem')) {
            // 1. Cria um nome único para o arquivo
            $nomeImagem = time() . '.' . $request->imagem->extension();

            // 2. Move o arquivo físico para a pasta do servidor
            $request->imagem->move(public_path('images/variedades'), $nomeImagem);

            // 3. SALVA O NOME NO BANCO (Isso preenche a coluna 'imagem')
            $item->imagem = $nomeImagem;


        }
/*
        if ($request->foto_capturada) {
            $img = $request->foto_capturada;
            $img = str_replace('data:image/jpeg;base64,', '', $img);
            $img = str_replace(' ', '+', $img);
            $nomeArquivo = 'cultivar_' . time() . '.jpg';
            
            // Salva o arquivo na pasta storage
            ///\Storage::disk('public')->put('cultivares/' . $nomeArquivo, base64_decode($img));
            
          // Define o caminho físico da pasta dentro do seu projeto
// $caminho = public_path('storage/cultivares/' . $nomeArquivo);
          $caminho = public_path('img/' . $nomeArquivo);

// Salva o arquivo decodificado direto na pasta
file_put_contents($caminho, base64_decode($img));

            $dados['foto'] = $nomeArquivo;
        }*/

        $item->save(); // Aqui ele envia tudo para o MySQL
        return redirect()->route('cultivares.main')->with('status_mensagem', 'Salvo com sucesso!');

         // Retorno para ambiente WEB (Blade) com Toast de sucesso
         return redirect()->route('cultivares.main')->with('status_mensagem', 'Cultivar removida com sucesso!');

    }

    public function ativar($id)
{
    $item = Cultivar::findOrFail($id);
    $item->status = 1; // Reativa o item
    $item->save();

    return redirect()->route('cultivares.main')->with('success', 'Cultivar reativada!');

}


public function destroy($id)
{
    try {
        // 1. Localizar o item primeiro para poder acessar o nome da imagem
        $cultivar = \App\Models\Cultivar::findOrFail($id);

        /*
        // 2. Deletar a imagem física da pasta variedades
        if ($cultivar->imagem && $cultivar->imagem != 'bolinha.jpg') {
            $path = public_path('images/variedades/' . $cultivar->imagem);
            if (file_exists($path)) {
                unlink($path);
            }
        }

        // 3. Executar a remoção física no banco
        $removed = $cultivar->delete();*/
        // Busca a cultivar pelo ID

// Verifica se existe algo gravado no campo imagem
if (!empty($cultivar->imagem)) {

    // Lista de imagens que NUNCA devem ser apagadas da pasta (protegidas)
    $protegidas = ['bolinha.jpg', 'default.jpg', 'sem-foto.png'];

    if (!in_array($cultivar->imagem, $protegidas)) {
        $path = public_path('images/variedades/' . $cultivar->imagem);

        if (file_exists($path)) {
            unlink($path); // Aqui ele apaga o 1766777625.jpg do servidor
        }
    }
}

$cultivar->delete();

        if (!$cultivar) {
            throw new \Exception("Falha ao remover o registro do banco de dados.");
        }

        // Retorno para ambiente WEB (Blade) com Toast de sucesso
        return redirect()->route('cultivares.main')
                         ->with('status_mensagem', 'Cultivar removida com sucesso!');

    } catch (\Exception $ex) {
        // Retorno em caso de falha, mantendo o usuário na mesma página
        return redirect()->back()
                         ->with('status_mensagem', 'Erro: ' . ($ex->getMessage() ?: 'Falha ao remover cultivar!'));
    }
}

}




    /*
    // CRIAR
    public function store(Request $request)
    {
        $validated = $request->validate([
            'codref' => 'required|string|unique:cultivares',
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
        ]);

        $cultivar = Cultivar::create($validated);

        return response()->json($cultivar, 201);
    }*/




    /*
    public function store(Request $request)
{
    $item = new \App\Models\Cultivar();
    $item->nome = $request->nome;
    $item->descricao = $request->descricao;
    $item->codref = $request->ref; // ou o nome que estiver no seu input
    $item->status = 1; // Ativo por padrão

    if ($request->hasFile('imagem')) {
        $nomeImagem = time() . '.' . $request->imagem->extension();
        $request->imagem->move(public_path('images/variedades'), $nomeImagem);
        $item->imagem = $nomeImagem;
    }

    $item->save();
    return redirect()->back()->with('success', 'Cultivar cadastrada!');
}*/


/* NOVO
public function update(Request $request, $id)
{
    $item = \App\Models\Cultivar::findOrFail($id);
    $item->nome = $request->nome;
    $item->descricao = $request->descricao;

    if ($request->hasFile('imagem')) {
        $nomeImagem = time() . '.' . $request->imagem->extension();
        $request->imagem->move(public_path('images/variedades'), $nomeImagem);
        $item->imagem = $nomeImagem;
    }

    $item->save();
}*/



 /*   public function inativar($id)
{
    $item = $id;
  //  $item = Cultivar::findOrFail($id);
  //  $item->status = 0; // Inativa o item
   // $item->save();

    return redirect()->route('cultivares.main')->with('success', 'Cultivar'.$item.'inativada com sucesso!');
}*/




/*
public function destroy($id)
{
    $cultivar = Cultivar::findOrFail($id);

    // 1. Verifica se existe imagem e deleta o arquivo físico
    if ($cultivar->imagem && $cultivar->imagem != 'bolinha.jpg') {
        $path = public_path('images/variedades/' . $cultivar->imagem);
        if (file_exists($path)) {
            unlink($path);
        }
    }

    // 2. Remove o registro do banco de dados
    $cultivar->delete();

    return redirect()->route('cultivares.main')
        ->with('status_mensagem', "Variedade removida permanentemente!");
}*/


