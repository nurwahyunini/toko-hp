@extends('home')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg flex items-center gap-2">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg flex items-center gap-2">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Back --}}
    <a href="{{ route('orders.index') }}" class="inline-flex items-center gap-2 text-sm text-blue-600 hover:underline mb-6">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Kembali ke Pesanan Saya
    </a>

    @php
        $statusColor = match($order->status) {
            'pending'    => 'yellow',
            'processing' => 'blue',
            'shipped'    => 'purple',
            'delivered'  => 'green',
            'cancelled'  => 'red',
            default      => 'gray',
        };
        $payColor = $order->payment_status === 'paid' ? 'green' : ($order->payment_status === 'refunded' ? 'blue' : 'red');
    @endphp

    {{-- Header --}}
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-gray-800">Detail Pesanan</h1>
                <p class="font-mono text-sm text-gray-500 mt-1">{{ $order->order_number }}</p>
                <p class="text-sm text-gray-500">{{ $order->created_at->format('d M Y, H:i') }} WIB</p>
            </div>
            <div class="flex items-center gap-2">
                <x-badge :color="$statusColor">{{ $order->status_label }}</x-badge>
                <x-badge :color="$payColor">{{ $order->payment_status_label }}</x-badge>
            </div>
        </div>

        {{-- Status Timeline --}}
        <div class="mt-6">
            @php
                $steps = [
                    ['key' => 'pending',    'label' => 'Pesanan Dibuat'],
                    ['key' => 'processing', 'label' => 'Diproses'],
                    ['key' => 'shipped',    'label' => 'Dikirim'],
                    ['key' => 'delivered',  'label' => 'Diterima'],
                ];
                $statusOrder = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
                $currentIndex = array_search($order->status, $statusOrder);
            @endphp
            @if($order->status !== 'cancelled')
                <div class="flex items-center gap-0">
                    @foreach($steps as $i => $step)
                        @php $stepIndex = array_search($step['key'], $statusOrder); @endphp
                        <div class="flex items-center flex-1 {{ $loop->last ? 'flex-none' : '' }}">
                            <div class="flex flex-col items-center">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold
                                    {{ $stepIndex <= $currentIndex ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-400' }}">
                                    @if($stepIndex < $currentIndex)
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    @else
                                        {{ $i + 1 }}
                                    @endif
                                </div>
                                <p class="text-xs text-center mt-1 w-16 {{ $stepIndex <= $currentIndex ? 'text-blue-600 font-medium' : 'text-gray-400' }}">{{ $step['label'] }}</p>
                            </div>
                            @if(!$loop->last)
                                <div class="flex-1 h-1 mx-1 -mt-5 {{ $stepIndex < $currentIndex ? 'bg-blue-600' : 'bg-gray-200' }}"></div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="flex items-center gap-2 text-red-600 bg-red-50 rounded-lg px-4 py-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    <span class="font-medium">Pesanan ini telah dibatalkan.</span>
                </div>
            @endif
        </div>

        @if(in_array($order->status, ['pending', 'processing']))
            <div class="mt-4 pt-4 border-t">
                <form action="{{ route('orders.cancel', $order) }}" method="POST"
                      onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                    @csrf @method('PATCH')
                    <button type="submit" class="px-4 py-2 border border-red-300 text-red-600 rounded-lg hover:bg-red-50 text-sm font-medium transition">
                        Batalkan Pesanan
                    </button>
                </form>
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        {{-- Shipping Info --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                Alamat Pengiriman
            </h2>
            <div class="text-sm text-gray-600 space-y-1">
                <p class="font-semibold text-gray-800">{{ $order->recipient_name }}</p>
                <p>{{ $order->recipient_phone }}</p>
                <p>{{ $order->shipping_address }}</p>
                <p>{{ $order->city }}, {{ $order->province }} {{ $order->postal_code }}</p>
            </div>
        </div>

        {{-- Payment Info --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                Info Pembayaran
            </h2>
            <div class="text-sm text-gray-600 space-y-2">
                <div class="flex justify-between">
                    <span>Metode</span>
                    <span class="font-medium text-gray-800">{{ $order->payment_method_label }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Status</span>
                    <x-badge :color="$payColor">{{ $order->payment_status_label }}</x-badge>
                </div>
                @if($order->paid_at)
                    <div class="flex justify-between">
                        <span>Dibayar pada</span>
                        <span class="font-medium text-gray-800">{{ $order->paid_at->format('d M Y H:i') }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Order Items --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden mb-6">
        <div class="px-6 py-4 border-b">
            <h2 class="font-bold text-gray-800">Produk yang Dipesan</h2>
        </div>
        <ul class="divide-y divide-gray-100">
            @foreach($order->items as $item)
                <li class="px-6 py-4 flex gap-4 items-center">
                    <div class="w-16 h-16 bg-gray-100 rounded-lg overflow-hidden shrink-0 flex items-center justify-center">
                        @if($item->product_thumbnail)
                            <img src="{{ Storage::url($item->product_thumbnail) }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-3xl">📱</span>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-gray-800">{{ $item->product_name }}</p>
                        <p class="text-sm text-gray-500">{{ $item->quantity }} × Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                    </div>
                    <p class="font-bold text-gray-800 shrink-0">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                </li>
            @endforeach
        </ul>
        {{-- Totals --}}
        <div class="px-6 py-4 bg-gray-50 border-t space-y-2">
            <div class="flex justify-between text-sm text-gray-600">
                <span>Subtotal</span>
                <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-sm text-gray-600">
                <span>Ongkos Kirim</span>
                <span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
            </div>
            @if($order->discount > 0)
                <div class="flex justify-between text-sm text-green-600">
                    <span>Diskon</span>
                    <span>−Rp {{ number_format($order->discount, 0, ',', '.') }}</span>
                </div>
            @endif
            <div class="flex justify-between font-bold text-lg pt-2 border-t">
                <span>Total</span>
                <span class="text-blue-600">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    @if($order->notes)
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="font-bold text-gray-800 mb-2">Catatan</h2>
            <p class="text-sm text-gray-600">{{ $order->notes }}</p>
        </div>
    @endif
</div>
@endsection
