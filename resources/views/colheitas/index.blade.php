@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Gerenciar Lançamentos de Colheita</h4>

    {{-- 1. SEÇÃO DE FILTRO E RESUMO --}}
    <div class="row card-panel grey lighten-5">
        <form method="GET" action="{{ route('colheitas.main') }}" id="form-filtro" class="col s12 m6">
            <div class="input-field">
                <i class="material-icons prefix">calendar_today</i>
                <input type="date" name="data_filtro" id="data_filtro" value="{{ $dataFiltro }}" onchange="this.form.submit()">
                <label for="data_filtro" class="active">Data de Referência</label>
            </div>  
            
           
        </form>

        <div class="col s12 m6 right-align">
            <h6 class="blue-text text-darken-2"><strong>Total Sacas:</strong> {{ $totalSacasDia }}</h6>
            <h6 class="green-text text-darken-2"><strong>Total Valor:</strong> R$ {{ number_format($totalValorDia, 2, ',', '.') }}</h6>
        </div>

        <div class="row" style="margin-top: 15px; margin-bottom: 0;">
            <div class="col s12 right-align">
            <!--    <a href="{{ route('colheitas.conferir') }}" class="btn blue waves-effect waves-light" style="margin-right: 10px;">
                    <i class="material-icons left">assignment</i> Fechar Dia
                </a>-->

              <!--  <a href="{{ route('colheitas.pdf') }}" target="_blank" class="btn red darken-2 waves-effect waves-light">
                    <i class="material-icons left">picture_as_pdf</i> Gerar PDF
                </a>-->

                
            </div>
        </div>

    </div>

    {{-- 2. TABELA DE REGISTROS --}}

    <ul class="collection">
        @foreach($colheitas as $item)
            <li class="collection-item avatar">
                {{-- Mostra a foto do funcionário se existir, senão uma padrão --}}
                <img src="{{ asset('storage/' . ($item->funcionario->foto ?? 'sem-foto.png')) }}" alt="" class="circle">

                <span class="title"><strong>{{ $item->funcionario->nome ?? 'Funcionário não encontrado' }}</strong></span>
                <p>

                    <strong>Cultivar:</strong> {{ $item->cultivar->nome ?? 'N/A' }} <br>
                    <strong>Produção:</strong> {{ $item->qtde_sacas }} sacas ({{ $item->qtde_total_bags }} Bags + {{ $item->total_sacas_sobra }} sobra) <br>
                    <small class="grey-text">Horário: {{ $item->hora_inicial }} às {{ $item->hora_final }}</small>
                </p>

                {{-- Botão de Excluir --}}
                <a href="#modal-acoes"
                   class="secondary-content modal-trigger btn-preparar-modal"
                   data-id="{{ $item->id }}"
                   data-nome="{{ $item->funcionario->nome ?? '' }}">
                    <i class="material-icons red-text">delete</i>
                </a>
            </li>
        @endforeach
    </ul>
    <div class="fixed-bottom-menu">
        <a href="#modalLancamento"
            class="btn-floating btn-large waves-effect waves-light green modal-trigger btn-incluir-colheita"
            data-url="{{ route('colheitas.store') }}">
            <i class="material-icons">add</i>
        </a>
    </div>


</div>

<div id="modal-acoes" class="modal" style="max-width: 450px; border-radius: 10px;">
    <div class="modal-content center-align">
        <h4>Confirmação</h4>
        <p>O que fazer com o lançamento do funcionário <b id="nome-item-modal" class="orange-text"></b>?</p>
        <p class="grey-text" style="font-size: 0.9rem;">
            <b>Inativar:</b> O item some da lista principal mas permanece no banco.<br>
            <b>Excluir:</b> O item e sua imagem serão apagados permanentemente.
        </p>
    </div>
    <div class="modal-footer" style="display: flex; justify-content: center; gap: 10px; padding-bottom: 20px;">

        <form id="form-confirmar-inativar" method="POST">
            @csrf
            @method('PUT')
            <button type="submit" class="btn green waves-effect">Inativar</button>
        </form>

        <form id="form-confirmar-excluir" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn red waves-effect">Excluir</button>
        </form>

        <a href="#!" class="modal-close btn grey waves-effect">Cancelar</a>
    </div>
</div>

     {{-- Modal confirmação para EXCLUIR--}}

    {{-- Include do Modal externo--}}
    @include('lancamentos.modal')
</div>
@endsection

@section('scripts')
    {{-- Garante que o arquivo de cálculos seja carregado --}}
    <script src="{{ asset('js/modules/lancamento.js') }}"></script>
@endsection
