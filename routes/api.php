<?php

use App\Http\Controllers\Api\PokemonLookupController;
use Illuminate\Support\Facades\Route;

Route::get('/pokemon/random', [PokemonLookupController::class, 'random'])->name('api.pokemons.random');
Route::get('/pokemon/{pokemon}', [PokemonLookupController::class, 'show'])
    ->where('pokemon', '[A-Za-z0-9\- ]+')
    ->name('api.pokemons.lookup');
