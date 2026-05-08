<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Pokemon extends Model
{
    protected $table = 'pokemons';

    protected $fillable = [
        'nome',
        'numero_pokedex',
        'descricao',
        'generation',
        'tipos',
        'habilidades',
        'altura',
        'peso',
        'stats',
        'evolucao',
        'evolution_chain',
        'image_path',
        'image_filename',
        'image_url',
        'sprite_default_url',
        'sprite_shiny_url',
    ];

    protected $casts = [
        'tipos' => 'array',
        'habilidades' => 'array',
        'stats' => 'array',
        'evolution_chain' => 'array',
        'altura' => 'decimal:2',
        'peso' => 'decimal:2',
        'numero_pokedex' => 'integer',
        'generation' => 'integer',
    ];

    public const TYPES = [
        'normal', 'fire', 'water', 'grass', 'electric', 'ice', 'fighting', 'poison',
        'ground', 'flying', 'psychic', 'bug', 'rock', 'ghost', 'dragon', 'dark',
        'steel', 'fairy',
    ];

    public const SORT_COLUMNS = [
        'number' => 'numero_pokedex',
        'numero' => 'numero_pokedex',
        'numero_pokedex' => 'numero_pokedex',
        'pokedex_number' => 'numero_pokedex',
        'name' => 'nome',
        'nome' => 'nome',
        'type' => 'tipos',
        'types' => 'tipos',
        'tipo' => 'tipos',
        'tipos' => 'tipos',
        'ability' => 'habilidades',
        'abilities' => 'habilidades',
        'habilidade' => 'habilidades',
        'habilidades' => 'habilidades',
        'generation' => 'generation',
        'geracao' => 'generation',
    ];

    public static function sortColumnFor(?string $sort): string
    {
        $key = Str::of((string) $sort)->lower()->trim()->replace(' ', '_')->toString();

        return self::SORT_COLUMNS[$key] ?? 'numero_pokedex';
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        return $query->when($term, function (Builder $query, string $term) {
            $query->where(function (Builder $query) use ($term) {
                $query->where('nome', 'like', "%{$term}%");

                if (is_numeric($term)) {
                    $query->orWhere('numero_pokedex', (int) $term);
                }
            });
        });
    }

    public function scopeType(Builder $query, ?string $type): Builder
    {
        return $query->when($type, fn (Builder $query) => $query->whereJsonContains('tipos', $type));
    }

    public function imageUrl(): string
    {
        if ($this->image_path && File::exists($this->image_path) && $this->image_filename) {
            return route('pokemon.images.show', ['filename' => $this->image_filename], false);
        }

        if ($this->image_path && Storage::disk('public')->exists($this->image_path)) {
            return Storage::url($this->image_path);
        }

        if ($this->image_path && File::exists(public_path($this->image_path))) {
            return asset($this->image_path);
        }

        if ($this->image_url) {
            return $this->image_url;
        }

        return asset('images/pokemon-fallback.svg');
    }

    public function normalSpriteUrl(): string
    {
        return $this->sprite_default_url ?: $this->imageUrl();
    }

    public function shinySpriteUrl(): ?string
    {
        return $this->sprite_shiny_url ?: null;
    }

    public function hasShinySprite(): bool
    {
        return filled($this->shinySpriteUrl());
    }

    public function primaryType(): string
    {
        return $this->tipos[0] ?? 'normal';
    }

    public function formattedNumber(): string
    {
        return '#' . str_pad((string) $this->numero_pokedex, 3, '0', STR_PAD_LEFT);
    }

    public function totalStats(): int
    {
        return collect($this->stats ?? [])->sum();
    }

    public function evolutionChain(): array
    {
        $chain = $this->evolution_chain;

        if (is_array($chain) && $chain !== []) {
            return collect($chain)
                ->map(fn (mixed $entry, int $index) => $this->normalizeEvolutionEntry($entry, $index))
                ->filter(fn (array $entry) => $entry['name'] !== '')
                ->values()
                ->all();
        }

        return $this->parseEvolutionText();
    }

    private function parseEvolutionText(): array
    {
        if (! $this->evolucao) {
            return [];
        }

        return collect(preg_split('/\s*(?:->|>|,)\s*/', $this->evolucao) ?: [])
            ->map(fn (string $name, int $index) => $this->normalizeEvolutionEntry(['name' => $name], $index))
            ->filter(fn (array $entry) => $entry['name'] !== '')
            ->values()
            ->all();
    }

    private function normalizeEvolutionEntry(mixed $entry, int $index): array
    {
        $entry = is_array($entry) ? $entry : ['name' => (string) $entry];
        $sourceName = (string) ($entry['name'] ?? $entry['slug'] ?? $entry['label'] ?? '');
        $slug = Str::of($sourceName)->lower()->trim()->replace(' ', '-')->toString();
        $label = (string) ($entry['label'] ?? Str::of($sourceName)->replace('-', ' ')->title());

        return [
            'name' => $slug,
            'label' => $label,
            'stage' => (int) ($entry['stage'] ?? $index),
            'parent' => $entry['parent'] ?? null,
            'pokedex_number' => isset($entry['pokedex_number']) ? (int) $entry['pokedex_number'] : null,
            'sprite_default_url' => $entry['sprite_default_url'] ?? null,
            'sprite_shiny_url' => $entry['sprite_shiny_url'] ?? null,
        ];
    }

    public function getPokedexNumberAttribute(): ?int
    {
        return $this->numero_pokedex;
    }

    public function setPokedexNumberAttribute(mixed $value): void
    {
        $this->attributes['numero_pokedex'] = $value;
    }

    public function getDescriptionAttribute(): ?string
    {
        return $this->descricao;
    }

    public function setDescriptionAttribute(mixed $value): void
    {
        $this->attributes['descricao'] = $value;
    }

    public function getTypesAttribute(): array
    {
        return $this->tipos ?? [];
    }

    public function setTypesAttribute(mixed $value): void
    {
        $this->attributes['tipos'] = json_encode($value);
    }

    public function getAbilitiesAttribute(): array
    {
        return $this->habilidades ?? [];
    }

    public function setAbilitiesAttribute(mixed $value): void
    {
        $this->attributes['habilidades'] = json_encode($value);
    }

    public function getHeightMAttribute(): mixed
    {
        return $this->altura;
    }

    public function setHeightMAttribute(mixed $value): void
    {
        $this->attributes['altura'] = $value;
    }

    public function getWeightKgAttribute(): mixed
    {
        return $this->peso;
    }

    public function setWeightKgAttribute(mixed $value): void
    {
        $this->attributes['peso'] = $value;
    }

    public function getBaseStatsAttribute(): array
    {
        return $this->stats ?? [];
    }

    public function setBaseStatsAttribute(mixed $value): void
    {
        $this->attributes['stats'] = json_encode($value);
    }

    public function getEvolutionAttribute(): ?string
    {
        return $this->evolucao;
    }

    public function setEvolutionAttribute(mixed $value): void
    {
        $this->attributes['evolucao'] = $value;
    }
}
