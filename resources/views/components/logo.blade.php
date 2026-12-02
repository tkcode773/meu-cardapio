@props(['light' => false])

{{-- Logo em texto: "Meu Cardápio" --}}
<a href="{{ route('home') }}" {{ $attributes->merge(['class' => 'inline-flex items-center gap-2 font-extrabold tracking-tight']) }}>
    <span class="flex h-9 w-9 items-center justify-center rounded-lg {{ $light ? 'bg-white text-blue-600' : 'bg-blue-600 text-white' }} text-lg">
        MC
    </span>
    <span class="text-2xl {{ $light ? 'text-white' : 'text-blue-700' }}">
        Meu<span class="{{ $light ? 'text-blue-200' : 'text-blue-500' }}">Cardápio</span>
    </span>
</a>
