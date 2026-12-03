@php
    $primeiroNome = \Illuminate\Support\Str::of(auth()->user()->name)->before(' ');
    $menu = [
        ['nome' => 'Início', 'ativo' => true, 'icone' => 'M3 11l9-7 9 7M5 10v10h5v-6h4v6h5V10'],
        ['nome' => 'Categorias', 'ativo' => false, 'icone' => 'M4 6h16M4 12h16M4 18h10'],
        ['nome' => 'Produtos', 'ativo' => false, 'icone' => 'M20 13V7l-8-4-8 4v10l8 4 3-1.5M12 21V11M4 7l8 4 8-4M19 16v6M16 19h6'],
        ['nome' => 'Pedidos', 'ativo' => false, 'icone' => 'M8 4h8l1 3H7zM5 7h14l-1 13H6zM9 11v5M15 11v5'],
        ['nome' => 'Configurações', 'ativo' => false, 'icone' => 'M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-2.8 1.2V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-2.9-1.2l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1A1.7 1.7 0 0 0 3.1 14H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.2-2.9l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1A1.7 1.7 0 0 0 10 3.1V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 2.9 1.2l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1A1.7 1.7 0 0 0 20.9 10H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z'],
    ];
    $passos = [
        ['titulo' => 'Criar sua conta', 'texto' => 'Pronto! Seu painel já está ativo.', 'feito' => true],
        ['titulo' => 'Criar as categorias', 'texto' => 'Lanches, bebidas, sobremesas: como o cliente vai navegar.', 'feito' => false],
        ['titulo' => 'Cadastrar os produtos', 'texto' => 'Nome, foto, descrição e preço de cada item.', 'feito' => false],
        ['titulo' => 'Compartilhar o cardápio', 'texto' => 'Link e QR Code para a mesa, o balcão e as redes.', 'feito' => false],
    ];
    $resumo = ['Categorias' => 0, 'Produtos' => 0];
@endphp

<div class="flex min-h-screen">

    {{-- Menu lateral: a faixa amarela do cartaz --}}
    <aside class="hidden w-72 shrink-0 flex-col border-r-2 border-tinta bg-cartaz md:flex">
        <div class="px-6 pb-6 pt-6">
            <x-logo />
        </div>

        <nav class="flex-1 space-y-1 px-3 text-sm font-semibold" aria-label="Menu do painel">
            @foreach ($menu as $item)
                @if ($item['ativo'])
                    <a href="{{ route('dashboard') }}" aria-current="page"
                       class="flex items-center gap-3 rounded-xl bg-tinta px-3 py-2.5 text-cartaz">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $item['icone'] }}"/></svg>
                        {{ $item['nome'] }}
                    </a>
                @else
                    <span class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-tinta/60" aria-disabled="true">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $item['icone'] }}"/></svg>
                        <span class="flex-1">{{ $item['nome'] }}</span>
                        <span class="whitespace-nowrap rounded-md border border-tinta/30 px-1.5 py-0.5 text-[10px] font-extrabold uppercase text-tinta/70">em breve</span>
                    </span>
                @endif
            @endforeach
        </nav>

        <div class="border-t-2 border-tinta/15 p-4">
            <p class="truncate px-1 text-sm font-semibold">{{ auth()->user()->name }}</p>
            <p class="truncate px-1 text-xs text-tinta-suave">{{ auth()->user()->email }}</p>
            <button wire:click="logout" class="mt-3 w-full rounded-xl border-2 border-tinta px-3 py-2 text-sm font-extrabold transition hover:bg-tinta hover:text-cartaz">
                Sair
            </button>
        </div>
    </aside>

    {{-- Conteúdo --}}
    <div class="flex min-w-0 flex-1 flex-col">
        <header class="border-b-2 border-tinta bg-cartaz md:hidden">
            <div class="flex items-center justify-between gap-4 px-5 py-3">
                <x-logo />
                <button wire:click="logout" class="rounded-xl border-2 border-tinta px-3 py-1.5 text-sm font-extrabold">Sair</button>
            </div>
            <nav class="flex gap-1 overflow-x-auto px-5 pb-3 text-sm font-semibold [mask-image:linear-gradient(to_right,#000_85%,transparent)]" aria-label="Menu do painel">
                @foreach ($menu as $item)
                    @if ($item['ativo'])
                        <a href="{{ route('dashboard') }}" aria-current="page" class="shrink-0 rounded-full bg-tinta px-3.5 py-1.5 text-cartaz">{{ $item['nome'] }}</a>
                    @else
                        <span aria-disabled="true" class="flex shrink-0 items-center gap-1 px-2.5 py-1.5 text-tinta/55">
                            {{ $item['nome'] }} <span class="text-[9px] font-extrabold uppercase">(em breve)</span>
                        </span>
                    @endif
                @endforeach
            </nav>
        </header>

        <section class="border-b-2 border-tinta bg-cartaz">
            <div class="mx-auto w-full max-w-6xl px-5 py-8 md:px-10 md:py-12">
                <h1 class="font-display text-4xl leading-tight md:text-5xl">Olá, {{ $primeiroNome }}!</h1>
                <p class="mt-2 max-w-[60ch] text-tinta-suave">
                    Seu cardápio ainda está vazio. Siga os passos abaixo para colocar no ar.
                    Categorias, produtos e pedidos chegam nas próximas etapas do projeto.
                </p>
            {{-- Resumo em uma linha, sem números gigantes --}}
                <dl class="mt-6 flex flex-wrap gap-x-8 gap-y-2 text-sm">
                @foreach ($resumo as $rotulo => $valor)
                    <div class="flex items-baseline gap-2">
                        <dt class="text-tinta-suave">{{ $rotulo }}</dt>
                        <dd class="font-extrabold tabular-nums">{{ $valor }}</dd>
                    </div>
                @endforeach
                </dl>
            </div>
        </section>

        <main class="mx-auto w-full max-w-6xl flex-1 px-5 py-8 md:px-10 md:py-12">
            <div class="grid gap-8 lg:grid-cols-12">
                {{-- Primeiros passos --}}
                <section class="self-start rounded-3xl border-2 border-tinta bg-papel p-6 shadow-cartaz md:p-8 lg:col-span-7" aria-labelledby="passos-titulo">
                    <div class="flex items-baseline justify-between gap-4">
                        <h2 id="passos-titulo" class="text-xl font-extrabold">Primeiros passos</h2>
                        <p class="text-sm font-semibold text-tinta-suave tabular-nums">1 de 4 feitos</p>
                    </div>
                    <div class="mt-3 h-2 overflow-hidden rounded-full bg-cartaz-claro" role="presentation">
                        <div class="h-full w-1/4 rounded-full bg-pincel"></div>
                    </div>

                    <ol class="mt-6 divide-y divide-linha">
                        @foreach ($passos as $i => $passo)
                            <li class="flex gap-4 py-4">
                                @if ($passo['feito'])
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-tinta text-cartaz">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l5 5L20 7"/></svg>
                                        <span class="sr-only">Feito:</span>
                                    </span>
                                @else
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border-2 border-tinta/25 text-sm font-extrabold text-tinta/60">{{ $i + 1 }}</span>
                                @endif
                                <div class="min-w-0 flex-1">
                                    <p class="font-extrabold {{ $passo['feito'] ? 'text-tinta-suave line-through decoration-2' : '' }}">{{ $passo['titulo'] }}</p>
                                    <p class="mt-0.5 text-sm text-tinta-suave">{{ $passo['texto'] }}</p>
                                    @unless ($passo['feito'])
                                        <span class="mt-2 inline-block rounded-md border border-tinta/20 px-2 py-0.5 text-[11px] font-extrabold uppercase text-tinta-suave sm:hidden">em breve</span>
                                    @endunless
                                </div>
                                @unless ($passo['feito'])
                                    <span class="hidden self-start whitespace-nowrap rounded-md border border-tinta/20 px-2 py-1 text-[11px] sm:inline-block font-extrabold uppercase text-tinta-suave">em breve</span>
                                @endunless
                            </li>
                        @endforeach
                    </ol>
                </section>

                {{-- Prévia do cardápio no celular do cliente --}}
                <section class="lg:col-span-5" aria-labelledby="previa-titulo">
                    <h2 id="previa-titulo" class="text-xl font-extrabold">Como o cliente vê</h2>
                    <p class="mt-1 text-sm text-tinta-suave">Prévia do seu cardápio no celular.</p>

                    <div class="mx-auto mt-5 max-w-[280px] rounded-[2.5rem] bg-tinta p-3">
                        <div class="overflow-hidden rounded-[2rem] bg-papel">
                            <div class="bg-cartaz px-5 pb-5 pt-7">
                                <p class="font-display text-xl leading-tight">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-tinta-suave">Cardápio digital</p>
                            </div>
                            <div class="flex min-h-80 flex-col items-center justify-center px-6 py-10 text-center">
                                <span style="--furo: var(--color-papel)" class="etiqueta inline-block -rotate-2 bg-cartaz py-1 pl-9 pr-3 font-display text-2xl text-pincel">R$ ?</span>
                                <p class="mt-5 text-sm font-extrabold">Nenhum produto ainda</p>
                                <p class="mt-1 text-xs text-tinta-suave">Quando você cadastrar os produtos, eles aparecem aqui com foto e preço.</p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>
</div>
