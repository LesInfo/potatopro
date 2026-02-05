@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col s12">
            <h4 class="blue-text"><i class="material-icons left">date_range</i> Relatórios por Período</h4>
        </div>
    </div>

    <div class="card white">
        <div class="card-content">
            <form action="{{ route('colheitas.relatorios.main') }}" method="GET">
                <div class="row" style="margin-bottom: 0;">
                    <div class="input-field col s12 m4">
                        <input type="date" name="data_inicio" id="data_inicio" value="{{ request('data_inicio') ?? date('Y-m-d') }}">
                        <label for="data_inicio" class="active">Data Inicial</label>
                    </div>
                    <div class="input-field col s12 m4">
                        <input type="date" name="data_fim" id="data_fim" value="{{ request('data_fim') ?? date('Y-m-d') }}">
                        <label for="data_fim" class="active">Data Final</label>
                    </div>
                    <div class="col s12 m4 center-align" style="margin-top: 20px;">
                        <button type="submit" class="btn blue waves-effect">
                            <i class="material-icons left">search</i> Filtrar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if(isset($colheitas) && $colheitas->count() > 0)
    <div class="card">
        <div class="card-content">
            <span class="card-title">Resumo do Período</span>
            <table class="highlight">
                <thead>
                    <tr>
                        <th>Cultivar</th>
                        <th class="center">Total Sacas</th>
                        <th class="center">Total Bags</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($resumo as $item)
                    <tr>
                        <td>{{ $item->cultivar_nome }}</td>
                        <td class="center">{{ $item->total_sacas }}</td>
                        <td class="center">{{ $item->total_bags }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-action right-align">
            <a href="{{ route('colheitas.pdf.periodo', request()->all()) }}" target="_blank" class="btn red darken-2">
                <i class="material-icons left">picture_as_pdf</i> Gerar PDF do Período
            </a>
        </div>
    </div>
    @elseif(request('data_inicio'))
        <div class="chip red lighten-4 red-text">Nenhum lançamento encontrado para este período.</div>
    @endif
</div>
@endsection
