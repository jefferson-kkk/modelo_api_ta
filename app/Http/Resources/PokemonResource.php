<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class PokemonResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'numero_pokedex' => $this->numero_pokedex,
            'numero_formatado' => $this->formattedNumber(),
            'descricao' => $this->descricao,
            'generation' => $this->generation,
            'tipos' => $this->tipos ?? [],
            'habilidades' => $this->habilidades ?? [],
            'altura' => (float) $this->altura,
            'peso' => (float) $this->peso,
            'stats' => $this->stats ?? [],
            'evolucao' => $this->evolucao,
            'evolution_chain' => $this->evolutionChainForResponse(),
            'image_path' => $this->image_path,
            'image_filename' => $this->image_filename,
            'image_url' => $this->imageUrl(),
            'sprite_default_url' => $this->normalSpriteUrl(),
            'sprite_shiny_url' => $this->shinySpriteUrl(),
            'has_shiny' => $this->hasShinySprite(),
            'show_url' => route('pokemons.show', $this->resource, false),
            'edit_url' => route('pokemons.edit', $this->resource, false),
            'delete_url' => route('pokemons.destroy', $this->resource, false),
        ];
    }

    private function evolutionChainForResponse(): array
    {
        $currentName = Str::of((string) $this->nome)->lower()->trim()->replace(' ', '-')->toString();

        return collect($this->resource->evolutionChain())
            ->map(function (array $entry) use ($currentName) {
                return [
                    ...$entry,
                    'is_current' => $entry['name'] === $currentName
                        || ((int) ($entry['pokedex_number'] ?? 0) === (int) $this->numero_pokedex),
                    'lookup_url' => route('api.pokemons.lookup', ['pokemon' => $entry['name']], false),
                ];
            })
            ->values()
            ->all();
    }
}
