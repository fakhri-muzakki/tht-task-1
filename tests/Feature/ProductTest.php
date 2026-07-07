<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_product(): void
    {
        $response = $this->postJson('/api/products', [
            'name' => 'iPhone 16',
            'price' => 20000000,
            'inventory' => 10,
        ]);

        $response
            ->assertCreated()
            ->assertJson([
                'message' => 'Product created successfully.',
            ]);

        $this->assertDatabaseHas('products', [
            'name' => 'iPhone 16',
            'price' => 20000000,
            'inventory' => 10,
        ]);
    }

    public function test_can_get_all_products(): void
    {
        Product::factory()->count(3)->create();
        $response = $this->getJson('/api/products');
        $response
            ->assertOk()
            ->assertJsonCount(3, 'data');
    }

    public function test_can_get_single_product(): void
    {
        $product = Product::factory()->create();
        $response = $this->getJson(
            "/api/products/{$product->id}"
        );

        $response
            ->assertOk()
            ->assertJsonPath(
                'data.id',
                $product->id
            );
    }

    public function test_can_update_product(): void
    {
        $product = Product::factory()->create();
        $response = $this->putJson(
            "/api/products/{$product->id}",
            [
                'name' => 'MacBook Pro',
                'price' => 35000000,
                'inventory' => 20,
            ]
        );

        $response
            ->assertOk()
            ->assertJson([
                'message' => 'Product updated successfully.',
            ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'MacBook Pro',
            'price' => 35000000,
            'inventory' => 20,
        ]);
    }

    public function test_can_soft_delete_product(): void
    {
        $product = Product::factory()->create();
        $response = $this->deleteJson(
            "/api/products/{$product->id}"
        );

        $response
            ->assertOk()
            ->assertJson([
                'message' => 'Product deleted successfully.',
            ]);

        $this->assertSoftDeleted('products', [
            'id' => $product->id,
        ]);
    }
}
