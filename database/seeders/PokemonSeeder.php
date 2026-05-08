<?php

namespace Database\Seeders;

use App\Models\Pokemon;
use Illuminate\Database\Seeder;

class PokemonSeeder extends Seeder
{
    public function run(): void
    {
        $pokemons = [
            [
                'nome' => 'Bulbasaur',
                'numero_pokedex' => 1,
                'descricao' => 'Uma semente misteriosa cresce em suas costas desde o nascimento.',
                'generation' => 1,
                'tipos' => ['grass', 'poison'],
                'habilidades' => ['overgrow', 'chlorophyll'],
                'altura' => 0.70,
                'peso' => 6.90,
                'stats' => ['hp' => 45, 'attack' => 49, 'defense' => 49, 'special_attack' => 65, 'special_defense' => 65, 'speed' => 45],
                'evolucao' => 'Bulbasaur -> Ivysaur -> Venusaur',
                'evolution_chain' => $this->chain([['bulbasaur', 1], ['ivysaur', 2], ['venusaur', 3]]),
                'image_url' => 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/1.png',
                'sprite_default_url' => $this->sprite(1),
                'sprite_shiny_url' => $this->sprite(1, true),
            ],
            [
                'nome' => 'Charmander',
                'numero_pokedex' => 4,
                'descricao' => 'A chama na ponta da cauda indica sua energia vital.',
                'generation' => 1,
                'tipos' => ['fire'],
                'habilidades' => ['blaze', 'solar-power'],
                'altura' => 0.60,
                'peso' => 8.50,
                'stats' => ['hp' => 39, 'attack' => 52, 'defense' => 43, 'special_attack' => 60, 'special_defense' => 50, 'speed' => 65],
                'evolucao' => 'Charmander -> Charmeleon -> Charizard',
                'evolution_chain' => $this->chain([['charmander', 4], ['charmeleon', 5], ['charizard', 6]]),
                'image_url' => 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/4.png',
                'sprite_default_url' => $this->sprite(4),
                'sprite_shiny_url' => $this->sprite(4, true),
            ],
            [
                'nome' => 'Squirtle',
                'numero_pokedex' => 7,
                'descricao' => 'Quando se sente ameacado, recolhe-se no casco e dispara jatos de agua.',
                'generation' => 1,
                'tipos' => ['water'],
                'habilidades' => ['torrent', 'rain-dish'],
                'altura' => 0.50,
                'peso' => 9.00,
                'stats' => ['hp' => 44, 'attack' => 48, 'defense' => 65, 'special_attack' => 50, 'special_defense' => 64, 'speed' => 43],
                'evolucao' => 'Squirtle -> Wartortle -> Blastoise',
                'evolution_chain' => $this->chain([['squirtle', 7], ['wartortle', 8], ['blastoise', 9]]),
                'image_url' => 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/7.png',
                'sprite_default_url' => $this->sprite(7),
                'sprite_shiny_url' => $this->sprite(7, true),
            ],
            [
                'nome' => 'Pikachu',
                'numero_pokedex' => 25,
                'descricao' => 'Armazena eletricidade nas bochechas e libera descargas quando esta alerta.',
                'generation' => 1,
                'tipos' => ['electric'],
                'habilidades' => ['static', 'lightning-rod'],
                'altura' => 0.40,
                'peso' => 6.00,
                'stats' => ['hp' => 35, 'attack' => 55, 'defense' => 40, 'special_attack' => 50, 'special_defense' => 50, 'speed' => 90],
                'evolucao' => 'Pichu -> Pikachu -> Raichu',
                'evolution_chain' => $this->chain([['pichu', 172], ['pikachu', 25], ['raichu', 26]]),
                'image_url' => 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/25.png',
                'sprite_default_url' => $this->sprite(25),
                'sprite_shiny_url' => $this->sprite(25, true),
            ],
        ];

        foreach ($pokemons as $pokemon) {
            Pokemon::updateOrCreate(
                ['numero_pokedex' => $pokemon['numero_pokedex']],
                $pokemon
            );
        }
    }

    private function chain(array $entries): array
    {
        return collect($entries)
            ->map(fn (array $entry, int $stage) => [
                'name' => $entry[0],
                'label' => str($entry[0])->replace('-', ' ')->title()->toString(),
                'stage' => $stage,
                'parent' => $stage > 0 ? $entries[$stage - 1][0] : null,
                'pokedex_number' => $entry[1],
                'sprite_default_url' => $this->sprite($entry[1]),
                'sprite_shiny_url' => $this->sprite($entry[1], true),
            ])
            ->all();
    }

    private function sprite(int $number, bool $shiny = false): string
    {
        $path = $shiny ? 'sprites/pokemon/shiny' : 'sprites/pokemon';

        return "https://raw.githubusercontent.com/PokeAPI/sprites/master/{$path}/{$number}.png";
    }
}
