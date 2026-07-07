<?php

namespace App\Services;

use App\Exceptions\InsufficientInventoryException;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function create(array $data): Order
    {
        return DB::transaction(function () use ($data) {

            $products = [];

            // Lock every requested product
            foreach ($data['items'] as $item) {
                $product = Product::query()
                    ->lockForUpdate()
                    ->findOrFail($item['product_id']);

                $products[$product->id] = $product;
            }

            // Validate inventory
            foreach ($data['items'] as $item) {
                $product = $products[$item['product_id']];

                if ($product->inventory < $item['quantity']) {
                    throw new InsufficientInventoryException(
                        "{$product->name} has insufficient inventory."
                    );
                }
            }

            // Create order
            $order = Order::create([
                'customer_name' => $data['customer_name'],
            ]);

            // Update inventory and create order items
            foreach ($data['items'] as $item) {
                $product = $products[$item['product_id']];

                $product->decrement('inventory', $item['quantity']);

                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity'   => $item['quantity'],
                    'price'      => $product->price,
                ]);
            }

            return $order->load([
                'items.product',
            ]);
        });
    }
}
