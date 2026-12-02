<div class="flex min-h-screen">

    {{-- Menu lateral --}}
    <aside class="hidden w-64 shrink-0 flex-col bg-stone-900 text-white md:flex">
        <div class="px-6 py-5">
            <x-logo :light="true" />
        </div>

        <nav class="flex-1 space-y-1 px-3 text-sm font-medium">
            <a href="{{ route('dashboard') }}" class="block rounded-lg bg-orange-600 px-3 py-2">Início</a>

            {{-- Itens que ainda serão desenvolvidos --}}
            @foreach (['Categorias', 'Produtos', 'Pedidos', 'Configurações'] as $item)
                <span class="flex items-center justify-between rounded-lg px-3 py-2 text-stone-400">
                    {{ $item }}
                    <span class="rounded bg-stone-700 px-2 py-0.5 text-stone-300 text-[10px] uppercase">em breve</span>
                </span>
            @endforeach
        </nav>

        <div class="border-t border-stone-700 p-4">
            <button wire:click="logout"
                    class="w-full rounded-lg bg-white px-3 py-2 text-sm font-semibold text-orange-700 hover:bg-orange-50 hover:text-orange-700">
                Sair
            </button>
        </div>
    </aside>

    {{-- Conteúdo --}}
    <div class="flex flex-1 flex-col">
        <header class="flex items-center justify-between border-b border-orange-100 bg-white px-6 py-4">
            <div class="md:hidden"><x-logo /></div>
            <h1 class="hidden text-lg font-semibold text-stone-900 md:block">Painel administrativo</h1>

            <div class="flex items-center gap-3">
                <span class="text-sm text-stone-600">Olá, <strong>{{ auth()->user()->name }}</strong></span>
                <button wire:click="logout" class="rounded-lg border border-orange-200 px-3 py-1.5 text-sm font-medium text-orange-700 hover:bg-orange-50 md:hidden">
                    Sair
                </button>
            </div>
        </header>

        <main class="flex-1 p-6">
            <div class="relative overflow-hidden rounded-2xl shadow">
                <img src="{{ asset('images/restaurante.jpg') }}" alt="" class="absolute inset-0 h-full w-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-stone-900/90 via-stone-900/70 to-orange-600/40"></div>
                <div class="relative p-8 text-white">
                    <h2 class="text-2xl font-bold">Bem-vindo ao seu painel!</h2>
                    <p class="mt-2 max-w-2xl text-stone-200">
                        Aqui você vai gerenciar o cardápio do seu estabelecimento. Em breve será possível
                        cadastrar categorias, produtos e acompanhar pedidos.
                    </p>
                </div>
            </div>

            {{-- Cards de resumo (ainda sem dados) --}}
            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (['Categorias', 'Produtos', 'Pedidos hoje', 'Visitas ao cardápio'] as $card)
                    <div class="rounded-xl border border-orange-100 bg-white p-5 shadow-sm">
                        <p class="text-sm text-stone-500">{{ $card }}</p>
                        <p class="mt-2 text-3xl font-bold text-orange-700">0</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 rounded-xl border-2 border-dashed border-orange-200 bg-white p-10 text-center">
                <p class="font-semibold text-stone-700">Nenhum item cadastrado ainda</p>
                <p class="mt-1 text-sm text-stone-500">Os cadastros serão adicionados nas próximas etapas do projeto.</p>
            </div>
        </main>
    </div>
</div>
