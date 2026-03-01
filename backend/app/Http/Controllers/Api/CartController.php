<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\ProductVariation;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cartItems = Cart::with(['variation.product.mainImage', 'variation.product.brand'])
            ->where('user_id', $request->user()->id)
            ->get();

        $total = $cartItems->sum(fn($item) => $item->variation->price * $item->quantity);

        return response()->json([
            'items' => $cartItems,
            'total' => round($total, 2),
            'count' => $cartItems->sum('quantity'),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'variation_id' => 'required|exists:product_variations,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $variation = ProductVariation::findOrFail($validated['variation_id']);

        if ($variation->stock_quantity < $validated['quantity']) {
            return response()->json([
                'message' => 'Недостаточно товара на складе. Доступно: ' . $variation->stock_quantity,
            ], 422);
        }

        $cartItem = Cart::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'variation_id' => $validated['variation_id'],
            ],
            ['quantity' => $validated['quantity']]
        );

        return response()->json($cartItem->load('variation.product'), 200);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem = Cart::where('user_id', $request->user()->id)->findOrFail($id);
        $variation = $cartItem->variation;

        if ($variation->stock_quantity < $validated['quantity']) {
            return response()->json([
                'message' => 'Недостаточно товара на складе. Доступно: ' . $variation->stock_quantity,
            ], 422);
        }

        $cartItem->update(['quantity' => $validated['quantity']]);

        return response()->json($cartItem->load('variation.product'));
    }

    public function destroy(Request $request, int $id)
    {
        $cartItem = Cart::where('user_id', $request->user()->id)->findOrFail($id);
        $cartItem->delete();

        return response()->json(['message' => 'Товар удалён из корзины.']);
    }
}
