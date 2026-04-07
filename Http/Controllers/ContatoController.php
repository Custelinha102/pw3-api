<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contato;
use App\Models\User;

class ContatoController extends Controller
{
    public function form()
    {
        return view('form');
    }

    public function salvar(Request $request)
    {
        $request->validate([
            'nome' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed'
        ]);

        Contato::create([
            'nome' => $request->nome,
            'email' => $request->email,
            'senha' => bcrypt($request->password),
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            $user = User::create([
                'name' => $request->nome,
                'email' => $request->email,
                'password' => bcrypt($request->password)
            ]);
        }

        return redirect()->to('/tarefas/' . $user->id);
    }

    public function indexApi()
    {
        return Contato::all();
    }

    public function storeApi(Request $request)
    {
        $contato = new Contato();

        $contato->nome = $request->nome;
        $contato->email = $request->email;
        $contato->senha = bcrypt($request->senha);
        $contato->created_at = now();
        $contato->updated_at = now();

        $contato->save();
    }
}