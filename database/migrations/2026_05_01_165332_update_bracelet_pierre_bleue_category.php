<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Mettre à jour la catégorie du produit "Bracelet Pierre Bleue" de Bijoux (1) à Textile (5)
        DB::table('produits')
            ->where('nom', 'Bracelet Pierre Bleue')
            ->update(['categorie_id' => 5]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revenir à la catégorie Bijoux (1)
        DB::table('produits')
            ->where('nom', 'Bracelet Pierre Bleue')
            ->update(['categorie_id' => 1]);
    }
};
