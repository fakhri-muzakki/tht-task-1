<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\Product;
use App\Support\ConcurrentHttp;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FlashSaleTestCommand extends Command
{
    protected $signature = 'flash-sale:test
                            {--requests=10 : Number of concurrent requests}
                            {--inventory=10 : Initial product inventory}';

    protected $description = 'Run flash sale race condition test';

    public function handle(): int
    {
        $requests = (int) $this->option('requests');
        $inventory = (int) $this->option('inventory');

        $this->components->info('Flash Sale Test');
        $this->newLine();

        $this->table(
            ['Configuration', 'Value'],
            [
                ['Concurrent Requests', $requests],
                ['Initial Inventory', $inventory],
            ]
        );

        $this->components->warn('Preparing test...');

        DB::table('order_items')->truncate();
        DB::table('orders')->truncate();
        DB::table('products')->truncate();

        $product = Product::create([
            'name' => 'Flash Sale Product',
            'price' => 100000,
            'inventory' => $inventory,
        ]);

        $this->components->info('Product created.');

        $this->table(
            ['Product', 'Value'],
            [
                ['ID', $product->id],
                ['Inventory', $product->inventory],
            ]
        );

        $this->components->warn('Sending concurrent requests...');

        $statuses = ConcurrentHttp::post(
            url: 'http://127.0.0.1:8000/api/orders',
            payload: [
                'customer_name' => 'Flash Sale Tester',
                'items' => [
                    [
                        'product_id' => $product->id,
                        'quantity' => 1,
                    ],
                ],
            ],
            count: $requests,
        );

        $product->refresh();

        $success = collect($statuses)
            ->where('status', 201)
            ->count();

        $conflict = collect($statuses)
            ->where('status', 409)
            ->count();

        $serverError = collect($statuses)
            ->where('status', 500)
            ->count();

        $connectionError = collect($statuses)
            ->where('status', 0)
            ->count();

        $failed = $requests - $success;

        $totalOrders = Order::count();
        $this->newLine();
        $this->components->info('Result');

        $this->table(
            ['Metric', 'Value'],
            [
                ['Total Requests', $requests],
                ['201 Created', $success],
                ['409 Conflict', $conflict],
                ['500 Server Error', $serverError],
                ['Connection Error', $connectionError],
                ['Orders In Database', $totalOrders],
                ['Remaining Inventory', $product->inventory],
            ]
        );

        $passed =
            $success === $inventory
            && $failed === ($requests - $inventory)
            && $totalOrders === $inventory
            && $product->inventory === 0;

        $this->newLine();

        if ($passed) {
            $this->components->info(
                'PASS - Race condition handled successfully.'
            );

            return self::SUCCESS;
        }

        $this->components->error(
            'FAIL - Race condition detected.'
        );

        return self::FAILURE;
    }
}
