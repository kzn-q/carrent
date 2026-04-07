<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('marque');
            $table->string('modele');
            $table->string('immatriculation')->unique();
            $table->year('annee');
            $table->string('couleur');
            $table->enum('type', ['berline', 'suv', 'citadine', 'cabriolet', 'utilitaire', 'luxe', 'sport', 'monospace']);
            $table->enum('carburant', ['essence', 'diesel', 'electrique', 'hybride', 'gpl']);
            $table->enum('transmission', ['manuelle', 'automatique']);
            $table->integer('places')->default(5);
            $table->decimal('prix_par_jour', 10, 2);
            $table->string('image_principale')->nullable();
            $table->text('description')->nullable();
            $table->boolean('climatisation')->default(true);
            $table->boolean('gps')->default(false);
            $table->boolean('bluetooth')->default(false);
            $table->integer('kilometrage')->default(0);
            $table->enum('statut', ['disponible', 'reservee', 'louee', 'maintenance', 'indisponible'])->default('disponible');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
