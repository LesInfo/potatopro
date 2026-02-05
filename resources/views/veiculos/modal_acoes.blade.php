<div id="modal-acoes-veiculo" class="modal" style="max-width: 450px; border-radius: 10px;">
    <div class="modal-content center-align">
        <h4>Ações do Veículo</h4>
        <p>O que deseja fazer com o veículo de placa: <br>
           <b id="placa-item-modal" class="orange-text" style="font-size: 1.5rem;"></b>?
        </p>

        <div id="msg-vinculo-logistica" class="red-text" style="display:none; margin-bottom: 10px;">
            <i class="material-icons tiny">info</i> Este veículo possui registros de logística vinculados e não pode ser excluído.
        </div>
    </div>
    
    <div class="modal-footer" style="display: flex; justify-content: center; gap: 10px; padding-bottom: 20px;">
        <form id="form-veiculo-inativar" method="POST">
            @csrf
            @method('PUT')
            <button type="submit" class="btn orange waves-effect">Inativar</button>
        </form>

        <form id="form-veiculo-excluir" method="POST">
            @csrf
            @method('DELETE')
            <button id="btn-excluir-veiculo" type="submit" class="btn red waves-effect">Excluir</button>
        </form>

        <a href="#!" class="modal-close btn grey waves-effect">Cancelar</a>
    </div>
</div>