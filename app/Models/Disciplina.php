<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disciplina extends Model
{
    use HasFactory;

    protected $fillable = ['nome_disciplina', 'codigo'];

    public function turmas()
    {
        return $this->belongsToMany(
            Turma::class,
            'turma_disciplinas',
            'disciplina_id',
            'turma_id'
        )->withTimestamps();
    }

    public function turmaDisciplinas()
    {
        return $this->hasMany(TurmaDisciplina::class);
    }
}
