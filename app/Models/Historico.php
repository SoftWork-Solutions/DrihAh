<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Historico extends Model
{
    use HasFactory;

    protected $table = 'historicos';

    protected $fillable = [
        'nome_tabela',
        'data_acao',
        'tipo_acao',
        'descricao',
        'user_id',
        'user_nome',
        'registro',
        'anterior',
        'justificativa',
    ];

    protected $casts = [
        'data_acao' => 'datetime',
    ];
}
