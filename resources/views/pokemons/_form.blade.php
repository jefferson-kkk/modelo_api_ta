@php
    $stats = old('stats', $pokemon->stats ?? []);
    $selectedTypes = old('tipos', $pokemon->tipos ?? []);
    if (! is_array($selectedTypes)) {
        $selectedTypes = array_filter(array_map('trim', explode(',', $selectedTypes)));
    }
    $previewImage = $pokemon->exists ? $pokemon->imageUrl() : asset('images/pokemon-fallback.svg');
@endphp

@csrf
@if($pokemon->exists)
    @method('PUT')
@endif

<div class="grid gap-5 lg:grid-cols-2">
    <label class="field">
        <span>Nome</span>
        <input name="nome" value="{{ old('nome', $pokemon->nome) }}" required placeholder="Charizard">
        @error('nome') <small>{{ $message }}</small> @enderror
    </label>

    <label class="field">
        <span>Numero da Pokedex</span>
        <input type="number" name="numero_pokedex" value="{{ old('numero_pokedex', $pokemon->numero_pokedex) }}" required min="1" placeholder="006">
        @error('numero_pokedex') <small>{{ $message }}</small> @enderror
    </label>

    <label class="field">
        <span>Geracao</span>
        <input type="number" name="generation" value="{{ old('generation', $pokemon->generation ?? 1) }}" required min="1">
        @error('generation') <small>{{ $message }}</small> @enderror
    </label>

    <label class="field">
        <span>Evolucao</span>
        <input name="evolucao" value="{{ old('evolucao', $pokemon->evolucao) }}" placeholder="Charmeleon -> Charizard">
        @error('evolucao') <small>{{ $message }}</small> @enderror
    </label>

    <div class="field lg:col-span-2">
        <span>Tipos</span>
        <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 md:grid-cols-6">
            @foreach($types as $type)
                <label class="type-check">
                    <input type="checkbox" name="tipos[]" value="{{ $type }}" @checked(in_array($type, $selectedTypes, true))>
                    <span>{{ $type }}</span>
                </label>
            @endforeach
        </div>
        @error('tipos') <small>{{ $message }}</small> @enderror
        @error('tipos.*') <small>{{ $message }}</small> @enderror
    </div>

    <label class="field lg:col-span-2">
        <span>Descricao</span>
        <textarea name="descricao" rows="4" placeholder="Uma descricao curta para a tela de detalhes.">{{ old('descricao', $pokemon->descricao) }}</textarea>
        @error('descricao') <small>{{ $message }}</small> @enderror
    </label>

    <label class="field">
        <span>Habilidades</span>
        <input name="habilidades" value="{{ old('habilidades', implode(', ', $pokemon->habilidades ?? [])) }}" placeholder="blaze, solar-power">
        @error('habilidades') <small>{{ $message }}</small> @enderror
    </label>

    <label class="field upload-field">
        <span>Imagem</span>
        <div class="upload-preview">
            <img src="{{ $previewImage }}" alt="Preview de {{ $pokemon->nome ?: 'Pokemon' }}" data-image-preview>
        </div>
        <input type="file" name="image" accept="image/png,image/jpeg,image/webp" data-image-input>
        @if($pokemon->image_filename)
            <em>{{ $pokemon->image_filename }}</em>
        @endif
        @error('image') <small>{{ $message }}</small> @enderror
    </label>

    <label class="field">
        <span>Altura (m)</span>
        <input type="number" step="0.01" name="altura" value="{{ old('altura', $pokemon->altura) }}" required>
        @error('altura') <small>{{ $message }}</small> @enderror
    </label>

    <label class="field">
        <span>Peso (kg)</span>
        <input type="number" step="0.01" name="peso" value="{{ old('peso', $pokemon->peso) }}" required>
        @error('peso') <small>{{ $message }}</small> @enderror
    </label>
</div>

<section class="mt-6">
    <h2 class="mb-4 text-sm font-black uppercase tracking-[.22em] text-sky-200">Status base</h2>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach(['hp' => 'HP', 'attack' => 'Ataque', 'defense' => 'Defesa', 'special_attack' => 'Ataque Esp.', 'special_defense' => 'Defesa Esp.', 'speed' => 'Velocidade'] as $key => $label)
            <label class="field">
                <span>{{ $label }}</span>
                <input type="number" name="{{ $key }}" value="{{ old($key, $stats[$key] ?? 45) }}" min="1" max="255" required>
                @error("stats.{$key}") <small>{{ $message }}</small> @enderror
            </label>
        @endforeach
    </div>
</section>

<div class="mt-8 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
    <a href="{{ $pokemon->exists ? route('pokemons.show', $pokemon) : route('pokemons.index') }}" class="btn-secondary">Cancelar</a>
    <button class="btn-primary">{{ $pokemon->exists ? 'Salvar alteracoes' : 'Cadastrar Pokemon' }}</button>
</div>
