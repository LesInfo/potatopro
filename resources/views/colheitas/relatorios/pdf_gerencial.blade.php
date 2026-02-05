<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        .header { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 5px; text-align: center; }
        th { background: #f2f2f2; }
        .footer { margin-top: 20px; font-size: 9px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2 style="margin:0;">Relatório de Colheitas por Período</h2>
        <p>Relatório Analítico de Colheitas - PotatoPro</p>
    </div>

    <table>
        <thead>
            <tr>
                <th rowspan="2">Data</th>
                <th rowspan="2">Localidade</th>
                <th rowspan="2">Funcionário</th>
                <th colspan="2">Período de Trabalho</th>
                <th rowspan="2">Qtde de Bags</th>
                <th rowspan="2">Sacas (Sobras)</th>
            </tr>
            <tr>
                <th>Hora Inicial</th>
                <th>Hora Final</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dados as $item)
            <tr>
                <td>{{ date('d/m/Y', strtotime($item->data_cadastro)) }}</td>
                <td>{{ $item->localidade->descricao }}</td>
                <td>{{ $item->funcionario->nome ?? 'N/A' }}</td>
                <td>{{ $item->hora_inicial }}</td>
                <td>{{ $item->hora_final }}</td>
                <td>{{ $item->qtde_total_bags }}</td>
                <td>{{ $item->sobra_sacas }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Gerado em: {{ date('d/m/Y H:i') }}

    </div>
    <div class="footer">
        Usuário: Arildo Antonio Les
        
    </div>
</body>
</html>
