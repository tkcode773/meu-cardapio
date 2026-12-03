<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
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

    // Os botões da home ("Criar meu cardápio", "Entrar") disparam o evento auth-tab
    #[On('auth-tab')]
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
        ], [
            'loginEmail.required' => 'Digite seu e-mail.',
            'loginEmail.email' => 'Digite um e-mail válido, como voce@seurestaurante.com.',
            'loginPassword.required' => 'Digite sua senha.',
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
        ], [
            'name.required' => 'Digite seu nome.',
            'name.max' => 'O nome pode ter no máximo 255 caracteres.',
            'email.required' => 'Digite seu e-mail.',
            'email.email' => 'Digite um e-mail válido, como voce@seurestaurante.com.',
            'email.max' => 'O e-mail pode ter no máximo 255 caracteres.',
            'email.unique' => 'Este e-mail já tem conta. Use a aba Entrar.',
            'password.required' => 'Crie uma senha.',
            'password.min' => 'A senha precisa ter pelo menos 8 caracteres.',
            'password.confirmed' => 'As duas senhas não são iguais. Digite de novo.',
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
