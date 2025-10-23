<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Instituicao extends Model
{
    use HasFactory;

    protected $fillable = ['nome_instituicao', 'endereco_id'];

    public function endereco()
    {
        return $this->belongsTo(Endereco::class);
    }

    public function contatos()
    {
        return $this->hasMany(Contato::class);
    }

    public function turmas()
    {
        return $this->hasMany(Turma::class);
    }
}
