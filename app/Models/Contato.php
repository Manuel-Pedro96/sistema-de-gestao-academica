<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contato extends Model
{
    use HasFactory;

    protected $fillable = ['instituicao_id', 'tipo', 'valor'];

    public function instituicao()
    {
        return $this->belongsTo(Instituicao::class);
    }
}
