<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; margin: 0; padding: 0; }
        .header { text-align: center; border-bottom: 2px solid #2196F3; padding-bottom: 10px; margin-bottom: 20px; }
        .title { font-size: 22px; text-transform: uppercase; color: #2196F3; margin: 0; }
        .subtitle { font-size: 14px; color: #666; }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #f2f2f2; color: #444; text-align: left; padding: 10px; border: 1px solid #ddd; }
        td { padding: 10px; border: 1px solid #ddd; font-size: 13px; }

        .footer-totals { margin-top: 30px; text-align: right; border-top: 1px solid #eee; padding-top: 10px; }
        .total-box { font-size: 18px; font-weight: bold; color: #1b5e20; }
        .timestamp { font-size: 10px; color: #999; margin-top: 50px; text-align: center; }
    </style>
</head>
<body>

    <div class="header">
        <h1 class="title">Relatório de Logística Diária</h1>
        <div class="subtitle">Sistema PotatoPro | Data: {{ date('d/m/Y') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>CULTIVAR</th>
                <th style="text-align: center;">SACAS</th>
                <th style="text-align: center;">BAGS</th>
                <th style="text-align: center;">HORÁRIO</th>
            </tr>
        </thead>
        <tbody>
            @foreach($colheitas as $item)
            <tr>
                <td>{{ $item->cultivar->nome }}</td>
                <td style="text-align: center;">{{ $item->qtde_sacas }}</td>
                <td style="text-align: center;">{{ $item->qtde_total_bags }}</td>
                <td style="text-align: center;">{{ $item->hora_inicial }} - {{ $item->hora_final }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer-totals">
        <div class="total-box">TOTAL GERAL: {{ $totalSacas }} SACAS</div>
        <div>Total de Bags Estimados: {{ $totalBags }}</div>
    </div>

    <div class="timestamp">
        Documento gerado em {{ date('d/m/Y H:i:s') }}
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

</body>
</html>
