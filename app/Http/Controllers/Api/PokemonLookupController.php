<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PokemonResource;
use App\Services\PokeApiService;
use Illuminate\Http\JsonResponse;
use Throwable;

class PokemonLookupController extends Controller
{
    public function show(string $pokemon, PokeApiService $pokeApi): JsonResponse
    {
        try {
            return PokemonResource::make($pokeApi->findOrImport($pokemon))
                ->additional(['message' => 'Pokemon carregado com sucesso.'])
                ->response()
                ->setStatusCode(200);
        } catch (Throwable $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 404);
        }
    }

    public function random(PokeApiService $pokeApi): JsonResponse
    {
        try {
            return PokemonResource::make($pokeApi->random())
                ->additional(['message' => 'Pokemon aleatorio carregado com sucesso.'])
                ->response()
                ->setStatusCode(200);
        } catch (Throwable $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 502);
        }
    }
}
