<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePokemonRequest;
use App\Http\Requests\UpdatePokemonRequest;
use App\Models\Pokemon;
use App\Services\PokeApiService;
use App\Services\PokemonImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class PokemonController extends Controller
{
    public function __construct(
        private readonly PokemonImageService $images,
        private readonly PokeApiService $pokeApi,
    )
    {
    }

    public function index(Request $request): View
    {
        $sort = $request->input('sort', 'number');
        $direction = $request->input('direction', 'asc') === 'desc' ? 'desc' : 'asc';

        $sortColumn = Pokemon::sortColumnFor($sort);

        $featuredPokemon = null;
        $lookupError = null;

        if ($request->filled('pokemon')) {
            try {
                $featuredPokemon = $this->pokeApi->findOrImport($request->input('pokemon'));
            } catch (Throwable $exception) {
                $lookupError = $exception->getMessage();
            }
        }

        $pokemons = Pokemon::query()
            ->search($request->input('search'))
            ->type($request->input('type'))
            ->when($request->filled('generation'), fn ($query) => $query->where('generation', $request->integer('generation')))
            ->orderBy($sortColumn, $direction)
            ->paginate(12)
            ->withQueryString();

        $featuredPokemon ??= Pokemon::orderBy('numero_pokedex')->first();

        return view('pokemons.index', [
            'pokemons' => $pokemons,
            'featuredPokemon' => $featuredPokemon,
            'lookupError' => $lookupError,
            'types' => Pokemon::TYPES,
            'filters' => $request->only(['search', 'type', 'generation', 'sort', 'direction']),
        ]);
    }

    public function create(): View
    {
        return view('pokemons.create', [
            'pokemon' => new Pokemon([
                'generation' => 1,
                'stats' => $this->defaultStats(),
            ]),
            'types' => Pokemon::TYPES,
        ]);
    }

    public function store(StorePokemonRequest $request): RedirectResponse
    {
        $data = $request->pokemonData();

        if ($request->hasFile('image')) {
            $data = array_merge($data, $this->images->store($request->file('image'), $data['nome']));
        }

        $pokemon = Pokemon::create($data);

        return redirect()
            ->route('pokemons.show', $pokemon)
            ->with('success', 'Pokemon cadastrado com sucesso.');
    }

    public function show(Pokemon $pokemon): View
    {
        return view('pokemons.show', compact('pokemon'));
    }

    public function edit(Pokemon $pokemon): View
    {
        return view('pokemons.edit', [
            'pokemon' => $pokemon,
            'types' => Pokemon::TYPES,
        ]);
    }

    public function update(UpdatePokemonRequest $request, Pokemon $pokemon): RedirectResponse
    {
        $data = $request->pokemonData();

        if ($request->hasFile('image')) {
            $data = array_merge($data, $this->images->replace($pokemon, $request->file('image'), $data['nome'] ?? null));
        }

        $pokemon->update($data);

        return redirect()
            ->route('pokemons.show', $pokemon)
            ->with('success', 'Pokemon atualizado com sucesso.');
    }

    public function destroy(Pokemon $pokemon): RedirectResponse
    {
        $this->images->delete($pokemon);
        $pokemon->delete();

        return redirect()
            ->route('pokemons.index')
            ->with('success', 'Pokemon removido da Pokedex.');
    }

    private function defaultStats(): array
    {
        return [
            'hp' => 45,
            'attack' => 45,
            'defense' => 45,
            'special_attack' => 45,
            'special_defense' => 45,
            'speed' => 45,
        ];
    }
}
