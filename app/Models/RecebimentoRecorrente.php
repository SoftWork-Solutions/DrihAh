<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\ParcelableModel;

class RecebimentoRecorrente extends Model
{
    use HasFactory;
    use ParcelableModel;

    protected $table = 'recebimentos_recorrentes';

    protected $fillable = [
        'descricao',
        'total',
        'tipo_pagamento',
        'qtd_parcelas',
        'valor_parcela',
        'data_encerramento_recorrencia',
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'valor_parcela' => 'decimal:2',
        'qtd_parcelas' => 'integer',
        'data_encerramento_recorrencia' => 'date',
    ];

    /**
     * The "booting" method of the model.
     */
    protected static function boot()
    {
        parent::boot();

        // Autocalcular valor_parcela antes de salvar
        static::saving(function ($model) {
            $model->atualizarValorParcela();
        });
    }
}
