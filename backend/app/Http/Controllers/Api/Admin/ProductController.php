<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariation;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with(['category', 'brand', 'variations', 'images'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($products);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'usage_instructions' => 'nullable|string',
            'warning' => 'nullable|string',
            'variations' => 'required|array|min:1',
            'variations.*.flavor' => 'nullable|string',
            'variations.*.servings' => 'nullable|integer',
            'variations.*.weight' => 'nullable|numeric',
            'variations.*.price' => 'required|numeric|min:0',
            'variations.*.stock_quantity' => 'required|integer|min:0',
            'variations.*.calories' => 'nullable|numeric',
            'variations.*.protein' => 'nullable|numeric',
            'variations.*.fat' => 'nullable|numeric',
            'variations.*.carbs' => 'nullable|numeric',
        ]);

        $product = Product::create([
            'category_id' => $validated['category_id'],
            'brand_id' => $validated['brand_id'],
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'usage_instructions' => $validated['usage_instructions'] ?? null,
            'warning' => $validated['warning'] ?? null,
        ]);

        foreach ($validated['variations'] as $variation) {
            $product->variations()->create($variation);
        }

        return response()->json($product->load(['category', 'brand', 'variations']), 201);
    }

    public function update(Request $request, int $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'category_id' => 'sometimes|exists:categories,id',
            'brand_id' => 'sometimes|exists:brands,id',
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'usage_instructions' => 'nullable|string',
            'warning' => 'nullable|string',
        ]);

        if (isset($validated['name'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $product->update($validated);

        return response()->json($product->load(['category', 'brand', 'variations']));
    }

    public function destroy(int $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json(['message' => 'Товар удалён.']);
    }

    // Upload image for product (PNG, up to 500MB)
    public function uploadImage(Request $request, int $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'image' => 'required|file|mimes:png|max:512000', // 500MB = 512000 KB
            'is_main' => 'nullable|boolean',
        ]);

        $path = $request->file('image')->store('products', 'public');

        // If this is the main image, remove main flag from other images
        if ($request->boolean('is_main')) {
            $product->images()->update(['is_main' => false]);
        }

        $image = $product->images()->create([
            'image_path' => '/storage/' . $path,
            'is_main' => $request->boolean('is_main') || $product->images()->count() === 0,
        ]);

        return response()->json($image, 201);
    }

    // Delete product image
    public function deleteImage(int $productId, int $imageId)
    {
        $image = ProductImage::where('product_id', $productId)->findOrFail($imageId);

        // Delete file from storage
        $filePath = str_replace('/storage/', '', $image->image_path);
        \Illuminate\Support\Facades\Storage::disk('public')->delete($filePath);

        $image->delete();

        return response()->json(['message' => 'Изображение удалено.']);
    }
}
