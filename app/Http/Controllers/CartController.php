<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cart = $this->getOrCreateCart();
        $cart->load('items.product.category');

        return view('cart.index', compact('cart'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if (! $product->is_active) {
            return back()->with('error', 'Produk tidak tersedia.');
        }

        if ($product->stock < $validated['quantity']) {
            return back()->with('error', 'Stok produk tidak mencukupi. Tersedia: '.$product->stock.' unit.');
        }

        $cart = $this->getOrCreateCart();
        $effectivePrice = $product->effective_price;

        $cartItem = $cart->items()->where('product_id', $product->id)->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $validated['quantity'];

            if ($newQuantity > $product->stock) {
                return back()->with('error', 'Total quantity melebihi stok tersedia ('.$product->stock.' unit).');
            }

            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $validated['quantity'],
                'price' => $effectivePrice,
            ]);
        }

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        $this->authorizeCartItem($cartItem);

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        if ($validated['quantity'] > $cartItem->product->stock) {
            return back()->with('error', 'Quantity melebihi stok tersedia ('.$cartItem->product->stock.' unit).');
        }

        $cartItem->update(['quantity' => $validated['quantity']]);

        return back()->with('success', 'Keranjang berhasil diperbarui.');
    }

    public function destroy(CartItem $cartItem): RedirectResponse
    {
        $this->authorizeCartItem($cartItem);

        $cartItem->delete();

        return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }

    public function clear(): RedirectResponse
    {
        $cart = auth()->user()->cart;

        if ($cart) {
            $cart->items()->delete();
        }

        return back()->with('success', 'Keranjang berhasil dikosongkan.');
    }

    private function getOrCreateCart(): Cart
    {
        return Cart::firstOrCreate(['user_id' => auth()->id()]);
    }

    private function authorizeCartItem(CartItem $cartItem): void
    {
        $cart = $this->getOrCreateCart();
        abort_if($cartItem->cart_id !== $cart->id, 403);
    }
}
