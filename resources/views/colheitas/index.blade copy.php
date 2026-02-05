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
            <a class="waves-effect waves-light btn green modal-trigger" href="#modalLancamento">
                <i class="material-icons left">add</i>Novo Lançamento
            </a>
        </div>
    </div>

    {{-- 2. TABELA DE REGISTROS --}}
    <table class="highlight centered responsive-table card">
        <thead class="green darken-3 white-text">
            <tr>
                <th>Funcionário</th>
                <th>Localidade</th>
                <th>Início/Fim</th>
                <th>Sacas</th>
                <th>Bags (Sobra)</th>
                <th>Total (R$)</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse($lancamentos as $l)
            {{-- Dentro do @foreach --}}
            <tr class="linha-editavel" data-json="{{ json_encode($l) }}">

                <td>{{ $l->funcionario->nome ?? 'N/A' }}</td>
                <td>{{ $l->localidade->descricao ?? 'N/A' }}</td>
                <td>{{ $l->hora_inicial }} - {{ $l->hora_final }} ({{ $l->total_tempo }})</td>
                <td>{{ $l->qtde_sacas }}</td>
                <td>{{ $l->qtde_total_bags }} ({{ $l->total_sacas_sobra }})</td>
                <td><strong>R$ {{ number_format($l->valor_total_sacas, 2, ',', '.') }}</strong></td>
                <td class="btn-delete-area center-align">
                    <a class="btn-floating btn-small red waves-effect modal-trigger btn-confirm-delete"
                       href="#modalConfirmDelete"
                       data-id="{{ $l->id }}">
                        <i class="material-icons">delete</i>
                    </a>
                </td>


            </tr>
            @empty
            <tr>
                <td colspan="6" class="center-align grey-text">Nenhum lançamento encontrado para esta data.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

     {{-- Modal confirmação para EXCLUIR--}}

    <div id="modalConfirmDelete" class="modal" style="width: 350px; border-radius: 10px;">
        <form id="formDeleteDefinitivo" method="POST">
            @csrf
            @method('DELETE')
            <div class="modal-content center-align">
                <i class="material-icons large red-text">warning</i>
                <h5 style="margin-top:0">Excluir Registro?</h5>
                <p>Esta ação apagará o lançamento permanentemente do banco de dados.</p>
            </div>
            <div class="modal-footer" style="display: flex; justify-content: center; gap: 10px; padding-bottom: 20px;">
                <button type="submit" class="btn red waves-effect waves-light">Sim, Excluir</button>
                <a href="#!" class="modal-close btn-flat grey lighten-3">Cancelar</a>
            </div>
        </form>
    </div>

    {{-- Include do Modal externo--}}
    @include('lancamentos.modal')
</div>
@endsection

@section('scripts')
    {{-- Garante que o arquivo de cálculos seja carregado --}}
    <script src="{{ asset('js/modules/lancamento.js') }}"></script>
@endsection
