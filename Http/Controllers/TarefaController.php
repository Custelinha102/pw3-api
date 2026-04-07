<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tarefa;

class TarefaController extends Controller
{
    public function index($user_id)
    {
        $tarefas = Tarefa::where('user_id', $user_id)->get();

        return view('tarefas', [
            'tarefas' => $tarefas,
            'user_id' => $user_id
        ]);
    }

    public function criar(Request $request)
    {
        Tarefa::create([
            'user_id' => $request->user_id,
            'titulo' => $request->titulo
        ]);

        return redirect('/tarefas/' . $request->user_id);
    }

    public function atualizarStatus(Request $request, $id)
    {
        $tarefa = Tarefa::findOrFail($id); 
        $tarefa->status = $request->status;
        $tarefa->save();

        return back();
    }

    public function excluir($id)
    {
        Tarefa::destroy($id);

        return back();
    }
}