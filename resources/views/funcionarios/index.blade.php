<h4>Funcionários</h4>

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
            <input type="text" id="busca-funcionario" placeholder="Pesquisar funcionário por nome ou CPF..." style="color: grey">
        </div>
    </div>
</div>

<ul class="collection">
    @foreach($funcionarios as $item)
    <li class="collection-item avatar item-hover-effect item-funcionario {{ $item->status == 0 ? 'grey lighten-4' : '' }}"
        data-nome="{{ strtolower($item->nome) }}"
        data-cpf="{{ $item->cpf }}" {{-- Importante para a busca por CPF --}}
        data-status="{{ $item->status }}"
        style="padding: 0; position: relative; cursor: pointer; color:rgb(8, 8, 90); {{ $item->status == 0 ? 'opacity: 0.6;' : '' }}">

        <a href="#modal-editar-funcionario"
               class="modal-trigger btn-editar item-link-clean"
               data-id="{{ $item->id }}"
               data-nome="{{ $item->nome }}"
               data-cpf="{{ $item->cpf }}"
               data-rg="{{ $item->rg }}"

               data-foto="{{ $item->foto ?? 'teste.png' }}">

        <img src="{{ asset('images/funcionarios/' . ($item->foto ?? 'default-user.png')) }}" alt="{{ $item->nome }}" class="circle">

        <span class="title"><b>{{ $item->nome }}</b></span>
        <p>CPF: {{ $item->cpf }} | RG: {{ $item->rg }}<br>
           <small class="grey-text">Cadastrado em: {{ \Carbon\Carbon::parse($item->datacad)->format('d/m/Y') }}</small>
        </p>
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
    <a href="#modal-editar-funcionario"
        class="btn-floating btn-large waves-effect waves-light blue modal-trigger btn-incluir-funcionario"
        data-url="{{ route('funcionarios.store') }}"> {{-- O PHP gera a URL aqui --}}
        <i class="material-icons">add</i>
    </a>
</div>

<div id="modal-editar-funcionario" class="modal modal-fixed-footer">
    <div class="modal-content">
        <h5 class="blue-text text-darken-2">
            <i class="material-icons left" id="modal-icon-func">person_add</i>
            <span id="modal-title"></span>

        </h5>

        <form id="formGerenciarFuncionario" method="POST" enctype="multipart/form-data">
            @csrf
            <div id="method_container"></div>

            <div class="row">

                <div class="input-field col s12 m6">
                    <input id="edit_nome" name="nome" type="text" required>
                    <label for="edit_nome">Nome Completo</label>
                </div>
                <div class="input-field col s12 m6">
                    <input id="edit_datacad" name="datacad" type="text" readonly>
                    <label for="edit_datacad">Data de Cadastro</label>
                </div>


                <div class="input-field col s12 m6">
                    <input id="edit_cpf" name="cpf" type="text" maxlength="14" required>
                    <label for="edit_cpf">CPF</label>
                    <span id="helper-cpf" class="helper-text" data-error="CPF Inválido" data-success="CPF Válido"></span>
                </div>


                <div class="input-field col s12 m6">
                    <input id="edit_rg" name="rg" type="text" class="validate">
                    <label for="edit_rg">RG</label>
                </div>
                <div class="file-field input-field col s12">
                    <div class="btn blue darken-1">
                        <span>Foto</span>
                        <input type="file" name="foto">
                    </div>
                    <div class="file-path-wrapper">
                        <input id="edit_foto_path" class="file-path validate" type="text" placeholder="Selecione uma foto">
                    </div>
                </div>
            </div>
        </form>
    </div>
    <div class="modal-footer">
        <button class="modal-close btn-flat red-text">Cancelar</button>
        <button type="submit" form="formGerenciarFuncionario" class="btn green">Salvar</button>
    </div>
</div>


<div id="modal-acoes" class="modal" style="max-width: 450px; border-radius: 10px;">
    <div class="modal-content center-align">
        <h4>Confirmação</h4>
        <p>O que deseja fazer com o funcionário <b id="nome-item-modal" class="orange-text"></b>?</p>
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

<!--
<div id="modal-acoes" class="modal">
    <div class="modal-content">
        <h4>Confirmação de Ação</h4>
        <p>Funcionário: <b id="nome-item-modal"></b></p>
    </div>
    <div class="modal-footer">
        <form id="form-confirmar-inativar" method="POST" style="display:inline;">
            @csrf
            @method('PUT')
            <button type="submit" class="btn orange">Inativar</button>
        </form>

        <form id="form-confirmar-excluir" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn red">Excluir</button>
        </form>
    </div>
</div>
-->

@if ($errors->has('cpf'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            M.toast({
                html: '{{ $errors->first('cpf') }}',
                classes: 'orange darken-4 rounded'
            });
        });
    </script>
@endif

{{--
<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>

--}}
<script src="{{ asset('js/modules/funcionario.js') }}"></script>
