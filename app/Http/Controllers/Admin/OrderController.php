<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::with('user');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('order_number', 'like', '%'.$request->search.'%')
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', '%'.$request->search.'%'));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $order->load('user', 'items.product');

        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
            'payment_status' => 'required|in:unpaid,paid,refunded',
        ]);

        $previousStatus = $order->status;

        // Auto-set timestamps based on status changes
        if ($validated['status'] === 'shipped' && ! $order->shipped_at) {
            $validated['shipped_at'] = now();
        }

        if ($validated['status'] === 'delivered' && ! $order->delivered_at) {
            $validated['delivered_at'] = now();
        }

        if ($validated['payment_status'] === 'paid' && ! $order->paid_at) {
            $validated['paid_at'] = now();
        }

        // Kembalikan stok jika pesanan baru saja dibatalkan
        if ($validated['status'] === 'cancelled' && $previousStatus !== 'cancelled') {
            $order->load('items.product');
            foreach ($order->items as $item) {
                if ($item->product) {
                    $item->product->increment('stock', $item->quantity);
                }
            }
        }

        // Kurangi stok kembali jika pesanan dipulihkan dari cancelled
        if ($previousStatus === 'cancelled' && $validated['status'] !== 'cancelled') {
            $order->load('items.product');
            foreach ($order->items as $item) {
                if ($item->product && $item->product->stock >= $item->quantity) {
                    $item->product->decrement('stock', $item->quantity);
                }
            }
        }

        $order->update($validated);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', 'Pesanan berhasil dihapus.');
    }
}
