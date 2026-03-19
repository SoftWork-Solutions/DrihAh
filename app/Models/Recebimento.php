<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recebimento extends Model
{
    use HasFactory;

    protected $table = 'recebimentos';

    protected $fillable = [
        'cliente_id',
        'descricao',
        'valor',
        'data_recebimento',
        'tipo_recebimento',
        'observacoes',
    ];

    protected $casts = [
        'valor' => 'decimal:2',
        'data_recebimento' => 'date',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
}
