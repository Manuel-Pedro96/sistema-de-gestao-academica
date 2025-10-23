<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Avaliacao extends Model
{
    use HasFactory;

    protected $fillable = ['turma_disciplina_id', 'descricao', 'data_avaliacao', 'peso'];
    protected $table = 'avaliacoes';
    
    public function turmaDisciplina()
    {
        return $this->belongsTo(TurmaDisciplina::class);
    }

    public function notas()
    {
        return $this->hasMany(Nota::class);
    }

  

    public function curso()
    {
        return $this->belongsTo(\App\Models\Curso::class);
    }

    public function turma()
    {
        return $this->belongsTo(\App\Models\Turma::class);
    }

}
