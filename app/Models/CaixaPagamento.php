<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaixaPagamento extends Model
{
    use HasFactory;

    protected $table = 'caixa_pagamento';

    protected $fillable = [
        'cliente_id',
        'total',
        'desconto',
        'tipo_pagamento',
        'troco',
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'desconto' => 'decimal:2',
        'troco' => 'decimal:2',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
}
