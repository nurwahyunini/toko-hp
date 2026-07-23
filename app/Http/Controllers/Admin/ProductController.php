<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('sku', 'like', '%'.$request->search.'%')
                    ->orWhere('brand', 'like', '%'.$request->search.'%');
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $products = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'stock' => 'required|integer|min:0',
            'sku' => 'nullable|string|max:100|unique:products,sku',
            'condition' => 'required|in:new,used,refurbished',
            'spec_keys' => 'nullable|array',
            'spec_values' => 'nullable|array',
        ]);

        // Validate thumbnail only if one was actually uploaded
        if ($request->hasFile('thumbnail') && $request->file('thumbnail')->isValid()) {
            $request->validate([
                'thumbnail' => 'file|image|mimes:jpeg,png,jpg,webp|max:2048',
            ]);
        }

        // Validate each gallery image only if valid files exist
        $validImages = collect($request->file('images', []))->filter(
            fn ($f) => $f && $f->isValid()
        );

        foreach ($validImages as $image) {
            if (! in_array($image->getMimeType(), ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'])) {
                return back()->withErrors(['images' => 'Semua foto galeri harus berformat JPG, PNG, atau WEBP.'])->withInput();
            }
            if ($image->getSize() > 2048 * 1024) {
                return back()->withErrors(['images' => 'Ukuran setiap foto galeri maksimal 2MB.'])->withInput();
            }
        }

        $data = $request->only([
            'category_id', 'name', 'brand', 'description',
            'price', 'discount_price', 'stock', 'sku', 'condition',
        ]);

        $data['slug'] = Str::slug($request->name).'-'.Str::random(6);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['is_featured'] = $request->boolean('is_featured', false);
        $data['specifications'] = $this->buildSpecifications(
            $request->input('spec_keys', []),
            $request->input('spec_values', [])
        );

        if ($request->hasFile('thumbnail') && $request->file('thumbnail')->isValid()) {
            $data['thumbnail'] = $request->file('thumbnail')->store('products', 'public');
        }

        $product = Product::create($data);

        foreach ($validImages as $index => $image) {
            $product->images()->create([
                'image' => $image->store('products', 'public'),
                'is_primary' => $index === 0,
                'sort_order' => $index,
            ]);
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Product $product): View
    {
        $product->load('category', 'images');

        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product): View
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $product->load('images');

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'stock' => 'required|integer|min:0',
            'sku' => 'nullable|string|max:100|unique:products,sku,'.$product->id,
            'condition' => 'required|in:new,used,refurbished',
            'spec_keys' => 'nullable|array',
            'spec_values' => 'nullable|array',
        ]);

        // Validate thumbnail only if one was actually uploaded
        if ($request->hasFile('thumbnail') && $request->file('thumbnail')->isValid()) {
            $request->validate([
                'thumbnail' => 'file|image|mimes:jpeg,png,jpg,webp|max:2048',
            ]);
        }

        // Validate each gallery image only if valid files exist
        $validImages = collect($request->file('images', []))->filter(
            fn ($f) => $f && $f->isValid()
        );

        foreach ($validImages as $image) {
            if (! in_array($image->getMimeType(), ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'])) {
                return back()->withErrors(['images' => 'Semua foto galeri harus berformat JPG, PNG, atau WEBP.'])->withInput();
            }
            if ($image->getSize() > 2048 * 1024) {
                return back()->withErrors(['images' => 'Ukuran setiap foto galeri maksimal 2MB.'])->withInput();
            }
        }

        $data = $request->only([
            'category_id', 'name', 'brand', 'description',
            'price', 'discount_price', 'stock', 'sku', 'condition',
        ]);

        $data['slug'] = Str::slug($request->name).'-'.Str::random(6);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['is_featured'] = $request->boolean('is_featured', false);
        $data['specifications'] = $this->buildSpecifications(
            $request->input('spec_keys', []),
            $request->input('spec_values', [])
        );

        if ($request->hasFile('thumbnail') && $request->file('thumbnail')->isValid()) {
            if ($product->thumbnail) {
                Storage::disk('public')->delete($product->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('products', 'public');
        }

        $product->update($data);

        $existingCount = $product->images()->count();
        foreach ($validImages as $index => $image) {
            $product->images()->create([
                'image' => $image->store('products', 'public'),
                'is_primary' => false,
                'sort_order' => $existingCount + $index,
            ]);
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->thumbnail) {
            Storage::disk('public')->delete($product->thumbnail);
        }

        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    public function destroyImage(Product $product, int $imageId): RedirectResponse
    {
        $image = $product->images()->findOrFail($imageId);

        Storage::disk('public')->delete($image->image);
        $image->delete();

        return back()->with('success', 'Gambar berhasil dihapus.');
    }

    public function removeThumbnail(Product $product): RedirectResponse
    {
        if ($product->thumbnail) {
            Storage::disk('public')->delete($product->thumbnail);
            $product->update(['thumbnail' => null]);
        }

        return back()->with('success', 'Thumbnail berhasil dihapus.');
    }

    /**
     * Build specifications array from parallel key/value arrays.
     *
     * @param  array<string>  $keys
     * @param  array<string>  $values
     * @return array<string, string>|null
     */
    private function buildSpecifications(array $keys, array $values): ?array
    {
        $specifications = [];

        foreach ($keys as $index => $key) {
            if (filled($key) && isset($values[$index]) && filled($values[$index])) {
                $specifications[$key] = $values[$index];
            }
        }

        return ! empty($specifications) ? $specifications : null;
    }
}
