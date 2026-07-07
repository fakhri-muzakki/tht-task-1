<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(
        StoreOrderRequest $request,
        OrderService $orderService
    ): JsonResponse {
        $order = $orderService->create(
            $request->validated()
        );

        return response()->json([
            'message' => 'Order created successfully.',
            'data' => OrderResource::make($order),
        ], 201);
    }

    public function show(Order $order): OrderResource
    {
        $order->load([
            'items.product',
        ]);

        return OrderResource::make($order);
    }
}
