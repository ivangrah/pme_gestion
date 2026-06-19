<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Client;
use App\Models\Depot;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\SessionCaisse;
use App\Models\Setting;
use App\Models\Stock;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $hash = Hash::make('password');

        // ============================================================
        // SUPER ADMINISTRATEUR (vous — accès global à toutes boutiques)
        // ============================================================
        User::create([
            'entreprise_id' => null,
            'name'          => 'Super Administrateur',
            'email'         => 'superadmin@dls.com',
            'password'      => Hash::make('SuperAdmin@2026!'),
            'role'          => 'super_admin',
        ]);

        $entreprise = \App\Models\Entreprise::create([
            'nom' => 'Ma Boutique Demo',
            'is_subscribed' => true,
            'subscription_plan' => 'ENTERPRISE',
            'subscribed_at' => now(),
            'subscription_expires_at' => now()->addYear(),
        ]);

        // Users de la boutique démo

        $admin = User::create([
            'entreprise_id' => $entreprise->id,
            'name' => 'Administrateur',
            'email' => 'admin@pos.com',
            'password' => $hash,
            'role' => 'admin',
        ]);

        $gerant = User::create([
            'entreprise_id' => $entreprise->id,
            'name' => 'Gérant Magasin',
            'email' => 'gerant@pos.com',
            'password' => $hash,
            'role' => 'gerant',
        ]);

        $caissier = User::create([
            'entreprise_id' => $entreprise->id,
            'name' => 'Caissier Principal',
            'email' => 'caissier@pos.com',
            'password' => $hash,
            'role' => 'caissier',
        ]);

        $magasinier = User::create([
            'entreprise_id' => $entreprise->id,
            'name' => 'Magasinier Dépôt',
            'email' => 'magasinier@pos.com',
            'password' => $hash,
            'role' => 'magasinier',
        ]);

        // Categories
        $cat1 = Category::create(['entreprise_id' => $entreprise->id, 'nom_categorie' => 'Alimentation Générale']);
        $cat2 = Category::create(['entreprise_id' => $entreprise->id, 'nom_categorie' => 'Boissons & Jus']);
        $cat3 = Category::create(['entreprise_id' => $entreprise->id, 'nom_categorie' => 'Cosmétiques & Soins']);
        $cat4 = Category::create(['entreprise_id' => $entreprise->id, 'nom_categorie' => 'Matériaux & Quincaillerie']);
        $cat5 = Category::create(['entreprise_id' => $entreprise->id, 'nom_categorie' => 'Électroménager & Tech']);

        // Brands
        $b1 = Brand::create(['entreprise_id' => $entreprise->id, 'nom_marque' => 'Nestlé']);
        $b2 = Brand::create(['entreprise_id' => $entreprise->id, 'nom_marque' => 'Coca-Cola']);
        $b3 = Brand::create(['entreprise_id' => $entreprise->id, 'nom_marque' => 'Nivea']);
        $b4 = Brand::create(['entreprise_id' => $entreprise->id, 'nom_marque' => 'Legrand']);
        $b5 = Brand::create(['entreprise_id' => $entreprise->id, 'nom_marque' => 'Samsung']);
        $b6 = Brand::create(['entreprise_id' => $entreprise->id, 'nom_marque' => 'Générique']);

        // Products
        $p1 = Product::create([
            'entreprise_id' => $entreprise->id,
            'code_article' => 'PRD-NES-01',
            'barcode' => '7613035824578',
            'designation' => 'Lait Concentré Sucré Nestlé 397g',
            'prix_achat' => 800.00,
            'prix_vente_detail' => 1100.00,
            'prix_vente_gros' => 950.00,
            'stock_alerte_min' => 10.00,
            'tva_taux' => 18.00,
            'category_id' => $cat1->id,
            'brand_id' => $b1->id,
        ]);

        $p2 = Product::create([
            'entreprise_id' => $entreprise->id,
            'code_article' => 'PRD-COC-01',
            'barcode' => '5449000000996',
            'designation' => 'Coca-Cola Cannette 330ml',
            'prix_achat' => 300.00,
            'prix_vente_detail' => 450.00,
            'prix_vente_gros' => 380.00,
            'stock_alerte_min' => 24.00,
            'tva_taux' => 18.00,
            'category_id' => $cat2->id,
            'brand_id' => $b2->id,
        ]);

        $p3 = Product::create([
            'entreprise_id' => $entreprise->id,
            'code_article' => 'PRD-NIV-01',
            'barcode' => '4005808801046',
            'designation' => 'Crème Hydratante Nivea 150ml',
            'prix_achat' => 1200.00,
            'prix_vente_detail' => 1800.00,
            'prix_vente_gros' => 1550.00,
            'stock_alerte_min' => 5.00,
            'tva_taux' => 18.00,
            'category_id' => $cat3->id,
            'brand_id' => $b3->id,
        ]);

        $p4 = Product::create([
            'entreprise_id' => $entreprise->id,
            'code_article' => 'PRD-LEG-01',
            'barcode' => '3245060778123',
            'designation' => 'Prise Électrique Legrand 16A',
            'prix_achat' => 1500.00,
            'prix_vente_detail' => 2500.00,
            'prix_vente_gros' => 2100.00,
            'stock_alerte_min' => 15.00,
            'tva_taux' => 18.00,
            'category_id' => $cat4->id,
            'brand_id' => $b4->id,
        ]);

        $p5 = Product::create([
            'entreprise_id' => $entreprise->id,
            'code_article' => 'PRD-SAM-01',
            'barcode' => '8806090739247',
            'designation' => 'Samsung Galaxy A15 128GB',
            'prix_achat' => 85000.00,
            'prix_vente_detail' => 115000.00,
            'prix_vente_gros' => 105000.00,
            'stock_alerte_min' => 2.00,
            'tva_taux' => 18.00,
            'category_id' => $cat5->id,
            'brand_id' => $b5->id,
        ]);

        // Product Units
        ProductUnit::create([
            'product_id' => $p1->id,
            'nom_unite' => 'Carton (24)',
            'facteur_conversion' => 24.00,
            'barcode_unite' => '7613035824585',
        ]);
        ProductUnit::create([
            'product_id' => $p2->id,
            'nom_unite' => 'Fardeau (24)',
            'facteur_conversion' => 24.00,
            'barcode_unite' => '5449000001009',
        ]);
        ProductUnit::create([
            'product_id' => $p3->id,
            'nom_unite' => 'Pack (6)',
            'facteur_conversion' => 6.00,
            'barcode_unite' => '4005808801053',
        ]);
        ProductUnit::create([
            'product_id' => $p4->id,
            'nom_unite' => 'Boîte (10)',
            'facteur_conversion' => 10.00,
            'barcode_unite' => '3245060778130',
        ]);

        // Depots
        $d1 = Depot::create(['entreprise_id' => $entreprise->id, 'nom_depot' => 'Magasin Principal (Boutique)', 'adresse' => 'Avenue Chardy, Abidjan Plateau']);
        $d2 = Depot::create(['entreprise_id' => $entreprise->id, 'nom_depot' => 'Dépôt Secondaire (Zone Industrielle)', 'adresse' => 'Rue des Carrossiers, Yopougon']);

        // Stocks
        Stock::create(['product_id' => $p1->id, 'depot_id' => $d1->id, 'quantite' => 50.0000]);
        Stock::create(['product_id' => $p1->id, 'depot_id' => $d2->id, 'quantite' => 240.0000]);
        Stock::create(['product_id' => $p2->id, 'depot_id' => $d1->id, 'quantite' => 120.0000]);
        Stock::create(['product_id' => $p2->id, 'depot_id' => $d2->id, 'quantite' => 480.0000]);
        Stock::create(['product_id' => $p3->id, 'depot_id' => $d1->id, 'quantite' => 30.0000]);
        Stock::create(['product_id' => $p3->id, 'depot_id' => $d2->id, 'quantite' => 60.0000]);
        Stock::create(['product_id' => $p4->id, 'depot_id' => $d1->id, 'quantite' => 40.0000]);
        Stock::create(['product_id' => $p4->id, 'depot_id' => $d2->id, 'quantite' => 100.0000]);
        Stock::create(['product_id' => $p5->id, 'depot_id' => $d1->id, 'quantite' => 5.0000]);
        Stock::create(['product_id' => $p5->id, 'depot_id' => $d2->id, 'quantite' => 15.0000]);

        // Clients
        $c1 = Client::create(['entreprise_id' => $entreprise->id, 'nom' => 'Client de passage']);
        $c2 = Client::create(['entreprise_id' => $entreprise->id, 'nom' => 'Koffi Kouakou Germain', 'telephone' => '+2250708091011', 'plafond_credit' => 150000.00, 'solde_debiteur' => 25000.00]);
        $c3 = Client::create(['entreprise_id' => $entreprise->id, 'nom' => 'Marie-Eve Bamba', 'telephone' => '+2250506070809', 'plafond_credit' => 300000.00, 'solde_debiteur' => 0.00]);
        $c4 = Client::create(['entreprise_id' => $entreprise->id, 'nom' => 'Établissements Diallo & Fils', 'telephone' => '+2250102030405', 'plafond_credit' => 1000000.00, 'solde_debiteur' => 450000.00]);

        // Suppliers
        $s1 = Supplier::create(['entreprise_id' => $entreprise->id, 'nom_fournisseur' => "Distributeur Nestlé Côte d'Ivoire", 'telephone' => '+2252722400000']);
        $s2 = Supplier::create(['entreprise_id' => $entreprise->id, 'nom_fournisseur' => 'SOLIBRA (Boissons)', 'telephone' => '+2252721211212', 'solde_fournisseur' => 350000.00]);
        $s3 = Supplier::create(['entreprise_id' => $entreprise->id, 'nom_fournisseur' => 'SOCIÉTÉ IVOIRIENNE DE COSMÉTIQUES', 'telephone' => '+2252723505050']);

        // Session de caisse
        $session = SessionCaisse::create([
            'entreprise_id' => $entreprise->id,
            'user_id' => $caissier->id,
            'date_ouverture' => now()->subHours(2),
            'fond_caisse_initial' => 50000.00,
            'statut' => 'OUVERT',
        ]);

        // Sale
        $sale = Sale::create([
            'entreprise_id' => $entreprise->id,
            'session_caisse_id' => $session->id,
            'client_id' => $c2->id,
            'numero_facture' => 'FAC-2026-06-00001',
            'total_brut' => 15500.00,
            'remise' => 500.00,
            'total_net' => 15000.00,
            'montant_paye' => 15000.00,
            'statut_paiement' => 'PAYE',
            'tva_details' => ['taux_18' => 2288.14],
        ]);

        SaleItem::create([
            'sale_id' => $sale->id,
            'product_id' => $p1->id,
            'nom_unite_vendu' => 'Pièce',
            'quantite' => 10.0000,
            'facteur_conversion' => 1.0000,
            'prix_unitaire_facture' => 1100.00,
        ]);

        SaleItem::create([
            'sale_id' => $sale->id,
            'product_id' => $p2->id,
            'nom_unite_vendu' => 'Pièce',
            'quantite' => 10.0000,
            'facteur_conversion' => 1.0000,
            'prix_unitaire_facture' => 450.00,
        ]);

        Payment::create([
            'sale_id' => $sale->id,
            'client_id' => $c2->id,
            'montant' => 10000.00,
            'mode_paiement' => 'ESPECES',
        ]);

        Payment::create([
            'sale_id' => $sale->id,
            'client_id' => $c2->id,
            'montant' => 5000.00,
            'mode_paiement' => 'MOBILE_MONEY',
            'details_momo' => ['operateur' => 'Wave', 'reference_transaction' => 'W-9834729384'],
        ]);

        AuditLog::create([
            'entreprise_id' => $entreprise->id,
            'user_id' => $caissier->id,
            'action' => 'OUVERTURE_CAISSE',
            'description' => 'Ouverture de caisse avec fond initial de 50 000 FCFA.',
            'ip_address' => '127.0.0.1',
        ]);

        Setting::getSettings($entreprise->id);
    }
}
