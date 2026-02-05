<?php

namespace App\Http\Controllers;

use App\Models\Logistica;
use App\Models\Veiculo;
use App\Models\Funcionario;
use App\Models\Cultivar;
use App\Models\Localidade;
use Illuminate\Http\Request;

class LancamentoLogisticaController extends Controller
{
    // LISTAGEM (Onde o Admin vê as cargas)
    public function index()
    {

        
        // O with() garante que tragamos os nomes (Placa, Motorista, Localidade) em uma única consulta
        $entregas = Logistica::with(['frota', 'motorista', 'cultivar', 'localidade'])
                    ->orderBy('data_saida', 'desc')
                    ->get();

                    

        // Precisamos enviar as listas para os SELECTS do Modal de Cadastro
        $veiculos = Veiculo::where('status', 1)->get();
        $motoristas = Funcionario::where('status', 1)->get();
        $cultivares = Cultivar::where('status', 1)->get();
        $localidades = Localidade::all();

        return view('logisticas.main', compact('entregas', 'veiculos', 'motoristas', 'cultivares', 'localidades'));
    }

    

    // SALVAR A SAÍDA (Lançamento inicial)
   
 /*   public function store(Request $request)
{
    // Pegamos o veículo para descobrir quem é o dono dele
    $veiculo = Veiculo::findOrFail($request->frota_id);

    Logistica::create([
        'frota_id'       => $request->frota_id,
        'funcionario_id' => $veiculo->funcionario_id, // Puxa o dono real do veículo
        'localidade_id'  => $request->localidade_id,
        'cultivar_id'    => $request->cultivar_id,
        'qtde_bags'=> $request->qtde_bags,
        'data_saida'     => $request->data_saida,
        'status'         => 'Em Trânsito'
    ]);

    return redirect()->back()->with('success', 'Carga registrada com o motorista oficial!');
}*/

public function store(Request $request)
{
    // Remova o dd($request->all()) para testar o salvamento real
    Logistica::create([
        'frota_id'            => $request->frota_id,
        'funcionario_id'      => $request->funcionario_id, 
        'cultivar_id'         => $request->cultivar_id,
        'localidade_id'       => $request->localidade_id,
        'qtde_bags'           => $request->qtde_bags,
        'data_saida'          => $request->data_saida,
        'observacoes_chegada' => $request->observacoes_chegada,
        'status'              => 'Em Trânsito',
        'recebido_por'        => null, // Fica vazio na saída
    ]);

    return redirect()->back()->with('success', 'Carga registrada!');
}


    // REGISTRAR CHEGADA (O "Check-in" no destino)
    public function registrarChegada(Request $request, $id)
    {
        $entrega = Logistica::findOrFail($id);
        
        $entrega->update([
            'data_chegada' => $request->data_chegada ?? now(),
            'status' => 'Entregue'
        ]);

        return redirect()->back()->with('success', 'Chegada confirmada no destino!');
    }


    public function checkin(Request $request, $id)
    {
        $logistica = Logistica::findOrFail($id);
        
        $logistica->update([
            'data_chegada' => now(), // Pega a data e hora do servidor
            'recebido_por' => $request->recebido_por, // Salva o nome preenchido no botão
            'status'       => 'Entregue'
        ]);
    
        return redirect()->back()->with('success', 'Chegada confirmada com sucesso!');
    }
    
}



