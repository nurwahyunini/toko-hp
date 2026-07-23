@extends('home')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 p-8">
            
            {{-- Images --}}
            <div>
                <div class="aspect-square bg-gray-100 rounded-lg flex items-center justify-center mb-4">
                    @if($product->thumbnail)
                        <img src="{{ Storage::url($product->thumbnail) }}" alt="{{ $product->name }}" class="w-full h-full object-cover rounded-lg">
                    @else
                        <span class="text-8xl">📱</span>
                    @endif
                </div>
            </div>

            {{-- Details --}}
            <div>
                <p class="text-sm text-gray-500 mb-2">{{ $product->category->name }}</p>
                <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ $product->name }}</h1>
                
                @if($product->brand)
                    <p class="text-gray-600 mb-4">Brand: <span class="font-medium">{{ $product->brand }}</span></p>
                @endif

                <div class="mb-6">
                    @if($product->isOnSale())
                        <div class="flex items-center gap-3 mb-2">
                            <span class="text-4xl font-bold text-blue-600">Rp {{ number_format($product->discount_price, 0, ',', '.') }}</span>
                            <span class="text-xl text-gray-400 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        </div>
                        <x-badge color="red">Diskon {{ round((($product->price - $product->discount_price) / $product->price) * 100) }}%</x-badge>
                    @else
                        <p class="text-4xl font-bold text-blue-600">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    @endif
                </div>

                @if($product->stock > 0)
                    <p class="text-green-600 mb-6">✅ Stok tersedia: {{ $product->stock }} unit</p>
                    
                    @auth
                        @if(auth()->user()->isAdmin())
                            <p class="text-gray-500 mb-4">Anda login sebagai admin.</p>
                        @else
                            <form action="{{ route('cart.store') }}" method="POST" class="flex gap-4 mb-6">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}" />
                                <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" 
                                       class="w-20 px-4 py-3 border border-gray-300 rounded-lg text-center" />
                                <button type="submit" class="flex-1 px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                                    🛒 Tambah ke Keranjang
                                </button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="inline-block px-8 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                            Masuk untuk Membeli
                        </a>
                    @endauth
                @else
                    <p class="text-red-600 mb-6">❌ Stok habis</p>
                @endif

                @if($product->description)
                    <div class="border-t pt-6 mt-6">
                        <h3 class="font-semibold text-gray-800 mb-3">Deskripsi</h3>
                        <p class="text-gray-600 leading-relaxed">{{ $product->description }}</p>
                    </div>
                @endif

                @if($product->specifications)
                    <div class="border-t pt-6 mt-6">
                        <h3 class="font-semibold text-gray-800 mb-3">Spesifikasi</h3>
                        <dl class="space-y-2">
                            @foreach($product->specifications as $key => $value)
                                <div class="flex">
                                    <dt class="w-1/3 text-sm text-gray-500">{{ $key }}</dt>
                                    <dd class="w-2/3 text-sm text-gray-800 font-medium">{{ $value }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Related Products --}}
    @if($relatedProducts->isNotEmpty())
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Produk Terkait</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $related)
                    <a href="{{ route('catalog.show', $related) }}" class="bg-white rounded-xl shadow-sm hover:shadow-md transition overflow-hidden group">
                        <div class="aspect-square bg-gray-100 flex items-center justify-center overflow-hidden">
                            @if($related->thumbnail)
                                <img src="{{ Storage::url($related->thumbnail) }}" alt="{{ $related->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            @else
                                <span class="text-6xl">📱</span>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="font-semibold text-gray-800 mb-2 line-clamp-2">{{ $related->name }}</h3>
                            <p class="text-lg font-bold text-blue-600">Rp {{ number_format($related->effective_price, 0, ',', '.') }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
