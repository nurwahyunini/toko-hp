<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $cart = Cart::with('items.product')->where('user_id', auth()->id())->first();

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja Anda kosong.');
        }

        // Check stock availability
        foreach ($cart->items as $item) {
            if (! $item->product->is_active || $item->product->stock < $item->quantity) {
                return redirect()->route('cart.index')
                    ->with('error', 'Beberapa produk di keranjang Anda tidak tersedia atau stok tidak mencukupi.');
            }
        }

        $user = auth()->user();
        $shippingCost = 15000;
        $subtotal = $cart->total_price;
        $total = $subtotal + $shippingCost;

        return view('checkout.index', compact('cart', 'user', 'shippingCost', 'subtotal', 'total'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'recipient_name' => 'required|string|max:255',
            'recipient_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'postal_code' => 'required|string|max:10',
            'payment_method' => 'required|in:transfer,cod,ewallet',
            'notes' => 'nullable|string|max:500',
        ]);

        $cart = Cart::with('items.product')->where('user_id', auth()->id())->first();

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja Anda kosong.');
        }

        // Final stock check
        foreach ($cart->items as $item) {
            if (! $item->product->is_active || $item->product->stock < $item->quantity) {
                return redirect()->route('cart.index')
                    ->with('error', 'Stok produk "'.$item->product->name.'" tidak mencukupi.');
            }
        }

        $shippingCost = 15000;
        $subtotal = $cart->total_price;
        $total = $subtotal + $shippingCost;

        $order = Order::create([
            'user_id' => auth()->id(),
            'order_number' => Order::generateOrderNumber(),
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'payment_method' => $validated['payment_method'],
            'subtotal' => $subtotal,
            'shipping_cost' => $shippingCost,
            'discount' => 0,
            'total' => $total,
            'recipient_name' => $validated['recipient_name'],
            'recipient_phone' => $validated['recipient_phone'],
            'shipping_address' => $validated['shipping_address'],
            'city' => $validated['city'],
            'province' => $validated['province'],
            'postal_code' => $validated['postal_code'],
            'notes' => $validated['notes'],
        ]);

        foreach ($cart->items as $item) {
            $order->items()->create([
                'product_id' => $item->product_id,
                'product_name' => $item->product->name,
                'product_thumbnail' => $item->product->thumbnail,
                'quantity' => $item->quantity,
                'price' => $item->price,
                'subtotal' => $item->price * $item->quantity,
            ]);

            // Reduce stock
            $item->product->decrement('stock', $item->quantity);
        }

        // Clear cart
        $cart->items()->delete();

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pesanan berhasil dibuat! Nomor pesanan: '.$order->order_number);
    }
}
