<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cliente extends Model
{
    //
    use HasFactory;
    use SoftDeletes;
    protected $fillable = [
        'nome',
        'telefone',
        'descricao',
        'ativo'
    ];

    protected $casts = [
        'ativo' => 'boolean'
    ];

    public function setNomeAttribute($value): void
    {
        $nome = trim((string) $value);
        $this->attributes['nome'] = $nome === ''
            ? null
            : mb_convert_case(mb_strtolower($nome, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
    }

    public function setTelefoneAttribute($value): void
    {
        $this->attributes['telefone'] = preg_replace('/\D+/', '', (string) $value);
    }

}
