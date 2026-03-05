<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'brand', 'mainImage', 'images', 'variations', 'reviews']);

        // Filter by category
        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        // Filter by brand
        if ($request->filled('brand')) {
            $query->whereHas('brand', fn($q) => $q->where('slug', $request->brand));
        }

        // Search by name or category
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', '%' . $search . '%')
                  ->orWhereHas('category', fn($cq) => $cq->where('name', 'LIKE', '%' . $search . '%'));
            });
        }

        // Price range filter
        if ($request->filled('min_price') || $request->filled('max_price')) {
            $query->whereHas('variations', function ($q) use ($request) {
                if ($request->filled('min_price')) {
                    $q->where('price', '>=', $request->min_price);
                }
                if ($request->filled('max_price')) {
                    $q->where('price', '<=', $request->max_price);
                }
            });
        }

        // Sorting
        $sort = $request->get('sort', 'popular');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy(
                    \App\Models\ProductVariation::selectRaw('MIN(price)')
                        ->whereColumn('product_id', 'products.id'),
                    'asc'
                );
                break;
            case 'price_desc':
                $query->orderBy(
                    \App\Models\ProductVariation::selectRaw('MIN(price)')
                        ->whereColumn('product_id', 'products.id'),
                    'desc'
                );
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            default: // popular - by reviews count
                $query->withCount('reviews')->orderBy('reviews_count', 'desc');
                break;
        }

        $products = $query->paginate($request->get('per_page', 12));

        // Append computed attributes
        $products->getCollection()->transform(function ($product) {
            $product->average_rating = $product->average_rating;
            $product->min_price = $product->min_price;
            return $product;
        });

        return response()->json($products);
    }

    public function show(string $slug)
    {
        $product = Product::with(['category', 'brand', 'images', 'variations', 'reviews' => function ($q) {
                $q->approved()->with('user');
            }])
            ->where('slug', $slug)
            ->firstOrFail();

        $product->average_rating = $product->average_rating;
        $product->min_price = $product->min_price;

        return response()->json($product);
    }
}
