<?php


namespace App\Http\Controllers;

use App\Models\Localidade;
use Illuminate\Http\Request;

class LocalidadeController extends Controller
{
    /*
    public function index()
    {
        $localidades = Localidade::all();

         // Se o switch estiver marcado, ele traz tudo. Se não, apenas status = 1.
    if (!$request->has('incluir_inativos') || $request->incluir_inativos == 0) {
        $query->where('status', 1);
    }

        return view('localidades.index', compact('localidades'));


    }*/


public function index(Request $request)
{
    $page = $request->current_page ?? 1;

    $query = Localidade::query();

    // Se o switch estiver marcado, ele traz tudo. Se não, apenas status = 1.
    if (!$request->has('incluir_inativos') || $request->incluir_inativos == 0) {
        $query->where('status', 1);
    }

    $localidades = $query->orderBy('descricao', 'asc')->get();

    return view('localidades.main', compact('localidades'));

    // Busca os dados (mantendo sua lógica de paginação)
    $localidades = Localidade::where('status', 1)
        ->orderBy('id', 'desc')
        ->paginate(5, ['*'], 'page', $page);

    // RETORNO CORRETO: Chama a main que você mencionou
    return view('localidades.main', compact('localidades'));
}




/*public function index(Request $request) {

    $page = $request->current_page ?? 1;

    $query = Localidade::query();

    // Se NÃO marcar o switch (parâmetro ausente), mostra só ativos
    if (!$request->has('incluir_inativos')) {
        $query->where('status', 1);
    }

    $localidades = $query->orderBy('descricao', 'asc')
                         ->paginate(5)
                         ->appends($request->all()); // Mantém o filtro na paginação

    return view('localidades.index', compact('localidades'));
}*/



    public function store(Request $request)
    {
        $request->validate([
            'uf' => 'required|String|max:2',
            'municipio' => 'required|string|max:255',
            'descricao' => 'required|string|max:255',
        ]);


        // Adiciona o status manualmente nos dados que serão salvos
    $dados = $request->all();
    $dados['status'] = 1;

    Localidade::create($dados);

    return redirect()->route('localidades.main')->with('status_mensagem', 'Localidade cadastrada com sucesso!');


    }

/*
    public function edit($id)
    {
        $localidade = Localidade::findOrFail($id);
        return view('localidades.edit', compact('localidade'));
    }*/

    public function delete($id){

        try {
            $localidade = Localidade::findOrFail($id);

            $localidade->delete();

            return redirect()->route('localidades.main')->with('status_mensagem', 'Excluído com sucesso!');

        } catch (\Exception $e) {
            return redirect()->back()->with('status_mensagem', 'Erro ao excluir.');
        }
    }


    public function update(Request $request, $id)
    {
       /* $request->validate([
            'uf' => 'required|max:2',
            'municipio' => 'required',
        ]);

        $localidade = Localidade::findOrFail($id);
        $localidade->update($request->all());

        return redirect()->route('localidades.index')
            ->with('success', 'Localidade atualizada com sucesso!');*/
/*
            try {
                $localidade = Localidade::findOrFail($id);

                $validated = $request->validate([
                    'uf' => 'required|String|max:2',
                    'municipio' => 'required|string|max:255',
                    'descricao' => 'required|string|max:255',

                ]);

                // 2. Atualiza os campos de texto
                 $localidade->uf = $request->uf;
                 $localidade->municipio = $request->municipio;
                 $localidade->descricao = $request->descricao;


                $localidade->save();

                return redirect()->route('localidades.index')->with('status_mensagem', 'Localidade atualizada!');

              } catch (\Exception $e) {
                return redirect()->back()->with('status_mensagem', 'Erro ao atualizar.');
            }

            */

            try {
                $localidade = Localidade::findOrFail($id);

                $validated = $request->validate([
                    'uf' => 'required|String|max:2',
                    'municipio' => 'required|string|max:255',
                    'descricao' => 'required|string|max:255',

                ]);

                 // 2. Atualiza os campos de texto
                 $localidade->uf = $request->uf;
                 $localidade->municipio = $request->municipio;
                 $localidade->descricao = $request->descricao;

           /*
            // 3. Lógica para a Imagem
            if ($request->hasFile('imagem')) {
                // Cria nome único e move para a pasta
                $nomeImagem = time() . '.' . $request->imagem->extension();
                $request->imagem->move(public_path('images/variedades'), $nomeImagem);

                // Salva o novo nome no banco
                $cultivar->imagem = $nomeImagem;
            }*/

            $localidade->save();

                // 4. Importante: Se você usa Blade, redirecione. Se usa AJAX, retorne JSON.
                return redirect()->route('localidades.main')->with('status_mensagem', 'Localidade atualizada!');

              } catch (\Exception $e) {
                return redirect()->back()->with('status_mensagem', 'Erro ao atualizar.');

              }


        }



    public function inativar($id)
    {
        $localidade = Localidade::findOrFail($id);
        $localidade->update(['status' => 0]); // Supondo que você tenha uma coluna 'status'

        return redirect()->back()->with('status_mensagem', "A localidade {$localidade->descricao} foi inativada!");


    }

}




