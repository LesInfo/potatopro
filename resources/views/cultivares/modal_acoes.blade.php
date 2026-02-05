<div id="modal-acoes" class="modal" style="max-width: 450px; border-radius: 10px;">
    <div class="modal-content center-align">
        <h4>Confirmação</h4>
        <p>O que deseja fazer com a cultivar <b id="nome-item-modal" class="orange-text"></b>?</p>

        <div id="msg-vinculo" class="red-text" style="display:none; margin-bottom: 10px;">
            <i class="material-icons tiny">info</i> Este item possui colheitas vinculadas e não pode ser excluído.
        </div>
    </div>
    <div class="modal-footer" style="display: flex; justify-content: center; gap: 10px; padding-bottom: 20px;">
        <form id="form-confirmar-inativar" method="POST">
            @csrf
            @method('PUT')
            <button type="submit" class="btn orange waves-effect">Inativar</button>
        </form>

        <form id="form-confirmar-excluir" method="POST" id="container-excluir">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn red waves-effect">Excluir Permanentemente</button>
        </form>

        <a href="#!" class="modal-close btn grey waves-effect">Cancelar</a>
    </div>
</div>
