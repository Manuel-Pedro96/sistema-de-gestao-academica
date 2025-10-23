<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Estudante extends Model
{
    use SoftDeletes;

    protected $fillable = ['pessoa_id', 'curso_id', 'municipio_id','data_entrada', 'registro_academico'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($estudante) {
            $ano = date('Y');
            $cursoId = $estudante->curso_id;

            // Usando Eloquent para o contador
            $counter = RegistroAcademicoCounter::firstOrCreate(
                ['curso_id' => $cursoId, 'ano' => $ano],
                ['sequencia' => 0]
            );

            // Incrementa a sequência
            $counter->increment('sequencia');
            $sequencia = $counter->sequencia;

            // Monta a sigla do curso
            $siglaCurso = strtoupper(substr($estudante->curso->nome_curso, 0, 3));

            // Monta RA no formato SIG-ANO-XXXX
            $estudante->registro_academico = $siglaCurso . '-' . $ano . '-' . str_pad($sequencia, 4, '0', STR_PAD_LEFT);
        });
    }

    public function pessoa()
    {
        return $this->belongsTo(Pessoa::class);
    }

    public function curso()
    {
        return $this->belongsTo(Curso::class);
    }

    public function matriculas()
    {
        return $this->hasMany(Matricula::class);
    }

    public function responsavels()
    {
        return $this->belongsToMany(
            Responsavel::class,
            'estudante_responsavels',
            'estudante_id',
            'responsavel_id'
        )->withPivot('parentesco')->withTimestamps();
    }
}
