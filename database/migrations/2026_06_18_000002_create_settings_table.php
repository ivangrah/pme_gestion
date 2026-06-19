<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->constrained('entreprises')->cascadeOnDelete();
            $table->string('nom_entreprise');
            $table->string('telephone')->nullable();
            $table->text('adresse')->nullable();
            $table->string('devise')->default('FCFA');
            $table->decimal('tva_par_defaut', 5, 2)->default(18.00);
            $table->text('pied_page_facture')->nullable();
            $table->foreignId('client_passage_id')->nullable()->constrained('clients')->onDelete('set null');
            $table->foreignId('depot_boutique_id')->nullable()->constrained('depots')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
