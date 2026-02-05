<div id="modalCadastroLogistica" class="modal modal-fixed-footer">
    <form action="{{ route('logisticas.store') }}" method="POST">
        @csrf
        <div class="modal-content">
            <h5 class="blue-text text-darken-4">
                <i class="material-icons left">local_shipping</i>Novo Lançamento de Carga
            </h5>
            <div class="divider"></div>

            <div class="row" style="margin-top: 20px;">
                <div class="input-field col s12 m6">
                    <i class="material-icons prefix">calendar_today</i>
                    <input type="date" name="data_saida" id="data_saida" value="{{ date('Y-m-d') }}" required>
                    <label for="data_saida" class="active">Data da Saída</label>
                </div>

                <div class="col s12 m6" style="margin-bottom: 20px;">
                    <label>Localidade</label>
                    <select name="localidade_id" id="localidade_id" class="browser-default" required
                            style="display: block !important; width: 100%; height: 45px; border: 1px solid #9e9e9e; border-radius: 4px; background-color: white;">
                        <option value="" disabled selected>Escolha a Localidade</option>
                        @foreach($localidades as $loc)
                            <option value="{{ $loc->id }}">{{ $loc->descricao }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="input-field col s12 m6">
                    <i class="material-icons prefix">directions_bus</i>
                    <input type="text" name="placa_input" id="placa_input" list="lista_veiculos" oninput="atualizarPorInput()" placeholder="Digite a placa...">
                    <label for="placa_input" class="active">Veículo (Placa)</label>
                    
                    <datalist id="lista_veiculos">
                        @foreach($veiculos as $v)
                            <option value="{{ $v->placa }}" data-id-func="{{ $v->funcionario_id}}" data-id="{{ $v->id }}" data-motorista="{{ $v->funcionario->nome ?? 'Proprietário não informado' }}" data-veiculo-marca="{{ $v->marca}} - {{ $v->modelo }}">
                               
                            </option>
                        @endforeach
                    </datalist>
                    <input type="hidden" name="frota_id" id="frota_id_hidden">
                    <input type="hidden" name="funcionario_id" id="funcionario_id_hidden">

                </div>

                <div class="input-field col s12 m6">
                    <i class="material-icons prefix">directions_bus</i>
                    <input type="text" id="marca_veiculo_display" readonly style="color: #1565c0; font-weight: bold;">
                    <label class="active">Marca/Modelo</label>
                </div>

                <div class="input-field col s12 m6">
                    <i class="material-icons prefix">person</i>
                    <input type="text" id="nome_motorista_display" readonly style="color: #1565c0; font-weight: bold;">
                    <label class="active">Proprietário / Motorista</label>
                </div>

               <div class="col s12 m6" style="margin-bottom: 20px;">
                    <i class="material-icons prefix">grass</i>
                    <label>Cultivar</label>
                    <select name="cultivar_id" id="cultivar_id" class="browser-default" required
                            style="display: block !important; width: 100%; height: 45px; border: 1px solid #9e9e9e; border-radius: 4px; background-color: white;">
                        <option value="" disabled selected>Escolha a Variedade</option>
                        @foreach($cultivares as $c)
                            <option value="{{ $c->id }}">{{ $c->nome }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col s12 m6">
                    
                <div class="row" style="margin-bottom: 0;">
                    <div class="input-field col s6">
                        <i class="material-icons prefix">inventory_2</i>
                        <input type="number" name="qtde_bags" id="qtde_bags" min="0" oninput="calcularTonelagem()">
                        <label for="qtde_bags">Qtd Bags</label>
                    </div>
                    <div class="input-field col s6">
                        <i class="material-icons prefix">scale</i>
                        <input type="number" name="peso_total" id="peso_total" step="0.001" readonly>
                        <label for="peso_total" class="active">Total Ton</label>
                    </div>
                </div>

                </div>

                <div class="input-field col s12">
                    <i class="material-icons prefix">edit</i>
                    <textarea id="observacoes" name="observacoes" class="materialize-textarea"></textarea>
                    <label for="observacoes">Observações da Carga</label>
                </div>
            </div>
        </div>

        <div class="modal-footer">
            <button type="button" class="modal-close btn-flat grey-text text-darken-1">Cancelar</button>
            <button type="submit" class="btn blue darken-4 waves-effect waves-light">
                Confirmar Lançamento <i class="material-icons right">check_circle</i>
            </button>
        </div>
    </form>
</div>

@section('scripts')
    {{-- Garante que o arquivo de cálculos seja carregado --}}
    <script src="{{ asset('js/modules/logistica.js') }}"></script>
@endsection