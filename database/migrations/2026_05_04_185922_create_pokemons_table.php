<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pokemons', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->unsignedInteger('numero_pokedex')->unique();
            $table->text('descricao')->nullable();
            $table->unsignedTinyInteger('generation')->default(1)->index();
            $table->json('tipos');
            $table->json('habilidades')->nullable();
            $table->decimal('altura', 5, 2)->default(0);
            $table->decimal('peso', 6, 2)->default(0);
            $table->json('stats')->nullable();
            $table->string('evolucao')->nullable();
            $table->json('evolution_chain')->nullable();
            $table->string('image_path')->nullable();
            $table->string('image_filename')->nullable();
            $table->string('image_url')->nullable();
            $table->string('sprite_default_url')->nullable();
            $table->string('sprite_shiny_url')->nullable();
            $table->timestamps();

            $table->index(['nome', 'numero_pokedex']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pokemons');
    }
};
