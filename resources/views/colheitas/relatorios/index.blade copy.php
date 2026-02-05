@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="blue-text"><i class="material-icons left">analytics</i> Central de Relatórios</h4>

    <div class="card">
        <div class="card-content">
            <span class="card-title">Configurar Filtro de Colheita</span>
            <p class="grey-text">Preencha apenas a "Data Inicial" para um relatório **Diário** ou ambas para um **Período**. </p>

            <form action="{{ route('colheitas.relatorios.main') }}" method="GET">

                <div class="row">
                    <div class="input-field col s12 m4">
                        <input type="date" name="data_inicio" value="{{ request('data_inicio') }}" required>
                        <label class="active">Data Inicial</label>
                    </div>
                    <div class="input-field col s12 m4">
                        <input type="date" name="data_fim" value="{{ request('data_fim') }}">
                        <label class="active">Data Final (Opcional)</label>
                    </div>
                    <div class="col s12 m4 center-align" style="margin-top: 15px;">
                        <button type="submit" class="btn blue waves-effect">
                            <i class="material-icons left">search</i> Filtrar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if(isset($dados) && $dados->count() > 0)
    <div class="card">
        <div class="card-content">
            <span class="card-title blue-text">Resultados Encontrados</span>
            <table class="striped highlight responsive-table">
                <thead>
                        <!--  <th>Data</th>
                        <th>Localidade</th>
                        <th>Funcionário</th>
                        <th>Bags</th>
                        <th>Sobras</th>-->

                        <tr>
                            <th colspan="1">Data</th>
                            <th colspan="1">Localidade</th>
                            <th colspan="1">Funcionário</th>
                            <th colspan="1">Qtde Bags</th>
                            <th colspan="1">Sacas</th>
                        </tr>
                    
                </thead>
                <tbody>
                    @foreach($dados as $item)
                    <tr>
                        <td>{{ date('d/m/Y', strtotime($item->data_cadastro)) }}</td>
                        <td>{{ $item->localidade->descricao }}</td>
                        <td>{{ $item->funcionario->nome ?? 'N/A' }}</td>
                        <td>{{ $item->qtde_total_bags }}</td>
                        <td>{{ $item->sobra_sacas }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-action right-align">
            <a href="{{ route('relatorios.pdf', request()->all()) }}" target="_blank" class="btn red darken-2">
                <i class="material-icons left">picture_as_pdf</i> Gerar PDF
            </a>
        </div>
    </div>
    @elseif(request('data_inicio'))
        <div class="card-panel yellow lighten-4 center-align">
            <span class="orange-text text-darken-4">Nenhum dado encontrado para o filtro selecionado.</span>
        </div>
    @endif
    
</div>
@endsection
