<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Responsavel extends Model
{
    use HasFactory;

    protected $fillable = ['pessoa_id'];

    public function pessoa()
    {
        return $this->belongsTo(Pessoa::class);
    }

    public function telefones()
    {
        return $this->hasMany(ResponsavelTelefone::class);
    }

    public function estudantes()
    {
        return $this->belongsToMany(
            Estudante::class,
            'estudante_responsavels',
            'responsavel_id',
            'estudante_id'
        )->withPivot('parentesco')->withTimestamps();
    }
}
