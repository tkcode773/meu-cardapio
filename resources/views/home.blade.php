<x-layouts.app title="Meu Cardápio - Cardápio digital para o seu negócio">

    {{-- Barra do topo --}}
    <header class="border-b border-blue-100 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
            <x-logo />
            <nav class="hidden gap-6 text-sm font-medium text-slate-600 md:flex">
                <a href="#recursos" class="hover:text-blue-600">Recursos</a>
                <a href="#como-funciona" class="hover:text-blue-600">Como funciona</a>
            </nav>
        </div>
    </header>

    <main class="bg-gradient-to-b from-blue-50 to-white">
        <div class="mx-auto grid max-w-7xl gap-12 px-6 py-12 lg:grid-cols-5 lg:py-20">

            {{-- Lado esquerdo: informações do SaaS --}}
            <section class="lg:col-span-3">
                <span class="inline-block rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-blue-700">
                    Cardápio digital
                </span>

                <h1 class="mt-4 text-4xl font-extrabold leading-tight text-slate-900 md:text-5xl">
                    Seu cardápio online, <span class="text-blue-600">bonito e sempre atualizado.</span>
                </h1>

                <p class="mt-4 max-w-xl text-lg text-slate-600">
                    O Meu Cardápio é uma plataforma para restaurantes, lanchonetes e lojas criarem
                    seu cardápio digital em minutos. Seus clientes acessam pelo celular, sem precisar baixar nada.
                </p>

                {{-- Recursos --}}
                <div id="recursos" class="mt-10 grid gap-4 sm:grid-cols-2">
                    @foreach ([
                        ['titulo' => 'Acesso por QR Code', 'texto' => 'O cliente aponta a câmera e já vê o cardápio na mesa.'],
                        ['titulo' => 'Atualização na hora', 'texto' => 'Mudou o preço ou acabou um item? Altere em segundos.'],
                        ['titulo' => 'Fotos e categorias', 'texto' => 'Organize seus produtos com imagens e descrições.'],
                        ['titulo' => 'Painel simples', 'texto' => 'Gerencie tudo por um painel fácil de usar.'],
                    ] as $recurso)
                        <div class="rounded-xl border border-blue-100 bg-white p-5 shadow-sm">
                            <div class="mb-3 h-2 w-10 rounded-full bg-blue-600"></div>
                            <h3 class="font-semibold text-slate-900">{{ $recurso['titulo'] }}</h3>
                            <p class="mt-1 text-sm text-slate-600">{{ $recurso['texto'] }}</p>
                        </div>
                    @endforeach
                </div>

                {{-- Como funciona --}}
                <div id="como-funciona" class="mt-12">
                    <h2 class="text-2xl font-bold text-slate-900">Como funciona</h2>
                    <ol class="mt-6 space-y-4">
                        @foreach ([
                            'Crie sua conta grátis ao lado.',
                            'Cadastre suas categorias e produtos no painel.',
                            'Compartilhe o link ou o QR Code com seus clientes.',
                        ] as $i => $passo)
                            <li class="flex items-start gap-4">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-600 text-sm font-bold text-white">
                                    {{ $i + 1 }}
                                </span>
                                <p class="pt-1 text-slate-700">{{ $passo }}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </section>

            {{-- Lado direito: card de login / cadastro --}}
            <aside class="lg:col-span-2">
                <div class="lg:sticky lg:top-8">
                    @guest
                        <livewire:auth-card />
                    @else
                        <div class="rounded-2xl border border-blue-100 bg-white p-8 text-center shadow-xl shadow-blue-100">
                            <p class="text-slate-600">Você já está logado como</p>
                            <p class="mt-1 text-lg font-semibold text-slate-900">{{ auth()->user()->name }}</p>
                            <a href="{{ route('dashboard') }}"
                               class="mt-6 inline-block w-full rounded-lg bg-blue-600 px-4 py-3 font-semibold text-white hover:bg-blue-700">
                                Ir para o painel
                            </a>
                        </div>
                    @endguest
                </div>
            </aside>
        </div>
    </main>

    <footer class="border-t border-blue-100 bg-white">
        <div class="mx-auto max-w-7xl px-6 py-6 text-center text-sm text-slate-500">
            &copy; {{ date('Y') }} Meu Cardápio. Todos os direitos reservados.
        </div>
    </footer>

</x-layouts.app>
