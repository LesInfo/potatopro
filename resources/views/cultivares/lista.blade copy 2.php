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
            <input type="text" id="busca-cultivar" class="autocomplete" placeholder="Pesquisar variedade...">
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
               onclick="prepararEdicao('{{ $item->id }}', '{{ $item->codref }}', '{{ $item->nome }}', '{{ $item->descricao }}')"
               data-ref="{{ $item->codref }}"
               data-nome="{{ $item->nome }}"
               data-descricao="{{ $item->descricao }}">

                <img src="{{ asset('images/variedades/' . ($item->imagem ?? 'bolinha.jpg')) }}" alt="{{ $item->nome }}" class="circle">

                <span class="title"><b>{{ $item->nome }}</b> ({{ $item->codref }})</span>
                <p>{{ Str::limit($item->descricao, 80) }}</p>
            </a>


            <a href="#modal-inativar"
   class="secondary-content modal-trigger"
   onclick="prepararAcoes('{{ $item->id }}')">
    <i class="material-icons red-text">delete</i>
</a>
        </li>
    @endforeach
</ul>




    <!-- Exemplo da nova linha com as devidas modificações: sem botoes Editar e Excluir, mas com icone de lixeira
    a direita pra exluir / ou marcar como inativo o item, toda area da linha se tornou clicável para
 que ao clicar neste item, ele seja editado

        <li class="collection-item avatar" style="padding-right: 50px; position: relative; cursor: pointer;">

            <a href="#modal-editar-cultivar"
               style="color: inherit; display: block;"
               class="primary-content modal-trigger btn-editar"
               data-ref="A123"
               data-nome="Batata bolinha"
               data-descricao="Casca e polpa branca/amarela. Ótima para assar ou conservar em conserva.">

               <img src="/images/variedades/bolinha.jpg" alt="" class="circle">
                <span class="title" style="font-weight: bold;">Batata bolinha. Ex:2</span>
                <p><i>Casca e polpa branca/amarela. Ótima para assar ou conservar em conserva.</p>



            </a>


            <a href="#!"
               data-target="modal-inativar"
               class="secondary-content modal-trigger delete-btn-action"
               data-delete-id="registro-123"
               style="top: 20px; right: 20px;">
                <i class="material-icons red-text">delete</i>
            </a>
        </li>


        <li class="collection-item avatar" style="padding-right: 50px; position: relative; cursor: pointer;">

            <a href="#modal-editar-cultivar" style="color: inherit; display: block;">
                <img src="/images/variedades/asterix.jpg" alt="" class="circle">
                <span class="title" style="font-weight: bold;">Batata bolinha. Ex:2</span>
                <p>Pequenas, casca e polpa branca/amarela. Ótima para assar ou conservar em conserva.</p>
            </a>

            <a href="#!"
               data-target="modal-inativar"
               class="secondary-content modal-trigger delete-btn-action"
               data-delete-id="registro-123"
               style="top: 20px; right: 20px;">
                <i class="material-icons red-text">delete</i>
            </a>
        </li>

        <li class="collection-item avatar" style="padding-right: 50px; position: relative; cursor: pointer;">

            <a href="#modal-editar-cultivar" style="color: inherit; display: block;">
                <img src="/images/variedades/asterix.jpg" alt="" class="circle">
                <span class="title" style="font-weight: bold;">Batata bolinha. Ex:2</span>
                <p>Pequenas, casca e polpa branca/amarela. Ótima para assar ou conservar em conserva.</p>
            </a>

            <a href="#!"
               data-target="modal-inativar"
               class="secondary-content modal-trigger delete-btn-action"
               data-delete-id="registro-123"
               style="top: 20px; right: 20px;">
                <i class="material-icons red-text">delete</i>
            </a>
        </li>

        <li class="collection-item avatar" style="padding-right: 50px; position: relative; cursor: pointer;">

            <a href="#modal-editar-cultivar" style="color: inherit; display: block;">
                <img src="/images/variedades/asterix.jpg" alt="" class="circle">
                <span class="title" style="font-weight: bold;">Batata bolinha. Ex:2</span>
                <p>Pequenas, casca e polpa branca/amarela. Ótima para assar ou conservar em conserva.</p>
            </a>

            <a href="#!"
               data-target="modal-inativar"
               class="secondary-content modal-trigger delete-btn-action"
               data-delete-id="registro-123"
               style="top: 20px; right: 20px;">
                <i class="material-icons red-text">delete</i>
            </a>
        </li>

        <li class="collection-item avatar" style="padding-right: 50px; position: relative; cursor: pointer;">

            <a href="#modal-editar-cultivar" style="color: inherit; display: block;">
                <img src="/images/variedades/asterix.jpg" alt="" class="circle">
                <span class="title" style="font-weight: bold;">Batata bolinha. Ex:2</span>
                <p>Pequenas, casca e polpa branca/amarela. Ótima para assar ou conservar em conserva.</p>
            </a>

            <a href="#!"
               data-target="modal-inativar"
               class="secondary-content modal-trigger delete-btn-action"
               data-delete-id="registro-123"
               style="top: 20px; right: 20px;">
                <i class="material-icons red-text">delete</i>
            </a>
        </li>

        <li class="collection-item avatar" style="padding-right: 50px; position: relative; cursor: pointer;">

            <a href="#modal-editar-cultivar" style="color: inherit; display: block;">
                <img src="/images/variedades/asterix.jpg" alt="" class="circle">
                <span class="title" style="font-weight: bold;">Batata bolinha. Ex:2</span>
                <p>Pequenas, casca e polpa branca/amarela. Ótima para assar ou conservar em conserva.</p>
            </a>

            <a href="#!"
               data-target="modal-inativar"
               class="secondary-content modal-trigger delete-btn-action"
               data-delete-id="registro-123"
               style="top: 20px; right: 20px;">
                <i class="material-icons red-text">delete</i>
            </a>
        </li>

        <li class="collection-item avatar" style="padding-right: 50px; position: relative; cursor: pointer;">

            <a href="#modal-editar-cultivar" style="color: inherit; display: block;">
                <img src="/images/variedades/asterix.jpg" alt="" class="circle">
                <span class="title" style="font-weight: bold;">Batata bolinha. Ex:2</span>
                <p>Pequenas, casca e polpa branca/amarela. Ótima para assar ou conservar em conserva.</p>
            </a>

            <a href="#!"
               data-target="modal-inativar"
               class="secondary-content modal-trigger delete-btn-action"
               data-delete-id="registro-123"
               style="top: 20px; right: 20px;">
                <i class="material-icons red-text">delete</i>
            </a>
        </li>

    </ul>

    href="{{ route('home.home') }}"><i class="material-icons">add</i> -->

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
            <form id="formGerenciarCultivar" method="POST" action="" enctype="multipart/form-data">
                @csrf
                <div id="method_container"></div>

                <div class="input-field col s12">
                    <input id="edit_codref" name="codref" type="text" class="validate" required>
                    <label for="edit_codref">Código de Referência (Codref)</label>
                </div>

                <div class="input-field col s12">
                    <input id="edit_nome" name="nome" type="text" class="validate" required>
                    <label for="edit_nome">Nome</label>
                </div>

                <div class="input-field col s12">
                    <textarea id="edit_descricao" name="descricao" class="materialize-textarea"></textarea>
                    <label for="edit_descricao">Descrição</label>
                </div>

                <div class="file-field input-field col s12">
                    <div class="btn blue">
                        <span>Foto</span>
                        <input type="file" name="imagem">
                    </div>
                    <div class="file-path-wrapper">
                        <input class="file-path validate" type="text" placeholder="Selecione a imagem">
                    </div>
                </div>

            </form>
        </div>
    </div>

    <div class="modal-footer">
        <button class="modal-close waves-effect waves-light btn-flat red-text">Cancelar</button>
        <button type="submit" form="formGerenciarCultivar" class="waves-effect waves-light btn green">
            Confirmar e Salvar
        </button>


    </div>



</div>



                 <div id="modal-inativar" class="modal" style="max-width: 450px; border-radius: 12px;">
                <div class="modal-content center-align">
                    <h4 class="orange-text" style="margin-top: 0;">Confirmação</h4>

                    <p>Ao clicar em "Inativar", o item permanecerá no banco de dados, mas não mais visível.</p>
                    <p>A0 clicar em "Excluir", o item será excluído do banco de dados</p>
                    <p>A0 clicar em "Cancelar", aborta a operação</p>

                    <div style="display: flex; justify-content: space-around; align-items: flex-start; margin-top: 30px;">


                        <form id="formInativar" method="POST" style="flex: 1;">
                            @csrf
                            @method('PUT')
                            <button id="btn-sim-inativar" type="submit" class="btn-flat orange waves-effect">
                                <i class="material-icons"></i>Inativar

                            </button>
                        </form>

                        <form id="formExcluir" method="POST" style="flex: 1;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-flat red waves-effect">
                                <i class="material-icons"></i>Excluir
                            </button>
                        </form>

                        <div style="flex: 1;">
                            <button class="modal-close btn-flat green waves-effect">
                                <i class="material-icons"></i>Cancelar
                            </button>
                        </div>

                    </div>
                </div>
            </div>


            </div>
        </div>


</div>



<script>
    function prepararCadastro() {
        const form = document.getElementById('formGerenciarCultivar');
        if (form) {
            // Agora, como está no .blade.php, o Laravel vai transformar
            // isso em http://localhost:8000/cultivares/store automaticamente
            form.action = "{{ route('cultivares.store') }}";
            form.reset();

            const container = document.getElementById('method_container');
            if (container) container.innerHTML = '';

            console.log("Action configurado para: " + form.action);
        }
    }


    </script>



<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
<script src="/js/app.js"></script>
