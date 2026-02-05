@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="blue-text text-darken-4"><i class="material-icons left">local_shipping</i> Frota de Veículos</h4>

    {{-- Seção de Filtro --}}
    <div class="card-panel grey lighten-5">
        <form method="GET" action="{{ route('veiculos.main') }}">
            <div class="row" style="margin-bottom: 0;">
                <div class="input-field col s12 m8">
                    <i class="material-icons prefix">search</i>
                    <input type="text" name="busca" id="busca" value="{{ request('busca') }}">
                    <label for="busca">Pesquisar por Placa, Modelo ou Proprietário...</label>
                </div>
                <div class="input-field col s12 m4">
                    <button type="submit" class="btn blue darken-2 waves-effect">Filtrar</button>
                    <a href="#modalCadastroVeiculo" class="btn green waves-effect modal-trigger">Novo Veículo</a>
                </div>
            </div>
        </form>
    </div>

    {{-- Tabela Horizontal --}}
    <div class="card-panel" style="padding: 0;">
        <table class="highlight centered responsive-table">
            <thead class="blue darken-2 white-text">
                <tr>
                    <th>Status</th>
                    <th>Placa</th>
                    <th>Marca/Modelo</th>
                    <th>Proprietário</th>
                    <th>Tipo</th>
                    <th>Capacidade</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($veiculos as $v)
                <tr>
                    <td>
                        <i class="material-icons {{ $v->status ? 'green-text' : 'red-text' }}">
                            {{ $v->status ? 'check_circle' : 'cancel' }}
                        </i>
                    </td>
                <!--    <td>
                        @if($v->funcionario)
                            {{ $v->funcionario->nome }} 
                        @else
                            <span class="red-text">ID {{ $v->funcionario_id }} sem correspondente</span>
                        @endif
                    </td>-->
                    <td><b>{{ $v->placa }}</b></td>
                    <td>{{ $v->marca }} {{ $v->modelo }}</td>
                    <td>{{ $v->funcionario->nome ?? 'N/A' }}</td>
                    <td>{{ $v->tipo_veiculo }}</td>
                    <td>{{ number_format($v->capacidade_kg, 0, ',', '.') }} kg</td>
                    <td>
                        <button onclick="abrirModalAcoes('{{ $v->id }}', '{{ $v->placa }}')" 
                                class="btn-floating btn-small orange waves-effect waves-light">
                            <i class="material-icons">settings</i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="center-align grey-text">Nenhum veículo encontrado.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modais Externos --}}
@include('veiculos.modal')
@include('veiculos.modal_acoes')

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        M.Modal.init(document.querySelectorAll('.modal'));
    });

    function abrirModalAcoes(id, placa) {
        document.getElementById('placa-item-modal').innerText = placa;
        
        // Ajusta as rotas para o seu Controller
        document.getElementById('form-inativar').action = "/veiculos/" + id + "/inativar";
        document.getElementById('form-excluir').action = "/veiculos/" + id;

        var instance = M.Modal.getInstance(document.getElementById('modalAcoesVeiculo'));
        instance.open();
    }
</script>
@endsection