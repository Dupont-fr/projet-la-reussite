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

        Schema::create('commandes', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('telephone');
            $table->string('commande');
            $table->string('commande1')->nullable();
            $table->text('quantite')->nullable();
            $table->datetime('date_heure')->nullable();
            $table->text('adresse');
            $table->text('commentaire')->nullable();
            $table->decimal('prix', 8, 2)->default(1000)->nullable()->after('commentaire');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};
