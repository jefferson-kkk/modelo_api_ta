<?php

namespace App\Http\Requests;

use App\Models\Pokemon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePokemonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'numero_pokedex' => $this->input('numero_pokedex', $this->input('pokedex_number')),
            'descricao' => $this->input('descricao', $this->input('description')),
            'tipos' => $this->normalizeList($this->input('tipos', $this->input('types'))),
            'habilidades' => $this->normalizeList($this->input('habilidades', $this->input('abilities'))),
            'altura' => $this->input('altura', $this->input('height_m')),
            'peso' => $this->input('peso', $this->input('weight_kg')),
            'evolucao' => $this->input('evolucao', $this->input('evolution')),
            'stats' => [
                'hp' => (int) $this->input('hp', 0),
                'attack' => (int) $this->input('attack', 0),
                'defense' => (int) $this->input('defense', 0),
                'special_attack' => (int) $this->input('special_attack', 0),
                'special_defense' => (int) $this->input('special_defense', 0),
                'speed' => (int) $this->input('speed', 0),
            ],
        ]);
    }

    public function rules(): array
    {
        $pokemon = $this->route('pokemon');

        return [
            'nome' => ['required', 'string', 'min:2', 'max:80'],
            'numero_pokedex' => [
                'required', 'integer', 'min:1', 'max:2000',
                Rule::unique('pokemons', 'numero_pokedex')->ignore($pokemon),
            ],
            'descricao' => ['nullable', 'string', 'max:1000'],
            'generation' => ['required', 'integer', 'min:1', 'max:20'],
            'tipos' => ['required', 'array', 'min:1', 'max:2'],
            'tipos.*' => ['required', 'string', Rule::in(Pokemon::TYPES)],
            'habilidades' => ['nullable', 'array', 'max:6'],
            'habilidades.*' => ['nullable', 'string', 'max:60'],
            'altura' => ['required', 'numeric', 'min:0.01', 'max:999.99'],
            'peso' => ['required', 'numeric', 'min:0.01', 'max:9999.99'],
            'stats' => ['required', 'array'],
            'stats.*' => ['required', 'integer', 'min:1', 'max:255'],
            'evolucao' => ['nullable', 'string', 'max:120'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    public function messages(): array
    {
        return [
            'numero_pokedex.unique' => 'Esse numero da Pokedex ja esta cadastrado.',
            'tipos.*.in' => 'Use um tipo Pokemon valido.',
            'image.mimes' => 'A imagem precisa estar em PNG, JPG ou WEBP.',
            'image.max' => 'A imagem pode ter no maximo 4 MB.',
        ];
    }

    public function pokemonData(): array
    {
        return collect($this->validated())
            ->except(['image'])
            ->toArray();
    }

    public function attributes(): array
    {
        return [
            'numero_pokedex' => 'numero da Pokedex',
            'descricao' => 'descricao',
            'tipos' => 'tipos',
            'habilidades' => 'habilidades',
            'altura' => 'altura',
            'peso' => 'peso',
            'stats.*' => 'status base',
            'evolucao' => 'evolucao',
        ];
    }

    private function normalizeList(mixed $value): array
    {
        $items = is_array($value) ? $value : explode(',', (string) $value);

        return collect($items)
            ->map(fn ($item) => str($item)->lower()->trim()->replace(' ', '-')->toString())
            ->filter()
            ->unique()
            ->values()
            ->all();
    }
}
