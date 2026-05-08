@extends('layouts.pokedex', ['title' => 'Novo Pokemon'])

@section('content')
    <section class="pokedex-device mx-auto max-w-5xl">
        <div class="device-lid">
            <span class="lens"></span>
            <span class="led led-red"></span>
            <span class="led led-yellow"></span>
            <span class="led led-green"></span>
        </div>

        <div class="device-body">
            <p class="terminal-label">Cadastro</p>
            <h1 class="text-4xl font-black tracking-tight">Criar Pokemon</h1>

            <form method="POST" action="{{ route('pokemons.store') }}" enctype="multipart/form-data" class="device-console mt-6">
                @include('pokemons._form')
            </form>
        </div>
    </section>
@endsection
