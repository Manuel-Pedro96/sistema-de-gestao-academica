<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ViewEstudantesInstituicao extends Model
{
    protected $table = 'view_estudantes_instituicao';
    public $timestamps = false;
    public $incrementing = false;
    protected $primaryKey = 'id';
}
