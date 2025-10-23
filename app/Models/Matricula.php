<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
 use Illuminate\Validation\ValidationException;

class Matricula extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'estudante_id',
        'turma_id',
        'status_matricula_id',
        'numero_matricula',
        'data_matricula',
        'data_encerramento'
    ];

    public function estudante()
    {
        return $this->belongsTo(Estudante::class);
    }

    public function turma()
    {
        return $this->belongsTo(Turma::class);
    }

    public function status()
    {
        return $this->belongsTo(StatusMatricula::class, 'status_matricula_id');
    }

    protected static function booted()
    {
        // 🚀 Antes de criar
        static::creating(function ($matricula) {
            self::validarRestricoes($matricula);
            self::gerarNumeroMatricula($matricula);
        });

        // 🚀 Antes de atualizar (quando muda status para Confirmada)
        static::updating(function ($matricula) {
            self::validarRestricoes($matricula);
        });
    }

    /**
     * Valida as regras de negócio da matrícula
     */
    protected static function validarRestricoes($matricula)
    {
        $turma = $matricula->turma;
        $cursoId = $turma?->curso_id;
        $anoLetivoId = $turma?->ano_letivo_id;

        // Só bloqueia se o status for Confirmada
        if ($matricula->status?->descricao_status === 'Confirmada') {

            // 🔒 Verifica se já existe matrícula Confirmada para esta turma
            $jaConfirmadaNaMesmaTurma = self::where('estudante_id', $matricula->estudante_id)
                ->where('turma_id', $matricula->turma_id)
                ->where('id', '!=', $matricula->id ?? 0) // exclui a própria se update
                ->whereHas('status', fn ($q) => $q->where('descricao_status', 'Confirmada'))
                ->exists();

            if ($jaConfirmadaNaMesmaTurma) {
                throw ValidationException::withMessages([
                    'estudante_id' => 'Este estudante já possui matrícula CONFIRMADA nesta turma.',
                ]);
            }

            // 🔒 Verifica se já existe matrícula Confirmada para o mesmo curso no mesmo ano letivo
            if ($cursoId && $anoLetivoId) {
                $jaMatriculadoNoCurso = self::where('estudante_id', $matricula->estudante_id)
                    ->where('id', '!=', $matricula->id ?? 0)
                    ->whereHas('turma', function ($q) use ($cursoId, $anoLetivoId) {
                        $q->where('curso_id', $cursoId)
                        ->where('ano_letivo_id', $anoLetivoId);
                    })
                    ->whereHas('status', fn ($q) => $q->where('descricao_status', 'Confirmada'))
                    ->exists();

                if ($jaMatriculadoNoCurso) {
                    throw ValidationException::withMessages([
                        'estudante_id' => 'Este estudante já possui matrícula CONFIRMADA em outra turma deste curso no mesmo ano letivo.',
                    ]);
                }
            }
        }
    }

    /**
     * Gera o número da matrícula automaticamente
     */
    protected static function gerarNumeroMatricula($matricula)
        {
        $ano = date('Y', strtotime($matricula->data_matricula ?? now()));
        $cursoSigla = $matricula->turma?->curso?->sigla ?? 'CUR';

        do {
            $sequencia = str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
            $numero = sprintf("%s-%s-%s", $ano, strtoupper($cursoSigla), $sequencia);
        } while (self::where('numero_matricula', $numero)->withTrashed()->exists());

        $matricula->numero_matricula = $numero;
    }
}
