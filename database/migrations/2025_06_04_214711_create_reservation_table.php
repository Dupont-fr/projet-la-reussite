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
        Schema::create('reservation', function (Blueprint $table) {
            $table->id();
              $table->string('nom');
            $table->string('telephone', 12);
            $table->string('commande')->nullable();
            $table->dateTime('date_heure')->nullable();
            $table->integer('table')->nullable();
            $table->integer('personne')->nullable();
            $table->string('raison')->nullable();
            $table->string('theme')->nullable();
            $table->string('commentaire', 1000)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservation');
    }
};
