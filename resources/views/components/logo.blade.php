@props(['light' => false])

{{-- Logo em texto, na letra de pincel dos cartazes --}}
<a href="{{ route('home') }}" {{ $attributes->merge(['class' => 'inline-flex items-baseline font-display text-2xl leading-none tracking-tight']) }}>
    <span class="{{ $light ? 'text-white' : 'text-tinta' }}">Meu</span><span class="ml-1.5 {{ $light ? 'text-cartaz' : 'text-pincel' }}">Cardápio</span>
</a>
