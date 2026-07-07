<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $products = Product::query()->get();
        return ProductResource::collection($products);
    }

    public function show(Product $product): ProductResource
    {
        return ProductResource::make($product);
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $product = Product::create(
            $request->validated()
        );

        return response()->json([
            'message' => 'Product created successfully.',
            'data' => ProductResource::make($product),
        ], 201);
    }

    public function update(
        UpdateProductRequest $request,
        Product $product
    ): JsonResponse {

        $product->update(
            $request->validated()
        );

        return response()->json([
            'message' => 'Product updated successfully.',
            'data' => ProductResource::make(
                $product->fresh()
            ),
        ]);
    }

    public function destroy(Product $product): JsonResponse
    {
        // Di cek dulu, supaya product gak bisa dihapus (dinoaktifkan) kalo productnya sudah dipakai di order item
        if ($product->orderItems()->exists()) {
            abort(409, 'Product cannot be deleted because it has been used in an order.');
        }

        $product->delete();

        return response()->json([
            'message' => 'Product deleted successfully.',
        ]);
    }
}
