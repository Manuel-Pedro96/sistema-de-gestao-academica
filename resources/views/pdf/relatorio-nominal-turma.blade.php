<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Lista Nominal - Turma {{ $turma->nome_turma }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; margin: 25px; }
        h1, h2, h3 { text-align: center; margin: 0; }
        h1 { font-size: 18px; }
        h2 { font-size: 14px; margin-top: 4px; }
        p { font-size: 11px; margin: 3px 0;}
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; text-align: center; }
        tbody tr:nth-child(even) { background-color: #f9f9f9; }
        footer { text-align: right; font-size: 10px; margin-top: 20px; }
        #rodape{text-align: center;}
    </style>
</head>
<body>

    <h1>REPÚBLICA DE  ANGOLA<br>MINISTÉRIO DO ENSINO SUPERIOR,CIENCIA, TECNOLOGIA E INOVACAO<br>
        UNIVERSIDADE KATYAVALA BWILA<br><strong>{{$turma->instituicao->nome_instituicao ?? '-'}}<br><br>
        </h1>
    <p id="rodape">Lista dos Estudantes da Turma <strong>{{ $turma->nome_turma }}</strong> 
            Do Curso <strong>{{ $turma->curso->nome_curso ?? '—' }}</strong> </p>
    <p><strong>Turma:</strong>{{ $turma->nome_turma }}</h2>
    <p><strong>Curso:</strong> {{ $turma->curso->nome_curso ?? '—' }}</p>
    <p><strong>Ano Letivo:</strong> {{ $turma->anoLetivo->ano ?? '—' }}</p>
    <p><strong>Turno:</strong> {{ $turma->turno ?? '—' }}</p>
    <p><strong>Total de Estudantes:</strong> {{ $matriculas->count() }}</p>

    <table>
        <thead>
            <tr>
                <th>N.º</th>
                <th>Nome do Estudante</th>
                <th>Sexo</th>
                <th>Idade</th>
                <th>Regime</th>
                <th>Observação</th>
            </tr>
        </thead>
        <tbody>
            @foreach($matriculas as $i => $matricula)
                <tr>
                    <td style="text-align:center;">{{ $i + 1 }}</td>
                    <td>{{ $matricula->estudante->pessoa->nome_completo ?? '—' }}</td>
                    <td style="text-align:center;">{{ $matricula->estudante->pessoa->genero ?? '—' }}</td>
                    <td style="text-align:center;">
                        @php
                            $dataNascimento = $matricula->estudante->pessoa->data_nascimento ?? null;

                            if ($dataNascimento && \Carbon\Carbon::parse($dataNascimento)->isPast()) {
                                $idade = \Carbon\Carbon::parse($dataNascimento)->age;
                            } else {
                                $idade = null;
                            }
                        @endphp

                        {{ $idade ? $idade . ' anos' : '—' }}
                    </td>

                    <td style="text-align:center;">{{ $turma->regime ?? '—' }}</td>
                    <td>{{ $matricula->observacao ?? '' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <footer>
        <p id="rodape">{{$turma->instituicao->endereco->municipio->nome ?? '-'}} aos {{ $emitidoEm }}</p>
        <br>
        <p id="rodape">O chefe do Departamento Para Assuntos Académicos</p><br>

    </footer>

</body>
</html>
