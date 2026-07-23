@extends('home')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    {{-- Breadcrumb --}}
    <div class="mb-6 text-sm text-gray-600">
        <a href="{{ route('home') }}" class="hover:text-blue-600">Home</a> / 
        <span class="text-gray-800">{{ $activeCategory ? $activeCategory->name : 'Semua Produk' }}</span>
    </div>

    <div class="flex flex-col lg:flex-row gap-8">
        
        {{-- Sidebar Filter --}}
        <aside class="lg:w-64 shrink-0">
            <div class="bg-white rounded-xl shadow-sm p-6 sticky top-20">
                
                <h3 class="font-bold text-gray-800 mb-4">Filter</h3>

                <form method="GET" action="{{ route('catalog.index') }}">
                    
                    {{-- Categories --}}
                    <div class="mb-6">
                        <p class="font-medium text-gray-700 mb-2">Kategori</p>
                        @foreach($categories as $cat)
                            <label class="flex items-center gap-2 py-1">
                                <input type="radio" name="category" value="{{ $cat->slug }}" 
                                       {{ request('category') == $cat->slug ? 'checked' : '' }}
                                       onchange="this.form.submit()"
                                       class="text-blue-600 focus:ring-blue-500" />
                                <span class="text-sm text-gray-700">{{ $cat->name }} ({{ $cat->products_count }})</span>
                            </label>
                        @endforeach
                        @if(request('category'))
                            <a href="{{ route('catalog.index') }}" class="text-xs text-blue-600 hover:underline mt-2 inline-block">Reset</a>
                        @endif
                    </div>

                    {{-- Brands --}}
                    @if($brands->isNotEmpty())
                        <div class="mb-6">
                            <p class="font-medium text-gray-700 mb-2">Brand</p>
                            <select name="brand" onchange="this.form.submit()" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                <option value="">Semua Brand</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand }}" {{ request('brand') == $brand ? 'selected' : '' }}>{{ $brand }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    {{-- Stock --}}
                    <div class="mb-6">
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="in_stock" value="1" 
                                   {{ request()->boolean('in_stock') ? 'checked' : '' }}
                                   onchange="this.form.submit()"
                                   class="text-blue-600 focus:ring-blue-500 rounded" />
                            <span class="text-sm text-gray-700">Stok Tersedia</span>
                        </label>
                    </div>

                    <input type="hidden" name="search" value="{{ request('search') }}" />
                </form>

            </div>
        </aside>

        {{-- Products Grid --}}
        <div class="flex-1">
            
            {{-- Header --}}
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-2xl font-bold text-gray-800">
                    {{ $activeCategory ? $activeCategory->name : 'Semua Produk' }}
                    <span class="text-gray-500 text-lg font-normal">({{ $products->total() }})</span>
                </h1>
                
                <form method="GET" action="{{ route('catalog.index') }}" class="flex items-center gap-2">
                    @foreach(request()->except('sort') as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}" />
                    @endforeach
                    <select name="sort" onchange="this.form.submit()" class="px-4 py-2 border border-gray-300 rounded-lg text-sm">
                        <option value="latest" {{ $sort == 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="price_asc" {{ $sort == 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                        <option value="price_desc" {{ $sort == 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                        <option value="name_asc" {{ $sort == 'name_asc' ? 'selected' : '' }}>Nama A-Z</option>
                    </select>
                </form>
            </div>

            {{-- Products --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($products as $product)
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
                            <div class="flex items-center gap-2 mb-2">
                                @if($product->isOnSale())
                                    <span class="text-lg font-bold text-blue-600">Rp {{ number_format($product->discount_price, 0, ',', '.') }}</span>
                                    <span class="text-sm text-gray-400 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-lg font-bold text-blue-600">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                @endif
                            </div>
                            @if($product->stock > 0)
                                <p class="text-xs text-green-600">Stok: {{ $product->stock }}</p>
                            @else
                                <p class="text-xs text-red-600">Habis</p>
                            @endif
                        </div>
                    </a>
                @empty
                    <div class="col-span-3 text-center py-16 text-gray-400">
                        <p class="text-lg mb-2">😔 Produk tidak ditemukan</p>
                        <a href="{{ route('catalog.index') }}" class="text-blue-600 hover:underline">Reset filter</a>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
