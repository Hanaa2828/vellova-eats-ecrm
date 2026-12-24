<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    public function home()
    {
        $featuredProducts = Product::where('is_available', true)->take(3)->get();
        return view('home', compact('featuredProducts'));
    }

    public function menu()
    {
        $products = Product::orderBy('is_new_menu')->orderBy('price')->get();
        return view('menu', compact('products'));
    }

    public function detail(Product $product)
    {
        $recommendation = Product::where('id', '!=', $product->id)
            ->where('is_available', true)
            ->first();

        return view('detail', compact('product', 'recommendation'));
    }

    public function order(Request $request, Product $product)
    {
        $data = $request->validate([
            'topping' => 'nullable|string|max:50',
            'quantity' => 'required|integer|min:1|max:50',
            'fulfillment_method' => 'required|in:Ambil,Antar',
            'pickup_time' => 'nullable|string|max:20',
            'delivery_address' => 'nullable|string|max:255',
        ]);

        $extraTopping = 0;
        if ($product->price == 18000 && in_array($data['topping'] ?? '', ['Es Krim', 'Durian'])) {
            $extraTopping = 5000;
        }

        $unitPrice = $product->price + $extraTopping;
        $totalPrice = $unitPrice * $data['quantity'];
        $pointsEarned = intdiv($totalPrice, 1000);

        $order = Order::create([
            'user_id' => Auth::id(),
            'fulfillment_method' => $data['fulfillment_method'],
            'pickup_time' => $data['pickup_time'] ?? null,
            'delivery_address' => $data['delivery_address'] ?? null,
            'total_price' => $totalPrice,
            'points_earned' => $pointsEarned,
            'status' => 'Menunggu',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'topping' => $data['topping'] ?: 'Original',
            'quantity' => $data['quantity'],
            'subtotal' => $totalPrice,
        ]);

        return redirect()->route('profile')->with('success', 'Pesanan berhasil dibuat dengan status Menunggu.');
    }

    public function profile()
    {
        $user = Auth::user();
        $orders = Order::with('items.product')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('profile', compact('user', 'orders'));
    }
}