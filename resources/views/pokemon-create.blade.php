<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Pokémon</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
</head>
<body class="min-h-screen bg-slate-900 text-black flex items-center justify-center p-4">
    <div class="w-full max-w-xl bg-slate-800/90 border border-slate-700 rounded-3xl shadow-2xl p-8">
        <h1 class="text-3xl font-bold mb-4 text-center">Criar novo Pokémon</h1>

        @if(session('success'))
            <div class="mb-4 rounded-2xl bg-emerald-600/20 border border-emerald-500 p-4 text-emerald-100">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="/pokemon/novo" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label class="block mb-2 text-sm font-semibold">Nome</label>
                <input type="text" name="nome" value="{{ old('nome') }}" class="w-full rounded-2xl border border-slate-600 bg-slate-900 px-4 py-3 outline-none focus:border-yellow-400" placeholder="Pikachu" required>
                @error('nome') <p class="mt-2 text-sm text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block mb-2 text-sm font-semibold">Tipo</label>
                <input type="text" name="tipo" value="{{ old('tipo') }}" class="w-full rounded-2xl border border-slate-600 bg-slate-900 px-4 py-3 outline-none focus:border-yellow-400" placeholder="Elétrico" required>
                @error('tipo') <p class="mt-2 text-sm text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block mb-2 text-sm font-semibold">Tipo Secundário (opcional)</label>
                <input type="text" name="tipo_secundario" value="{{ old('tipo_secundario') }}" class="w-full rounded-2xl border border-slate-600 bg-slate-900 px-4 py-3 outline-none focus:border-yellow-400" placeholder="Voador">
                @error('tipo_secundario') <p class="mt-2 text-sm text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block mb-2 text-sm font-semibold">Altura (em metros)</label>
                <input type="number" step="0.1" name="altura" value="{{ old('altura') }}" class="w-full rounded-2xl border border-slate-600 bg-slate-900 px-4 py-3 outline-none focus:border-yellow-400" placeholder="0.4" required>
                @error('altura') <p class="mt-2 text-sm text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block mb-2 text-sm font-semibold">Peso (em kg)</label>
                <input type="number" step="0.1" name="peso" value="{{ old('peso') }}" class="w-full rounded-2xl border border-slate-600 bg-slate-900 px-4 py-3 outline-none focus:border-yellow-400" placeholder="6.0" required>
                @error('peso') <p class="mt-2 text-sm text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block mb-2 text-sm font-semibold">Ataque</label>
                <input type="number" name="ataque" value="{{ old('ataque') }}" class="w-full rounded-2xl border border-slate-600 bg-slate-900 px-4 py-3 outline-none focus:border-yellow-400" placeholder="50" required>
                @error('ataque') <p class="mt-2 text-sm text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block mb-2 text-sm font-semibold">Special Attack</label>
                <input type="number" name="special_attack" value="{{ old('special_attack') }}" class="w-full rounded-2xl border border-slate-600 bg-slate-900 px-4 py-3 outline-none focus:border-yellow-400" placeholder="35" required>
                @error('special_attack') <p class="mt-2 text-sm text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block mb-2 text-sm font-semibold">Special Defense</label>
                <input type="number" name="special_defense" value="{{ old('special_defense') }}" class="w-full rounded-2xl border border-slate-600 bg-slate-900 px-4 py-3 outline-none focus:border-yellow-400" placeholder="50" required>
                @error('special_defense') <p class="mt-2 text-sm text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block mb-2 text-sm font-semibold">Speed</label>
                <input type="number" name="speed" value="{{ old('speed') }}" class="w-full rounded-2xl border border-slate-600 bg-slate-900 px-4 py-3 outline-none focus:border-yellow-400" placeholder="63" required>
                @error('speed') <p class="mt-2 text-sm text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block mb-2 text-sm font-semibold">Foto do Pokémon</label>
                <input type="file" name="foto" accept="image/*" class="w-full text-sm text-slate-200 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-yellow-400 file:text-slate-900 bg-slate-900 border border-slate-600 rounded-2xl p-3">
                @error('foto') <p class="mt-2 text-sm text-rose-400">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="w-full rounded-2xl bg-yellow-400 text-slate-900 font-bold px-5 py-3 shadow-lg hover:bg-yellow-300 transition">Cadastrar Pokémon</button>
        </form>

        <div class="mt-6 text-center text-slate-400">
            <a href="/pokemon" class="text-yellow-300 hover:text-white underline">Voltar ao buscador de Pokémon</a>
        </div>

        @if(session('dados_recebidos'))
            @php $dados = session('dados_recebidos'); @endphp
            <div class="mt-6 rounded-2xl bg-slate-900 border border-slate-700 p-4">
                <h2 class="text-lg font-semibold mb-4">Dados recebidos</h2>
                <div class="grid gap-3 text-sm text-slate-200">
                    <div><span class="font-semibold text-white">Nome:</span> {{ $dados['name'] }}</div>
                    <div><span class="font-semibold text-white">Tipo:</span> {{ $dados['pokemon_data']['tipo'] ?? ($dados['types'][0]['type']['name'] ?? '-') }} @if(!empty($dados['pokemon_data']['tipo_secundario'])) / {{ $dados['pokemon_data']['tipo_secundario'] }} @endif</div>
                    <div><span class="font-semibold text-white">Altura:</span> {{ $dados['pokemon_data']['altura'] ?? 0 }} m</div>
                    <div><span class="font-semibold text-white">Peso:</span> {{ $dados['pokemon_data']['peso'] ?? 0 }} kg</div>
                    <div><span class="font-semibold text-white">Ataque:</span> {{ $dados['pokemon_data']['ataque'] ?? 0 }}</div>
                    <div><span class="font-semibold text-white">Special Attack:</span> {{ $dados['pokemon_data']['special_attack'] ?? 0 }}</div>
                    <div><span class="font-semibold text-white">Special Defense:</span> {{ $dados['pokemon_data']['special_defense'] ?? 0 }}</div>
                    <div><span class="font-semibold text-white">Speed:</span> {{ $dados['pokemon_data']['speed'] ?? 0 }}</div>
                    @if(!empty($dados['pokemon_data']['foto']))
                        <div class="mt-4">
                            <img src="{{ $dados['pokemon_data']['foto'] }}" alt="Foto do Pokémon" class="w-full rounded-2xl border border-slate-700 shadow-lg">
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
</body>
</html>
