<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_products(): void
    {
        $products = Product::factory()->count(3)->create();

        $response = $this->getJson('/api/products');

        $response->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'sku', 'category', 'unit', 'stock', 'price', 'description'],
                ],
                'links',
                'meta',
            ]);

        $this->assertEqualsCanonicalizing(
            $products->pluck('id')->all(),
            $response->json('data.*.id'),
        );
    }

    public function test_can_search_products_by_name_sku_or_category(): void
    {
        $matching = Product::factory()->create([
            'name' => 'Beras Organik',
            'sku' => 'BRG-001',
            'category' => 'Beras',
        ]);
        Product::factory()->create([
            'name' => 'Pupuk Urea',
            'sku' => 'PPK-002',
            'category' => 'Pupuk',
        ]);

        foreach (['Beras', 'BRG-001', 'Organik'] as $term) {
            $this->getJson('/api/products?search='.urlencode($term))
                ->assertOk()
                ->assertJsonCount(1, 'data')
                ->assertJsonPath('data.0.id', $matching->id);
        }
    }

    public function test_can_create_product(): void
    {
        $payload = [
            'name' => 'Jagung Pipil',
            'sku' => 'JGL-100',
            'category' => 'Pakan Ternak',
            'unit' => 'kg',
            'stock' => 50,
            'price' => 7500,
            'description' => 'Jagung kering berkualitas.',
        ];

        $response = $this->postJson('/api/products', $payload);

        $response->assertCreated()
            ->assertJsonPath('data.name', 'Jagung Pipil')
            ->assertJsonPath('data.sku', 'JGL-100')
            ->assertJsonPath('data.stock', 50);

        $this->assertDatabaseHas('products', [
            'sku' => 'JGL-100',
            'name' => 'Jagung Pipil',
        ]);
    }

    public function test_create_product_requires_valid_data(): void
    {
        Product::factory()->create(['sku' => 'DUP-001']);

        $this->postJson('/api/products', [
            'sku' => 'DUP-001',
            'stock' => -1,
            'price' => 'gratis',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'sku', 'category', 'unit', 'stock', 'price']);
    }

    public function test_can_show_product(): void
    {
        $product = Product::factory()->create();

        $this->getJson("/api/products/{$product->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $product->id)
            ->assertJsonPath('data.sku', $product->sku);
    }

    public function test_returns_not_found_for_missing_product(): void
    {
        $this->getJson('/api/products/999999')->assertNotFound();
    }

    public function test_can_update_product(): void
    {
        $product = Product::factory()->create(['stock' => 10]);

        $response = $this->putJson("/api/products/{$product->id}", [
            'name' => 'Nama Baru',
            'sku' => $product->sku,
            'category' => $product->category,
            'unit' => $product->unit,
            'stock' => 99,
            'price' => 15000,
        ]);

        $response->assertOk()
            ->assertJsonPath('data.name', 'Nama Baru')
            ->assertJsonPath('data.stock', 99);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Nama Baru',
            'stock' => 99,
        ]);
    }

    public function test_update_allows_keeping_own_sku_but_rejects_duplicate(): void
    {
        $product = Product::factory()->create();
        $other = Product::factory()->create();

        $this->putJson("/api/products/{$product->id}", [
            'name' => $product->name,
            'sku' => $product->sku,
            'category' => $product->category,
            'unit' => $product->unit,
            'stock' => $product->stock,
            'price' => $product->price,
        ])->assertOk();

        $this->putJson("/api/products/{$product->id}", [
            'name' => $product->name,
            'sku' => $other->sku,
            'category' => $product->category,
            'unit' => $product->unit,
            'stock' => $product->stock,
            'price' => $product->price,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['sku']);
    }

    public function test_can_delete_product(): void
    {
        $product = Product::factory()->create();

        $this->deleteJson("/api/products/{$product->id}")
            ->assertOk()
            ->assertJson(['message' => 'Produk berhasil dihapus.']);

        $this->assertModelMissing($product);
    }
}
