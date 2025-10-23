<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatusMatricula extends Model
{
    use HasFactory;

    protected $fillable = ['descricao_status'];

    public function matriculas()
    {
        return $this->hasMany(Matricula::class, 'status_matricula_id');
    }
}
