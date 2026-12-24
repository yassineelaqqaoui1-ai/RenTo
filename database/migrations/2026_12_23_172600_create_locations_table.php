<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            $table->foreignId('article_id')
                  ->constrained('articles')
                  ->restrictOnDelete();

            $table->date('date_debut');
            $table->date('date_fin');
            $table->unsignedInteger('quantite')->default(1);
            $table->decimal('prix_jour', 10, 2);
            $table->decimal('prix_total', 10, 2);

            $table->enum('statut', [
                'en_attente',
                'confirmee',
                'en_cours',
                'terminee',
                'annulee',
                'refusee'
            ])->default('en_attente');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};