@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="blue-text"><i class="material-icons left">analytics</i> Módulo Relatórios</h4>

    <div class="card">
        <div class="card-content">
            <span class="card-title">Configurar Filtro de Colheita</span>
            <p class="grey-text">Preencha apenas a "Data Inicial" para um relatório **Diário** ou ambas para um **Período**. </p>

            <form action="{{ route('relatorios.pdf') }}" method="GET" target="_blank">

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
                        <button type="submit" class="btn red darken-2 waves-effect">
                            <i class="material-icons left">picture_as_pdf</i> Gerar PDF
                        </button>
                    </div>
                    
                </div>
            </form>
        </div>
    </div>

   @endsection
