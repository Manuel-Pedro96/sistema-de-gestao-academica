<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pessoa extends Model
{
    use HasFactory;

    protected $fillable = ['nome_completo', 'data_nascimento', 'genero', 'BI', 'endereco_id'];
    protected $table= 'pessoas';
    public function endereco()
    {
        return $this->belongsTo(Endereco::class);
    }

    public function estudante()
    {
        return $this->hasOne(Estudante::class);
    }

    public function responsavel()
    {
        return $this->hasOne(Responsavel::class);
    }
}
