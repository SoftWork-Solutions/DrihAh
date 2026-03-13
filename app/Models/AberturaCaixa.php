<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AberturaCaixa extends Model
{
    use HasFactory;

    protected $table = 'abertura_caixa';

    protected $fillable = [
        'saldo',
        'nome',
    ];

    protected $casts = [
        'saldo' => 'decimal:2',
    ];
}
