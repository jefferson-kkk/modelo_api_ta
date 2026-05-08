<?php

namespace Tests\Feature;

use App\Models\Pokemon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PokemonFlowTest extends TestCase
{
    use RefreshDatabase;

    private string $imageRoot;

    protected function setUp(): void
    {
        parent::setUp();

        $this->imageRoot = storage_path('framework/testing/pokemon-images');
        config(['filesystems.disks.pokemon_images.root' => $this->imageRoot]);
        File::deleteDirectory($this->imageRoot);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->imageRoot);

        parent::tearDown();
    }

    public function test_pokemon_can_be_created_with_image_upload(): void
    {
        $response = $this->post(route('pokemons.store'), [
            'nome' => 'Testeon',
            'numero_pokedex' => 999,
            'descricao' => 'Pokemon criado pelo teste.',
            'generation' => 1,
            'tipos' => ['fire'],
            'habilidades' => 'blaze, flash-fire',
            'altura' => 1.2,
            'peso' => 34.5,
            'hp' => 50,
            'attack' => 70,
            'defense' => 55,
            'special_attack' => 80,
            'special_defense' => 60,
            'speed' => 90,
            'evolucao' => 'Testeon',
            'image' => $this->pngUpload('testeon.png'),
        ]);

        $response->assertSessionHasNoErrors();

        $pokemon = Pokemon::where('numero_pokedex', 999)->first();

        $this->assertNotNull($pokemon);
        $response->assertRedirect(route('pokemons.show', $pokemon));
        $this->assertDatabaseHas('pokemons', [
            'nome' => 'Testeon',
            'numero_pokedex' => 999,
        ]);
        $this->assertNotNull($pokemon->image_path);
        $this->assertStringStartsWith(str_replace('\\', '/', $this->imageRoot), str_replace('\\', '/', $pokemon->image_path));
        $this->assertFileExists($pokemon->image_path);
    }

    public function test_api_returns_local_pokemon_without_calling_pokeapi(): void
    {
        Http::fake();

        Pokemon::create([
            'nome' => 'cachemon',
            'numero_pokedex' => 777,
            'descricao' => 'Ja estava no banco.',
            'generation' => 1,
            'tipos' => ['water'],
            'habilidades' => ['torrent'],
            'altura' => 0.8,
            'peso' => 12.4,
            'stats' => ['hp' => 44, 'attack' => 48, 'defense' => 65, 'special_attack' => 50, 'special_defense' => 64, 'speed' => 43],
            'evolucao' => 'Cachemon',
        ]);

        $this->getJson('/api/pokemon/777')
            ->assertOk()
            ->assertJsonPath('data.nome', 'cachemon')
            ->assertJsonPath('data.numero_pokedex', 777);

        Http::assertNothingSent();
    }

    public function test_api_imports_pokemon_from_pokeapi_and_caches_it(): void
    {
        Http::fake([
            'https://pokeapi.co/api/v2/pokemon/pikachu' => Http::response([
                'id' => 25,
                'name' => 'pikachu',
                'height' => 4,
                'weight' => 60,
                'types' => [
                    ['type' => ['name' => 'electric']],
                ],
                'abilities' => [
                    ['ability' => ['name' => 'static']],
                ],
                'stats' => [
                    ['stat' => ['name' => 'hp'], 'base_stat' => 35],
                    ['stat' => ['name' => 'attack'], 'base_stat' => 55],
                    ['stat' => ['name' => 'defense'], 'base_stat' => 40],
                    ['stat' => ['name' => 'special-attack'], 'base_stat' => 50],
                    ['stat' => ['name' => 'special-defense'], 'base_stat' => 50],
                    ['stat' => ['name' => 'speed'], 'base_stat' => 90],
                ],
                'species' => ['url' => 'https://pokeapi.co/api/v2/pokemon-species/25/'],
                'sprites' => [
                    'front_default' => 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/25.png',
                    'front_shiny' => 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/shiny/25.png',
                    'other' => [
                        'official-artwork' => [
                            'front_default' => 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/25.png',
                        ],
                    ],
                ],
            ]),
            'https://pokeapi.co/api/v2/pokemon-species/25/' => Http::response([
                'generation' => ['name' => 'generation-i'],
                'flavor_text_entries' => [
                    ['language' => ['name' => 'en'], 'flavor_text' => 'Stores electricity in its cheeks.'],
                ],
                'evolution_chain' => ['url' => 'https://pokeapi.co/api/v2/evolution-chain/10/'],
            ]),
            'https://pokeapi.co/api/v2/evolution-chain/10/' => Http::response([
                'chain' => [
                    'species' => ['name' => 'pichu', 'url' => 'https://pokeapi.co/api/v2/pokemon-species/172/'],
                    'evolves_to' => [
                        [
                            'species' => ['name' => 'pikachu', 'url' => 'https://pokeapi.co/api/v2/pokemon-species/25/'],
                            'evolves_to' => [
                                ['species' => ['name' => 'raichu', 'url' => 'https://pokeapi.co/api/v2/pokemon-species/26/'], 'evolves_to' => []],
                            ],
                        ],
                    ],
                ],
            ]),
            'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/25.png' => Http::response('fake-png', 200, [
                'Content-Type' => 'image/png',
            ]),
        ]);

        $this->getJson('/api/pokemon/pikachu')
            ->assertOk()
            ->assertJsonPath('data.nome', 'pikachu')
            ->assertJsonPath('data.numero_pokedex', 25)
            ->assertJsonPath('data.tipos.0', 'electric')
            ->assertJsonPath('data.sprite_shiny_url', 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/shiny/25.png')
            ->assertJsonPath('data.evolution_chain.1.name', 'pikachu');

        $pokemon = Pokemon::where('numero_pokedex', 25)->first();

        $this->assertNotNull($pokemon);
        $this->assertFileExists($pokemon->image_path);
        $this->assertSame('https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/shiny/25.png', $pokemon->sprite_shiny_url);
    }

    public function test_index_route_handles_sort_abilities_without_sql_error(): void
    {
        Pokemon::create([
            'nome' => 'Sortmon',
            'numero_pokedex' => 888,
            'descricao' => 'Pokemon para teste de ordenacao.',
            'generation' => 1,
            'tipos' => ['normal'],
            'habilidades' => ['overgrow'],
            'altura' => 1.0,
            'peso' => 10.0,
            'stats' => ['hp' => 45, 'attack' => 45, 'defense' => 45, 'special_attack' => 45, 'special_defense' => 45, 'speed' => 45],
            'evolucao' => 'Sortmon',
        ]);

        $this->get(route('pokemons.index', ['sort' => 'abilities']))
            ->assertOk();

        $this->assertSame('habilidades', Pokemon::sortColumnFor('abilities'));
    }

    private function pngUpload(string $filename): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($filename, base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/p9sAAAAASUVORK5CYII='
        ))->mimeType('image/png');
    }
}
