<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <title>Relatório de Estudantes por Curso</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #000;
            margin: 30px;
        }
        header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        header h1, header h2 {
            margin: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px 8px;
        }
        th {
            background: #f2f2f2;
            text-align: center;
        }
        td:nth-child(1) {
            text-align: left;
        }
        td:nth-child(2) {
            text-align: center;
            width: 120px;
        }
        footer {
            position: fixed;
            bottom: 20px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 10px;
            border-top: 1px solid #000;
            padding-top: 5px;
        }
    </style>
</head>
<body>
    <header>
        <h1>Relatório de Estudantes por Curso</h1>
        <p>Emitido em {{ $emitidoEm }}</p>
    </header>

    <table>
        <thead>
            <tr>
                <th>Curso</th>
                <th>Total de Estudantes</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($dados as $item)
                <tr>
                    <td>{{ $item->curso }}</td>
                    <td>{{ $item->total_estudantes }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3 style="text-align:right; margin-top:20px;">
        Total Geral: {{ $dados->sum('total_estudantes') }}
    </h3>

    <footer>
        <span>Relatório gerado automaticamente pelo Sistema Académico | {{ now()->format('d/m/Y') }}</span>
    </footer>
</body>
</html>
