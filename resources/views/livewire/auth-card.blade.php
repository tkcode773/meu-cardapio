<div class="rounded-3xl border-2 border-tinta bg-papel p-7 shadow-cartaz sm:p-8">
    @php
        $campo = 'w-full rounded-xl border-2 border-tinta/25 bg-papel px-3.5 py-2.5 outline-none transition placeholder:text-[#756b5c] hover:border-tinta/45 focus:border-tinta focus:ring-4 focus:ring-cartaz';
        $erro = 'mt-1.5 text-sm font-semibold text-pincel';
        $rotulo = 'mb-1.5 block text-sm font-semibold';
    @endphp

    {{-- Abas --}}
    <div class="mb-7 grid grid-cols-2 gap-1 rounded-xl bg-cartaz p-1 text-sm font-extrabold" role="tablist">
        <button type="button" wire:click="switchTab('login')" role="tab" aria-selected="{{ $tab === 'login' ? 'true' : 'false' }}"
                class="rounded-lg py-2.5 transition {{ $tab === 'login' ? 'bg-tinta text-cartaz' : 'text-tinta hover:bg-cartaz-escuro/40' }}">
            Entrar
        </button>
        <button type="button" wire:click="switchTab('register')" role="tab" aria-selected="{{ $tab === 'register' ? 'true' : 'false' }}"
                class="rounded-lg py-2.5 transition {{ $tab === 'register' ? 'bg-tinta text-cartaz' : 'text-tinta hover:bg-cartaz-escuro/40' }}">
            Criar conta
        </button>
    </div>

    @if ($tab === 'login')
        {{-- LOGIN --}}
        <h2 class="font-display text-3xl">Bem-vindo de volta</h2>
        <p class="mb-6 mt-1 text-sm text-tinta-suave">Entre para acessar seu painel.</p>

        <form wire:submit="login" class="space-y-4">
            <div>
                <label for="loginEmail" class="{{ $rotulo }}">E-mail</label>
                <input id="loginEmail" type="email" wire:model="loginEmail" autocomplete="email" placeholder="voce@seurestaurante.com"
                       class="{{ $campo }}" @error('loginEmail') aria-invalid="true" aria-describedby="loginEmail-erro" @enderror>
                @error('loginEmail') <p id="loginEmail-erro" class="{{ $erro }}">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="loginPassword" class="{{ $rotulo }}">Senha</label>
                <input id="loginPassword" type="password" wire:model="loginPassword" autocomplete="current-password"
                       class="{{ $campo }}" @error('loginPassword') aria-invalid="true" aria-describedby="loginPassword-erro" @enderror>
                @error('loginPassword') <p id="loginPassword-erro" class="{{ $erro }}">{{ $message }}</p> @enderror
            </div>

            <label class="flex items-center gap-2.5 text-sm">
                <input type="checkbox" wire:model="remember" class="h-4 w-4 rounded border-2 border-tinta accent-pincel">
                Lembrar de mim
            </label>

            <button type="submit" wire:loading.attr="disabled"
                    class="w-full rounded-xl bg-pincel px-4 py-3.5 font-extrabold text-white transition hover:bg-pincel-escuro disabled:cursor-wait disabled:opacity-70">
                <span wire:loading.remove wire:target="login">Entrar</span>
                <span wire:loading wire:target="login">Entrando...</span>
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-tinta-suave">
            Ainda não tem conta?
            <button type="button" wire:click="switchTab('register')" class="font-extrabold text-pincel underline">Cadastre-se</button>
        </p>
    @else
        {{-- CADASTRO --}}
        <h2 class="font-display text-3xl">Crie sua conta</h2>
        <p class="mb-6 mt-1 text-sm text-tinta-suave">Leva menos de um minuto.</p>

        <form wire:submit="register" class="space-y-4">
            <div>
                <label for="name" class="{{ $rotulo }}">Nome</label>
                <input id="name" type="text" wire:model="name" autocomplete="name"
                       class="{{ $campo }}" @error('name') aria-invalid="true" aria-describedby="name-erro" @enderror>
                @error('name') <p id="name-erro" class="{{ $erro }}">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="{{ $rotulo }}">E-mail</label>
                <input id="email" type="email" wire:model="email" autocomplete="email" placeholder="voce@seurestaurante.com"
                       class="{{ $campo }}" @error('email') aria-invalid="true" aria-describedby="email-erro" @enderror>
                @error('email') <p id="email-erro" class="{{ $erro }}">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="{{ $rotulo }}">Senha <span class="font-normal text-tinta-suave">(mínimo 8 caracteres)</span></label>
                <input id="password" type="password" wire:model="password" autocomplete="new-password"
                       class="{{ $campo }}" @error('password') aria-invalid="true" aria-describedby="password-erro" @enderror>
                @error('password') <p id="password-erro" class="{{ $erro }}">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password_confirmation" class="{{ $rotulo }}">Confirmar senha</label>
                <input id="password_confirmation" type="password" wire:model="password_confirmation" autocomplete="new-password"
                       class="{{ $campo }}">
            </div>

            <button type="submit" wire:loading.attr="disabled"
                    class="w-full rounded-xl bg-pincel px-4 py-3.5 font-extrabold text-white transition hover:bg-pincel-escuro disabled:cursor-wait disabled:opacity-70">
                <span wire:loading.remove wire:target="register">Criar meu cardápio</span>
                <span wire:loading wire:target="register">Criando...</span>
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-tinta-suave">
            Já tem conta?
            <button type="button" wire:click="switchTab('login')" class="font-extrabold text-pincel underline">Entrar</button>
        </p>
    @endif
</div>
