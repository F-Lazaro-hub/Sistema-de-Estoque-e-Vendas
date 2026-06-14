<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class venda extends Model
{
    use SoftDeletes;

    protected $table = 'vendas';

    protected $fillable = [
        'vendedor_id',
        'data_venda',
        'valor_total',
        'observacao'
    ];
}
