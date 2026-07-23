<x-admin-layout title="Detail Produk">

    <div class="mb-6 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.products.index') }}" class="text-gray-500 hover:text-gray-700 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h1 class="text-2xl font-bold text-gray-800">Detail Produk</h1>
        </div>
        <a href="{{ route('admin.products.edit', $product) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm font-medium">Edit Produk</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="flex gap-4 mb-4">
                    <div class="w-28 h-28 bg-gray-100 rounded-xl overflow-hidden shrink-0 flex items-center justify-center">
                        @if($product->thumbnail)
                            <img src="{{ Storage::url($product->thumbnail) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-5xl">📱</span>
                        @endif
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">{{ $product->name }}</h2>
                        <p class="text-gray-500 text-sm mt-1">{{ $product->brand }} · SKU: {{ $product->sku ?? '-' }}</p>
                        <p class="text-gray-500 text-sm">Kategori: {{ $product->category->name }}</p>
                        <div class="flex gap-2 mt-2">
                            <x-badge :color="$product->is_active ? 'green' : 'red'">{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                            @if($product->is_featured) <x-badge color="purple">Unggulan</x-badge> @endif
                        </div>
                    </div>
                </div>
                @if($product->description)
                    <p class="text-sm text-gray-600 leading-relaxed border-t pt-4">{{ $product->description }}</p>
                @endif
            </div>

            @if($product->specifications)
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="font-bold text-gray-800 mb-4">Spesifikasi</h2>
                    <dl class="space-y-2">
                        @foreach($product->specifications as $key => $value)
                            <div class="flex gap-4 py-1 border-b border-gray-50">
                                <dt class="w-1/3 text-sm text-gray-500">{{ $key }}</dt>
                                <dd class="flex-1 text-sm font-medium text-gray-800">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            @endif
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h2 class="font-bold text-gray-800 mb-4">Harga & Stok</h2>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Harga Normal</span>
                        <span class="font-semibold">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Harga Diskon</span>
                        <span class="font-semibold {{ $product->discount_price ? 'text-blue-600' : 'text-gray-400' }}">
                            {{ $product->discount_price ? 'Rp '.number_format($product->discount_price, 0, ',', '.') : '-' }}
                        </span>
                    </div>
                    <div class="flex justify-between border-t pt-3">
                        <span class="text-gray-500">Stok Tersisa</span>
                        <span class="font-bold text-lg {{ $product->stock <= 5 ? 'text-red-600' : 'text-green-600' }}">
                            {{ $product->stock }} unit
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Kondisi</span>
                        <span class="font-medium capitalize">{{ $product->condition }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6">
                <h2 class="font-bold text-gray-800 mb-4">Informasi</h2>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Ditambahkan</span>
                        <span>{{ $product->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Diperbarui</span>
                        <span>{{ $product->updated_at->format('d M Y') }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6">
                <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                      onsubmit="return confirm('Yakin hapus produk ini? Tindakan ini tidak dapat dibatalkan.')">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full py-2.5 border border-red-300 text-red-600 rounded-lg hover:bg-red-50 transition text-sm font-medium">
                        Hapus Produk
                    </button>
                </form>
            </div>
        </div>
    </div>

</x-admin-layout>
