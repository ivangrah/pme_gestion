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
        // 1. Categories
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->constrained('entreprises')->cascadeOnDelete();
            $table->string('nom_categorie')->unique();
            $table->string('image_path')->nullable();
            $table->timestamps();
        });

        // 2. Brands
        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->constrained('entreprises')->cascadeOnDelete();
            $table->string('nom_marque')->unique();
            $table->timestamps();
        });

        // 3. Products
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->constrained('entreprises')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('set null');
            $table->foreignId('brand_id')->nullable()->constrained('brands')->onDelete('set null');
            $table->string('code_article')->unique();
            $table->string('barcode')->nullable()->index();
            $table->string('designation');
            $table->decimal('prix_achat', 15, 2);
            $table->decimal('prix_vente_detail', 15, 2);
            $table->decimal('prix_vente_gros', 15, 2);
            $table->decimal('stock_alerte_min', 15, 2)->default(0.00);
            $table->decimal('tva_taux', 5, 2)->default(18.00); // Taux de TVA (ex: 18.00 %)
            $table->softDeletes();
            $table->timestamps();
        });

        // 4. Product Units
        Schema::create('product_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->string('nom_unite'); // ex: 'Carton', 'Pack'
            $table->decimal('facteur_conversion', 10, 4); // ex: 24.0000 pour carton de 24
            $table->string('barcode_unite')->nullable();
            $table->timestamps();
        });

        // 5. Depots
        Schema::create('depots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->constrained('entreprises')->cascadeOnDelete();
            $table->string('nom_depot');
            $table->text('adresse')->nullable();
            $table->timestamps();
        });

        // 6. Stocks
        Schema::create('stocks', function (Blueprint $table) {
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('depot_id')->constrained('depots')->onDelete('cascade');
            $table->decimal('quantite', 15, 4)->default(0.0000);
            $table->primary(['product_id', 'depot_id']);
        });

        // 7. Stock Movements
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('depot_source_id')->nullable()->constrained('depots')->onDelete('set null');
            $table->foreignId('depot_dest_id')->nullable()->constrained('depots')->onDelete('set null');
            $table->decimal('quantite', 15, 4);
            $table->string('type_mouvement'); // 'ENTREE_ACHAT', 'SORTIE_VENTE', 'TRANSFERT', 'PERTE', 'AJUSTEMENT'
            $table->string('reference')->nullable();
            $table->timestamps();
        });

        // 8. Clients
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->constrained('entreprises')->cascadeOnDelete();
            $table->string('nom');
            $table->string('telephone')->nullable()->index();
            $table->string('type_client')->default('COMPTANT');
            $table->decimal('plafond_credit', 15, 2)->default(0.00);
            $table->decimal('solde_debiteur', 15, 2)->default(0.00); // Montant dû
            $table->softDeletes();
            $table->timestamps();
        });

        // 9. Suppliers
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->constrained('entreprises')->cascadeOnDelete();
            $table->string('nom_fournisseur');
            $table->string('telephone')->nullable();
            $table->decimal('solde_fournisseur', 15, 2)->default(0.00); // Dette envers lui
            $table->softDeletes();
            $table->timestamps();
        });

        // 10. Sessions de Caisse
        Schema::create('sessions_caisse', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->constrained('entreprises')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users');
            $table->timestamp('date_ouverture');
            $table->timestamp('date_cloture')->nullable();
            $table->decimal('fond_caisse_initial', 15, 2);
            $table->decimal('solde_cloture_declare', 15, 2)->nullable();
            $table->string('statut')->default('OUVERT'); // 'OUVERT', 'FERME'
            $table->timestamps();
        });

        // 11. Sales
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->constrained('entreprises')->cascadeOnDelete();
            $table->foreignId('session_caisse_id')->constrained('sessions_caisse');
            $table->foreignId('client_id')->nullable()->constrained('clients');
            $table->string('numero_facture')->unique();
            $table->decimal('total_brut', 15, 2);
            $table->decimal('remise', 15, 2)->default(0.00);
            $table->decimal('total_net', 15, 2);
            $table->decimal('montant_paye', 15, 2)->default(0.00);
            $table->string('statut_paiement')->default('PAYE'); // 'PAYE', 'CREDIT', 'PARTIEL'
            $table->jsonb('tva_details')->nullable(); // Ventilation de la TVA
            $table->timestamps();
        });

        // 12. Sale Items
        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained('sales')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products');
            $table->string('nom_unite_vendu');
            $table->decimal('quantite', 15, 4);
            $table->decimal('facteur_conversion', 10, 4)->default(1.0000);
            $table->decimal('prix_unitaire_facture', 15, 2);
            $table->timestamps();
        });

        // 13. Payments (Flux financiers ventes et crédits)
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->nullable()->constrained('sales')->onDelete('cascade');
            $table->foreignId('client_id')->nullable()->constrained('clients')->onDelete('cascade');
            $table->decimal('montant', 15, 2);
            $table->string('mode_paiement'); // 'ESPECES', 'MOBILE_MONEY', 'CARTE', 'CREDIT_APUREMENT'
            $table->jsonb('details_momo')->nullable(); // Opérateur + référence
            $table->timestamps();
        });

        // 14. Purchases
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->constrained('entreprises')->cascadeOnDelete();
            $table->foreignId('supplier_id')->constrained('suppliers');
            $table->string('numero_achat')->unique();
            $table->decimal('total_achat', 15, 2);
            $table->decimal('montant_paye', 15, 2)->default(0.00);
            $table->string('statut_paiement')->default('PAYE'); // 'PAYE', 'CREDIT', 'PARTIEL'
            $table->timestamps();
        });

        // 15. Purchase Items
        Schema::create('purchase_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_id')->constrained('purchases')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products');
            $table->decimal('quantite', 15, 4);
            $table->decimal('prix_achat_unitaire', 15, 2);
            $table->timestamps();
        });

        // 16. Supplier Payments
        Schema::create('supplier_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('cascade');
            $table->foreignId('purchase_id')->nullable()->constrained('purchases')->onDelete('cascade');
            $table->decimal('montant', 15, 2);
            $table->string('mode_paiement'); // 'ESPECES', 'MOBILE_MONEY', 'VIREMENT', 'CHEQUE'
            $table->timestamps();
        });

        // 17. Audit Logs
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->nullable()->constrained('entreprises')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users');
            $table->string('action');
            $table->text('description');
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('supplier_payments');
        Schema::dropIfExists('purchase_items');
        Schema::dropIfExists('purchases');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('sale_items');
        Schema::dropIfExists('sales');
        Schema::dropIfExists('sessions_caisse');
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('clients');
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('stocks');
        Schema::dropIfExists('depots');
        Schema::dropIfExists('product_units');
        Schema::dropIfExists('products');
        Schema::dropIfExists('brands');
        Schema::dropIfExists('categories');
    }
};
