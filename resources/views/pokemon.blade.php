<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rotom Pokédex UI</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        /* ================= BASE ================= */
        body {
            background: #0f172a;
            overflow-x: hidden;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #f8fafc;
        }

        /* ================= PARTICULAS ================= */
        .particles span {
            position: absolute;
            display: block;
            width: 6px; height: 6px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 10s linear infinite;
        }
        @keyframes float {
            0% { transform: translateY(100vh) scale(0); opacity: 0; }
            50% { opacity: 1; }
            100% { transform: translateY(-10vh) scale(1); opacity: 0; }
        }

        /* ================= SHAPES DO ROTOM ================= */
        /* Chifre superior */
        .rotom-horn {
            clip-path: polygon(50% 0%, 15% 100%, 85% 100%);
        }
        /* Braços laterais */
        .rotom-arm-left {
            clip-path: polygon(100% 0, 0 20%, 20% 100%, 100% 80%);
        }
        .rotom-arm-right {
            clip-path: polygon(0 0, 100% 20%, 80% 100%, 0 80%);
        }

        /* Efeito de flutuação do Rotom inteiro */
        .hover-float {
            animation: levitate 4s ease-in-out infinite;
        }
        @keyframes levitate {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        /* Esconder barra de rolagem mas permitir scroll */
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
        
        /* Cor de destaque dinâmica baseada no tipo */
        .type-bg { background-color: var(--c1); }
    </style>

    <script>
        const colors = {
            fire: ['#f97316'], water: ['#3b82f6'], grass: ['#22c55e'],
            electric: ['#eab308'], psychic: ['#ec4899'], ice: ['#06b6d4'],
            dark: ['#1e293b'], fairy: ['#f472b6'], fighting: ['#c2410c'],
            dragon: ['#6366f1'], normal: ['#64748b'], poison: ['#9333ea'],
            ground: ['#b45309'], bug: ['#84cc16'], ghost: ['#4c1d95'],
            steel: ['#475569'], flying: ['#60a5fa'], rock: ['#78716c'],
            default: ['#64748b']
        };

        function setTheme(type) {
            let c = colors[type] || colors.default;
            document.documentElement.style.setProperty('--c1', c[0]);
        }

        function randomPokemon() {
            location.href = '/pokemon?pokemon=' + Math.floor(Math.random() * 151 + 1);
        }

        window.onload = function() {
            const container = document.querySelector('.particles');
            for (let i = 0; i < 30; i++) {
                let s = document.createElement('span');
                s.style.left = Math.random() * 100 + '%';
                s.style.animationDuration = 5 + Math.random() * 10 + 's';
                container.appendChild(s);
            }
        }
    </script>
</head>

<body class="flex flex-col items-center justify-center min-h-screen p-4">

    <div class="particles fixed inset-0 -z-20 pointer-events-none"></div>

    <div class="w-full max-w-md z-10">
        <form method="GET" action="/pokemon" class="flex gap-2 mb-6">
            <input name="pokemon" placeholder="Buscar Pokémon..." 
                   class="flex-1 px-4 py-3 rounded-2xl bg-white/5 backdrop-blur-md outline-none border border-white/10 text-center focus:border-white/30 transition shadow-lg">
            <button class="bg-red-500 px-5 rounded-2xl border border-red-400 shadow-lg font-bold hover:bg-red-400 transition">🔍</button>
        </form>

        <div class="text-center mb-6">
            <a href="/pokemon/novo" class="inline-block bg-yellow-400 text-yellow-900 px-5 py-3 rounded-2xl font-semibold shadow-lg border-b-4 border-yellow-600 hover:bg-yellow-300 transition">
                Criar novo Pokémon
            </a>
        </div>

        <div class="relative w-full max-w-[380px] mx-auto mt-12 hover-float">
            
            <div class="absolute -top-16 left-1/2 -translate-x-1/2 w-16 h-20 bg-red-500 rotom-horn -z-10 drop-shadow-xl"></div>
            
            <div class="absolute top-32 -left-12 w-16 h-24 bg-red-500 rotom-arm-left -z-10 shadow-lg">
                <div class="absolute top-1/2 left-4 -translate-y-1/2 w-4 h-8 bg-red-700/50 rounded-full"></div>
            </div>
            
            <div class="absolute top-32 -right-12 w-16 h-24 bg-red-500 rotom-arm-right -z-10 shadow-lg">
                <div class="absolute top-1/2 right-4 -translate-y-1/2 w-4 h-8 bg-red-700/50 rounded-full"></div>
            </div>

            <div class="relative bg-red-500 rounded-[2.5rem] p-4 shadow-[0_10px_30px_rgba(239,68,68,0.3)] border-b-[10px] border-red-700">
                
                <div class="bg-slate-900 rounded-full h-16 mx-6 mt-1 mb-4 flex justify-center items-center gap-8 shadow-inner relative border-b-4 border-slate-800">
                    <div class="w-10 h-10 bg-blue-400 rounded-full flex items-center justify-center shadow-[inset_0_0_10px_rgba(0,0,0,0.5)] border-2 border-slate-900">
                        <div class="w-3 h-4 bg-white rounded-full ml-2 mb-2"></div>
                    </div>
                    <div class="w-10 h-10 bg-blue-400 rounded-full flex items-center justify-center shadow-[inset_0_0_10px_rgba(0,0,0,0.5)] border-2 border-slate-900">
                        <div class="w-3 h-4 bg-white rounded-full ml-2 mb-2"></div>
                    </div>
                </div>

                <div class="absolute top-[80px] left-1/2 -translate-x-1/2 w-6 h-3 border-b-2 border-slate-900 rounded-b-full opacity-60"></div>

                <div class="bg-[#111827] rounded-[1.5rem] p-5 h-[520px] overflow-y-auto scrollbar-hide shadow-[inset_0_5px_20px_rgba(0,0,0,0.5)] border-2 border-slate-800 relative">
                    
                    <div class="flex justify-between items-baseline mb-4">
                        <h1 class="text-3xl font-extrabold capitalize tracking-tight text-white drop-shadow-md">
                            {{ $pokemon['name'] }}
                        </h1>
                        <span class="text-slate-500 font-bold text-lg">
                            #{{ str_pad($pokemon['id'], 3, '0', STR_PAD_LEFT) }}
                        </span>
                    </div>

                    <div class="flex justify-center mb-2 relative">
                        <div class="absolute inset-0 opacity-20 blur-2xl rounded-full type-bg scale-75"></div>
                        <img src="{{ $pokemon['sprites']['other']['official-artwork']['front_default'] ?? $pokemon['sprites']['front_default'] }}" 
                             class="w-44 drop-shadow-2xl relative z-10 transition-transform duration-300 hover:scale-110">
                    </div>

                    <div class="flex justify-center gap-2 mb-6 relative z-10">
                        @foreach($pokemon['types'] as $t)
                        <span class="px-4 py-1.5 rounded-full bg-slate-700/80 border border-slate-600 text-xs font-bold capitalize text-slate-200 backdrop-blur-sm shadow-sm">
                            {{ $t['type']['name'] }}
                        </span>
                        @endforeach
                    </div>

                    <div class="grid grid-cols-2 gap-3 mb-6">
                        <div class="bg-slate-800/80 rounded-xl p-3 text-center border border-slate-700/50">
                            <p class="text-[10px] text-slate-400 font-bold mb-1">Altura</p>
                            <p class="text-lg font-bold text-white">{{ $pokemon['height']/10 }} m</p>
                        </div>
                        <div class="bg-slate-800/80 rounded-xl p-3 text-center border border-slate-700/50">
                            <p class="text-[10px] text-slate-400 font-bold mb-1">Peso</p>
                            <p class="text-lg font-bold text-white">{{ $pokemon['weight']/10 }} kg</p>
                        </div>
                    </div>

                    <div class="mb-6 text-center">
                        <p class="text-[10px] text-slate-400 font-bold mb-2">Habilidades</p>
                        <div class="flex flex-wrap justify-center gap-2">
                            @foreach(array_slice($pokemon['abilities'], 0, 2) as $a)
                            <span class="bg-slate-700/80 border border-slate-600 px-3 py-1.5 rounded-full text-xs font-bold capitalize text-slate-300">
                                {{ str_replace('-', ' ', $a['ability']['name']) }}
                            </span>
                            @endforeach
                        </div>
                    </div>

                    <div class="space-y-3 pb-4">
                        @foreach($pokemon['stats'] as $s)
                        <div>
                            <div class="flex justify-between text-[11px] font-bold mb-1">
                                <span class="capitalize text-slate-300">{{ str_replace('-', ' ', $s['stat']['name']) }}</span>
                                <span class="text-white">{{ $s['base_stat'] }}</span>
                            </div>
                            <div class="w-full h-1.5 bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full bg-white rounded-full" 
                                     style="width: {{ min($s['base_stat'], 100) }}%"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                </div>
                </div>
            
            <button onclick="randomPokemon()" class="absolute -bottom-6 left-1/2 -translate-x-1/2 bg-yellow-400 text-yellow-900 px-6 py-2 rounded-full font-black text-xs uppercase tracking-widest shadow-lg border-b-4 border-yellow-600 hover:bg-yellow-300 hover:translate-y-1 hover:border-b-0 transition-all z-20">
                Aleatório
            </button>

        </div>
    </div>

    <script>
        // Seta a cor de fundo (glow atrás do pokemon) baseado no tipo
        setTheme("{{ $pokemon['types'][0]['type']['name'] ?? 'default' }}");
    </script>

</body>
</html>