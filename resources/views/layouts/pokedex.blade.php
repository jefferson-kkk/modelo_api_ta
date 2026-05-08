<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Pokedex' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#111217] text-white antialiased">
    <div class="pokedex-grid" aria-hidden="true"></div>

    <header class="sticky top-0 z-30 border-b border-black/40 bg-[#1b1d22]/90 backdrop-blur-xl">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('pokemons.index') }}" class="flex items-center gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-full border-4 border-white bg-sky-300 shadow-[0_0_28px_rgba(56,189,248,.75)]" aria-hidden="true">
                    <span class="h-4 w-4 rounded-full bg-white"></span>
                </span>
                <span>
                    <span class="block text-lg font-black uppercase text-red-300">Pokedex</span>
                    <span class="block text-xs font-semibold uppercase text-emerald-300">Nintendo Scan Unit</span>
                </span>
            </a>

            <a href="{{ route('pokemons.create') }}" class="btn-primary">
                Novo Pokemon
            </a>
        </nav>
    </header>

    <main class="relative mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-6 rounded border border-emerald-400/40 bg-emerald-500/15 px-5 py-4 text-sm font-semibold text-emerald-100 shadow-lg">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 rounded border border-red-400/40 bg-red-500/15 px-5 py-4 text-sm font-semibold text-red-100 shadow-lg">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 rounded border border-red-400/40 bg-red-500/15 px-5 py-4 text-sm font-semibold text-red-100 shadow-lg">
                <p class="mb-2 font-black">Revise os campos destacados.</p>
                <ul class="list-inside list-disc space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
