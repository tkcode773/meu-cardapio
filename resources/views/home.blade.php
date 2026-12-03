<x-layouts.app title="Meu Cardápio - Cardápio digital para o seu negócio">

    {{-- Barra do topo --}}
    <header class="sticky top-0 z-20 border-b border-orange-100 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
            <x-logo />
            <nav class="hidden gap-6 text-sm font-medium text-stone-600 md:flex">
                <a href="#recursos" class="hover:text-orange-600">Recursos</a>
                <a href="#como-funciona" class="hover:text-orange-600">Como funciona</a>
                <a href="#para-quem" class="hover:text-orange-600">Para quem é</a>
                <a href="#equipe" class="hover:text-orange-600">Equipe</a>
            </nav>
        </div>
    </header>

    <main class="bg-gradient-to-b from-orange-50 via-orange-50/40 to-white">
        <div class="mx-auto grid max-w-7xl gap-12 px-6 py-12 lg:grid-cols-5 lg:py-16">

            {{-- Lado esquerdo: informações do SaaS --}}
            <section class="lg:col-span-3">
                <span class="inline-block rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-orange-700">
                    Cardápio digital
                </span>

                <h1 class="mt-4 text-4xl font-extrabold leading-tight text-stone-900 md:text-5xl">
                    Seu cardápio online, <span class="text-orange-600">bonito e sempre atualizado.</span>
                </h1>

                <p class="mt-4 max-w-xl text-lg text-stone-600">
                    O Meu Cardápio é uma plataforma para restaurantes, lanchonetes e lojas criarem
                    seu cardápio digital em minutos. Seus clientes acessam pelo celular, sem precisar baixar nada.
                </p>

                {{-- Foto principal com um "prato do dia" por cima --}}
                <div class="relative mt-8">
                    <img src="{{ asset('images/hero.jpg') }}"
                         alt="Mesa com vários pratos de comida"
                         class="h-64 w-full rounded-2xl object-cover shadow-lg md:h-80">

                    <div class="absolute -bottom-6 left-4 flex items-center gap-3 rounded-xl bg-white p-3 pr-5 shadow-xl md:left-6">
                        <img src="{{ asset('images/hamburguer.jpg') }}" alt="" class="h-12 w-12 rounded-lg object-cover">
                        <div>
                            <p class="text-sm font-semibold text-stone-900">Hambúrguer artesanal</p>
                            <p class="text-sm font-bold text-orange-600">R$ 32,90</p>
                        </div>
                    </div>

                    <div class="absolute -top-4 right-4 rounded-full bg-orange-600 px-4 py-2 text-sm font-semibold text-white shadow-lg">
                        Sem baixar app
                    </div>
                </div>

                {{-- Recursos --}}
                <div id="recursos" class="mt-14 grid scroll-mt-24 gap-4 sm:grid-cols-2">
                    @foreach ([
                        [
                            'titulo' => 'Acesso por QR Code',
                            'texto' => 'O cliente aponta a câmera e já vê o cardápio na mesa.',
                            'icone' => 'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h2v2h-2zM18 18h2v2h-2zM14 18h2v2h-2zM18 14h2v2h-2z',
                        ],
                        [
                            'titulo' => 'Atualização na hora',
                            'texto' => 'Mudou o preço ou acabou um item? Altere em segundos.',
                            'icone' => 'M12 6v6l4 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z',
                        ],
                        [
                            'titulo' => 'Fotos e categorias',
                            'texto' => 'Organize seus produtos com imagens e descrições.',
                            'icone' => 'M4 5h16v14H4zM4 16l5-5 4 4 3-3 4 4M15 9h.01',
                        ],
                        [
                            'titulo' => 'Painel simples',
                            'texto' => 'Gerencie tudo por um painel fácil de usar.',
                            'icone' => 'M4 4h7v9H4zM13 4h7v5h-7zM13 11h7v9h-7zM4 15h7v5H4z',
                        ],
                    ] as $recurso)
                        <div class="rounded-xl border border-orange-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-lg bg-orange-100 text-orange-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="{{ $recurso['icone'] }}" />
                                </svg>
                            </div>
                            <h3 class="font-semibold text-stone-900">{{ $recurso['titulo'] }}</h3>
                            <p class="mt-1 text-sm text-stone-600">{{ $recurso['texto'] }}</p>
                        </div>
                    @endforeach
                </div>

                {{-- Como funciona --}}
                <div id="como-funciona" class="mt-12 scroll-mt-24">
                    <h2 class="text-2xl font-bold text-stone-900">Como funciona</h2>
                    <ol class="mt-6 space-y-4">
                        @foreach ([
                            'Crie sua conta grátis ao lado.',
                            'Cadastre suas categorias e produtos no painel.',
                            'Compartilhe o link ou o QR Code com seus clientes.',
                        ] as $i => $passo)
                            <li class="flex items-start gap-4">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-orange-600 text-sm font-bold text-white">
                                    {{ $i + 1 }}
                                </span>
                                <p class="pt-1 text-stone-700">{{ $passo }}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </section>

            {{-- Lado direito: card de login / cadastro --}}
            <aside class="lg:col-span-2">
                <div class="lg:sticky lg:top-24">
                    @guest
                        <livewire:auth-card />
                    @else
                        <div class="rounded-2xl border border-orange-100 bg-white p-8 text-center shadow-xl shadow-orange-100">
                            <p class="text-stone-600">Você já está logado como</p>
                            <p class="mt-1 text-lg font-semibold text-stone-900">{{ auth()->user()->name }}</p>
                            <a href="{{ route('dashboard') }}"
                               class="mt-6 inline-block w-full rounded-lg bg-orange-600 px-4 py-3 font-semibold text-white hover:bg-orange-700">
                                Ir para o painel
                            </a>
                        </div>
                    @endguest
                </div>
            </aside>
        </div>

        {{-- Para quem é --}}
        <section id="para-quem" class="mx-auto max-w-7xl scroll-mt-24 px-6 pb-16">
            <h2 class="text-2xl font-bold text-stone-900">Feito para todo tipo de negócio</h2>
            <p class="mt-2 text-stone-600">Do food truck ao restaurante, o seu cardápio fica pronto do mesmo jeito.</p>

            <div class="mt-6 grid gap-4 sm:grid-cols-3">
                @foreach ([
                    ['foto' => 'hamburguer.jpg', 'nome' => 'Hamburguerias', 'alt' => 'Hambúrguer artesanal'],
                    ['foto' => 'pizza.jpg', 'nome' => 'Pizzarias', 'alt' => 'Pizza fatiada sobre tábua'],
                    ['foto' => 'salada.jpg', 'nome' => 'Restaurantes e saudáveis', 'alt' => 'Bowl de salada com frango'],
                ] as $negocio)
                    <div class="group relative overflow-hidden rounded-2xl shadow-sm">
                        <img src="{{ asset('images/' . $negocio['foto']) }}" alt="{{ $negocio['alt'] }}"
                             class="h-48 w-full object-cover transition duration-300 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-stone-900/80 via-stone-900/10 to-transparent"></div>
                        <p class="absolute bottom-4 left-4 text-lg font-semibold text-white">{{ $negocio['nome'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Equipe --}}
        <section id="equipe" class="mx-auto max-w-7xl scroll-mt-24 px-6 pb-16">
            <h2 class="text-2xl font-bold text-stone-900">Equipe</h2>
            <p class="mt-2 text-stone-600">Quem desenvolveu o Meu Cardápio.</p>

            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (['Manoel Carlos', 'Gustavo Fernandes', 'Eduardo Miguel', 'Victor Gabriel'] as $integrante)
                    <div class="flex items-center gap-4 rounded-xl border border-orange-100 bg-white p-5 shadow-sm">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-orange-600 font-bold text-white">
                            {{ collect(explode(' ', $integrante))->map(fn ($parte) => mb_substr($parte, 0, 1))->join('') }}
                        </span>
                        <div>
                            <p class="font-semibold text-stone-900">{{ $integrante }}</p>
                            <p class="text-sm text-stone-500">Desenvolvedor</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </main>

    <footer class="bg-stone-900">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-6 py-8 text-sm text-stone-400 md:flex-row">
            <x-logo :light="true" />
            <p class="text-center">&copy; {{ date('Y') }} Meu Cardápio. Todos os direitos reservados.</p>
            <p>Fotos: <a href="https://unsplash.com" target="_blank" rel="noopener" class="underline hover:text-white">Unsplash</a></p>
        </div>
    </footer>

</x-layouts.app>
