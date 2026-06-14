<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class vendedor extends Model
{
    use SoftDeletes;
    protected $table = 'vendedores';

    protected $fillable = [
            'nome',
            'cpf',
            'telefone',
            'email',
            'percentual_comissao',
            'ativo'
    ];
}
