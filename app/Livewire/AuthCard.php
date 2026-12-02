<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class AuthCard extends Component
{
    // Aba ativa do card: 'login' ou 'register'
    public string $tab = 'login';

    // Campos do login
    public string $loginEmail = '';
    public string $loginPassword = '';
    public bool $remember = false;

    // Campos do cadastro
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function switchTab(string $tab): void
    {
        $this->tab = $tab === 'register' ? 'register' : 'login';
        $this->resetErrorBag();
    }

    public function login()
    {
        $this->validate([
            'loginEmail' => ['required', 'email'],
            'loginPassword' => ['required'],
        ], [], [
            'loginEmail' => 'e-mail',
            'loginPassword' => 'senha',
        ]);

        $credentials = [
            'email' => $this->loginEmail,
            'password' => $this->loginPassword,
        ];

        if (! Auth::attempt($credentials, $this->remember)) {
            $this->addError('loginEmail', 'E-mail ou senha incorretos.');
            return;
        }

        session()->regenerate();

        return $this->redirectRoute('dashboard');
    }

    public function register()
    {
        $data = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'min:8', 'confirmed'],
        ], [], [
            'name' => 'nome',
            'email' => 'e-mail',
            'password' => 'senha',
        ]);

        // O model User já criptografa a senha (cast "hashed")
        $user = User::create($data);

        Auth::login($user);
        session()->regenerate();

        return $this->redirectRoute('dashboard');
    }

    public function render()
    {
        return view('livewire.auth-card');
    }
}
