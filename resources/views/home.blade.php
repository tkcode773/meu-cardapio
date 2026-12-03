<x-layouts.app title="Meu Cardápio - Cardápio digital para o seu negócio">

    @php
        // Ação principal: quem não tem conta vai para o cadastro; quem já entrou vai para o painel.
        $abrirCadastro = "\$dispatch('auth-tab', { tab: 'register' }); document.getElementById('comecar').scrollIntoView(); setTimeout(() => document.getElementById('name')?.focus({ preventScroll: true }), 450)";
        $abrirLogin = "\$dispatch('auth-tab', { tab: 'login' }); document.getElementById('comecar').scrollIntoView(); setTimeout(() => document.getElementById('loginEmail')?.focus({ preventScroll: true }), 450)";
    @endphp

    {{-- ===== Topo + demonstração (campo amarelo do cartaz) ===== --}}
    <div class="bg-cartaz">
        <header class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-6 py-5">
            <x-logo />
            <nav class="flex items-center gap-6 text-sm font-semibold">
                <a href="#como-funciona" class="hidden hover:underline md:inline">Como funciona</a>
                <a href="#para-quem" class="hidden hover:underline md:inline">Para quem é</a>
                <a href="#equipe" class="hidden hover:underline md:inline">Equipe</a>
                @guest
                    <button type="button" x-data @click="{{ $abrirLogin }}"
                            class="rounded-full border-2 border-tinta px-4 py-1.5 transition hover:bg-tinta hover:text-cartaz">
                        Entrar
                    </button>
                @else
                    <a href="{{ route('dashboard') }}" class="rounded-full border-2 border-tinta px-4 py-1.5 transition hover:bg-tinta hover:text-cartaz">
                        Meu painel
                    </a>
                @endguest
            </nav>
        </header>

        <section
            x-data="{
                preco: '32,90',
                esgotado: false,
                colado: false,
                get mudou() {
                    return this.precoFormatado !== 'R$ 32,90';
                },
                get precoFormatado() {
                    const numero = parseFloat(String(this.preco).replace(/\./g, '').replace(',', '.'));
                    if (Number.isNaN(numero)) return 'R$ —';
                    return 'R$ ' + numero.toFixed(2).replace('.', ',');
                },
                colar() {
                    this.colado = false;
                    requestAnimationFrame(() => this.colado = true);
                },
            }"
            class="mx-auto grid max-w-7xl gap-x-12 gap-y-8 px-6 pb-14 pt-2 sm:pt-6 lg:grid-cols-12 lg:items-center lg:pb-24 lg:pt-10"
        >
            {{-- Título + ação --}}
            <div class="lg:col-span-7 lg:row-start-1 lg:self-end">
                <h1 class="font-display text-[2.6rem] leading-[1.02] text-balance sm:text-6xl xl:text-7xl">
                    Mudou o preço? <span class="text-pincel">O cardápio já mudou.</span>
                </h1>

                <p class="mt-4 max-w-[34rem] text-lg text-tinta-suave sm:mt-6">
                    Seu cardápio no celular do cliente, sem app para baixar.
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-3 sm:mt-8">
                    @guest
                        <button type="button" x-data @click="{{ $abrirCadastro }}"
                                class="rounded-xl bg-pincel px-7 py-4 text-lg font-extrabold text-white shadow-cartaz transition duration-200 ease-[var(--ease-saida)] hover:-translate-y-0.5 hover:bg-pincel-escuro">
                            Criar meu cardápio grátis
                        </button>
                        <button type="button" x-data @click="{{ $abrirLogin }}" class="font-semibold underline">
                            Já tenho conta
                        </button>
                    @else
                        <a href="{{ route('dashboard') }}"
                           class="rounded-xl bg-pincel px-7 py-4 text-lg font-extrabold text-white shadow-cartaz transition hover:bg-pincel-escuro">
                            Ir para o meu painel
                        </a>
                    @endguest
                </div>
            </div>

            {{-- Etiqueta de preço: o controle da demonstração --}}
            <div class="lg:col-span-7 lg:row-start-2 lg:self-start">
                <p class="text-sm font-semibold">Experimente: você é o dono, mude o preço do X-Burger.</p>

                <div class="etiqueta mt-3 flex max-w-md -rotate-1 items-stretch bg-papel transition focus-within:rotate-0 focus-within:ring-4 focus-within:ring-tinta">
                    <label for="demo-preco" class="flex items-center border-r-2 border-dashed border-tinta/30 py-2 pl-10 pr-4 text-sm font-semibold leading-tight">
                        X-Burger<br>artesanal
                    </label>
                    <div class="flex flex-1 items-center gap-2 px-4 py-1">
                        <span class="font-display text-3xl text-pincel sm:text-4xl" aria-hidden="true">R$</span>
                        <input id="demo-preco" type="text" inputmode="decimal" maxlength="6"
                               x-model="preco" @input="colar()"
                               aria-label="Preço do X-Burger em reais"
                               class="w-full min-w-0 bg-transparent font-display text-5xl text-pincel tabular-nums outline-none focus-visible:outline-none sm:text-6xl">
                    </div>
                </div>

            </div>

            {{-- Celular com o cardápio de exemplo, que reage à etiqueta --}}
            <div class="lg:col-span-5 lg:col-start-8 lg:row-span-3 lg:row-start-1">
                <div class="mx-auto w-full max-w-[320px] rounded-[2.75rem] bg-tinta p-3 shadow-[0_30px_60px_-20px_rgb(22_18_13/0.55)]">
                    <div class="overflow-hidden rounded-[2.2rem] bg-papel">
                        <div class="relative h-16 lg:h-32">
                            <img src="{{ asset('images/hero.jpg') }}" alt="" class="h-full w-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-tinta/85 to-tinta/10"></div>
                            <div class="absolute bottom-3 left-4 right-4 text-white">
                                <p class="font-display text-xl leading-tight">Lanchonete do Bairro</p>
                                <p class="text-xs text-white/85">Aberto até 23h · Cardápio de exemplo</p>
                            </div>
                        </div>

                        <div class="flex gap-2 border-b border-linha px-4 py-3 text-xs font-semibold">
                            <span class="rounded-full bg-tinta px-3 py-1 text-cartaz">Lanches</span>
                            <span class="rounded-full px-3 py-1 text-tinta-suave">Pizzas</span>
                            <span class="rounded-full px-3 py-1 text-tinta-suave">Saladas</span>
                        </div>

                        <ul class="divide-y divide-linha px-4">
                            <li class="flex items-center gap-3 py-3" :class="esgotado && 'opacity-55'">
                                <img src="{{ asset('images/hamburguer.jpg') }}" alt="X-Burger artesanal" class="h-14 w-14 shrink-0 rounded-xl object-cover">
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-semibold" :class="esgotado && 'line-through'">X-Burger artesanal</p>
                                    <p class="truncate text-xs text-tinta-suave">Pão brioche, blend 160 g, queijo</p>
                                </div>
                                <div x-show="!esgotado" class="text-right leading-tight">
                                    {{-- Como no cartaz de oferta: o preço antigo riscado, o novo pintado por cima --}}
                                    <s x-show="mudou" x-cloak class="block text-[11px] font-semibold text-tinta-suave decoration-pincel decoration-2">de R$ 32,90</s>
                                    <span :class="colado && 'preco-colado'" @animationend="colado = false"
                                          class="inline-block rounded-md px-1 font-display text-lg text-pincel tabular-nums" x-text="precoFormatado">R$ 32,90</span>
                                </div>
                                <span x-show="esgotado" x-cloak class="rounded-md bg-tinta px-2 py-1 text-[11px] font-extrabold uppercase text-cartaz">Esgotado</span>
                            </li>
                            <li class="flex items-center gap-3 py-3">
                                <img src="{{ asset('images/pizza.jpg') }}" alt="Pizza de frango" class="h-14 w-14 shrink-0 rounded-xl object-cover">
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-semibold">Pizza de frango</p>
                                    <p class="truncate text-xs text-tinta-suave">Inteira, 8 fatias</p>
                                </div>
                                <span class="font-display text-lg text-pincel tabular-nums">R$ 49,90</span>
                            </li>
                            <li class="flex items-center gap-3 py-3">
                                <img src="{{ asset('images/salada.jpg') }}" alt="Salada com frango grelhado" class="h-14 w-14 shrink-0 rounded-xl object-cover">
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-semibold">Salada com frango</p>
                                    <p class="truncate text-xs text-tinta-suave">Folhas, ovo, milho, tomate</p>
                                </div>
                                <span class="font-display text-lg text-pincel tabular-nums">R$ 28,00</span>
                            </li>
                        </ul>

                        <div class="flex items-center justify-center gap-2 border-t border-linha py-3 text-xs text-tinta-suave">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h2v2h-2zM18 18h2v2h-2zM14 18h2v2h-2zM18 14h2v2h-2z"/></svg>
                            Aberto pelo QR Code da mesa
                        </div>
                    </div>
                </div>
                <p class="mt-3 text-center text-xs font-semibold text-tinta-suave">Exemplo ilustrativo. Os dados não são de um restaurante real.</p>
            </div>

            {{-- Esgotado: no celular fica logo abaixo do aparelho, no computador embaixo da etiqueta --}}
            <div class="-mt-2 text-center lg:col-span-7 lg:col-start-1 lg:row-start-3 lg:mt-0 lg:text-left">
                <label class="inline-flex cursor-pointer items-center gap-3 text-sm font-semibold">
                    <input type="checkbox" x-model="esgotado" @change="colar()" class="peer sr-only">
                    <span class="relative h-7 w-12 shrink-0 rounded-full border-2 border-tinta bg-papel transition peer-checked:bg-tinta peer-focus-visible:ring-4 peer-focus-visible:ring-tinta/40
                                 after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-tinta after:transition after:duration-200 peer-checked:after:translate-x-5 peer-checked:after:bg-cartaz"></span>
                    Acabou o pão: marcar como esgotado
                </label>
            </div>
        </section>
    </div>

    <main>
        {{-- ===== Como funciona + cadastro ===== --}}
        <section id="comecar" class="scroll-mt-4 bg-papel">
            <div class="mx-auto grid max-w-7xl gap-14 px-6 py-20 lg:grid-cols-12 lg:py-28">
                <div id="como-funciona" class="scroll-mt-8 lg:col-span-7">
                    <h2 class="font-display text-4xl leading-tight sm:text-5xl">Seu cardápio no ar em três passos</h2>
                    <p class="mt-4 max-w-[56ch] text-lg text-tinta-suave">
                        O Meu Cardápio é uma plataforma para restaurantes, lanchonetes e lojas criarem seu cardápio
                        digital em minutos. Seus clientes acessam pelo celular, sem precisar baixar nada.
                    </p>

                    <ol class="mt-12 space-y-8">
                        @foreach ([
                            ['Crie sua conta grátis', 'Leva menos de um minuto, é só nome, e-mail e senha.'],
                            ['Cadastre categorias e produtos', 'Monte o cardápio no painel, com fotos, descrições e preços.'],
                            ['Compartilhe com seus clientes', 'Mande o link ou coloque o QR Code na mesa e no balcão: o cliente aponta a câmera e já vê o cardápio.'],
                        ] as $i => [$titulo, $texto])
                            <li class="grid grid-cols-[3.5rem_1fr] items-baseline gap-4">
                                <span class="font-display text-5xl leading-none text-pincel" aria-hidden="true">{{ $i + 1 }}</span>
                                <div>
                                    <h3 class="text-xl font-extrabold">{{ $titulo }}</h3>
                                    <p class="mt-1 max-w-[46ch] text-tinta-suave">{{ $texto }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>

                    <p class="mt-10 max-w-[52ch] rounded-xl border-2 border-dashed border-tinta/30 px-4 py-3 text-sm text-tinta-suave">
                        <strong class="text-tinta">Em desenvolvimento:</strong> o cadastro de produtos, as fotos e o QR Code chegam nas próximas etapas do projeto. Hoje já dá para criar a conta e entrar no painel.
                    </p>
                </div>

                <aside class="lg:col-span-5">
                    <div class="lg:sticky lg:top-8">
                        @guest
                            <livewire:auth-card />
                        @else
                            <div class="rounded-3xl border-2 border-tinta bg-cartaz p-8 shadow-cartaz">
                                <p class="font-semibold">Você já está logado como</p>
                                <p class="mt-1 font-display text-3xl">{{ auth()->user()->name }}</p>
                                <a href="{{ route('dashboard') }}"
                                   class="mt-6 block rounded-xl bg-pincel px-4 py-3.5 text-center font-extrabold text-white hover:bg-pincel-escuro">
                                    Ir para o painel
                                </a>
                            </div>
                        @endguest
                    </div>
                </aside>
            </div>
        </section>

        {{-- ===== Para quem é (faixa preta) ===== --}}
        <section id="para-quem" class="scroll-mt-4 bg-tinta text-white">
            <div class="mx-auto max-w-7xl px-6 py-20 lg:py-24">
                <h2 class="font-display text-4xl leading-tight text-cartaz sm:text-5xl">Feito para todo tipo de negócio</h2>
                <p class="mt-3 max-w-xl text-white/80">Do food truck ao restaurante, o seu cardápio fica pronto do mesmo jeito.</p>

                <div class="mt-12 grid gap-6 sm:grid-cols-3">
                    @foreach ([
                        ['foto' => 'hamburguer.jpg', 'nome' => 'Hamburguerias', 'alt' => 'Hambúrguer artesanal com queijo'],
                        ['foto' => 'pizza.jpg', 'nome' => 'Pizzarias', 'alt' => 'Pizza fatiada sobre tábua de madeira'],
                        ['foto' => 'salada.jpg', 'nome' => 'Restaurantes e saudáveis', 'alt' => 'Bowl de salada com frango grelhado'],
                    ] as $i => $negocio)
                        <figure class="relative">
                            <img src="{{ asset('images/' . $negocio['foto']) }}" alt="{{ $negocio['alt'] }}"
                                 class="aspect-[4/3] w-full rounded-2xl object-cover">
                            <figcaption style="--furo: var(--color-tinta)" class="etiqueta absolute -bottom-4 left-4 bg-cartaz py-1.5 pl-8 pr-3 font-display text-lg text-tinta {{ $i % 2 ? 'rotate-1' : '-rotate-1' }}">
                                {{ $negocio['nome'] }}
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ===== Equipe ===== --}}
        <section id="equipe" class="scroll-mt-4 bg-papel">
            <div class="mx-auto max-w-7xl px-6 py-20">
                <h2 class="font-display text-4xl leading-tight sm:text-5xl">Equipe</h2>
                <p class="mt-3 text-tinta-suave">Quem desenvolveu o Meu Cardápio.</p>

                <ul class="mt-10 grid border-t-2 border-tinta sm:grid-cols-2 lg:grid-cols-4">
                    @foreach (['Manoel Carlos', 'Gustavo Fernandes', 'Eduardo Miguel', 'Victor Gabriel'] as $integrante)
                        <li class="border-b border-linha py-6 lg:border-b-0 lg:border-r lg:px-6 lg:first:pl-0 lg:last:border-r-0">
                            <p class="text-xl font-extrabold">{{ $integrante }}</p>
                            <p class="mt-1 text-sm text-tinta-suave">Desenvolvedor</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    </main>

    <footer class="bg-tinta text-white/70">
        <div class="mx-auto flex max-w-7xl flex-col items-center gap-4 px-6 py-10 text-center text-sm md:flex-row md:justify-between md:text-left">
            <x-logo :light="true" />
            <p>&copy; {{ date('Y') }} Meu Cardápio. Todos os direitos reservados.</p>
            <p>Fotos: <a href="https://unsplash.com" target="_blank" rel="noopener" class="underline hover:text-white">Unsplash</a></p>
        </div>
    </footer>

</x-layouts.app>
