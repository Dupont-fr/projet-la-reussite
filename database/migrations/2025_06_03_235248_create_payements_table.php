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
        Schema::create('payements', function (Blueprint $table) {
            $table->id();
            $table->string('nom_carte');
            $table->string('numero_carte')->default('carte bancaire');
            $table->string('expiration');
            $table->string('cvv');
            $table->unsignedBigInteger('commande_id')->nullable(); // si tu veux lier à une commande

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payements');
    }
};
