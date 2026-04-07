<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContatoController;
use App\Http\Controllers\TarefaController;
use App\Http\Controllers\AuthController;

Route::get('/', [ContatoController::class,'form']);

Route::post('/salvar',[ContatoController::class,'salvar']);

Route::get('/tarefas/{user_id}', [TarefaController::class,'index']);

Route::post('/tarefas/criar',[TarefaController::class,'criar']);

Route::post('/tarefas/status/{id}',[TarefaController::class,'atualizarStatus']);

Route::delete('/tarefas/{id}', [TarefaController::class,'excluir']);

Route::post('/login', [AuthController::class, 'login']);

Route::get('/login', function () {
    return view('login');
});
