<h4>Variedades</h4>
<div class="row" style="margin-top: 10px;">
    <div class="col s12 m6">
        <div class="switch" style="margin-top: 25px;">
            <label>
                Ativos
    <input type="checkbox"
           id="toggle-inativos"
           {{ request('incluir_inativos') == '1' ? 'checked' : '' }}
           onchange="window.location.href='?incluir_inativos=' + (this.checked ? '1' : '0')">
    <span class="lever"></span>
    Mostrar Todos
            </label>
        </div>
    </div>
</div>

<div class="search-sticky-container blue lighten-5">
    <div class="row" style="margin-bottom: 0; padding: 10px 0;">
        <div class="input-field col s12 m8 offset-m2">
            <i class="material-icons prefix">search</i>
            <input type="text" id="busca-cultivar" class="autocomplete" placeholder="Pesquisar variedade..." style="color: grey">
        </div>
    </div>
</div>

<ul class="collection">
    @foreach($cultivares as $item)
    <li class="collection-item avatar item-hover-effect item-batata {{ $item->status == 0 ? 'grey lighten-4' : '' }}"
        data-nome="{{ strtolower($item->nome) }}"
        style="padding: 0; position: relative; cursor: pointer; {{ $item->status == 0 ? 'opacity: 0.6;' : '' }}">

        <a href="#modal-editar-cultivar"
           class="modal-trigger btn-editar item-link-clean"
           data-id="{{ $item->id }}"
           data-ref="{{ $item->codref }}"
           data-nome="{{ $item->nome }}"
           data-descricao="{{ $item->descricao }}"
           data-imagem="{{ $item->imagem ?? 'bolinha.jpg' }}">

            <img src="{{ asset('images/variedades/' . ($item->imagem ?? 'bolinha.jpg')) }}" alt="{{ $item->nome }}" class="circle">
            <span class="title"><b>{{ $item->nome }}</b> ({{ $item->codref }})</span>
            <p>{{ Str::limit($item->descricao, 80) }}</p>
        </a>

        <a href="#modal-acoes"
           class="secondary-content modal-trigger btn-preparar-modal"
           data-id="{{ $item->id }}"
           data-nome="{{ $item->nome }}"
           data-has-vinculo="{{ $item->colheitas_count > 0 ? 'true' : 'false' }}">
            <i class="material-icons red-text">delete</i>
        </a>
    </li>
    @endforeach
</ul>

<div class="fixed-bottom-menu">

    <a href="#modal-editar-cultivar"
        class="btn-floating btn-large waves-effect waves-light blue modal-trigger btn-incluir-cultivar"
        data-url="{{ route('cultivares.store') }}"> {{-- O PHP gera a URL aqui --}}
        <i class="material-icons">add</i>
    </a>
</div>


{{-- Abaixo da lista de cultivares --}}
@include('cultivares.modal')
@include('cultivares.modal_acoes') {{-- O modal de Inativar/Excluir --}}

@section('scripts')
<script src="{{ asset('js/modules/cultivar.js') }}"></script>
@endsection
