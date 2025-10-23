<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relatório de Estudantes por Instituição</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background: #f2f2f2; }
        h1, h3 { text-align: center; }
    </style>
</head>
<body>
    <h1>Relatório de Estudantes por Instituição</h1>
    <h3>Emitido em {{ now()->format('d/m/Y H:i') }}</h3>

    <table>
        <thead>
            <tr>
                
                <th>Instituição</th>
                <th>Total de Estudantes</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($dados as $item)
                <tr>
                    
                    <td>{{ $item->instituicao }}</td>
                    <td>{{ $item->total_estudantes }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3 style="text-align:right; margin-top:20px;">
        Total Geral: {{ $dados->sum('total_estudantes') }}
    </h3>
</body>
</html>
