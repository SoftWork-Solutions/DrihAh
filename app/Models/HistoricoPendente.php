<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoricoPendente extends Model
{
    use HasFactory;

    protected $table = 'historicos_pendentes';

    protected $fillable = [
        'payload',
        'erro',
        'tentativas',
        'proxima_tentativa_em',
    ];

    protected $casts = [
        'payload' => 'array',
        'proxima_tentativa_em' => 'datetime',
    ];
}
