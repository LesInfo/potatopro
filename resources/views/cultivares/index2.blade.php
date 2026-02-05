@extends('layouts.app')

@section('content')

<h4>Variedades</h4>
<div class="row" style="margin-top: 10px;">
    <div class="col s12 m6">
        <div class="switch" style="margin-top: 25px;">
            <label>
                Ativos
                <input type="checkbox" id="toggle-inativos" {{ request('incluir_inativos') ? 'checked' : '' }}>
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
        data-descricao="{{ $item->descricao }}">

         <img src="{{ asset('images/variedades/' . ($item->imagem ?? 'bolinha.jpg')) }}" alt="{{ $item->nome }}" class="circle">

         <span class="title"><b>{{ $item->nome }}</b> ({{ $item->codref }})</span>
         <p>{{ Str::limit($item->descricao, 80) }}</p>
     </a>


            <a href="#modal-acoes"
                  class="secondary-content modal-trigger btn-preparar-modal"
                 data-id="{{ $item->id }}"
                 data-nome="{{ $item->nome }}">
                <i class="material-icons red-text">delete</i>
           </a>


        </li>
    @endforeach
</ul>


    <div class="fixed-bottom-menu">
        <a href="#modal-editar-cultivar"
           class="modal-trigger btn-floating btn-large waves-effect waves-light blue"
           onclick="prepararCadastro()">
           <i class="material-icons">add</i>
        </a>
    </div>


</div>

<div id="modal-editar-cultivar" class="modal modal-fixed-footer">
    <div class="modal-content">
        <h5 class="blue-text text-darken-2">
            <i class="material-icons left" id="modal-icon">edit</i>
            <span id="modal-title">Editar Cultivar</span>
        </h5>

        <div class="row">

            <form id="formCultivar" method="POST" enctype="multipart/form-data">
                @csrf
                <div id="method_container"></div>

                <div class="row">
                    <div class="input-field col s12">
                        <input id="edit_codref" name="codref" type="text" class="validate">
                        <label for="edit_codref">Código de Referência</label>
                    </div>
                    <div class="input-field col s12">
                        <input id="edit_nome" name="nome" type="text" class="validate">
                        <label for="edit_nome">Nome da Cultivar</label>
                    </div>
                    <div class="input-field col s12">
                        <input id="edit_descricao" name="descricao" type="text" class="validate">
                        <label for="edit_descricao">Descrição</label>
                    </div>
                    <div class="file-field input-field col s12">
                        <div class="btn">
                            <span>Imagem</span>
                            <input type="file" name="imagem">
                        </div>
                        <div class="file-path-wrapper">
                            <input id="edit_imagem_path" class="file-path validate" type="text">
                        </div>
                    </div>
                </div>

            </form>

        </div>
    </div>

    <div class="modal-footer">
        <button class="modal-close waves-effect waves-light btn-flat red-text">Cancelar</button>
        <button type="submit" form="formCultivar" class="waves-effect waves-light btn green">
            Confirmar e Salvar
        </button>


    </div>



</div>

<div id="modal-acoes" class="modal" style="max-width: 450px; border-radius: 10px;">
    <div class="modal-content center-align">
        <h4>Confirmação</h4>
        <p>O que deseja fazer com a cultivar <b id="nome-item-modal" class="orange-text"></b>?</p>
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

@endsection

<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
<script src="{{ asset('js/modules/cultivar.js') }}"></script>


