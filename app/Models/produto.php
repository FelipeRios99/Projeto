<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use illumate\Database\Eloquent\Concerns\HasUuids;
use illuminate\Database\Eloquent\Relactions\HasOne;

#[Table(name:'usuarios',keyType:'string',incretementing:false)]
#[Fillable(['produto','preco','usuario_id'])]
class usuario extends User
{

use HasUuids;

protected  function casts(): array
{
    return [
        'senha' => 'hashed',
    ];
 }

public function produto_OTO(): HasOne
{
    return $this->hasOne(Produto::class);

    }
}