<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // История заказов пользователя
    public function index()
    {
        $orders = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->get();
        return response()->json($orders);
    }

    // Создать заказ
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        // Транзакция: создать заказ и позиции
        return DB::transaction(function () use ($validated) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'total' => 0, // будет считаться ниже
            ]);
            $total = 0;
            foreach ($validated['items'] as $item) {
                $product = Product::find($item['product_id']);
                $itemTotal = $product->price * $item['quantity'];
                $total += $itemTotal;
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                ]);
            }
            $order->update(['total' => $total]);
            return response()->json($order->load('items.product'), 201);
        });
    }

    // Просмотр одного заказа (авторизованный)
    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $order->load('items.product');
        return response()->json($order);
    }
}
