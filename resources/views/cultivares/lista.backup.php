<h4>Variedades</h4>

<div class="row" style="margin-top: 10px;">
    <div class="col s12 m6">
        <div class="switch" style="margin-top: 25px;">
            <label>
                Ativos
                <input type="checkbox"
                       id="toggle-inativos"
                       {{ request('incluir_inativos') ? 'checked' : '' }}>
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
            <input type="text"
                   id="busca-cultivar"
                   placeholder="Pesquisar variedade..."
                   style="color: grey">
        </div>
    </div>
</div>

<ul class="collection">
@foreach($cultivares as $item)
    <li class="collection-item avatar item-hover-effect item-batata
        {{ $item->status == 0 ? 'grey lighten-4' : '' }}"
        data-nome="{{ strtolower($item->nome) }}"
        style="padding: 0; position: relative; cursor: pointer;
               {{ $item->status == 0 ? 'opacity: 0.6;' : '' }}">

        {{-- LINK EDITAR --}}
        <a href="#modal-editar-cultivar"
           class="modal-trigger item-link-clean btn-editar"
           data-id="{{ $item->id }}"
           data-codref="{{ $item->codref }}"
           data-nome="{{ $item->nome }}"
           data-descricao="{{ $item->descricao }}">

            <img src="{{ asset('images/variedades/' . ($item->imagem ?? 'bolinha.jpg')) }}"
                 alt="{{ $item->nome }}"
                 class="circle">

            <span class="title">
                <b>{{ $item->nome }}</b> ({{ $item->codref }})
            </span>

            <p>{{ Str::limit($item->descricao, 80) }}</p>
        </a>

        {{-- LIXEIRA --}}
        <a href="#modal-inativar"
           class="secondary-content modal-trigger delete-btn-action"
           data-delete-id="{{ $item->id }}">
            <i class="material-icons red-text">delete</i>
        </a>

    </li>
@endforeach
</ul>

{{-- BOTÃO FLUTUANTE --}}
<div class="fixed-bottom-menu">
    <a href="#modal-editar-cultivar"
       class="modal-trigger btn-floating btn-large waves-effect waves-light blue"
       onclick="prepararCadastro()">
        <i class="material-icons">add</i>
    </a>
</div>

{{-- MODAL EDITAR / CADASTRAR --}}
<div id="modal-editar-cultivar" class="modal modal-fixed-footer">
    <div class="modal-content">
        <h5 class="blue-text text-darken-2">
            <i class="material-icons left" id="modal-icon">edit</i>
            <span id="modal-title">Editar Cultivar</span>
        </h5>

        <form id="formGerenciarCultivar"
              method="POST"
              enctype="multipart/form-data">
            @csrf
            <div id="method_container"></div>

            <div class="input-field">
                <input id="edit_codref" name="codref" required>
                <label for="edit_codref">Código de Referência</label>
            </div>

            <div class="input-field">
                <input id="edit_nome" name="nome" required>
                <label for="edit_nome">Nome</label>
            </div>

            <div class="input-field">
                <textarea id="edit_descricao"
                          name="descricao"
                          class="materialize-textarea"></textarea>
                <label for="edit_descricao">Descrição</label>
            </div>

            <div class="file-field input-field">
                <div class="btn blue">
                    <span>Foto</span>
                    <input type="file" name="imagem">
                </div>
                <div class="file-path-wrapper">
                    <input class="file-path validate" type="text">
                </div>
            </div>
        </form>
    </div>

    <div class="modal-footer">
        <button class="modal-close btn-flat red-text">Cancelar</button>
        <button type="submit"
                form="formGerenciarCultivar"
                class="btn green">
            Salvar
        </button>
    </div>
</div>

{{-- MODAL INATIVAR / EXCLUIR --}}
<div id="modal-inativar" class="modal">
    <div class="modal-content">
        <h4>Confirmação</h4>
        <p><b>Inativar:</b
