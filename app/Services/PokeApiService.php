<?php

namespace App\Services;

use App\Models\Pokemon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class PokeApiService
{
    private const BASE_URL = 'https://pokeapi.co/api/v2';

    public function __construct(private readonly PokemonImageService $images)
    {
    }

    public function findOrImport(string|int $query): Pokemon
    {
        $query = $this->normalizeQuery($query);

        if ($pokemon = $this->findLocal($query)) {
            return $pokemon;
        }

        $pokemonData = $this->fetchPokemon($query);
        $speciesData = $this->fetchUrl(data_get($pokemonData, 'species.url')) ?? [];
        $payload = $this->mapPokemon($pokemonData, $speciesData);

        $pokemon = Pokemon::updateOrCreate(
            ['numero_pokedex' => $payload['numero_pokedex']],
            $payload
        );

        $imageUrl = data_get($pokemonData, 'sprites.other.official-artwork.front_default')
            ?: data_get($pokemonData, 'sprites.front_default');

        if ($imageUrl && (! $pokemon->image_path || ! File::exists($pokemon->image_path))) {
            $pokemon->forceFill($this->images->storeRemote($imageUrl, $pokemon->nome))->save();
        }

        return $pokemon->refresh();
    }

    public function random(): Pokemon
    {
        $count = Cache::remember('pokeapi:pokemon-species-count', now()->addDay(), function () {
            try {
                $response = Http::acceptJson()
                    ->timeout(12)
                    ->get(self::BASE_URL . '/pokemon-species', ['limit' => 1]);
            } catch (\Throwable) {
                return 1025;
            }

            return $response->successful() ? (int) $response->json('count', 1025) : 1025;
        });

        try {
            $response = Http::acceptJson()
                ->timeout(12)
                ->get(self::BASE_URL . '/pokemon-species', [
                    'limit' => 1,
                    'offset' => random_int(0, max(0, $count - 1)),
                ]);
        } catch (\Throwable) {
            return $this->findOrImport(random_int(1, min(1025, max(1, $count))));
        }

        $name = $response->successful() ? data_get($response->json(), 'results.0.name') : null;

        return $this->findOrImport($name ?: random_int(1, min(1025, max(1, $count))));
    }

    private function findLocal(string $query): ?Pokemon
    {
        if (is_numeric($query)) {
            return Pokemon::where('numero_pokedex', (int) $query)->first();
        }

        $name = str_replace('-', ' ', Str::lower($query));

        return Pokemon::whereRaw('LOWER(nome) = ?', [$name])
            ->orWhereRaw('LOWER(nome) = ?', [Str::lower($query)])
            ->first();
    }

    private function fetchPokemon(string $query): array
    {
        try {
            $response = Http::acceptJson()
                ->timeout(15)
                ->retry(2, 250)
                ->get(self::BASE_URL . '/pokemon/' . rawurlencode($query));
        } catch (\Throwable $exception) {
            throw new RuntimeException('Nao foi possivel conectar a PokeAPI agora.', previous: $exception);
        }

        if ($response->notFound()) {
            throw new RuntimeException('Pokemon nao encontrado no banco local nem na PokeAPI.');
        }

        if (! $response->successful()) {
            throw new RuntimeException('A PokeAPI respondeu com erro temporario.');
        }

        return $response->json();
    }

    private function fetchUrl(?string $url): ?array
    {
        if (! $url) {
            return null;
        }

        try {
            $response = Http::acceptJson()
                ->timeout(15)
                ->retry(2, 250)
                ->get($url);
        } catch (\Throwable) {
            return null;
        }

        return $response->successful() ? $response->json() : null;
    }

    private function mapPokemon(array $pokemon, array $species): array
    {
        $evolutionChain = $this->evolutionChain($species);

        return [
            'nome' => Str::of($pokemon['name'])->replace('-', ' ')->lower()->toString(),
            'numero_pokedex' => (int) $pokemon['id'],
            'descricao' => $this->description($species),
            'generation' => $this->generation($species),
            'tipos' => collect($pokemon['types'] ?? [])->pluck('type.name')->values()->all(),
            'habilidades' => collect($pokemon['abilities'] ?? [])->pluck('ability.name')->values()->all(),
            'altura' => round(((int) ($pokemon['height'] ?? 0)) / 10, 2),
            'peso' => round(((int) ($pokemon['weight'] ?? 0)) / 10, 2),
            'stats' => $this->stats($pokemon),
            'evolucao' => $this->evolutionLabel($evolutionChain),
            'evolution_chain' => $evolutionChain,
            'sprite_default_url' => data_get($pokemon, 'sprites.front_default'),
            'sprite_shiny_url' => data_get($pokemon, 'sprites.front_shiny'),
        ];
    }

    private function description(array $species): ?string
    {
        $entries = collect($species['flavor_text_entries'] ?? []);

        $entry = $entries->first(fn (array $entry) => data_get($entry, 'language.name') === 'pt')
            ?: $entries->first(fn (array $entry) => data_get($entry, 'language.name') === 'en');

        if (! $entry) {
            return null;
        }

        return trim(preg_replace('/\s+/', ' ', str_replace(["\n", "\f"], ' ', $entry['flavor_text'])));
    }

    private function generation(array $species): int
    {
        $generation = data_get($species, 'generation.name');
        $roman = Str::after((string) $generation, 'generation-');

        return [
            'i' => 1,
            'ii' => 2,
            'iii' => 3,
            'iv' => 4,
            'v' => 5,
            'vi' => 6,
            'vii' => 7,
            'viii' => 8,
            'ix' => 9,
            'x' => 10,
        ][strtolower($roman)] ?? 1;
    }

    private function stats(array $pokemon): array
    {
        $labels = [
            'hp' => 'hp',
            'attack' => 'attack',
            'defense' => 'defense',
            'special-attack' => 'special_attack',
            'special-defense' => 'special_defense',
            'speed' => 'speed',
        ];

        return collect($pokemon['stats'] ?? [])
            ->mapWithKeys(function (array $stat) use ($labels) {
                $name = data_get($stat, 'stat.name');

                return [$labels[$name] ?? Str::of($name)->replace('-', '_')->toString() => (int) $stat['base_stat']];
            })
            ->all();
    }

    private function evolutionChain(array $species): array
    {
        $chain = $this->fetchUrl(data_get($species, 'evolution_chain.url'));

        if (! $chain || empty($chain['chain'])) {
            return [];
        }

        $nodes = [];
        $this->collectEvolutionNodes($chain['chain'], $nodes);

        return collect($nodes)
            ->unique('name')
            ->values()
            ->all();
    }

    private function evolutionLabel(array $evolutionChain): ?string
    {
        return collect($evolutionChain)
            ->pluck('label')
            ->filter()
            ->implode(' -> ') ?: null;
    }

    private function collectEvolutionNodes(array $node, array &$nodes, int $stage = 0, ?string $parent = null): void
    {
        if ($name = data_get($node, 'species.name')) {
            $pokedexNumber = $this->speciesId(data_get($node, 'species.url'));

            $nodes[] = [
                'name' => $name,
                'label' => Str::of($name)->replace('-', ' ')->title()->toString(),
                'stage' => $stage,
                'parent' => $parent,
                'pokedex_number' => $pokedexNumber,
                'sprite_default_url' => $this->spriteUrl($pokedexNumber),
                'sprite_shiny_url' => $this->spriteUrl($pokedexNumber, shiny: true),
            ];
        }

        foreach ($node['evolves_to'] ?? [] as $child) {
            $this->collectEvolutionNodes($child, $nodes, $stage + 1, $name ?: $parent);
        }
    }

    private function speciesId(?string $url): ?int
    {
        if (! $url || ! preg_match('#/pokemon-species/(\d+)/?$#', $url, $matches)) {
            return null;
        }

        return (int) $matches[1];
    }

    private function spriteUrl(?int $pokedexNumber, bool $shiny = false): ?string
    {
        if (! $pokedexNumber) {
            return null;
        }

        $path = $shiny ? 'sprites/pokemon/shiny' : 'sprites/pokemon';

        return "https://raw.githubusercontent.com/PokeAPI/sprites/master/{$path}/{$pokedexNumber}.png";
    }

    private function normalizeQuery(string|int $query): string
    {
        $query = trim((string) $query);

        if (is_numeric($query)) {
            return (string) (int) $query;
        }

        return Str::of($query)->lower()->replace(' ', '-')->toString();
    }
}
