<div id="modalCadastroVeiculo" class="modal">
    <div class="modal-content">
        <h5 class="blue-text text-darken-4"><i class="material-icons left">directions_bus</i> Cadastro de Frota</h5>
        <hr>
        
        <form action="{{ route('veiculos.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="input-field col s12 m3">
                    <input type="text" name="placa" id="placa" maxlength="8" required style="text-transform: uppercase;">
                    <label for="placa">Placa</label>
                </div>
                <div class="input-field col s12 m5">
                    <input type="text" name="chassi" id="chassi" maxlength="17" required style="text-transform: uppercase;">
                    <label for="chassi">Número do Chassi</label>
                </div>
                <div class="input-field col s12 m4">
                    <input type="date" name="data_cadastro" id="data_cadastro" value="{{ date('Y-m-d') }}" required>
                    <label for="data_cadastro" class="active">Data de Cadastro</label>
                </div>
            </div>

            <div class="row">
                <div class="input-field col s12 m4">
                    <select name="marca" class="browser-default" required>
                        <option value="" disabled selected>Marca</option>
                        <option value="Volvo">Volvo</option>
                        <option value="Scania">Scania</option>
                        <option value="Mercedes-Benz">Mercedes-Benz</option>
                        <option value="Volkswagen">Volkswagen</option>
                    </select>
                </div>
                <div class="input-field col s12 m4">
                    <input type="text" name="modelo" id="modelo" required>
                    <label for="modelo">Modelo (Ex: FH 540)</label>
                </div>
                <div class="input-field col s12 m4">
                    <input type="text" name="cor" id="cor" required>
                    <label for="cor">Cor</label>
                </div>
            </div>

            <div class="row">
                <div class="input-field col s12 m4">
                    <select name="tipo_veiculo" class="browser-default" required>
                        <option value="" disabled selected>Tipo</option>
                        <option value="Bitrem">Bitrem</option>
                        <option value="Truck">Truck</option>
                        <option value="Toco">Toco</option>
                    </select>
                </div>
                <div class="input-field col s12 m4">
                    <input type="number" step="0.01" name="capacidade_kg" id="capacidade_kg" required>
                    <label for="capacidade_kg">Capacidade (Kg)</label>
                </div>
                <div class="input-field col s12 m4">
                    <select name="proprietario" class="browser-default" required>
                        <option value="Propria">Própria</option>
                        <option value="Terceiro">Terceiro</option>
                        <option value="Agregado">Agregado</option>
                    </select>
                </div>
            </div>

            <div class="input-field col s12 m4">
                <select name="funcionario_id" class="browser-default" required>
                    <option value="" disabled selected>Proprietário/Motorista</option>
                    @foreach($proprietarios as $p)
                      <!--  <option value="{{ $p->id }}">{{ $p->nome }} ({{ $p->tipo_pessoa }})</option> -->
                    <option value="{{ $p->id }}">{{ $p->nome }}</option> 

                    @endforeach
                </select>
            </div>

            <div class="modal-footer">
                <a href="#!" class="modal-close waves-effect waves-red btn-flat">Cancelar</a>
                <button type="submit" class="waves-effect waves-light btn blue darken-2">Salvar Veículo</button>
            </div>
        </form>
    </div>
</div>