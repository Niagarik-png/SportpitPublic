<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Delivery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with(['status', 'items.variation.product', 'delivery'])
            ->where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json($orders);
    }

    public function show(Request $request, int $id)
    {
        $order = Order::with(['status', 'items.variation.product.mainImage', 'delivery'])
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        return response()->json($order);
    }

    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'delivery_address' => 'required|string|max:500',
            'delivery_method' => 'required|string|in:economy,regular,cargo,express',
        ]);

        $cartItems = Cart::with('variation')
            ->where('user_id', $request->user()->id)
            ->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['message' => 'Корзина пуста.'], 422);
        }

        // Verify stock and calculate total
        $totalPrice = 0;
        foreach ($cartItems as $item) {
            $variation = $item->variation;
            if ($variation->stock_quantity < $item->quantity) {
                return response()->json([
                    'message' => "Недостаточно товара «{$variation->product->name}» ({$variation->flavor}). Доступно: {$variation->stock_quantity}",
                ], 422);
            }
            $totalPrice += $variation->price * $item->quantity;
        }

        // Shipping costs — FREE delivery for orders >= 5000
        $shippingCosts = [
            'economy' => 300,
            'regular' => 500,
            'cargo' => 800,
            'express' => 1200,
        ];
        $shippingCost = $totalPrice >= 5000 ? 0 : $shippingCosts[$validated['delivery_method']];

        $order = DB::transaction(function () use ($request, $validated, $cartItems, $totalPrice, $shippingCost) {
            $order = Order::create([
                'user_id' => $request->user()->id,
                'status_id' => 1, // 'Новый'
                'total_price' => $totalPrice + $shippingCost,
                'delivery_address' => $validated['delivery_address'],
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'variation_id' => $item->variation_id,
                    'quantity' => $item->quantity,
                    'price_at_purchase' => $item->variation->price,
                ]);

                $item->variation->decrement('stock_quantity', $item->quantity);
            }

            Delivery::create([
                'order_id' => $order->id,
                'delivery_method' => $validated['delivery_method'],
                'shipping_cost' => $shippingCost,
                'tracking_number' => 'SP-' . strtoupper(uniqid()),
            ]);

            Cart::where('user_id', $request->user()->id)->delete();

            return $order;
        });

        return response()->json(
            $order->load(['status', 'items.variation.product', 'delivery']),
            201
        );
    }

    // Admin: all orders
    public function adminIndex()
    {
        $orders = Order::with(['status', 'user', 'items.variation.product', 'delivery'])
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return response()->json($orders);
    }

    // Admin: update order status
    public function updateStatus(Request $request, int $id)
    {
        $request->validate(['status_id' => 'required|exists:order_statuses,id']);

        $order = Order::findOrFail($id);
        $order->update(['status_id' => $request->status_id]);

        return response()->json($order->load('status'));
    }
}

