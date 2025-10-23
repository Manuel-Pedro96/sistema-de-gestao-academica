<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    use HasFactory;

    protected $fillable = ['nome_curso', 'sigla', 'duracao_anos'];

    public function estudantes()
    {
        return $this->hasMany(Estudante::class);
    }

    public function turmas()
    {
        return $this->hasMany(Turma::class);
    }

    public function registroAcademicoCounters()
    {
        return $this->hasMany(RegistroAcademicoCounter::class);
    }

    public function instituicao()
    {
        return $this->belongsTo(Instituicao::class);
    }

}
