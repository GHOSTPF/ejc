<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lanchinho extends Model
{
    protected $fillable = [
        'categoria',
        'valor',
        'descricao',
        'tipo',
    ];
}

