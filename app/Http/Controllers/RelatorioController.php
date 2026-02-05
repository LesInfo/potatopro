<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Colheita;
use App\Models\Cultivar;
use App\Models\Funcionario;
use App\Models\Localidade;


class RelatorioController extends Controller
{
    //
    public function index(Request $request)
    {
        // 1. Filtro de data
       $dataFiltro = $request->get('data_filtro', date('Y-m-d'));

        // 2. BUSCA AS LISTAS (O que estava faltando)
        $funcionarios = \App\Models\Funcionario::where('status', 1)->orderBy('nome')->get();
        $localidades = \App\Models\Localidade::orderBy('descricao')->get();

        // 3. Busca os lançamentos para a tabela
        $relatorios = \App\Models\Colheita::with(['funcionario', 'localidade'])
            ->where('data_cadastro', $dataFiltro)
            ->get();
/*
       // $totalSacasDia = $lancamentos->sum('qtde_sacas');
       // $totalValorDia = $lancamentos->sum('valor_total_sacas');*/

        // 4. ENVIA TUDO PARA A VIEW
        return view('colheitas.relatorios.main');
    }

    public function indexRelatorios(Request $request)
        {
            $dados = null;
            if ($request->filled('data_inicio')) {
                $query = Colheita::with(['cultivar', 'funcionario']);

                if ($request->filled('data_fim')) {
                    // Se houver data fim, é um RELATÓRIO POR PERÍODO
                    $query->whereBetween('data_cadastro', [$request->data_inicio, $request->data_fim]);
                } else {
                    // Se não, é um RELATÓRIO DIÁRIO
                    $query->whereDate('data_cadastro', $request->data_inicio);
                }

                $dados = $query->orderBy('data_cadastro', 'asc')->get();
            }

            return view('colheitas.relatorios.main', compact('dados'));
        }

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




}



