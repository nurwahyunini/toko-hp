@extends('home')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Breadcrumb --}}
    <div class="mb-6 text-sm text-gray-500 flex items-center gap-2">
        <a href="{{ route('cart.index') }}" class="hover:text-blue-600">Keranjang</a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-800 font-medium">Checkout</span>
    </div>

    <h1 class="text-2xl font-bold text-gray-800 mb-6">Checkout</h1>

    @if($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
            <p class="font-medium text-red-700 mb-2">Mohon perbaiki kesalahan berikut:</p>
            <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        <div class="flex flex-col lg:flex-row gap-8">

            {{-- Left: Shipping & Payment --}}
            <div class="flex-1 space-y-6">

                {{-- Shipping Address --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="font-bold text-gray-800 text-lg mb-5 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Alamat Pengiriman
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Penerima <span class="text-red-500">*</span></label>
                            <input type="text" name="recipient_name" value="{{ old('recipient_name', $user->name) }}"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('recipient_name') border-red-400 @enderror" />
                            @error('recipient_name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon <span class="text-red-500">*</span></label>
                            <input type="text" name="recipient_phone" value="{{ old('recipient_phone', $user->phone) }}"
                                   placeholder="08xxxxxxxxxx"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('recipient_phone') border-red-400 @enderror" />
                            @error('recipient_phone') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap <span class="text-red-500">*</span></label>
                            <textarea name="shipping_address" rows="3"
                                      placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan..."
                                      class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('shipping_address') border-red-400 @enderror">{{ old('shipping_address', $user->address) }}</textarea>
                            @error('shipping_address') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kota <span class="text-red-500">*</span></label>
                            <input type="text" name="city" value="{{ old('city') }}"
                                   placeholder="Jakarta Selatan"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('city') border-red-400 @enderror" />
                            @error('city') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Provinsi <span class="text-red-500">*</span></label>
                            <input type="text" name="province" value="{{ old('province') }}"
                                   placeholder="DKI Jakarta"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('province') border-red-400 @enderror" />
                            @error('province') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kode Pos <span class="text-red-500">*</span></label>
                            <input type="text" name="postal_code" value="{{ old('postal_code') }}"
                                   placeholder="12345"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('postal_code') border-red-400 @enderror" />
                            @error('postal_code') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                {{-- Payment Method --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="font-bold text-gray-800 text-lg mb-5 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        Metode Pembayaran
                    </h2>

                    <div class="space-y-3">
                        @foreach(['transfer' => ['label' => 'Transfer Bank', 'icon' => '🏦', 'desc' => 'BCA, BNI, BRI, Mandiri'], 'cod' => ['label' => 'Bayar di Tempat (COD)', 'icon' => '💵', 'desc' => 'Bayar saat paket tiba'], 'ewallet' => ['label' => 'E-Wallet', 'icon' => '📲', 'desc' => 'OVO, GoPay, DANA, ShopeePay']] as $value => $method)
                            <label class="flex items-center gap-4 p-4 border-2 rounded-xl cursor-pointer transition
                                          {{ old('payment_method', 'transfer') === $value ? 'border-blue-500 bg-blue-50' : 'border-gray-200 hover:border-blue-300' }}"
                                   x-data
                                   @click="document.querySelectorAll('[data-payment]').forEach(el => el.classList.remove('border-blue-500','bg-blue-50')); $el.classList.add('border-blue-500','bg-blue-50')"
                                   data-payment>
                                <input type="radio" name="payment_method" value="{{ $value }}"
                                       {{ old('payment_method', 'transfer') === $value ? 'checked' : '' }}
                                       class="text-blue-600 focus:ring-blue-500" />
                                <span class="text-2xl">{{ $method['icon'] }}</span>
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $method['label'] }}</p>
                                    <p class="text-xs text-gray-500">{{ $method['desc'] }}</p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                    @error('payment_method') <p class="text-xs text-red-500 mt-2">{{ $message }}</p> @enderror
                </div>

                {{-- Notes --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="font-bold text-gray-800 text-lg mb-4">Catatan (Opsional)</h2>
                    <textarea name="notes" rows="3"
                              placeholder="Instruksi khusus untuk penjual atau kurir..."
                              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('notes') }}</textarea>
                </div>
            </div>

            {{-- Right: Order Summary --}}
            <div class="lg:w-80 shrink-0">
                <div class="bg-white rounded-xl shadow-sm p-6 sticky top-24">
                    <h2 class="font-bold text-gray-800 text-lg mb-4">Ringkasan Pesanan</h2>

                    <ul class="space-y-3 mb-4 max-h-60 overflow-y-auto">
                        @foreach($cart->items as $item)
                            <li class="flex gap-3 items-center">
                                <div class="w-12 h-12 bg-gray-100 rounded-lg overflow-hidden shrink-0 flex items-center justify-center">
                                    @if($item->product->thumbnail)
                                        <img src="{{ Storage::url($item->product->thumbnail) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="text-xl">📱</span>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-800 line-clamp-1">{{ $item->product->name }}</p>
                                    <p class="text-xs text-gray-500">×{{ $item->quantity }}</p>
                                </div>
                                <p class="text-sm font-semibold shrink-0">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                            </li>
                        @endforeach
                    </ul>

                    <div class="border-t pt-4 space-y-2 text-sm">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal ({{ $cart->total_items }} item)</span>
                            <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Ongkos Kirim</span>
                            <span>Rp {{ number_format($shippingCost, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="border-t mt-4 pt-4 flex justify-between font-bold text-lg">
                        <span>Total</span>
                        <span class="text-blue-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    <button type="submit"
                            class="mt-6 w-full py-3 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 active:bg-blue-800 transition text-lg">
                        Buat Pesanan
                    </button>

                    <p class="text-xs text-gray-400 text-center mt-3">Dengan menekan tombol di atas, Anda menyetujui syarat & ketentuan kami.</p>
                </div>
            </div>

        </div>
    </form>
</div>
@endsection
