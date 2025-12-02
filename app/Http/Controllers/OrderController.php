<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\CartItem;
use App\Models\Promocode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function create()
    {
        $cartItems = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get();
            
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Корзина пуста');
        }
        
        $subtotal = $cartItems->sum(function($item) {
            return $item->product->price * $item->quantity;
        });
        
        $deliveryCost = 300; // Стандартная стоимость доставки
        
        return view('orders.create', compact('cartItems', 'subtotal', 'deliveryCost'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'payment_method' => 'required|in:МИР,VISA,MASTERCARD',
            'delivery_method' => 'required|in:courier,pickup',
            'promo_code' => 'nullable|string|max:50'
        ]);

        $cartItems = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Корзина пуста');
        }

        DB::transaction(function () use ($request, $cartItems) {
            // Подсчет суммы
            $subtotal = $cartItems->sum(function($item) {
                return $item->product->price * $item->quantity;
            });
            
            // Стоимость доставки
            $deliveryCost = $request->delivery_method === 'courier' ? 300 : 0;
            
            // Применение промокода
            $discountAmount = 0;
            $promocode = null;
            
            if ($request->promo_code) {
                $promocode = Promocode::where('code', $request->promo_code)->first();
                if ($promocode && $promocode->isValid()) {
                    $discountAmount = $promocode->calculateDiscount($subtotal);
                    $promocode->increment('used_count');
                }
            }
            
            // Итоговая сумма
            $finalTotal = $subtotal + $deliveryCost - $discountAmount;

            // Создание заказа
            $order = Order::create([
                'user_id' => Auth::id(),
                'customer_name' => $request->customer_name,
                'address' => $request->address,
                'payment_method' => $request->payment_method,
                'delivery_method' => $request->delivery_method,
                'status' => 'Новая',
                'total' => $finalTotal,
                'delivery_cost' => $deliveryCost,
                'discount_amount' => $discountAmount,
                'promo_code' => $request->promo_code,
                'promocode_id' => $promocode?->id,
            ]);

            // Создание элементов заказа
            foreach ($cartItems as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price
                ]);
                
                // Уменьшаем количество товара на складе
                $item->product->decrement('quantity', $item->quantity);
            }

            // Очищаем корзину
            CartItem::where('user_id', Auth::id())->delete();
        });

        return redirect()->route('orders.index')->with('success', 'Заказ успешно оформлен');
    }

    public function index()
    {
        $orders = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }
    
    public function checkPromocode(Request $request)
    {
        $request->validate([
            'promo_code' => 'required|string',
            'subtotal' => 'required|numeric'
        ]);
        
        $promocode = Promocode::where('code', $request->promo_code)->first();
        
        if (!$promocode) {
            return response()->json([
                'success' => false,
                'message' => 'Промокод не найден'
            ]);
        }
        
        if (!$promocode->isValid()) {
            return response()->json([
                'success' => false,
                'message' => 'Промокод недействителен'
            ]);
        }
        
        $discount = $promocode->calculateDiscount($request->subtotal);
        
        return response()->json([
            'success' => true,
            'discount' => $discount,
            'message' => "Промокод применен! Скидка: {$discount} руб."
        ]);
    }
}