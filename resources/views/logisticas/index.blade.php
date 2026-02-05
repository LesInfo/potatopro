@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="blue-text text-darken-4"><i class="material-icons left">assignment</i> Movimentação de Logística</h4>

    
    {{-- Seção de Filtro e Busca --}}
    <div class="card-panel grey lighten-5">
        <form method="GET" action="{{ route('logisticas.main') }}">
            <div class="row" style="margin-bottom: 0;">
                <div class="input-field col s12 m8">
                    <i class="material-icons prefix">search</i>
                    <input type="text" name="busca" id="busca" value="{{ request('busca') }}">
                    <label for="busca">Buscar por Placa ou Destino...</label>
                </div>
                <div class="input-field col s12 m4">
                    <button type="submit" class="btn blue darken-2 waves-effect">Filtrar</button>
                    <a href="#modalCadastroLogistica" class="btn green waves-effect modal-trigger">Nova Saída</a>
                </div>
            </div>
        </form>
    </div>

    {{-- Lista Vertical (Collection Style) --}}
    <ul class="collection with-header shadow-soft">
        <li class="collection-header blue darken-2">
            <h6 class="white-text">Registros de Viagens</h6>
        </li>

        
        @forelse($entregas as $log)
        <li class="collection-item avatar">
            {{-- Ícone de Status da Entrega --}}
            @if($log->data_chegada)
                <i class="material-icons circle green">check</i>
            @else
                <i class="material-icons circle orange">local_shipping</i>
            @endif

            <div class="row" style="margin-bottom: 0;">
                <div class="col s12 m4">
                    <span class="title"><b>Veículo:</b> {{ $log->veiculo->placa ?? 'N/A' }}</span>
                    <p class="grey-text text-darken-1">
                        <b>Modelo:</b> {{ $log->veiculo->modelo ?? 'N/A' }} <br>
                        <b>Motorista:</b> {{ $log->veiculo->funcionario->nome ?? 'N/A' }}
                    </p>
                </div>

                <div class="col s12 m4">
                    <p>
                        <b>Destino:</b> {{ $log->destino }} <br>
                        <b>Peso Carga:</b> {{ number_format($log->peso_carga, 0, ',', '.') }} kg <br>
                        <b>Saída:</b> {{ date('d/m/Y', strtotime($log->data_saida)) }}
                    </p>
                </div>

                <div class="col s12 m3">
                    <p>
                        <b>Status:</b> 
                        <span class="{{ $log->data_chegada ? 'green-text' : 'orange-text' }} font-weight-bold">
                            {{ $log->data_chegada ? 'Concluída' : 'Em Trânsito' }}
                        </span><br>
                        @if($log->data_chegada)
                            <b>Chegada:</b> {{ date('d/m/Y', strtotime($log->data_chegada)) }}
                        @endif
                    </p>
                </div>

                <td>
                    @if(!$log->data_chegada)
                        <form action="{{ route('logisticas.checkin', $log->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-small yellow darken-3 pulse">
                                <i class="material-icons left">local_shipping</i> Em Trânsito
                            </button>
                        </form>
                    @else
                        <span class="green-text text-darken-2" style="font-weight: bold;">
                            <i class="material-icons left">check_circle</i> Entregue em {{ $log->data_chegada->format('d/m') }}
                        </span>
                    @endif
                </td>

                {{-- Botão de Ações --}}
                <div class="col s12 m1 right-align">
                    <button onclick="abrirModalAcoes('{{ $log->id }}')" class="btn-flat waves-effect">
                        <i class="material-icons orange-text">edit</i>
                    </button>
                </div>
            </div>
        </li>
        @empty
        <li class="collection-item center-align grey-text">Nenhuma movimentação encontrada.</li>
        @endforelse
    </ul>
</div>

{{-- Modais Externas --}}
@include('logisticas.modal')

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        M.Modal.init(document.querySelectorAll('.modal'));
        M.FormSelect.init(document.querySelectorAll('select'));
    });
</script>
@endsection