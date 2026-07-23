<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Toko HP') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50">

    {{-- Navigation --}}
    <nav class="bg-white shadow-sm sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                
                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-xl text-gray-800">
                    <span class="text-2xl">📱</span>
                    <span>Toko HP</span>
                </a>

                {{-- Search --}}
                <div class="hidden md:flex flex-1 max-w-md mx-8">
                    <form action="{{ route('catalog.index') }}" method="GET" class="w-full">
                        <input type="text" name="search" placeholder="Cari produk..." 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    </form>
                </div>

                {{-- Nav Links --}}
                <div class="flex items-center gap-4">
                    <a href="{{ route('catalog.index') }}" class="text-gray-700 hover:text-blue-600 transition">Produk</a>

                    @auth
                        @if(auth()->user()->isBuyer())
                            {{-- Keranjang dengan badge jumlah item --}}
                            <a href="{{ route('cart.index') }}" class="relative inline-flex items-center gap-1 text-gray-700 hover:text-blue-600 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.5 6M17 13l1.5 6M9 19a1 1 0 100 2 1 1 0 000-2zm8 0a1 1 0 100 2 1 1 0 000-2z"/></svg>
                                Keranjang
                                @php
                                    $cartBadge = auth()->user()->cart;
                                    $cartBadgeCount = $cartBadge ? $cartBadge->total_items : 0;
                                @endphp
                                @if($cartBadgeCount > 0)
                                    <span class="inline-flex items-center justify-center w-5 h-5 text-xs font-bold bg-red-500 text-white rounded-full">{{ $cartBadgeCount }}</span>
                                @endif
                            </a>
                            <a href="{{ route('orders.index') }}" class="text-gray-700 hover:text-blue-600 transition">Pesanan Saya</a>
                        @endif

                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" class="text-gray-700 hover:text-blue-600 transition flex items-center gap-1">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                <span class="hidden sm:inline">{{ auth()->user()->name }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" @click.away="open = false"
                                 class="absolute right-0 mt-2 w-52 bg-white rounded-xl shadow-lg border border-gray-100 py-2 z-50" x-cloak>
                                <div class="px-4 py-2 border-b border-gray-100">
                                    <p class="text-sm font-semibold text-gray-800">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
                                </div>
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-blue-600 hover:bg-blue-50">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                        Panel Admin
                                    </a>
                                @else
                                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        Edit Profil
                                    </a>
                                    <a href="{{ route('orders.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                        Pesanan Saya
                                    </a>
                                @endif
                                <div class="border-t border-gray-100 mt-1 pt-1">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="flex w-full items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                            Keluar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 transition font-medium">Masuk</a>
                        <a href="{{ route('register') }}" class="px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    @hasSection('content')
        @yield('content')
    @else
        {{-- Hero Section --}}
        <section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Toko HP Terpercaya</h1>
                <p class="text-xl mb-8 text-blue-100">Dapatkan smartphone dan aksesoris berkualitas dengan harga terbaik</p>
                <a href="{{ route('catalog.index') }}" class="inline-block px-8 py-3 bg-white text-blue-600 font-semibold rounded-lg hover:bg-gray-100 transition">
                    Belanja Sekarang →
                </a>
            </div>
        </section>

        {{-- Featured Products --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <h2 class="text-3xl font-bold text-gray-800 mb-8">Produk Unggulan</h2>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($featuredProducts as $product)
                <a href="{{ route('catalog.show', $product) }}" class="bg-white rounded-xl shadow-sm hover:shadow-md transition overflow-hidden group">
                    <div class="aspect-square bg-gray-100 flex items-center justify-center overflow-hidden">
                        @if($product->thumbnail)
                            <img src="{{ Storage::url($product->thumbnail) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        @else
                            <span class="text-6xl">📱</span>
                        @endif
                    </div>
                    <div class="p-4">
                        <p class="text-xs text-gray-500 mb-1">{{ $product->category->name }}</p>
                        <h3 class="font-semibold text-gray-800 mb-2 line-clamp-2">{{ $product->name }}</h3>
                        <div class="flex items-center gap-2">
                            @if($product->isOnSale())
                                <span class="text-lg font-bold text-blue-600">Rp {{ number_format($product->discount_price, 0, ',', '.') }}</span>
                                <span class="text-sm text-gray-400 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            @else
                                <span class="text-lg font-bold text-blue-600">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            @endif
                        </div>
                        @if($product->stock > 0)
                            <p class="text-xs text-green-600 mt-2">Stok: {{ $product->stock }}</p>
                        @else
                            <p class="text-xs text-red-600 mt-2">Habis</p>
                        @endif
                    </div>
                </a>
            @empty
                <div class="col-span-4 text-center py-12 text-gray-400">Belum ada produk unggulan.</div>
            @endforelse
        </div>

        @if($featuredProducts->isNotEmpty())
            <div class="text-center mt-8">
                <a href="{{ route('catalog.index') }}" class="inline-block px-6 py-3 border-2 border-blue-600 text-blue-600 font-semibold rounded-lg hover:bg-blue-600 hover:text-white transition">
                    Lihat Semua Produk
                </a>
            </div>
        @endif
    </section>

    {{-- Categories --}}
    <section class="bg-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-8">Kategori Populer</h2>
            
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($categories as $category)
                    <a href="{{ route('catalog.index', ['category' => $category->slug]) }}" 
                       class="bg-gray-50 rounded-xl p-6 text-center hover:bg-blue-50 hover:shadow-md transition group">
                        <div class="text-4xl mb-3">
                            @switch($category->slug)
                                @case('smartphone') 📱 @break
                                @case('tablet') 📲 @break
                                @case('casing-cover') 🛡️ @break
                                @case('charger-kabel') 🔌 @break
                                @case('earphone-headset') 🎧 @break
                                @case('power-bank') 🔋 @break
                                @case('tempered-glass') 🪟 @break
                                @case('memory-card') 💾 @break
                                @default 📦
                            @endswitch
                        </div>
                        <h3 class="font-semibold text-gray-800 group-hover:text-blue-600 transition">{{ $category->name }}</h3>
                        <p class="text-xs text-gray-500 mt-1">{{ $category->products_count }} produk</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Footer --}}
    <footer class="bg-gray-800 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-2xl font-bold mb-2">📱 Toko HP</p>
            <p class="text-gray-400 text-sm">Toko handphone dan aksesoris terpercaya sejak 2024</p>
            <p class="text-gray-500 text-xs mt-4">&copy; {{ date('Y') }} Toko HP. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
