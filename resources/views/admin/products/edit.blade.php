<x-admin-layout title="Edit Produk">

    <div class="mb-6 flex items-center gap-3">
        <a href="{{ route('admin.products.index') }}" class="text-gray-500 hover:text-gray-700 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-800">Edit Produk</h1>
    </div>

    @if($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
            <p class="font-medium text-red-700 mb-1">Mohon perbaiki kesalahan berikut:</p>
            <ul class="list-disc list-inside text-sm text-red-600 space-y-0.5">
                @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Main Info --}}
            <div class="lg:col-span-2 space-y-6">

                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="font-bold text-gray-800 mb-4">Informasi Produk</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-400 @enderror" />
                            @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                                <select name="category_id" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Brand</label>
                                <input type="text" name="brand" value="{{ old('brand', $product->brand) }}"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                            <textarea name="description" rows="5"
                                      class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('description', $product->description) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="font-bold text-gray-800 mb-4">Harga & Stok</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Harga Normal (Rp) <span class="text-red-500">*</span></label>
                            <input type="number" name="price" value="{{ old('price', $product->price) }}" min="0" step="100"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('price') border-red-400 @enderror" />
                            @error('price') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Harga Diskon (Rp)</label>
                            <input type="number" name="discount_price" value="{{ old('discount_price', $product->discount_price) }}" min="0" step="100"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('discount_price') border-red-400 @enderror" />
                            @error('discount_price') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Stok <span class="text-red-500">*</span></label>
                            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('stock') border-red-400 @enderror" />
                            @error('stock') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">SKU</label>
                            <input type="text" name="sku" value="{{ old('sku', $product->sku) }}"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('sku') border-red-400 @enderror" />
                            @error('sku') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi <span class="text-red-500">*</span></label>
                            <select name="condition" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="new"         {{ old('condition', $product->condition) === 'new'         ? 'selected' : '' }}>Baru</option>
                                <option value="used"        {{ old('condition', $product->condition) === 'used'         ? 'selected' : '' }}>Bekas</option>
                                <option value="refurbished" {{ old('condition', $product->condition) === 'refurbished'   ? 'selected' : '' }}>Refurbished</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Specifications --}}
                @php $existingSpecs = $product->specifications ?? []; @endphp
                <div class="bg-white rounded-xl shadow-sm p-6"
                     x-data="{ specs: {{ count($existingSpecs) > 0 ? json_encode(collect($existingSpecs)->map(fn($v,$k) => ['key'=>$k,'value'=>$v])->values()) : '[{key:\'\',value:\'\'}]' }} }">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="font-bold text-gray-800">Spesifikasi</h2>
                        <button type="button" @click="specs.push({ key: '', value: '' })"
                                class="text-sm text-blue-600 hover:text-blue-700 font-medium flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Tambah Baris
                        </button>
                    </div>
                    <div class="space-y-2">
                        <template x-for="(spec, index) in specs" :key="index">
                            <div class="flex gap-2 items-center">
                                <input type="text" :name="`spec_keys[${index}]`" x-model="spec.key"
                                       placeholder="Contoh: RAM"
                                       class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                                <input type="text" :name="`spec_values[${index}]`" x-model="spec.value"
                                       placeholder="Contoh: 8 GB"
                                       class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                                <button type="button" @click="specs.splice(index, 1)" x-show="specs.length > 1"
                                        class="text-red-400 hover:text-red-600 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">

                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="font-bold text-gray-800 mb-4">Status</h2>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <input type="hidden" name="is_active" value="0" />
                            <input type="checkbox" name="is_active" value="1" id="is_active"
                                   {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                                   class="w-4 h-4 text-blue-600 rounded focus:ring-blue-500" />
                            <label for="is_active" class="text-sm font-medium text-gray-700">Produk Aktif</label>
                        </div>
                        <div class="flex items-center gap-3">
                            <input type="hidden" name="is_featured" value="0" />
                            <input type="checkbox" name="is_featured" value="1" id="is_featured"
                                   {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}
                                   class="w-4 h-4 text-blue-600 rounded focus:ring-blue-500" />
                            <label for="is_featured" class="text-sm font-medium text-gray-700">Produk Unggulan</label>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="font-bold text-gray-800 mb-3">Thumbnail</h2>

                    {{-- Current thumbnail --}}
                    @if($product->thumbnail)
                        <div x-data="{ showNew: false }">
                            <div x-show="!showNew" class="space-y-3">
                                <img src="{{ Storage::url($product->thumbnail) }}" alt="{{ $product->name }}"
                                     class="w-full aspect-square object-cover rounded-lg border">
                                <div class="flex gap-2">
                                    <button type="button" @click="showNew = true"
                                            class="flex-1 py-2 text-sm bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition font-medium">
                                        Ganti Foto
                                    </button>
                                    <form method="POST" action="{{ route('admin.products.thumbnail.destroy', $product) }}"
                                          onsubmit="return confirm('Hapus thumbnail?')" class="flex-1">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="w-full py-2 text-sm bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition font-medium">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div x-show="showNew" class="space-y-2" x-cloak>
                                <div x-data="{ preview: null }">
                                    <label class="block cursor-pointer">
                                        <div class="w-full aspect-square bg-gray-100 rounded-lg flex items-center justify-center border-2 border-dashed border-blue-300 hover:border-blue-500 transition overflow-hidden">
                                            <img x-show="preview" :src="preview" class="w-full h-full object-cover" x-cloak />
                                            <div x-show="!preview" class="text-center p-4">
                                                <svg class="w-10 h-10 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                <p class="text-xs text-gray-500">Klik untuk pilih foto baru</p>
                                            </div>
                                        </div>
                                        <input type="file" name="thumbnail" accept="image/jpeg,image/png,image/jpg,image/webp"
                                               class="hidden" @change="preview = URL.createObjectURL($event.target.files[0])" />
                                    </label>
                                </div>
                                <button type="button" @click="showNew = false"
                                        class="w-full py-2 text-sm border border-gray-300 text-gray-600 rounded-lg hover:bg-gray-50 transition">
                                    Batal
                                </button>
                            </div>
                        </div>
                    @else
                        {{-- No thumbnail: upload picker --}}
                        <div x-data="{ preview: null }">
                            <label class="block cursor-pointer">
                                <div class="w-full aspect-square bg-gray-100 rounded-lg flex items-center justify-center border-2 border-dashed border-gray-300 hover:border-blue-400 transition overflow-hidden">
                                    <img x-show="preview" :src="preview" class="w-full h-full object-cover" x-cloak />
                                    <div x-show="!preview" class="text-center p-4">
                                        <svg class="w-10 h-10 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <p class="text-xs text-gray-500">Klik untuk upload thumbnail</p>
                                        <p class="text-xs text-gray-400 mt-1">JPG, PNG, WEBP (maks 2MB)</p>
                                    </div>
                                </div>
                                <input type="file" name="thumbnail" accept="image/jpeg,image/png,image/jpg,image/webp"
                                       class="hidden" @change="preview = URL.createObjectURL($event.target.files[0])" />
                            </label>
                            @error('thumbnail') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                    @endif
                </div>

                {{-- Additional Images --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="font-bold text-gray-800 mb-3">Galeri Foto</h2>

                    {{-- Existing images --}}
                    @if($product->images->isNotEmpty())
                        <div class="grid grid-cols-3 gap-2 mb-4">
                            @foreach($product->images as $img)
                                <div class="relative group aspect-square">
                                    <img src="{{ Storage::url($img->image) }}" alt="Foto produk"
                                         class="w-full h-full object-cover rounded-lg border">
                                    <form method="POST"
                                          action="{{ route('admin.products.images.destroy', [$product, $img->id]) }}"
                                          onsubmit="return confirm('Hapus foto ini?')"
                                          class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition bg-black/40 rounded-lg">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="w-8 h-8 bg-red-500 text-white rounded-full flex items-center justify-center hover:bg-red-600 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Upload new images --}}
                    <label class="flex items-center gap-2 px-4 py-3 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-400 transition cursor-pointer"
                           x-data="{ count: 0 }">
                        <svg class="w-5 h-5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span class="text-sm text-gray-500" x-text="count > 0 ? count + ' foto dipilih' : 'Tambah foto galeri'"></span>
                        <input type="file" name="images[]" accept="image/jpeg,image/png,image/jpg,image/webp"
                               multiple class="hidden" @change="count = $event.target.files.length" />
                    </label>
                    <p class="text-xs text-gray-400 mt-1">Bisa pilih beberapa foto sekaligus</p>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6">
                    <button type="submit" class="w-full py-3 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 transition">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="block w-full text-center mt-3 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition text-sm">
                        Batal
                    </a>
                </div>
            </div>
        </div>
    </form>

</x-admin-layout>
