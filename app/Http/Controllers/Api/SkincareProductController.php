<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SkincareProductResource;
use App\Models\SkincareProduct;
use Illuminate\Http\Request;

class SkincareProductController extends Controller
{
    // Menampilkan seluruh produk skincare
    public function index()
    {
        $products = SkincareProduct::with('brand')
            ->orderBy('id')
            ->paginate(5);

        return SkincareProductResource::collection($products);
    }

    // Menambahkan produk skincare
    public function store(Request $request)
    {
        $validated = $request->validate([
            'brand_id' => 'required|integer|exists:brands,id',
            'name' => 'required|string|max:255',
            'product_type' => 'required|string|max:255',
            'skin_type' => 'required|string|max:255',
            'price' => 'required|numeric|min:0|max:9999999999.99',
            'stock' => 'required|integer|min:0|max:4294967295',
            'description' => 'nullable|string',
        ]);

        $product = SkincareProduct::create($validated);

        return (new SkincareProductResource(
            $product->load('brand')
        ))->response()->setStatusCode(201);
    }

    // Menampilkan detail produk
    public function show(SkincareProduct $skincareProduct)
    {
        return new SkincareProductResource(
            $skincareProduct->load('brand')
        );
    }

    // Memperbarui produk skincare
    public function update(
        Request $request,
        SkincareProduct $skincareProduct
    ) {
        $validated = $request->validate([
            'brand_id' => 'sometimes|required|integer|exists:brands,id',
            'name' => 'sometimes|required|string|max:255',
            'product_type' => 'sometimes|required|string|max:255',
            'skin_type' => 'sometimes|required|string|max:255',
            'price' => 'sometimes|required|numeric|min:0|max:9999999999.99',
            'stock' => 'sometimes|required|integer|min:0|max:4294967295',
            'description' => 'sometimes|nullable|string',
        ]);

        $skincareProduct->update($validated);

        return new SkincareProductResource(
            $skincareProduct->load('brand')
        );
    }

    // Menghapus produk skincare
    public function destroy(SkincareProduct $skincareProduct)
    {
        $skincareProduct->delete();

        return response()->noContent();
    }
}