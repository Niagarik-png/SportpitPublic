<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::withCount('products')->get();

        return response()->json($brands);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:brands,name',
            'country' => 'nullable|string|max:255',
        ]);

        $brand = Brand::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'country' => $validated['country'] ?? null,
        ]);

        return response()->json($brand, 201);
    }

    public function update(Request $request, int $id)
    {
        $brand = Brand::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:brands,name,' . $id,
            'country' => 'nullable|string|max:255',
        ]);

        $brand->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'country' => $validated['country'] ?? null,
        ]);

        return response()->json($brand);
    }

    public function destroy(int $id)
    {
        $brand = Brand::findOrFail($id);

        if ($brand->products()->count() > 0) {
            return response()->json(['message' => 'Нельзя удалить бренд с товарами.'], 422);
        }

        $brand->delete();

        return response()->json(['message' => 'Бренд удалён.']);
    }
}
