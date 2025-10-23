<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegistroAcademicoCounter extends Model
{
    use HasFactory;

    protected $fillable = ['curso_id', 'ano', 'sequencia'];

    public function curso()
    {
        return $this->belongsTo(Curso::class);
    }
}
