<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\ComandaItem;

class Servico extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'nome',
        'preco',
        'tempo_estimado',
    ];

    protected $casts = [
        'preco' => 'decimal:2',
    ];

    public function comandaItens()
    {
        return $this->hasMany(ComandaItem::class);
    }

    public function setNomeAttribute($value): void
    {
        $nome = trim((string) $value);
        $this->attributes['nome'] = $nome === ''
            ? null
            : mb_convert_case(mb_strtolower($nome, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
    }
}
