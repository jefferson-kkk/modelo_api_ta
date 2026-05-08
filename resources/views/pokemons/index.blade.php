@extends('layouts.pokedex', ['title' => 'Pokedex'])

@section('content')
    <section class="pokedex-device animate-fade" data-scanner-root data-pokemon-view>
        <div class="device-lid">
            <span class="lens"></span>
            <span class="led led-red"></span>
            <span class="led led-yellow"></span>
            <span class="led led-green"></span>
        </div>

        <div class="device-body grid gap-5 lg:grid-cols-[1.05fr_.95fr]">
            <div class="device-screen scanner-screen">
                <div class="scanner-line"></div>
                <div class="screen-grid"></div>

                @if($lookupError)
                    <div class="mb-4 rounded border border-red-400/40 bg-red-950/70 px-4 py-3 text-sm font-bold text-red-100">
                        {{ $lookupError }}
                    </div>
                @endif

                <div class="relative z-10 grid gap-5 md:grid-cols-[.92fr_1.08fr] md:items-center">
                    <div class="scanner-art">
                        <img
                            src="{{ $featuredPokemon?->normalSpriteUrl() ?? asset('images/pokemon-fallback.svg') }}"
                            alt="{{ $featuredPokemon?->nome ?? 'Pokemon' }}"
                            data-pokemon-image
                            data-normal-sprite-url="{{ $featuredPokemon?->normalSpriteUrl() ?? asset('images/pokemon-fallback.svg') }}"
                            data-shiny-sprite-url="{{ $featuredPokemon?->shinySpriteUrl() ?? '' }}"
                        >
                    </div>

                    <div>
                        <p class="terminal-label" data-pokedex-number>{{ $featuredPokemon?->formattedNumber() ?? '#---' }}</p>
                        <h1 class="scanner-title" data-pokemon-name>{{ $featuredPokemon?->nome ?? 'Aguardando busca' }}</h1>

                        <div class="mt-4 flex flex-wrap gap-2" data-pokemon-types>
                            @foreach($featuredPokemon?->tipos ?? [] as $type)
                                <x-type-badge :type="$type" />
                            @endforeach
                        </div>

                        <div class="sprite-toolbar mt-4">
                            <button
                                type="button"
                                class="btn-secondary sprite-toggle {{ $featuredPokemon?->hasShinySprite() ? '' : 'is-disabled' }}"
                                data-shiny-toggle
                                aria-pressed="false"
                            >
                                Shiny
                            </button>
                            <span data-shiny-status>
                                {{ $featuredPokemon?->hasShinySprite() ? 'Sprite normal ativo.' : 'Shiny indisponivel para este registro.' }}
                            </span>
                        </div>

                        <p class="screen-copy mt-5" data-pokemon-description>
                            {{ $featuredPokemon?->descricao ?? 'Digite um nome ou numero para iniciar o scanner.' }}
                        </p>

                        <div class="mt-5 grid gap-3 sm:grid-cols-3">
                            <div class="metric"><span>Altura</span><strong data-pokemon-height>{{ $featuredPokemon?->altura ?? '--' }} m</strong></div>
                            <div class="metric"><span>Peso</span><strong data-pokemon-weight>{{ $featuredPokemon?->peso ?? '--' }} kg</strong></div>
                            <div class="metric"><span>Total</span><strong data-pokemon-total>{{ $featuredPokemon?->totalStats() ?? '--' }}</strong></div>
                        </div>
                    </div>
                </div>

                <div class="relative z-10 mt-6 grid gap-4 lg:grid-cols-2">
                    <section class="space-y-3">
                        <h2 class="terminal-label">Status base</h2>
                        <div class="space-y-3" data-pokemon-stats>
                            @foreach($featuredPokemon?->stats ?? [] as $label => $value)
                                <x-stat-bar :label="str_replace('_', ' ', $label)" :value="$value" />
                            @endforeach
                        </div>
                    </section>

                    <section>
                        <h2 class="terminal-label">Habilidades</h2>
                        <div class="mt-3 flex flex-wrap gap-2" data-pokemon-abilities>
                            @forelse($featuredPokemon?->habilidades ?? [] as $ability)
                                <span class="chip">{{ str_replace('-', ' ', $ability) }}</span>
                            @empty
                                <span class="text-sm text-slate-400">Nenhum dado carregado.</span>
                            @endforelse
                        </div>

                        <h2 class="terminal-label mt-6">Evolucao</h2>
                        <x-evolution-chain :pokemon="$featuredPokemon" />
                    </section>
                </div>
            </div>

            <aside class="device-console">
                <form id="pokemon-lookup-form" class="grid gap-4">
                    <label class="field">
                        <span>Scanner</span>
                        <input id="pokemon-query" name="pokemon" placeholder="pikachu ou 25" autocomplete="off">
                    </label>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <button class="btn-primary" type="submit">Buscar Pokemon</button>
                        <button class="btn-yellow" type="button" id="random-pokemon">Pokemon Aleatorio</button>
                    </div>

                    <p class="lookup-status" data-lookup-status>Banco local pronto. PokeAPI em espera.</p>
                </form>

                <div class="panel-divider"></div>

                <form method="GET" action="{{ route('pokemons.index') }}" class="grid gap-3">
                    <label class="field">
                        <span>Filtro local</span>
                        <input name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Nome ou numero">
                    </label>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="field">
                            <span>Tipo</span>
                            <select name="type">
                                <option value="">Todos</option>
                                @foreach($types as $type)
                                    <option value="{{ $type }}" @selected(($filters['type'] ?? '') === $type)>{{ ucfirst($type) }}</option>
                                @endforeach
                            </select>
                        </label>

                        <label class="field">
                            <span>Geracao</span>
                            <input type="number" min="1" name="generation" value="{{ $filters['generation'] ?? '' }}" placeholder="1">
                        </label>

                        <label class="field">
                            <span>Ordem</span>
                            <select name="sort">
                                <option value="number" @selected(($filters['sort'] ?? 'number') === 'number')>Numero</option>
                                <option value="name" @selected(($filters['sort'] ?? '') === 'name')>Nome</option>
                                <option value="type" @selected(($filters['sort'] ?? '') === 'type')>Tipo</option>
                                <option value="abilities" @selected(($filters['sort'] ?? '') === 'abilities')>Habilidades</option>
                            </select>
                        </label>

                        <label class="field">
                            <span>Direcao</span>
                            <select name="direction">
                                <option value="asc" @selected(($filters['direction'] ?? 'asc') === 'asc')>Crescente</option>
                                <option value="desc" @selected(($filters['direction'] ?? '') === 'desc')>Decrescente</option>
                            </select>
                        </label>
                    </div>

                    <div class="flex gap-3">
                        <button class="btn-secondary flex-1">Filtrar</button>
                        <a href="{{ route('pokemons.index') }}" class="btn-secondary">Limpar</a>
                    </div>
                </form>

                <a
                    href="{{ $featuredPokemon ? route('pokemons.show', $featuredPokemon) : route('pokemons.create') }}"
                    class="btn-green mt-5"
                    data-show-url
                >
                    Abrir ficha
                </a>
            </aside>
        </div>
    </section>

    <section class="catalog-section mt-8">
        <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="terminal-label">Registros locais</p>
                <h2 class="text-3xl font-black">Arquivo da Pokedex</h2>
            </div>
            <a href="{{ route('pokemons.create') }}" class="btn-primary">Novo Pokemon</a>
        </div>

        @if($pokemons->isEmpty())
            <div class="device-console py-12 text-center">
                <img src="{{ asset('images/pokemon-fallback.svg') }}" alt="" class="mx-auto mb-6 h-32 w-32 opacity-80">
                <h2 class="text-2xl font-black">Nenhum Pokemon encontrado</h2>
                <p class="mt-2 text-slate-400">Crie ou busque um Pokemon para popular o cache local.</p>
            </div>
        @else
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach($pokemons as $pokemon)
                    <article class="pokemon-card animate-fade">
                        <a href="{{ route('pokemons.show', $pokemon) }}" class="block">
                            <div class="mb-3 flex items-center justify-between">
                                <span class="terminal-label">{{ $pokemon->formattedNumber() }}</span>
                                <span class="mini-chip">Gen {{ $pokemon->generation }}</span>
                            </div>

                            <div class="card-screen">
                                <img src="{{ $pokemon->imageUrl() }}" alt="{{ $pokemon->nome }}" loading="lazy">
                            </div>

                            <h2 class="mt-4 text-2xl font-black capitalize">{{ $pokemon->nome }}</h2>
                            <div class="mt-3 flex flex-wrap gap-2">
                                @foreach($pokemon->tipos as $type)
                                    <x-type-badge :type="$type" />
                                @endforeach
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $pokemons->links() }}
            </div>
        @endif
    </section>
@endsection
