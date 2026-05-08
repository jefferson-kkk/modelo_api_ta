@props(['pokemon' => null])

@php
    $chain = $pokemon?->evolutionChain() ?? [];
    $current = str($pokemon?->nome ?? '')->lower()->trim()->replace(' ', '-')->toString();
@endphp

<div class="evolution-track" data-pokemon-evolutions>
    @forelse($chain as $evolution)
        @php
            $isCurrent = ($evolution['name'] ?? '') === $current
                || (int) ($evolution['pokedex_number'] ?? 0) === (int) ($pokemon?->numero_pokedex ?? 0);
        @endphp

        <button
            type="button"
            class="evolution-card {{ $isCurrent ? 'is-current' : '' }}"
            data-evolution-url="{{ route('api.pokemons.lookup', ['pokemon' => $evolution['name']]) }}"
            data-evolution-name="{{ $evolution['name'] }}"
        >
            <img
                src="{{ $evolution['sprite_default_url'] ?? asset('images/pokemon-fallback.svg') }}"
                alt="{{ $evolution['label'] ?? $evolution['name'] }}"
                loading="lazy"
            >
            <span>{{ $evolution['label'] ?? $evolution['name'] }}</span>
        </button>

        @if(! $loop->last)
            <span class="evolution-arrow" aria-hidden="true">&rsaquo;</span>
        @endif
    @empty
        <span class="evolution-empty">Nao informada.</span>
    @endforelse
</div>
