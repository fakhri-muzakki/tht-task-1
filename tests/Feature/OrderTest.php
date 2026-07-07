<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_order(): void
    {
        $product = Product::factory()->create([
            'inventory' => 10,
            'price' => 20000000,
        ]);

        $response = $this->postJson('/api/orders', [
            'customer_name' => 'Fakhri Muzakki',
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 2,
                ],
            ],
        ]);

        $response
            ->assertCreated()
            ->assertJson([
                'message' => 'Order created successfully.',
            ]);

        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Fakhri Muzakki',
        ]);

        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 20000000,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'inventory' => 8,
        ]);
    }

    public function test_can_show_order(): void
    {
        $product = Product::factory()->create();
        $order = Order::factory()->create();

        $order->items()->create([
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => $product->price,
        ]);

        $response = $this->getJson(
            "/api/orders/{$order->id}"
        );

        $response
            ->assertOk()
            ->assertJsonPath(
                'data.id',
                $order->id
            );
    }

    public function test_cannot_create_order_when_inventory_is_insufficient(): void
    {
        $product = Product::factory()->create([
            'inventory' => 5,
        ]);

        $response = $this->postJson('/api/orders', [
            'customer_name' => 'Fakhri',
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 10,
                ],
            ],
        ]);

        $response->assertStatus(409);
        $this->assertDatabaseMissing('orders', [
            'customer_name' => 'Fakhri',
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'inventory' => 5,
        ]);
    }
}
