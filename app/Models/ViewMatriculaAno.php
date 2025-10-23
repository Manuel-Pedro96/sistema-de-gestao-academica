<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ViewMatriculaAno extends Model
{
    protected $table = 'view_matricula_ano';
    public $timestamps = false;
    public $incrementing = false; // importante
    protected $primaryKey = 'id'; // agora temos um id gerado pela view
}
