<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class SocialiteController extends Controller
{
    /**
     * Redireciona para o Google para autenticação
     */
    public function redirectToGoogle()
    {
        try {
            return \Socialite::driver('google')->redirect();
        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'Erro ao conectar com Google: ' . $e->getMessage());
        }
    }

    /**
     * Obtém o usuário do Google e faz login
     */
    public function handleGoogleCallback()
    {
        try {
            $user = \Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'Erro ao conectar com Google: ' . $e->getMessage());
        }

        // Verifica se o usuário já existe
        $authUser = User::where('email', $user->getEmail())->first();

        if ($authUser) {
            Auth::login($authUser, true);
        } else {
            // Cria um novo usuário
            $newUser = User::create([
                'name' => $user->getName() ?? 'Usuário Google',
                'email' => $user->getEmail(),
                'google_id' => $user->getId(),
                'password' => bcrypt(uniqid()),
            ]);

            Auth::login($newUser, true);
        }

        return redirect('/dashboard');
    }
}

