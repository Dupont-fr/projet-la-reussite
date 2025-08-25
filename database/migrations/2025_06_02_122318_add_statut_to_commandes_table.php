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
        Schema::table('commandes', function (Blueprint $table) {
            $table->string('statut')->default('en attente')->after('commentaire');
            $table->timestamp('date_livraison')->nullable()->after('statut');
            $table->string('mode_paiement')->default('à la livraison')->after('date_livraison');
            $table->string('numero_suivi')->nullable()->after('mode_paiement');
            $table->text('adresse_livraison')->nullable()->after('numero_suivi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('commandes', function (Blueprint $table) {
            $table->dropColumn('statut');
            $table->dropColumn('date_livraison');
            $table->dropColumn('mode_paiement');
            $table->dropColumn('numero_suivi');
            $table->dropColumn('adresse_livraison');    
        });
    }
};
