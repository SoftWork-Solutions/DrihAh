<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Cliente;
use App\Models\ComandaItem;
use App\Models\Servico;

class Comanda extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'cliente_id',
        'servico_id',
        'descricao',
        'preco_final',
        'sinal',
        'valor_parcela',
        'quantidade_parcelas',
        'tipo_pagamento',
        'status',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function servico()
    {
        return $this->belongsTo(Servico::class);
    }

    public function itens()
    {
        return $this->hasMany(ComandaItem::class)->orderBy('ordem');
    }

    protected $casts = [
        'ativo' => 'boolean',
        'preco_final' => 'decimal:2',
        'sinal' => 'decimal:2',
        'valor_parcela' => 'decimal:2',
        'quantidade_parcelas' => 'integer',
    ];

}
