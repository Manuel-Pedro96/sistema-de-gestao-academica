<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Relatório da Turma {{ $turma->nome_turma }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; margin: 30px; }
        h1, h2, h3 { text-align: center; margin: 0; }
        h1 { font-size: 18px; }
        h2 { font-size: 15px; margin-top: 5px; }
        h3 { font-size: 13px; margin-top: 3px; color: #555; }
        p { text-align: center; margin: 5px 0; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        tbody tr:nth-child(even) { background-color: #f9f9f9; }
        footer { text-align: right; font-size: 11px; margin-top: 15px; }
    </style>
</head>
<body>

    <h1>{{ $turma->instituicao->nome_instituicao ?? '—' }}</h1>
    <h2>Relatório de Estudantes por Turma</h2>
    <h3>Turma: {{ $turma->nome_turma }} | Curso: {{ $turma->curso->nome_curso ?? '—' }} | Ano Letivo: {{ $turma->anoLetivo->ano ?? '—' }}</h3>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nome do Estudante</th>
                <th>Género</th>
                <th>Data da Matrícula</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($matriculas as $index => $matricula)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $matricula->estudante->pessoa->nome_completo ?? '—' }}</td>
                    <td>{{ $matricula->estudante->pessoa->genero ?? '—' }}</td>
                    <td>{{ \Carbon\Carbon::parse($matricula->data_matricula)->format('d/m/Y') }}</td>
                    <td>{{ $matricula->status->descricao_status ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Nenhum estudante encontrado nesta turma.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <footer>
        <p><strong>Total de Estudantes:</strong> {{ $matriculas->count() }}</p>
        <p><strong>Emitido em:</strong> {{ $emitidoEm }}</p>
    </footer>

</body>
</html>
