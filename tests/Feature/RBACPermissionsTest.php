<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Client;
use App\Models\Depot;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SessionCaisse;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RBACPermissionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed basic client and depot so Setting model defaults can resolve
        Client::create(['nom' => 'Client de passage']);
        Depot::create(['nom_depot' => 'Magasin Principal (Boutique)']);
    }

    public function test_caissier_cannot_access_sensitive_modules()
    {
        $caissier = User::create([
            'name' => 'Caissier',
            'email' => 'caissier@test.com',
            'password' => Hash::make('password'),
            'role' => 'caissier',
        ]);

        $this->actingAs($caissier);

        // Caissier can view POS
        $this->assertTrue($caissier->isCaissier());

        // Check policies directly
        $brand = new Brand;
        $category = new Category;
        $depot = new Depot;
        $product = new Product;
        $purchase = new Purchase;
        $sale = new Sale;
        $stockMovement = new StockMovement;
        $supplier = new Supplier;

        $this->assertFalse($caissier->can('viewAny', $brand));
        $this->assertFalse($caissier->can('viewAny', $category));
        $this->assertFalse($caissier->can('viewAny', $depot));
        $this->assertFalse($caissier->can('viewAny', $product));
        $this->assertFalse($caissier->can('viewAny', $purchase));
        $this->assertFalse($caissier->can('viewAny', $sale));
        $this->assertFalse($caissier->can('viewAny', $stockMovement));
        $this->assertFalse($caissier->can('viewAny', $supplier));
    }

    public function test_magasinier_has_limited_access()
    {
        $magasinier = User::create([
            'name' => 'Magasinier',
            'email' => 'magasinier@test.com',
            'password' => Hash::make('password'),
            'role' => 'magasinier',
        ]);

        $this->actingAs($magasinier);

        $brand = new Brand;
        $category = new Category;
        $depot = new Depot;
        $product = new Product;
        $purchase = new Purchase;
        $sale = new Sale;
        $stockMovement = new StockMovement;
        $supplier = new Supplier;

        // Magasinier can view products and stock movements
        $this->assertTrue($magasinier->can('viewAny', $product));
        $this->assertTrue($magasinier->can('viewAny', $stockMovement));

        // But cannot create products
        $this->assertFalse($magasinier->can('create', $product));

        // Magasinier cannot access POS, sales history, purchases, brands, categories, depots, suppliers
        $this->assertFalse($magasinier->can('viewAny', $brand));
        $this->assertFalse($magasinier->can('viewAny', $category));
        $this->assertFalse($magasinier->can('viewAny', $depot));
        $this->assertFalse($magasinier->can('viewAny', $purchase));
        $this->assertFalse($magasinier->can('viewAny', $sale));
        $this->assertFalse($magasinier->can('viewAny', $supplier));
    }

    public function test_gerant_cannot_cross_prohibited_zones()
    {
        $gerant = User::create([
            'name' => 'Gerant',
            'email' => 'gerant@test.com',
            'password' => Hash::make('password'),
            'role' => 'gerant',
        ]);

        $this->actingAs($gerant);

        $brand = new Brand;
        $category = new Category;
        $depot = new Depot;
        $product = new Product;
        $purchase = new Purchase;
        $sale = new Sale;
        $session = new SessionCaisse;
        $stockMovement = new StockMovement;
        $supplier = new Supplier;

        // Gérant can view and manage catalog, purchases, sales history, suppliers
        $this->assertTrue($gerant->can('viewAny', $brand));
        $this->assertTrue($gerant->can('viewAny', $category));
        $this->assertTrue($gerant->can('viewAny', $depot));
        $this->assertTrue($gerant->can('viewAny', $product));
        $this->assertTrue($gerant->can('viewAny', $purchase));
        $this->assertTrue($gerant->can('viewAny', $sale));
        $this->assertTrue($gerant->can('viewAny', $supplier));

        // BUT Gérant CANNOT create manual stock movements
        $this->assertFalse($gerant->can('create', $stockMovement));

        // Gérant CANNOT create session caisse (they don't sell)
        $this->assertFalse($gerant->can('create', $session));
    }
}
