<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class produto extends Model
{
    use SoftDeletes;

    protected $table = 'produtos';

    protected $fillable = [
        'categoria_id',
        'codigo',
        'nome',
        'descricao',
        'preco_compra',
        'preco_venda',
        'estoque_atual',
        'estoque_minimo',
        'ativo'
    ];
}
