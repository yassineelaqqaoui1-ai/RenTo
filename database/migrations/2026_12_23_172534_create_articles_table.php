<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                  ->constrained('categories')
                  ->restrictOnDelete();

            $table->string('nom');
            $table->text('description')->nullable();
            $table->text('caracteristiques')->nullable();
            $table->decimal('prix_jour', 10, 2);
            $table->unsignedInteger('quantite_stock')->default(1);
            $table->string('ville', 100);

            $table->enum('etat', [
                'neuf', 'bon', 'moyen'
            ])->default('bon');

            $table->enum('statut', [
                'disponible',
                'en_location',
                'en_maintenance',
                'desactive'
            ])->default('disponible');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};