<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Endereco extends Model
{
    use HasFactory;

    protected $fillable = ['logradouro', 'numero', 'bairro', 'municipio_id', 'cep'];

    public function municipio()
    {
        return $this->belongsTo(Municipio::class);
    }

    public function instituicaos()
    {
        return $this->hasMany(Instituicao::class);
    }

    public function pessoas()
    {
        return $this->hasMany(Pessoa::class);
    }
}
