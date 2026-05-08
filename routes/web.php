<?php

use App\Http\Controllers\PokemonController;
use App\Http\Controllers\PokemonImageController;
use App\Http\Resources\PokemonResource;
use App\Services\PokeApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/pokemon');

Route::get('/pokemon-images/{filename}', [PokemonImageController::class, 'show'])
    ->where('filename', '[^/]+')
    ->name('pokemon.images.show');

Route::resource('pokemon', PokemonController::class)
    ->parameters(['pokemon' => 'pokemon'])
    ->names('pokemons');

Route::redirect('/pokemon/novo', '/pokemon/create');

Route::get('/pokeapi/{nome}', function (string $nome, PokeApiService $pokeApi) {
    try {
        $pokemon = $pokeApi->findOrImport($nome);

        return response()->json([
            'status' => 'Conectado com sucesso!',
            'resultado' => [
                'identificador' => $pokemon->numero_pokedex,
                'nome_do_pokemon' => ucfirst($pokemon->nome),
                'foto' => $pokemon->imageUrl(),
            ],
            'data' => PokemonResource::make($pokemon)->resolve(request()),
        ]);
    } catch (\Throwable $exception) {
        return response()->json([
            'status' => 'Erro ao conectar ao servico Pokemon',
            'message' => $exception->getMessage(),
        ], 404);
    }
});

Route::get('/dummyjson/{id}', function ($id) {
    $response = Http::get("https://dummyjson.com/users/{$id}");

    if ($response->successful()) {
        $dados = $response->json();

        return response()->json([
            'status' => 'Conectado com sucesso!',
            'resultado' => [
                'identificador' => $dados['id'],
                'nome_usuario' => ($dados['firstName'] ?? 'Usuario') . ' ' . ($dados['lastName'] ?? ''),
            ],
        ]);
    }

    return response()->json(['status' => 'Usuario nao encontrado'], 404);
});

Route::post('/user/novo', function (Request $request) {
    $validados = $request->validate([
        'firstName' => 'required|string|min:3',
        'gender' => 'required|string',
        'bloodGroup' => 'required|string',
    ]);

    return response()->json([
        'mensagem' => 'Usuario cadastrado com sucesso',
        'id_gerado' => rand(1000, 9000),
        'dados_recebidos' => $validados,
    ], 201);
});
