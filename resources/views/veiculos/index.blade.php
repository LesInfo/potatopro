
@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="blue-text text-darken-4">Frota de Veículos</h4>

    {{-- 1. SEÇÃO DE FILTRO --}}
    <div class="card-panel grey lighten-5">
        <form method="GET" action="{{ route('veiculos.main') }}">
            <div class="row" style="margin-bottom: 0;">
                <div class="input-field col s12 m9">
                    <i class="material-icons prefix">search</i>
                    <input type="text" name="busca" id="busca" value="{{ request('busca') }}">
                    <label for="busca">Pesquisar por Placa, Modelo ou Proprietário...</label>
                </div>
                <div class="input-field col s12 m3">
                    <button type="submit" class="btn blue darken-2 waves-effect full-width">Filtrar</button>
                </div>
            </div>
        </form>
    </div>

    {{-- 2. LISTAGEM PADRONIZADA (Estilo Cultivar) --}}
    <ul class="collection with-header">
        @forelse($veiculos as $v)
        <li class="collection-item avatar">
            {{-- Ícone do caminhão: Azul se ativo, cinza se inativo --}}
            <i class="material-icons circle {{ $v->status ? 'blue' : 'grey' }}">local_shipping</i>
            
            <span class="title">
            {{ $v->marca }} {{ $v->modelo }}<strong><br>Placa:</strong>{{ $v->placa }}
            </span>
            <p>
                <strong>Proprietário:</strong> {{ $v->funcionario->nome ?? 'N/A' }} <br>
                <strong>Tipo:</strong> {{ $v->tipo_veiculo }} | <strong>Capacidade:</strong> {{ number_format($v->capacidade_kg, 0, ',', '.') }} kg
            </p>
          
        
            {{-- Ações no canto direito --}}
            <div class="secondary-content">
                <a href="javascript:void(0)" 
                   onclick="abrirModalAcoes('{{ $v->id }}', '{{ $v->placa }}')" 
                   class="btn-floating btn-small orange waves-effect waves-light">
                    <i class="material-icons">settings</i>
                </a>
            </div>
        </li>
        @empty
            <li class="collection-item center-align grey-text">Nenhum veículo encontrado.</li>
        @endforelse
    </ul>

    {{-- Botão Flutuante de Adicionar --}}
    <div class="fixed-action-btn">
        <a href="#modalCadastroVeiculo" class="btn-floating btn-large green modal-trigger waves-effect waves-light">
            <i class="material-icons">add</i>
        </a>
    </div>
</div>


@include('veiculos.modal')
@include('veiculos.modal_acoes')

@endsection