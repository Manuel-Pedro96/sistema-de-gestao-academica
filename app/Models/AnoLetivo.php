<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnoLetivo extends Model
{
    use HasFactory;

    protected $fillable = ['ano', 'data_inicio', 'data_fim'];

    public function turmas()
    {
        return $this->hasMany(Turma::class);
    }
}
