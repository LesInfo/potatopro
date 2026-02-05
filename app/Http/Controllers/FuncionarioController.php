<?php

namespace App\Http\Controllers;

use App\Models\Funcionario;
use Illuminate\Http\Request;


class FuncionarioController extends Controller
{
    /*
    public function index()
{
    // Traz apenas funcionários com status 1
    $funcionarios = Funcionario::where('status', 1)->orderBy('nome')->get();

    return view('funcionarios.index', compact('funcionarios'));
}*/

public function index(Request $request)
{
    $page = $request->current_page ?? 1;

    $query = Funcionario::query();

    // Se o switch estiver marcado, ele traz tudo. Se não, apenas status = 1.
    if (!$request->has('incluir_inativos') || $request->incluir_inativos == 0) {
        $query->where('status', 1);
    }

    $funcionarios = $query->orderBy('nome', 'asc')->get();

    return view('funcionarios.main', compact('funcionarios'));

    // Busca os dados (mantendo sua lógica de paginação)
    $funcionarios = Funcionario::where('status', 1)
        ->orderBy('id', 'nome')
        ->paginate(5, ['*'], 'page', $page);

    // RETORNO CORRETO: Chama a main que você mencionou
    return view('funcionarios.main', compact('funcionarios'));
}


public function store(Request $request)
{
    try {
                  // Limpa o CPF antes de validar para garantir que o Laravel conte 11 dígitos
    $cpfLimpo = preg_replace('/\D/', '', $request->cpf);
    $request->merge(['cpf' => $cpfLimpo]);


    $request->validate([
        'cpf' => 'required|digits:11|unique:funcionarios,cpf',
    ], [
        'cpf.unique' => 'Este CPF já está cadastrado no sistema.',

            'nome' => 'required|string|max:150',
            'cpf'     => 'required|string|max:14',
            'rg'   => 'required|string|max:20',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);


        $dados = $request->all();

        // 2. Dados Automáticos e Tratamento
        $dados['status'] = 1; // Ativo por padrão

        // Salva a data atual no formato YYYY-MM-DD para o banco tipo DATE
        $dados['datacad'] = now()->format('Y-m-d');

        // Remove a máscara do CPF antes de salvar (Opcional, mas mantém o banco limpo)
        // Se preferir salvar com pontos, ignore a linha abaixo
        $dados['cpf'] = preg_replace('/\D/', '', $request->cpf);


        // 3. Lógica da Foto (Upload)
        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            $nomeImagem = md5($request->foto->getClientOriginalName() . time()) . "." . $request->foto->extension();
            $request->foto->move(public_path('images/funcionarios'), $nomeImagem);
            $dados['foto'] = $nomeImagem;
        } else {
            // Caso não envie foto, define uma padrão ou mantém null
            $dados['foto'] = 'default-user.png';
        }

        // 4. Persistência
        Funcionario::create($dados);

        return redirect()->route('funcionarios.main')->with('status_mensagem', 'Funcionário cadastrado com sucesso!');

    } catch (\Exception $e) {
        return redirect()->back()->with('status_mensagem', 'Erro ao cadastrar: ' . $e->getMessage());
    }
}

public function delete($id)
{
    $funcionario = Funcionario::findOrFail($id);
    $funcionario->delete();

    return redirect()->route('funcionarios.main')
    ->with('status_mensagem', 'Funcionario excluído com sucesso!');

}



public function inativar($id)
{
    // 1. Busca o funcionário pelo ID
    $funcionario = \App\Models\Funcionario::findOrFail($id);

    // 2. Altera o status (ajuste o nome da coluna se for diferente de 'status')
    $funcionario->status = 0; // 0 para Inativo, 1 para Ativo

    // 3. Salva no banco de dados
    $funcionario->save();

    // 4. Redireciona com uma mensagem de sucesso
    return redirect()->route('funcionarios.main')->with('success', 'Funcionário inativado com sucesso!');
}

/*
public function checarCpf(Request $request) {
    // O campo 'cpf' vem da URL (?cpf=...)
    $cpf = $request->query('cpf');

    // Verifica no banco (se retornar true, o CPF já existe)
    $existe = \App\Models\Funcionario::where('cpf', $cpf)->exists();

    // IMPORTANTE: Retornar como JSON
    return response()->json(['existe' => $existe]);
}*/

public function checarCpf(Request $request) {
    // 1. Pega o valor que vem após o '?cpf='
    $cpfEnviado = $request->query('cpf');

    // 2. Remove pontos e traços (Deixa só números)
    $cpfLimpo = preg_replace('/\D/', '', $cpfEnviado);

    // 3. Consulta no banco
    $existe = \App\Models\Funcionario::where('cpf', $cpfLimpo)->exists();

    return response()->json(['existe' => $existe]);
}


public function update(Request $request, $id)
{
    try {
        // Limpa o CPF: remove tudo que não for número
        $cpfLimpo = preg_replace('/\D/', '', $request->cpf);
        $request->merge(['cpf' => $cpfLimpo]); // Atualiza o request para a validação funcionar com 11 dígitos

        $funcionario = Funcionario::findOrFail($id);

        // 1. Validação com os novos tamanhos
        $validated = $request->validate([
            'nome'    => 'required|string|max:150',
            'datacad' => 'required', // String do formulário (dd/mm/yyyy)
            'cpf'     => 'required|string|max:14',
            'rg'      => 'required|string|max:20',
            'foto'    => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Ajustado para arquivo
            // O $id diz ao Laravel: "Pode ser este CPF, desde que pertença a este ID"
    'cpf' => 'required|unique:funcionarios,cpf,' . $id,
], [
    'cpf.unique' => 'Este CPF já pertence a outro funcionário.'
]);

        // 2. Atualiza os campos de texto
        $funcionario->nome = $request->nome;
        $funcionario->cpf  = $request->cpf;
        $funcionario->rg   = $request->rg;

        // 3. CONVERSÃO DA DATA (Essencial para o tipo DATE no banco)
        if ($request->filled('datacad')) {
            // Converte de 04/01/2026 para 2026-01-04
            $funcionario->datacad = \Carbon\Carbon::createFromFormat('d/m/Y', $request->datacad)->format('Y-m-d');
        }

        // 4. Lógica da Foto (Opcional, caso esteja enviando arquivo)
        if ($request->hasFile('foto')) {
            $nomeImagem = md5($request->foto->getClientOriginalName() . time()) . "." . $request->foto->extension();
            $request->foto->move(public_path('images/funcionarios'), $nomeImagem);
            $funcionario->foto = $nomeImagem;
        }


        $funcionario->save();

        return redirect()->route('funcionarios.main')->with('status_mensagem', 'Registro atualizado!');

    } catch (\Exception $e) {
        // Dica: use $e->getMessage() para debugar o erro real se precisar
        return redirect()->back()->with('status_mensagem', 'Erro ao atualizar: ' . $e->getMessage());
    }
}



}
