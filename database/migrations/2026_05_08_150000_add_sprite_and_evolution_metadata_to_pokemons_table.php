<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = Schema::getColumnListing('pokemons');

        Schema::table('pokemons', function (Blueprint $table) use ($columns) {
            if (! in_array('evolution_chain', $columns, true)) {
                $table->json('evolution_chain')->nullable()->after('evolucao');
            }

            if (! in_array('sprite_default_url', $columns, true)) {
                $table->string('sprite_default_url')->nullable()->after('image_url');
            }

            if (! in_array('sprite_shiny_url', $columns, true)) {
                $table->string('sprite_shiny_url')->nullable()->after('sprite_default_url');
            }
        });
    }

    public function down(): void
    {
        $columns = array_values(array_intersect([
            'sprite_shiny_url',
            'sprite_default_url',
            'evolution_chain',
        ], Schema::getColumnListing('pokemons')));

        if ($columns === []) {
            return;
        }

        Schema::table('pokemons', function (Blueprint $table) use ($columns) {
            $table->dropColumn($columns);
        });
    }
};
