<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Entrada extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'comanda_id',
        'valor',
        'tipo_pagamento',
        'parcelas',
        'observacao',
    ];

    protected $casts = [
        'valor' => 'decimal:2',
        'parcelas' => 'integer',
    ];

    public function comanda()
    {
        return $this->belongsTo(Comanda::class);
    }
}
