<?php


namespace App\Http\Controllers;

use App\Models\Veiculo;
use App\Models\Funcionario;
use Illuminate\Http\Request;

class VeiculoController extends Controller
{
    // LISTAR
  /*  public function index(Request $request)
    {
        $query = Veiculo::withCount('logisticas');

        if ($request->incluir_inativos != '1') {
            $query->where('status', 1);
        }

        // Busca todos os veículos para a listagem
    $veiculos = Veiculo::with('proprietario')->get();

    //$veiculos = Veiculo::with('proprietario')->withCount('logisticas')->get();

    // Busca os funcionários/proprietários para preencher o <select> da modal
    $proprietarios = Funcionario::orderBy('nome')->get();
   // $veiculos = $query->orderBy('placa', 'asc')->get();

       // Envia AMBOS para a view
        return view('veiculos.main', compact('veiculos', 'proprietarios'));

      
    }*/

/*    public function index(Request $request) 
{
    // 1. Iniciamos a query com o relacionamento do dono E a contagem de logísticas
    $query = Veiculo::with('proprietario')->withCount('logisticas');

    // 2. Filtro de inativos
    if ($request->incluir_inativos != '1') {
        $query->where('status', 1);
    }

    // 3. Filtro de busca (caso você tenha o campo de busca)
    if ($request->has('busca')) {
        $query->where('placa', 'like', '%' . $request->busca . '%');
    }

    // 4. Executamos a query UMA ÚNICA VEZ
    $veiculos = $query->orderBy('placa', 'asc')->get();

    // 5. Busca os proprietários para o select da modal
    $proprietarios = Funcionario::orderBy('nome')->get();

    // 6. Retorna para a view
    return view('veiculos.main', compact('veiculos', 'proprietarios'));
}*/

   
    // SALVAR NOVO
   /* public function store(Request $request)
    {
        $dados = $request->all();
        $dados['placa'] = strtoupper($request->placa);
        $dados['chassi'] = strtoupper($request->chassi);
        
        
        Veiculo::create($dados);

        return redirect()->back()->with('success', 'Veículo cadastrado com sucesso!');
    }*/

    public function index(Request $request)
{
    // O 'with' faz o SELECT na tabela de funcionários automaticamente
    $query = Veiculo::with('funcionario')->withCount('logisticas');

    if ($request->busca) {
        $query->where('placa', 'like', "%{$request->busca}%");
    }

    $veiculos = $query->orderBy('placa', 'asc')->get();
    $proprietarios = Funcionario::orderBy('nome', 'asc')->get();

    return view('veiculos.main', compact('veiculos', 'proprietarios'));
}

    public function store(Request $request)
{
    // 1. Validação (Essencial para não travar o banco com dados errados)
    $request->validate([
        'placa' => 'required|unique:frotas,placa|max:8',
        'chassi' => 'required|unique:frotas,chassi|max:17',
        'funcionario_id' => 'required|exists:funcionarios,id', // Garante que o dono existe
        'capacidade_kg' => 'required|numeric',
    ]);

    // 2. Tratamento de dados
    $dados = $request->all();
    $dados['placa'] = strtoupper($request->placa);
    $dados['chassi'] = strtoupper($request->chassi);
    
    // Força o status ativo no cadastro inicial, caso não venha no request
    $dados['status'] = $dados['status'] ?? 1;

    // 3. Persistência
    Veiculo::create($dados);

    return redirect()->back()->with('success', 'Veículo ' . $dados['placa'] . ' cadastrado com sucesso!');
}

    // ATUALIZAR EXISTENTE
    public function update(Request $request, $id)
    {
        $veiculo = Veiculo::findOrFail($id);
        $dados = $request->all();
        $dados['placa'] = strtoupper($request->placa);
        $dados['chassi'] = strtoupper($request->chassi);

        $veiculo->update($dados);

        return redirect()->back()->with('success', 'Veículo atualizado!');
    }

    // EXCLUIR (Com trava de segurança)
    public function destroy($id)
    {
        $veiculo = Veiculo::withCount('logisticas')->findOrFail($id);

        if ($veiculo->logisticas_count > 0) {
            return redirect()->back()->with('error_restrict', 'Este veículo possui registros na logística e não pode ser removido.');
        }

        $veiculo->delete();
        return redirect()->back()->with('success', 'Veículo removido!');
    }

    // MUDAR STATUS (Ativar/Inativar)
    public function toggleStatus($id)
    {
        $veiculo = Veiculo::findOrFail($id);
        $veiculo->status = !$veiculo->status;
        $veiculo->save();

        return redirect()->back()->with('success', 'Status alterado com sucesso!');
    }
}
