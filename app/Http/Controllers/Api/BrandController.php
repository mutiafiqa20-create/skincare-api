<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BrandResource;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BrandController extends Controller
{
    // Menampilkan seluruh brand
    public function index()
    {
        $brands = Brand::with('skincareProducts')
            ->orderBy('id')
            ->paginate(3);

        return BrandResource::collection($brands);
    }

    // Menambahkan brand baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:brands,name',
            'country' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $brand = Brand::create($validated);

        return (new BrandResource(
            $brand->load('skincareProducts')
        ))->response()->setStatusCode(201);
    }

    // Menampilkan detail brand
    public function show(Brand $brand)
    {
        return new BrandResource(
            $brand->load('skincareProducts')
        );
    }

    // Memperbarui brand
    public function update(Request $request, Brand $brand)
    {
        $validated = $request->validate([
            'name' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('brands', 'name')->ignore($brand->id),
            ],
            'country' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
        ]);

        $brand->update($validated);

        return new BrandResource(
            $brand->load('skincareProducts')
        );
    }

    // Menghapus brand
    public function destroy(Brand $brand)
    {
        $brand->delete();

        return response()->noContent();
    }
}