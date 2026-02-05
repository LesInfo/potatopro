
<h4>Localidades</h4>
<div class="row" style="margin-top: 10px;">
    <div class="col s12 m6">

        <div class="switch">
            <label>
                Ativos
                {{-- O ID deve ser 'toggle-inativos' --}}
                <input type="checkbox" id="toggle-inativos" {{ request()->has('incluir_inativos') ? 'checked' : '' }}>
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
            <input type="text" id="busca-localidade" class="autocomplete" placeholder="Pesquisar localidade..." style="color: grey">
        </div>
    </div>
</div>

<ul class="collection">
    @foreach($localidades as $item)

    <li class="collection-item avatar item-hover-effect item-batata {{ $item->status == 0 ? 'grey lighten-4' : '' }}"
            data-nome="{{ strtolower($item->municipio) }}"
            style="padding: 0; position: relative; cursor: pointer; {{ $item->status == 0 ? 'opacity: 0.6;' : '' }}">

                <a href="#modal-editar-localidade"

                   class="modal-trigger btn-editar-localidade item-link-clean"

                   data-id="{{ $item->id }}"
                   data-uf="{{ $item->uf }}"
                   data-mun="{{ $item->municipio }}"
                   data-desc="{{ $item->descricao }}">

                  <!-- data-imagem="{{ $item->imagem ?? 'bolinha.jpg' }}">

                    <img src="{{ asset('images/localidades/' . ($item->imagem ?? 'bolinha.jpg')) }}" alt="{{ $item->nome }}" class="circle">-->

                    <i class="material-icons circle blue">location_on</i>

                    <span class="title"><b>{{ $item->municipio }}</b> ({{$item->uf}})</span>
                    <p>{{ Str::limit($item->descricao, 80) }}</p>
                </a>


        <a href="#modal-acoes-localidade"
           class="secondary-content modal-trigger btn-preparar-modal"
           data-id="{{ $item->id }}"
           data-desc="{{ $item->descricao }}">
            <i class="material-icons red-text">delete</i>
        </a>
    </li>
    @endforeach
</ul>


<div class="fixed-bottom-menu">

    <a href="#modal-editar-localidade"
        class="btn-floating btn-large waves-effect waves-light blue modal-trigger btn-incluir-localidade"
        data-url="{{ route('localidades.store') }}"> {{-- O PHP gera a URL aqui --}}
        <i class="material-icons">add</i>
    </a>
</div>


<div id="modal-editar-localidade" class="modal modal-fixed-footer">
    <div class="modal-content">
        <h5 class="blue-text text-darken-2">
            <i class="material-icons left" id="modal-icon">location_on</i>
            <span id="modal-title">Gerenciar Localidade</span>
        </h5>

        <div class="row">

            <form id="formGerenciarLocalidade" method="POST">
                @csrf
                <div id="method_container"></div>

                <div class="input-field col s12 m4">
                    <select id="edit_uf" name="uf" required>
                        <option value="" disabled selected>Selecione</option>
                        <option value="AC">AC</option> <option value="AL">AL</option> <option value="AP">AP</option>
                        <option value="AM">AM</option> <option value="BA">BA</option> <option value="CE">CE</option>
                        <option value="DF">DF</option> <option value="ES">ES</option> <option value="GO">GO</option>
                        <option value="MA">MA</option> <option value="MT">MT</option> <option value="MS">MS</option>
                        <option value="MG">MG</option> <option value="PA">PA</option> <option value="PB">PB</option>
                        <option value="PR">PR</option> <option value="PE">PE</option> <option value="PI">PI</option>
                        <option value="RJ">RJ</option> <option value="RN">RN</option> <option value="RS">RS</option>
                        <option value="RO">RO</option> <option value="RR">RR</option> <option value="SC">SC</option>
                        <option value="SP">SP</option> <option value="SE">SE</option> <option value="TO">TO</option>
                    </select>
                    <label>UF</label>
                </div>

                <div class="input-field col s12 m8">
                    <select id="edit_municipio" name="municipio" required disabled>
                        <option value="" disabled selected>Selecione a UF primeiro</option>
                    </select>
                    <label>Município</label>
                </div>
                <div class="input-field col s12">
                    <textarea id="edit_descricao" name="descricao" class="materialize-textarea"></textarea>
                    <label for="edit_descricao">Descrição / Observações</label>
                </div>
            </form>
        </div>
    </div>
    <div class="modal-footer">
        <button class="modal-close waves-effect btn-flat red-text">Cancelar</button>
        <button type="submit" form="formGerenciarLocalidade" class="waves-effect btn green">Confirmar e Salvar</button>
    </div>
</div>

<div id="modal-acoes-localidade" class="modal" style="max-width: 450px; border-radius: 10px;">
    <div class="modal-content center-align">
        <h4>Confirmação</h4>
        <p>O que deseja fazer com a LOCALIDADE <b id="nome-item-modal" class="orange-text"></b>?</p>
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


<!--<script src="https://cdn.jsdelivr.net/npm/materialize-css@1.0.0/dist/js/materialize.min.js" crossorigin="anonymous"></script>-->
<script src="/js/modules/localidade.js"></script>
