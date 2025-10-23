<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Turma extends Model
{
    use HasFactory;

    protected $fillable = ['nome_turma', 
                           'turno', 
                           'capacidade_maxima', 
                            'curso_id', 
                            'ano_letivo_id', 
                            'instituicao_id'];

    public function curso()
    {
        return $this->belongsTo(Curso::class);
    }

    public function anoLetivo()
    {
        return $this->belongsTo(AnoLetivo::class, 'ano_letivo_id');
    }

    public function instituicao()
    {
        return $this->belongsTo(Instituicao::class);
    }

    public function matriculas()
    {
        return $this->hasMany(Matricula::class);
    }

    public function disciplinas()
    {
        return $this->belongsToMany(
            Disciplina::class,
            'turma_disciplinas',
            'turma_id',
            'disciplina_id'
        )->withTimestamps();
    }

    public function turmaDisciplinas()
    {
        return $this->hasMany(TurmaDisciplina::class);
    }
}
