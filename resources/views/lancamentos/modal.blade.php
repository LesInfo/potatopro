<div id="modalLancamento" class="modal modal-fixed-footer">
    <form id="formLancamento" method="POST" action="{{ route('colheitas.store') }}">
        @csrf
        {{-- Se for edição, o JS vai mudar para PUT, mas para criação o padrão é POST --}}
    <input type="hidden" name="_method" id="formMethod" value="POST">
        <div class="modal-content">
            <h5><i class="material-icons left">add_circle</i> Novo Lançamento de Colheita</h5>
            <hr>

            <div class="row">
                <div class="input-field col s12 m6">
                    <input type="date" name="data_cadastro" id="data_cadastro" value="{{ date('Y-m-d') }}" required>
                    <label for="data_cadastro">Data do Lançamento</label>
                </div>
                <div class="input-field col s12 m6">
                    <input type="number" step="0.01" name="valor_saca" id="valor_saca" placeholder="0,00" required>
                    <label for="valor_saca">Valor da Saca (R$)</label>
                </div>

                <div class="input-field col s12 m4">
                    <input type="time" name="hora_inicial" id="hora_inicial" required>
                    <label for="hora_inicial">Hora Início</label>
                </div>
                <div class="input-field col s12 m4">
                    <input type="time" name="hora_final" id="hora_final" required>
                    <label for="hora_final">Hora Fim</label>
                </div>
                <div class="input-field col s12 m4">
                    <input type="text" name="total_tempo" id="total_tempo" readonly value="00:00">
                    <label for="total_tempo">Tempo Total</label>
                </div>

                <div class="input-field col s12 m3">
                    <input type="number" name="qtde_sacas" id="qtde_sacas" required>
                    <label for="qtde_sacas">Qtde Sacas</label>
                </div>
                <div class="input-field col s12 m3">
                    <input type="text" name="qtde_total_bags" id="qtde_total_bags"
                     readonly placeholder="Bags">
                    <label>Total Bags</label>
                </div>
                <div class="input-field col s12 m3">
                    <input type="text" name="total_sacas_sobra" id="total_sacas_sobra" readonly placeholder="Sobra">
                    <label>Sobra Sacas</label>
                </div>
                <div class="input-field col s12 m3">
                    <input type="text" name="valor_total_sacas" id="valor_total_sacas" readonly class="blue-text text-darken-2" style="font-weight: bold;">
                    <label>Total R$</label>
                </div>
                <div class="row">
                    <div class="col s12 m6" style="margin-bottom: 20px;">
                        <label class="black-text" style="font-size: 1rem;">Funcionário</label>
                        <select name="funcionario_id" id="funcionario_id" class="browser-default" required
                                style="display: block !important; width: 100%; height: 45px; border: 1px solid #9e9e9e; border-radius: 4px; background-color: white;">
                            <option value="" disabled selected>Escolha o Funcionário</option>
                            @foreach($funcionarios as $f)
                                <option value="{{ $f->id }}">{{ $f->nome }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col s12 m6" style="margin-bottom: 20px;">
                        <label class="black-text" style="font-size: 1rem;">Localidade/Talhão</label>
                        <select name="localidade_id" id="localidade_id" class="browser-default" required
                                style="display: block !important; width: 100%; height: 45px; border: 1px solid #9e9e9e; border-radius: 4px; background-color: white;">
                            <option value="" disabled selected>Escolha a Localidade</option>
                            @foreach($localidades as $l)
                                <option value="{{ $l->id }}">{{ $l->descricao }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col s12 m6" style="margin-bottom: 20px;">
                    <label class="black-text" style="font-size: 1rem;">Cultivar</label>
                    <select name="cultivar_id" id="cultivar_id" class="browser-default" required
                            style="display: block !important; width: 100%; height: 45px; border: 1px solid #9e9e9e; border-radius: 4px; background-color: white;">
                        <option value="" disabled selected>Escolha uma Cultivar</option>
                        @foreach($cultivares as $l)
                            <option value="{{ $l->id }}">{{ $l->nome }}</option>
                        @endforeach
                    </select>
                </div>


                <div class="input-field col s12">
                    <textarea name="obs" id="obs" class="materialize-textarea"></textarea>
                    <label for="obs">Observações</label>
                </div>

                <div class="col s12">
                    <div class="switch">
                        <label>
                            Inativo
                            <input type="checkbox" name="ativo" checked value="1">
                            <span class="lever"></span>
                            Ativo
                        </label>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <a href="#!" class="modal-close waves-effect waves-red btn-flat">Cancelar</a>
            <button type="submit" class="waves-effect waves-green btn green">Salvar Lançamento</button>
        </div>
    </form>
</div>
