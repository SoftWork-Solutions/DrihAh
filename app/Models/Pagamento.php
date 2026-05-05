<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pagamento extends Model
{
    use HasFactory;

    protected $table = 'saidas_unitarias';

    protected $fillable = [
        'descricao',
        'valor',
        'data_prevista_pagamento',
        'tipo_pagamento',
        'observacoes',
    ];

    protected $casts = [
        'valor' => 'decimal:2',
        'data_prevista_pagamento' => 'date',
    ];
}
