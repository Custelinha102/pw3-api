<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $dados = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($dados)) {

            $user = Auth::user();

            return redirect('/tarefas/' . $user->id);
        }

        return back()->withErrors([
            'email' => 'Email ou senha inválidos'
        ]);
    }
}