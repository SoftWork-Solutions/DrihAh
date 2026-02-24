<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComandaItem extends Model
{
    use HasFactory;

    protected $table = 'comanda_itens';

    protected $fillable = [
        'comanda_id',
        'servico_id',
        'nome_servico',
        'valor',
        'quantidade',
        'ordem',
    ];

    protected $casts = [
        'valor' => 'decimal:2',
        'quantidade' => 'integer',
        'ordem' => 'integer',
    ];

    public function comanda()
    {
        return $this->belongsTo(Comanda::class);
    }

    public function servico()
    {
        return $this->belongsTo(Servico::class);
    }
}
