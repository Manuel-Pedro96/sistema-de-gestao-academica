<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResponsavelTelefone extends Model
{
    use HasFactory;

    protected $fillable = ['responsavel_id', 'tipo', 'numero'];

    public function responsavel()
    {
        return $this->belongsTo(Responsavel::class);
    }
}
