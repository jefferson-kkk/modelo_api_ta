@extends('layouts.pokedex', ['title' => $pokemon->nome])

@section('content')
    <section class="pokedex-device animate-fade" data-pokemon-view>
        <div class="device-lid">
            <span class="lens"></span>
            <span class="led led-red"></span>
            <span class="led led-yellow"></span>
            <span class="led led-green"></span>
        </div>

        <div class="device-body grid gap-5 lg:grid-cols-[.9fr_1.1fr]">
            <div class="device-screen scanner-screen">
                <div class="scanner-line"></div>
                <div class="screen-grid"></div>
                <div class="relative grid aspect-square place-items-center">
                    <img
                        src="{{ $pokemon->normalSpriteUrl() }}"
                        alt="{{ $pokemon->nome }}"
                        class="relative z-10 h-72 w-72 object-contain drop-shadow-2xl"
                        data-pokemon-image
                        data-normal-sprite-url="{{ $pokemon->normalSpriteUrl() }}"
                        data-shiny-sprite-url="{{ $pokemon->shinySpriteUrl() ?? '' }}"
                    >
                </div>
                <div class="sprite-toolbar relative z-10 mt-4 justify-center">
                    <button
                        type="button"
                        class="btn-secondary sprite-toggle {{ $pokemon->hasShinySprite() ? '' : 'is-disabled' }}"
                        data-shiny-toggle
                        aria-pressed="false"
                    >
                        Shiny
                    </button>
                    <span data-shiny-status>
                        {{ $pokemon->hasShinySprite() ? 'Sprite normal ativo.' : 'Shiny indisponivel para este registro.' }}
                    </span>
                </div>
                <div class="physical-controls">
                    <span></span><span></span><span></span>
                </div>
            </div>

            <div class="device-console">
                <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="terminal-label" data-pokedex-number>{{ $pokemon->formattedNumber() }}</p>
                        <h1 class="text-5xl font-black capitalize tracking-tight" data-pokemon-name>{{ $pokemon->nome }}</h1>
                        <div class="mt-4 flex flex-wrap gap-2" data-pokemon-types>
                            @foreach($pokemon->tipos as $type)
                                <x-type-badge :type="$type" />
                            @endforeach
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <a href="{{ route('pokemons.edit', $pokemon) }}" class="btn-secondary" data-edit-url>Editar</a>
                        <form method="POST" action="{{ route('pokemons.destroy', $pokemon) }}" data-delete-form onsubmit="return confirm('Excluir este Pokemon da Pokedex?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn-danger">Excluir</button>
                        </form>
                    </div>
                </div>

                <p class="screen-copy" data-pokemon-description>
                    {{ $pokemon->descricao ?: 'Nenhuma descricao registrada para este Pokemon.' }}
                </p>

                <div class="mt-6 grid gap-3 sm:grid-cols-3">
                    <div class="metric"><span>Altura</span><strong data-pokemon-height>{{ $pokemon->altura }} m</strong></div>
                    <div class="metric"><span>Peso</span><strong data-pokemon-weight>{{ $pokemon->peso }} kg</strong></div>
                    <div class="metric"><span>Total</span><strong data-pokemon-total>{{ $pokemon->totalStats() }}</strong></div>
                </div>

                <div class="mt-6 grid gap-6 lg:grid-cols-2">
                    <section>
                        <h2 class="terminal-label">Habilidades</h2>
                        <div class="flex flex-wrap gap-2" data-pokemon-abilities>
                            @forelse($pokemon->habilidades ?? [] as $ability)
                                <span class="chip">{{ str_replace('-', ' ', $ability) }}</span>
                            @empty
                                <span class="text-sm text-slate-400">Sem habilidades cadastradas.</span>
                            @endforelse
                        </div>

                        <h2 class="terminal-label mt-8">Evolucao</h2>
                        <x-evolution-chain :pokemon="$pokemon" />
                    </section>

                    <section>
                        <h2 class="terminal-label">Status base</h2>
                        <div class="mt-3 space-y-4" data-pokemon-stats>
                            @foreach($pokemon->stats ?? [] as $label => $value)
                                <x-stat-bar :label="str_replace('_', ' ', $label)" :value="$value" />
                            @endforeach
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </section>
@endsection
