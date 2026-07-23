@extends('home')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Flash messages --}}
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

    <h1 class="text-2xl font-bold text-gray-800 mb-6">Keranjang Belanja</h1>

    @if($cart->items->isEmpty())
        <div class="bg-white rounded-xl shadow-sm p-16 text-center">
            <div class="text-7xl mb-4">🛒</div>
            <h2 class="text-xl font-semibold text-gray-700 mb-2">Keranjang Anda Kosong</h2>
            <p class="text-gray-500 mb-6">Yuk mulai belanja produk pilihan Anda!</p>
            <a href="{{ route('catalog.index') }}" class="inline-block px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                Mulai Belanja
            </a>
        </div>
    @else
        <div class="flex flex-col lg:flex-row gap-8">

            {{-- Cart Items --}}
            <div class="flex-1">
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b flex items-center justify-between">
                        <h2 class="font-semibold text-gray-700">{{ $cart->items->count() }} Produk</h2>
                        <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Kosongkan semua keranjang?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-sm text-red-500 hover:text-red-700 transition">Kosongkan Semua</button>
                        </form>
                    </div>

                    <ul class="divide-y divide-gray-100">
                        @foreach($cart->items as $item)
                            <li class="p-6 flex gap-4">
                                {{-- Product Image --}}
                                <div class="w-24 h-24 shrink-0 bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center">
                                    @if($item->product->thumbnail)
                                        <img src="{{ Storage::url($item->product->thumbnail) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="text-4xl">📱</span>
                                    @endif
                                </div>

                                {{-- Product Info --}}
                                <div class="flex-1 min-w-0">
                                    <a href="{{ route('catalog.show', $item->product) }}" class="font-semibold text-gray-800 hover:text-blue-600 line-clamp-2">
                                        {{ $item->product->name }}
                                    </a>
                                    <p class="text-sm text-gray-500 mt-0.5">{{ $item->product->category->name }}</p>
                                    <p class="text-blue-600 font-bold mt-1">Rp {{ number_format($item->price, 0, ',', '.') }}</p>

                                    @if($item->product->stock < $item->quantity)
                                        <p class="text-xs text-red-500 mt-1">⚠️ Stok tersisa {{ $item->product->stock }} unit</p>
                                    @endif
                                </div>

                                {{-- Quantity & Remove --}}
                                <div class="flex flex-col items-end gap-3 shrink-0">
                                    <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center gap-2">
                                        @csrf @method('PATCH')
                                        <button type="submit" name="quantity" value="{{ max(1, $item->quantity - 1) }}"
                                                class="w-8 h-8 flex items-center justify-center border border-gray-300 rounded-lg hover:bg-gray-100 transition font-bold text-lg leading-none">−</button>
                                        <span class="w-10 text-center font-semibold">{{ $item->quantity }}</span>
                                        <button type="submit" name="quantity" value="{{ $item->quantity + 1 }}"
                                                {{ $item->quantity >= $item->product->stock ? 'disabled' : '' }}
                                                class="w-8 h-8 flex items-center justify-center border border-gray-300 rounded-lg hover:bg-gray-100 transition font-bold text-lg leading-none disabled:opacity-40 disabled:cursor-not-allowed">+</button>
                                    </form>
                                    <p class="font-bold text-gray-800">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                                    <form action="{{ route('cart.destroy', $item) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs text-red-500 hover:text-red-700 transition flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="mt-4">
                    <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-2 text-sm text-blue-600 hover:underline">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        Lanjut Belanja
                    </a>
                </div>
            </div>

            {{-- Order Summary --}}
            <div class="lg:w-80 shrink-0">
                <div class="bg-white rounded-xl shadow-sm p-6 sticky top-24">
                    <h2 class="font-bold text-gray-800 mb-4 text-lg">Ringkasan Pesanan</h2>

                    <div class="space-y-3 mb-4">
                        @foreach($cart->items as $item)
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600 line-clamp-1 flex-1 pr-2">{{ $item->product->name }} ×{{ $item->quantity }}</span>
                                <span class="font-medium shrink-0">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t pt-4 space-y-2">
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>Subtotal ({{ $cart->total_items }} item)</span>
                            <span>Rp {{ number_format($cart->total_price, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>Ongkos Kirim</span>
                            <span>Rp 15.000</span>
                        </div>
                    </div>

                    <div class="border-t mt-4 pt-4 flex justify-between font-bold text-lg">
                        <span>Total</span>
                        <span class="text-blue-600">Rp {{ number_format($cart->total_price + 15000, 0, ',', '.') }}</span>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="mt-6 block w-full text-center py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                        Lanjut ke Checkout →
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
