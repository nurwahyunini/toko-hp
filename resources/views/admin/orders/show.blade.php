<x-admin-layout title="Detail Pesanan">

    <div class="mb-6 flex items-center gap-3">
        <a href="{{ route('admin.orders.index') }}" class="text-gray-500 hover:text-gray-700 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-800">Pesanan {{ $order->order_number }}</h1>
    </div>

    @php
        $statusColor = match($order->status) { 'pending'=>'yellow','processing'=>'blue','shipped'=>'purple','delivered'=>'green','cancelled'=>'red',default=>'gray' };
        $payColor = $order->payment_status === 'paid' ? 'green' : ($order->payment_status === 'refunded' ? 'blue' : 'red');
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Items --}}
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b font-bold text-gray-800">Item Pesanan</div>
                <ul class="divide-y divide-gray-100">
                    @foreach($order->items as $item)
                        <li class="px-6 py-4 flex gap-4 items-center">
                            <div class="w-14 h-14 bg-gray-100 rounded-lg overflow-hidden shrink-0 flex items-center justify-center">
                                @if($item->product_thumbnail)
                                    <img src="{{ Storage::url($item->product_thumbnail) }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-3xl">📱</span>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-semibold text-gray-800">{{ $item->product_name }}</p>
                                <p class="text-sm text-gray-500">{{ $item->quantity }} × Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                @if($item->product)
                                    <p class="text-xs text-gray-400 mt-0.5">Stok tersisa: {{ $item->product->stock }} unit</p>
                                @endif
                            </div>
                            <p class="font-bold text-gray-800 shrink-0">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                        </li>
                    @endforeach
                </ul>
                <div class="px-6 py-4 bg-gray-50 border-t space-y-2 text-sm">
                    <div class="flex justify-between text-gray-600"><span>Subtotal</span><span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between text-gray-600"><span>Ongkos Kirim</span><span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span></div>
                    @if($order->discount > 0)
                        <div class="flex justify-between text-green-600"><span>Diskon</span><span>−Rp {{ number_format($order->discount, 0, ',', '.') }}</span></div>
                    @endif
                    <div class="flex justify-between font-bold text-lg pt-2 border-t"><span>Total</span><span class="text-blue-600">Rp {{ number_format($order->total, 0, ',', '.') }}</span></div>
                </div>
            </div>

            {{-- Shipping --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h2 class="font-bold text-gray-800 mb-4">Alamat Pengiriman</h2>
                <div class="text-sm text-gray-600 space-y-1">
                    <p class="font-semibold text-gray-800">{{ $order->recipient_name }}</p>
                    <p>{{ $order->recipient_phone }}</p>
                    <p>{{ $order->shipping_address }}</p>
                    <p>{{ $order->city }}, {{ $order->province }} {{ $order->postal_code }}</p>
                </div>
                @if($order->notes)
                    <div class="mt-4 pt-4 border-t">
                        <p class="text-xs text-gray-500 font-medium mb-1">Catatan:</p>
                        <p class="text-sm text-gray-600">{{ $order->notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Right --}}
        <div class="space-y-6">

            {{-- Info --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h2 class="font-bold text-gray-800 mb-4">Info Pesanan</h2>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500">Pembeli</span>
                        <a href="{{ route('admin.users.show', $order->user) }}" class="font-medium text-blue-600 hover:underline">{{ $order->user->name }}</a>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500">Tanggal</span>
                        <span class="font-medium">{{ $order->created_at->format('d M Y H:i') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500">Pembayaran</span>
                        <span class="font-medium">{{ $order->payment_method_label }}</span>
                    </div>
                    @if($order->paid_at)
                        <div class="flex justify-between items-center">
                            <span class="text-gray-500">Dibayar</span>
                            <span class="font-medium">{{ $order->paid_at->format('d M Y') }}</span>
                        </div>
                    @endif
                    @if($order->shipped_at)
                        <div class="flex justify-between items-center">
                            <span class="text-gray-500">Dikirim</span>
                            <span class="font-medium">{{ $order->shipped_at->format('d M Y') }}</span>
                        </div>
                    @endif
                    @if($order->delivered_at)
                        <div class="flex justify-between items-center">
                            <span class="text-gray-500">Diterima</span>
                            <span class="font-medium">{{ $order->delivered_at->format('d M Y') }}</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Update Status --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h2 class="font-bold text-gray-800 mb-4">Update Status</h2>
                <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="space-y-4">
                    @csrf @method('PUT')
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status Pesanan</label>
                        <select name="status" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @foreach(['pending'=>'Menunggu Konfirmasi','processing'=>'Diproses','shipped'=>'Dikirim','delivered'=>'Diterima','cancelled'=>'Dibatalkan'] as $val => $label)
                                <option value="{{ $val }}" {{ $order->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status Pembayaran</label>
                        <select name="payment_status" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @foreach(['unpaid'=>'Belum Dibayar','paid'=>'Sudah Dibayar','refunded'=>'Dikembalikan'] as $val => $label)
                                <option value="{{ $val }}" {{ $order->payment_status === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="w-full py-2.5 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                        Simpan Status
                    </button>
                </form>
            </div>

            {{-- Badges --}}
            <div class="bg-white rounded-xl shadow-sm p-6 flex gap-2 flex-wrap">
                <x-badge :color="$statusColor">{{ $order->status_label }}</x-badge>
                <x-badge :color="$payColor">{{ $order->payment_status_label }}</x-badge>
            </div>
        </div>
    </div>

</x-admin-layout>
