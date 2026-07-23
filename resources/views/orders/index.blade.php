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

    <h1 class="text-2xl font-bold text-gray-800 mb-6">Pesanan Saya</h1>

    @forelse($orders as $order)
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

        <div class="bg-white rounded-xl shadow-sm mb-4 overflow-hidden">
            {{-- Order Header --}}
            <div class="px-6 py-4 bg-gray-50 border-b flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="font-mono text-sm font-bold text-gray-800">{{ $order->order_number }}</p>
                    <p class="text-xs text-gray-500 mt-0.5">{{ $order->created_at->format('d M Y, H:i') }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <x-badge :color="$statusColor">{{ $order->status_label }}</x-badge>
                    <x-badge :color="$payColor">{{ $order->payment_status_label }}</x-badge>
                </div>
            </div>

            {{-- Items Preview --}}
            <div class="px-6 py-4">
                @foreach($order->items->take(2) as $item)
                    <div class="flex items-center gap-3 {{ !$loop->last ? 'mb-3' : '' }}">
                        <div class="w-12 h-12 bg-gray-100 rounded-lg overflow-hidden shrink-0 flex items-center justify-center">
                            @if($item->product_thumbnail)
                                <img src="{{ Storage::url($item->product_thumbnail) }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-xl">📱</span>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-800 line-clamp-1">{{ $item->product_name }}</p>
                            <p class="text-xs text-gray-500">{{ $item->quantity }} × Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                        </div>
                    </div>
                @endforeach
                @if($order->items->count() > 2)
                    <p class="text-xs text-gray-400 mt-2">+{{ $order->items->count() - 2 }} produk lainnya</p>
                @endif
            </div>

            {{-- Footer --}}
            <div class="px-6 py-4 border-t flex flex-wrap items-center justify-between gap-3">
                <div>
                    <span class="text-sm text-gray-500">Total Pesanan</span>
                    <p class="font-bold text-blue-600 text-lg">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                </div>
                <div class="flex gap-2">
                    @if(in_array($order->status, ['pending', 'processing']))
                        <form action="{{ route('orders.cancel', $order) }}" method="POST"
                              onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                            @csrf @method('PATCH')
                            <button type="submit" class="px-4 py-2 border border-red-300 text-red-600 rounded-lg hover:bg-red-50 text-sm font-medium transition">
                                Batalkan
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('orders.show', $order) }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium transition">
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-xl shadow-sm p-16 text-center">
            <div class="text-7xl mb-4">📦</div>
            <h2 class="text-xl font-semibold text-gray-700 mb-2">Belum Ada Pesanan</h2>
            <p class="text-gray-500 mb-6">Anda belum pernah melakukan pemesanan.</p>
            <a href="{{ route('catalog.index') }}" class="inline-block px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                Mulai Belanja
            </a>
        </div>
    @endforelse

    <div class="mt-4">{{ $orders->links() }}</div>
</div>
@endsection
