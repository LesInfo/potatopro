<?php

namespace App\Http\Controllers;
use App\Models\Colheita;
use App\Models\Cultivar;
use App\Models\Funcionario;
use App\Models\Localidade;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; // biblioteca DomPDF
use Exception;

class LancamentoColheitaController extends Controller
{

    public function gerarRelatorio(Request $request)
{
    $hoje = date('Y-m-d');

    // Pegamos todas as colheitas do dia com os dados da cultivar
    $colheitas = Colheita::with('cultivar')
        ->whereDate('data', $hoje)
        ->get();

    // Calculamos os totais para o resumo
    $totalSacas = $colheitas->sum('qtde_sacas');
    $totalBags = $colheitas->sum('qtde_total_bags');

    // Se o pedido for para PDF
    if($request->has('pdf')) {
        $pdf = Pdf::loadView('relatorios.pdf_diario', compact('colheitas', 'totalSacas', 'totalBags', 'hoje'));
        return $pdf->stream('fechamento_'. $hoje .'.pdf');
    }

    // Se não for PDF, apenas exibe uma view de conferência antes de enviar
    return view('colheitas.relatorios.conferencia', compact('colheitas', 'totalSacas', 'totalBags', 'hoje'));
}

public function conferir() {
    $colheitas = Colheita::with('cultivar')->whereDate('data_cadastro', today())->get();
    $totalSacas = $colheitas->sum('qtde_sacas');
    $totalBags = $colheitas->sum('qtde_total_bags');

    return view('colheitas.relatorios.conferencia', compact('colheitas', 'totalSacas', 'totalBags'));
}

public function exportarPDF() {
    $colheitas = Colheita::with('cultivar')->whereDate('data_cadastro', today())->get();
    $totalSacas = $colheitas->sum('qtde_sacas');
    $totalBags = $colheitas->sum('qtde_total_bags');

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('colheitas.relatorios.pdf_diario', compact('colheitas', 'totalSacas', 'totalBags'));

    return $pdf->stream('relatorio_'.date('dmY').'.pdf');
}

    /*
    public function index(Request $request)
    {
        // 1. Filtro de data
        $dataFiltro = $request->get('data_filtro', date('Y-m-d'));

        // 2. BUSCA AS LISTAS (O que estava faltando)
        $funcionarios = \App\Models\Funcionario::where('status', 1)->orderBy('nome')->get();
        $localidades = \App\Models\Localidade::orderBy('descricao')->get();

        // 3. Busca os lançamentos para a tabela
        $lancamentos = \App\Models\Colheita::with(['funcionario', 'localidade'])
            ->where('data_cadastro', $dataFiltro)
            ->get();

        $totalSacasDia = $lancamentos->sum('qtde_sacas');
        $totalValorDia = $lancamentos->sum('valor_total_sacas');

        // 4. ENVIA TUDO PARA A VIEW
        return view('colheitas.main', compact(
            'lancamentos', 'funcionarios', 'localidades',
            'dataFiltro', 'totalSacasDia', 'totalValorDia'
        ));
    }
        */

        public function gerarPdfRelatorio(Request $request)
        {
            $query = Colheita::with(['cultivar', 'funcionario']);

            if ($request->filled('data_fim')) {
                $query->whereBetween('data_cadastro', [$request->data_inicio, $request->data_fim]);
                $titulo = "Relatório de Colheita por Período";
            } else {
                $query->whereDate('data_cadastro', $request->data_inicio);
                $titulo = "Relatório Diário de Colheita";
            }

            $dados = $query->get();

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('colheitas.relatorios.pdf_gerencial', [
                'dados' => $dados,
                'titulo' => $titulo,
                'inicio' => $request->data_inicio,
                'fim' => $request->data_fim
            ])->setPaper('a4', 'landscape');

            return $pdf->stream('relatorio.pdf');
        }

        public function index(Request $request)
        {
            // 1. Filtro de data
            $dataFiltro = $request->get('data_filtro', date('Y-m-d'));

            // 2. Inicializa variáveis de segurança para a View não quebrar
            $totalSacasDia = 0;
            $totalValorDia = 0;

            // 3. Busca listas para os selects
            $funcionarios = \App\Models\Funcionario::where('status', 1)->orderBy('nome')->get();
            $localidades = \App\Models\Localidade::orderBy('descricao')->get();
            $cultivares = \App\Models\Cultivar::orderBy('nome')->get();

            // 4. Busca os lançamentos da tabela 'colheitas'
            $colheitas = \App\Models\Colheita::with(['funcionario', 'localidade', 'cultivar'])
                ->where('data_cadastro', $dataFiltro)
                ->get();

            // 5. Soma os valores se houver dados
            if ($colheitas->isNotEmpty()) {
                $totalSacasDia = $colheitas->sum('qtde_sacas');
                $totalValorDia = $colheitas->sum('valor_total_sacas');
            }

            // 6. Retorna a view com TODOS os nomes que o Blade espera
            return view('colheitas.main', [
                'colheitas'     => $colheitas,
                'funcionarios'  => $funcionarios,
                'localidades'   => $localidades,
                'cultivares'    => $cultivares,
                'dataFiltro'    => $dataFiltro,
                'totalSacasDia' => $totalSacasDia,
                'totalValorDia' => $totalValorDia
            ]);
        }

/*
    public function store(Request $request)
    {
        try {
            // 1. Validação Básica
            $request->validate([
                'funcionario_id' => 'required',
                'localidade_id' => 'required',
                'data_cadastro'  => 'required|date',
                'hora_inicial'   => 'required',
                'qtde_sacas'     => 'required|numeric|min:1',
                'valor_saca'     => 'required|numeric',
            ]);

            // 2. Checagem de Duplicidade (Prevenção de erro de banco)
            $duplicado = LancamentoColheita::where('funcionario_id', $request->funcionario_id)
                ->where('data_cadastro', $request->data_cadastro)
                ->where('hora_inicial', $request->hora_inicial)
                ->exists();

            if ($duplicado) {
                return redirect()->back()
                    ->with('erro_duplicidade', 'Atenção! Já existe um lançamento registrado para este funcionário nesta data e horário.')
                    ->withInput();
            }

            // 3. Cálculos de Back-end (Garantia que o valor no banco está certo)
            $qtdeSacas = $request->qtde_sacas;
            $bags = floor($qtdeSacas / 10);
            $sobra = $qtdeSacas % 10;
            $valorTotal = $qtdeSacas * $request->valor_saca;

            // 4. Criação do Registro
            LancamentoColheita::create([
                'data_cadastro'      => $request->data_cadastro,
                'valor_saca'         => $request->valor_saca,
                'funcionario_id'     => $request->funcionario_id,
                'localidade_id'      => $request->localidade_id,
                'hora_inicial'       => $request->hora_inicial,
                'hora_final'         => $request->hora_final,
                'total_tempo'        => $request->total_tempo, // Calculado pelo JS
                'qtde_sacas'         => $qtdeSacas,
                'qtde_total_bags'    => $bags,
                'total_sacas_sobra'  => $sobra,
                'valor_total_sacas'  => $valorTotal,
                'obs'                => $request->obs,
                'ativo'              => $request->has('ativo') ? true : false, // Captura o status
            ]);

            return redirect()->route('colheitas.index')
                ->with('status_mensagem', 'Lançamento de colheita realizado com sucesso!');

        } catch (Exception $e) {
            return redirect()->back()
                ->with('status_mensagem', 'Erro ao salvar: ' . $e->getMessage())
                ->withInput();
        }
    }
//
}

*/

public function store(Request $request)
{

    try {

        // 1. VALIDAÇÃO (Agora com localidade_id incluído)
    $request->validate([
        'funcionario_id' => 'required|exists:funcionarios,id',
        'localidade_id'  => 'required|exists:localidades,id',
        'cultivar_id'  => 'required|exists:cultivares,id',
        'data_cadastro'  => 'required|date',
        'hora_inicial'   => 'required',
        'hora_final'     => 'required',
        'qtde_sacas'     => 'required|numeric|min:1',
        'valor_saca'     => 'required|numeric',
    ]);

    // 2. Checagem de Duplicidade (Prevenção de erro de banco)
    $duplicado = Colheita::where('funcionario_id', $request->funcionario_id)
    ->where('data_cadastro', $request->data_cadastro)
    ->where('hora_inicial', $request->hora_inicial)
    ->exists();

if ($duplicado) {
    return redirect()->back()
        ->with('erro_duplicidade', 'Atenção! Já existe um lançamento registrado para este funcionário nesta data e horário.')
        ->withInput();
}

        // 2. CÁLCULOS NO SERVIDOR (Segurança extra)
        $qtdeSacas = $request->qtde_sacas;
        $valorSaca = $request->valor_saca;

        $bags = floor($qtdeSacas / 10);
        $sobra = $qtdeSacas % 10;
        $valorTotal = $qtdeSacas * $valorSaca;

        // 3. SALVAMENTO NO BANCO
        /*$lancamento = new \App\Models\Colheita();

        $lancamento->funcionario_id      = $request->funcionario_id;
        $lancamento->localidade_id       = $request->localidade_id;
        $lancamento->cultivar_id         = $request->cultivar_id;
        $lancamento->data_cadastro       = $request->data_cadastro;
        $lancamento->hora_inicial        = $request->hora_inicial;
        $lancamento->hora_final          = $request->hora_final;
        $lancamento->total_tempo         = $request->total_tempo; // Vem do seu JS
        $lancamento->qtde_sacas          = $qtdeSacas;
        $lancamento->valor_saca          = $valorSaca;
        $lancamento->qtde_total_bags     = $bags;
        $lancamento->total_sacas_sobra   = $sobra;
        $lancamento->valor_total_sacas   = $valorTotal;
        $lancamento->obs                 = $request->obs;
        $lancamento->ativo               = $request->has('ativo') ? 1 : 0;

        $lancamento->save();*/

         // 4. Criação do Registro
         Colheita::create([

            'data_cadastro'      => $request->data_cadastro,
            'valor_saca'         => $request->valor_saca,
            'funcionario_id'     => $request->funcionario_id,
            'localidade_id'      => $request->localidade_id,
            'cultivar_id'        => $request->cultivar_id,
            'hora_inicial'       => $request->hora_inicial,
            'hora_final'         => $request->hora_final,
            'total_tempo'        => $request->total_tempo, // Calculado pelo JS
            'qtde_sacas'         => $qtdeSacas,
            'qtde_total_bags'    => $bags,
            'total_sacas_sobra'  => $sobra,
            'valor_total_sacas'  => $valorTotal,
            'obs'                => $request->obs,
            'ativo'              => $request->has('ativo') ? true : false, // Captura o status
        ]);

        return redirect()->route('colheitas.main')
            ->with('success', 'Lançamento realizado com sucesso!');

    } catch (\Exception $e) {
        // Se der erro, volta com a mensagem para você saber o que houve
        return redirect()->back()
            ->withErrors(['error' => 'Erro ao salvar: ' . $e->getMessage()])
            ->withInput();
    }
}


// Método para Excluir Definitivamente
public function destroy($id)
{
    try {
        $lancamento = \App\Models\Colheita::findOrFail($id);
        $lancamento->delete(); // Apaga do banco de dados

        return redirect()->back()->with('success', 'Registro excluído com sucesso!');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Erro ao excluir: ' . $e->getMessage());
    }
}

// Método para Atualizar o Registro
public function update(Request $request, $id)
{
    // 1. Validação
     $request->validate([
        'funcionario_id' => 'required',
        'localidade_id'  => 'required',
        'cultivar_id'    => 'required',
        'data_cadastro'  => 'required|date',
        'qtde_sacas'     => 'required|numeric|min:1',
        'valor_saca'     => 'required|numeric',
    ]);

    try {
        $lancamento = \App\Models\Colheita::findOrFail($id);

        // 2. Recalcula os valores (garantia caso o JS falhe)
        $qtdeSacas = $request->qtde_sacas;
        $valorSaca = $request->valor_saca;

        $bags = floor($qtdeSacas / 10);
        $sobra = $qtdeSacas % 10;
        $valorTotal = $qtdeSacas * $valorSaca;

        // 3. Atualiza os dados
        $lancamento->update(array_merge($request->all(), [
            'qtde_total_bags'   => $bags,
            'total_sacas_sobra' => $sobra,
            'valor_total_sacas' => $valorTotal,
            'ativo'             => $request->has('ativo') ? 1 : 0
        ]));

        return redirect()->route('colheitas.main')->with('success', 'Lançamento atualizado com sucesso!');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Erro ao atualizar: ' . $e->getMessage());
    }
}



}


