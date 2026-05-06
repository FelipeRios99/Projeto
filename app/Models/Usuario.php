<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Table(name:'usuarios',keyType:'string',incrementing:false)]
#[Fillable(['nome','email','senha'])]
class Usuario extends User
{
    use HasUuids;

    protected function casts(): array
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