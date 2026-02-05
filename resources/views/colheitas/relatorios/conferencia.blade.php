@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row" style="margin-top: 20px;">
        <div class="col s12">
            <h4 class="blue-text"><i class="material-icons left">assignment_turned_in</i>Conferência de Logística</h4>
            <p class="grey-text">Confira os lançamentos de hoje: <b>{{ date('d/m/Y') }}</b></p>
        </div>
    </div>

    <div class="card white">
        <div class="card-content">
            <table class="highlight responsive-table">
                <thead>
                    <tr>
                        <th>Cultivar</th>
                        <th class="center">Sacas</th>
                        <th class="center">Bags</th>
                        <th class="right-align">Subtotal Est.</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($colheitas as $c)
                    <tr>
                        <td><b>{{ $c->cultivar->nome }}</b></td>
                        <td class="center">{{ $c->qtde_sacas }}</td>
                        <td class="center">{{ $c->qtde_total_bags }}</td>
                        <td class="right-align">R$ {{ number_format($c->qtde_sacas * 15, 2, ',', '.') }}</td> {{-- Exemplo de cálculo --}}
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="divider" style="margin: 20px 0;"></div>

            <div class="row">
                <div class="col s12 right-align">
                    <h5>Total Geral: <span class="blue-text">{{ $totalSacas }} Sacas</span></h5>
                    <h6 class="grey-text">Total de Bags: {{ $totalBags }}</h6>
                </div>
            </div>
        </div>

        <div class="card-action center-align">
            <a href="{{ route('colheitas.pdf') }}" target="_blank" class="btn red darken-2 waves-effect">
                <i class="material-icons left">picture_as_pdf</i> Visualizar PDF
            </a>

            <button id="btnCompartilhar" class="btn green darken-2 waves-effect" style="margin-left: 10px;">
                <i class="material-icons left">share</i> Compartilhar PDF
            </button>

            <a href="{{ route('colheitas.main') }}" class="btn-flat grey-text">Voltar</a>
        </div>
    </div>
</div>

<script>

document.getElementById('btnCompartilhar').addEventListener('click', async () => {
    // Dados para compartilhar
    const shareData = {
        title: 'PotatoPro - Relatório de Colheita',
        text: 'Olá! Segue o fechamento da colheita de hoje: {{ date("d/m/Y") }}. Total: {{ $totalSacas }} sacas.',
        url: '{{ route("colheitas.pdf") }}' // O link do seu PDF
    };

    try {
        // Verifica se o navegador suporta o compartilhamento nativo (celulares)
        if (navigator.share) {
            await navigator.share(shareData);
            console.log('Compartilhado com sucesso!');
        } else {
            // Plano B: Se estiver no PC ou navegador antigo, abre o WhatsApp direto
            const msgWhats = encodeURIComponent(shareData.text + " Ver PDF: " + shareData.url);
            window.open(`https://wa.me/?text=${msgWhats}`, '_blank');
        }
    } catch (err) {
        // Se o usuário cancelar ou der erro, avisamos no console
        console.warn('O compartilhamento foi cancelado ou falhou:', err);

        // Força a abertura do WhatsApp como última tentativa
        const msgWhats = encodeURIComponent(shareData.text + " Ver PDF: " + shareData.url);
        window.open(`https://wa.me/5542999501934?text=${msgWhats}`, '_blank');
    }
});
</script>

@endsection
