<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Entradas por Ano Letivo</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; margin: 25px; }
        h1 { text-align: center; font-size: 18px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: center; }
        th { background-color: #f2f2f2; }
        footer { text-align: right; margin-top: 20px; font-size: 10px; }
    </style>
</head>
<body>
    <h1>Relatório de Entradas por Ano Letivo</h1>

    <table>
        <thead>
            <tr>
                <th>Ano Letivo</th>
                <th>Total de Estudantes Confirmados</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dados as $linha)
                <tr>
                    <td>{{ $linha->ano }}</td>
                    <td>{{ $linha->total_estudantes }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <footer>
        <p>Emitido em: {{ $emitidoEm }}</p>
    </footer>
</body>
</html>
