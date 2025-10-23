<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Ficha do Estudante</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 13px; }
        h1 { text-align: center; margin-bottom: 20px; color: blue; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        td { padding: 6px; border: 1px solid #444; }
        th { background-color: #f5f5f5; text-align: left; padding: 6px; }
        .footer { text-align: center; margin-top: 40px; font-size: 11px; color: #777; }
    </style>
</head>
<body>
    <h1>Ficha Individual do Estudante</h1>

    <table>
        <tr>
            <th>Nome Completo</th>
            <td>{{ $estudante->pessoa->nome_completo ?? '-' }}</td>
        </tr>
        <tr>
            <th>BI</th>
            <td>{{ $estudante->pessoa->BI ?? '-' }}</td>
        </tr>
        <tr>
            <th>Data de Nascimento</th>
            <td>{{ $estudante->pessoa->data_nascimento ?? '-' }}</td>
        </tr>
        <tr>
            <th>Gênero</th>
            <td>{{ $estudante->pessoa->genero ?? '-' }}</td>
        </tr>
        <tr>
            <th>Curso</th>
            <td>{{ $estudante->curso->nome_curso ?? '-' }}</td>
        </tr>
        <tr>
            <th>Instituição</th>
            <td>{{ $estudante->curso->instituicao->nome_instituicao ?? '-' }}</td>
        </tr>
        <tr>
            <th>Município</th>
            <td>{{ $estudante->pessoa->endereco->municipio->nome ?? '-' }}</td>
        </tr>
        <tr>
            <th>Província</th>
            <td>{{ $estudante->pessoa->endereco->municipio->provincia->nome ?? '-' }}</td>
        </tr>
        <tr>
            <th>Data de Entrada</th>
            <td>{{ optional($estudante)->data_entrada ? \Carbon\Carbon::parse($estudante->data_entrada)->format('d/m/Y') : '-' }}</td>
        </tr>
    </table>

    <div class="footer">
        <p>Gerado automaticamente — {{ now()->format('d/m/Y H:i') }}</p>
    </div>
</body>
</html>
