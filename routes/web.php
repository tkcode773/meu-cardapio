<?php

use App\Livewire\Admin\Dashboard;
use Illuminate\Support\Facades\Route;

// Página inicial (informações do SaaS + card de login/cadastro)
Route::view('/', 'home')->name('home');

// O Laravel manda quem não está logado para a rota "login".
// Aqui ela só redireciona para a home, onde fica o card de login.
Route::redirect('/login', '/')->name('login');

// Área administrativa (só para usuários logados)
Route::middleware('auth')->group(function () {
    Route::get('/admin', Dashboard::class)->name('dashboard');
});
