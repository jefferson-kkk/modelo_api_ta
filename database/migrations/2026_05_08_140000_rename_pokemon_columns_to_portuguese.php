<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->renameColumns([
            'pokedex_number' => 'numero_pokedex',
            'description' => 'descricao',
            'types' => 'tipos',
            'abilities' => 'habilidades',
            'height_m' => 'altura',
            'weight_kg' => 'peso',
            'base_stats' => 'stats',
            'evolution' => 'evolucao',
        ]);
    }

    public function down(): void
    {
        $this->renameColumns([
            'numero_pokedex' => 'pokedex_number',
            'descricao' => 'description',
            'tipos' => 'types',
            'habilidades' => 'abilities',
            'altura' => 'height_m',
            'peso' => 'weight_kg',
            'stats' => 'base_stats',
            'evolucao' => 'evolution',
        ]);
    }

    private function renameColumns(array $columns): void
    {
        foreach ($columns as $from => $to) {
            if (Schema::hasColumn('pokemons', $from) && ! Schema::hasColumn('pokemons', $to)) {
                Schema::table('pokemons', function (Blueprint $table) use ($from, $to) {
                    $table->renameColumn($from, $to);
                });
            }
        }
    }
};
