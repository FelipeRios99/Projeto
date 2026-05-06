<?php

namespace App\Http\Requests\StoreProdutoRequest;

use App\Https\Requests\StoreProdutoRequest;
use App\Htpps\Requests\UpdateProdutoRequest;
use Apps\Models\Produto;
use Apps\Models\User;
use App\Models\Usuario;

class ProdutoController extends Controller
{

public function onetoone()
{


$produtos = Produto::all();

dd($produtos[0]->usuario_OTO->nome);

}

public function create()
{

$produtos = [
[
'Produto' => 'lixadeira',
'preco' => 30000,
'usuario_id' => 'wdsiiwahd-snawnd10r-49fda3riha'
],

[
 'produto' => 'grampeador',
 'preco' => 10000,
 'usuario_id' => 'fiai3rha-ncfui3ahr-83fafdar'
],

[
'produto' => 'serra circular',
'preco' => 50000,
'usuario_id' => 'wijdia389-h109rjaiou-93u190ufa'
],

[
'produto' => 'motoserra',
'preco' => 100000,
'usuario_id' => 'fgjw490fjsi48-i943insv4h8g-9fgjisa4y8hgs4'
],

[
'produto' => 'furadeira',
'preco' => 20000,
'usuario_id' => 'f9w4i3h9-3h9a8s7d-9f8a3h9a8s7'
],

[
'produto' => 'parafusadeira/furadeira',
'preco' => 15000,
'usuario_id' => '9f4fo3kir-0sa3kf0j239-9f8a3h9a8s7'
],
[
'produto' => 'esmerilhadeira',
'preco' => 25000, 
'usuario_id' => '38fusna328-hf092rujap2-rj9gs34rar'
]
];

foreach ($produtos as $p){
Produto::create($p);
       }
    }
} 
