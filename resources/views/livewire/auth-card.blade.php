<div class="rounded-2xl border border-blue-100 bg-white p-8 shadow-xl shadow-blue-100">

    {{-- Abas --}}
    <div class="mb-6 grid grid-cols-2 rounded-lg bg-blue-50 p-1 text-sm font-semibold">
        <button type="button" wire:click="switchTab('login')"
                class="rounded-md py-2 transition {{ $tab === 'login' ? 'bg-white text-blue-700 shadow' : 'text-slate-500 hover:text-blue-600' }}">
            Entrar
        </button>
        <button type="button" wire:click="switchTab('register')"
                class="rounded-md py-2 transition {{ $tab === 'register' ? 'bg-white text-blue-700 shadow' : 'text-slate-500 hover:text-blue-600' }}">
            Criar conta
        </button>
    </div>

    @if ($tab === 'login')
        {{-- LOGIN --}}
        <h2 class="text-xl font-bold text-slate-900">Bem-vindo de volta</h2>
        <p class="mb-6 text-sm text-slate-500">Entre para acessar seu painel.</p>

        <form wire:submit="login" class="space-y-4">
            <div>
                <label for="loginEmail" class="mb-1 block text-sm font-medium text-slate-700">E-mail</label>
                <input id="loginEmail" type="email" wire:model="loginEmail" autocomplete="email"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                @error('loginEmail') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="loginPassword" class="mb-1 block text-sm font-medium text-slate-700">Senha</label>
                <input id="loginPassword" type="password" wire:model="loginPassword" autocomplete="current-password"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                @error('loginPassword') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" wire:model="remember" class="rounded border-slate-300 text-blue-600">
                Lembrar de mim
            </label>

            <button type="submit" wire:loading.attr="disabled"
                    class="w-full rounded-lg bg-blue-600 px-4 py-3 font-semibold text-white transition hover:bg-blue-700 disabled:opacity-60">
                <span wire:loading.remove wire:target="login">Entrar</span>
                <span wire:loading wire:target="login">Entrando...</span>
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-500">
            Ainda não tem conta?
            <button type="button" wire:click="switchTab('register')" class="font-semibold text-blue-600 hover:underline">Cadastre-se</button>
        </p>
    @else
        {{-- CADASTRO --}}
        <h2 class="text-xl font-bold text-slate-900">Crie sua conta</h2>
        <p class="mb-6 text-sm text-slate-500">Leva menos de um minuto.</p>

        <form wire:submit="register" class="space-y-4">
            <div>
                <label for="name" class="mb-1 block text-sm font-medium text-slate-700">Nome</label>
                <input id="name" type="text" wire:model="name" autocomplete="name"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="mb-1 block text-sm font-medium text-slate-700">E-mail</label>
                <input id="email" type="email" wire:model="email" autocomplete="email"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="mb-1 block text-sm font-medium text-slate-700">Senha</label>
                <input id="password" type="password" wire:model="password" autocomplete="new-password"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password_confirmation" class="mb-1 block text-sm font-medium text-slate-700">Confirmar senha</label>
                <input id="password_confirmation" type="password" wire:model="password_confirmation" autocomplete="new-password"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
            </div>

            <button type="submit" wire:loading.attr="disabled"
                    class="w-full rounded-lg bg-blue-600 px-4 py-3 font-semibold text-white transition hover:bg-blue-700 disabled:opacity-60">
                <span wire:loading.remove wire:target="register">Criar conta</span>
                <span wire:loading wire:target="register">Criando...</span>
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-500">
            Já tem conta?
            <button type="button" wire:click="switchTab('login')" class="font-semibold text-blue-600 hover:underline">Entrar</button>
        </p>
    @endif
</div>
