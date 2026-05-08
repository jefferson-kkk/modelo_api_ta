@extends('layouts.pokedex', ['title' => 'Editar ' . $pokemon->nome])

@section('content')
    <section class="pokedex-device mx-auto max-w-5xl">
        <div class="device-lid">
            <span class="lens"></span>
            <span class="led led-red"></span>
            <span class="led led-yellow"></span>
            <span class="led led-green"></span>
        </div>

        <div class="device-body">
            <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="terminal-label">{{ $pokemon->formattedNumber() }}</p>
                    <h1 class="text-4xl font-black tracking-tight">Editar {{ $pokemon->nome }}</h1>
                </div>
                <img src="{{ $pokemon->imageUrl() }}" alt="{{ $pokemon->nome }}" class="h-28 w-28 object-contain drop-shadow-2xl">
            </div>

            <form method="POST" action="{{ route('pokemons.update', $pokemon) }}" enctype="multipart/form-data" class="device-console">
                @include('pokemons._form')
            </form>
        </div>
    </section>
@endsection
