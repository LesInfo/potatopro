<div id="modal-editar-cultivar" class="modal modal-fixed-footer">
    <form id="formGerenciarCultivar" method="POST" enctype="multipart/form-data">
        @csrf
        <div id="method_container"></div> <div class="modal-content">
            <h5 class="blue-text text-darken-2">
                <i class="material-icons left" id="modal-icon">edit</i>
                <span id="modal-title">Editar Cultivar</span>
            </h5>

            <div class="row">
                <div class="input-field col s12">
                    <input id="edit_codref" name="codref" type="text" required>
                    <label for="edit_codref">Código de Referência</label>
                </div>
                <div class="input-field col s12">
                    <input id="edit_nome" name="nome" type="text" required>
                    <label for="edit_nome">Nome da Cultivar</label>
                </div>
                <div class="input-field col s12">
                    <textarea id="edit_descricao" name="descricao" class="materialize-textarea"></textarea>
                    <label for="edit_descricao">Descrição</label>
                </div>

                <div class="file-field input-field col s12">
                    <div class="btn blue">
                        <span>Imagem</span>
                        <input type="file" name="imagem">
                    </div>
                    <div class="file-path-wrapper">
                        <input class="file-path validate" type="text" placeholder="Selecione uma nova foto">
                    </div>
                </div>
                
            </div>
        </div>

        <div class="modal-footer">
            <button type="button" class="modal-close btn-flat grey-text">Cancelar</button>
            <button type="submit" class="btn green waves-effect waves-light">Salvar Alterações</button>
        </div>
    </form>
</div>
