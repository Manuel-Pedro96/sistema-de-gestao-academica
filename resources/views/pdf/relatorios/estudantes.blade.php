<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Estudantes</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h1 { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #444; padding: 6px; text-align: left; }
        th { background-color: #f0f0f0; }
        .footer { text-align: center; margin-top: 40px; font-size: 11px; color: #777; }
    </style>
</head>
<body>
    <h1>Relatório Geral de Estudantes</h1>

    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>BI</th>
                <th>Curso</th>
                <th>Instituição</th>
                <th>Município</th>
                <th>Província</th>
                <th>Data de Entrada</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($estudantes as $est)
                <tr>
                    <td>{{ $est->pessoa->nome_completo ?? '-' }}</td>
                    <td>{{ $est->pessoa->BI ?? '-' }}</td>
                    <td>{{ $est->curso->nome_curso ?? '-' }}</td>
                    <td>{{ $est->curso->instituicao->nome_instituicao ?? '-' }}</td>
                    <td>{{ $est->pessoa->endereco->municipio->nome ?? '-' }}</td>
                    <td>{{ $est->pessoa->endereco->municipio->provincia->nome ?? '-' }}</td>
                    <td>{{ $est->data_entrada ? \Carbon\Carbon::parse($est->data_entrada)->format('d/m/Y') : '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Gerado automaticamente pelo sistema acadêmico — {{ now()->format('d/m/Y H:i') }}</p>
    </div>
</body>
</html>
