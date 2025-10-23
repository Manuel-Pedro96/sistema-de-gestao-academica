<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EstudanteResponsavel extends Model
{
    use HasFactory;

    protected $table = 'estudante_responsavels';

    protected $fillable = [
        'estudante_id',
        'responsavel_id',
        'parentesco',
    ];

    // Relação com Estudante
    public function estudante()
    {
        return $this->belongsTo(Estudante::class);
    }

    // Relação com Responsavel
    public function responsavel()
    {
        return $this->belongsTo(Responsavel::class);
    }
}
