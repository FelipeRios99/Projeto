<?php

use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\ExemploMiddleware;
use App\Htpp\Middleware\verifyAutentication;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::Middleware(verifyAutentication::class)->group(function () {

Route::get('/usuarios',[UserController::class, 'index'])
->name('usuarios.index');

Route::get('/usuarios/{usuarios}/edit', [UserController::class, 'edit'])
->whereUuid('id')
->name('usuarios.edit');

});

Route::get('/', function (){

$usuarios = DB::table('usuarios')->get();

return view('exemplo', ['usuarios' => $usuarios]);

});

Routes::get('/login', [UserController::class, 'login']);
Route::post('/login', [UserController::class, 'authenticate']);

Route::get('/produtos/onetoone', [ProdutoController::class, 'onetoone']);

Route::get('/produtos/create', [ProdutoController::class, 'create']);

Route::get('/produtos', [ProdutoController::class, 'store'])
->name('produtos.store');

Route::get('/usuarios/{id}/delete', [UserController::class, 'destroy'])
->name('usuarios.destroy');