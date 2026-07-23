<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::with('category')->active();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('brand', 'like', '%'.$request->search.'%')
                    ->orWhere('description', 'like', '%'.$request->search.'%');
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('brand')) {
            $query->where('brand', $request->brand);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        if ($request->boolean('in_stock')) {
            $query->inStock();
        }

        $sortOptions = [
            'latest' => ['column' => 'created_at', 'direction' => 'desc'],
            'price_asc' => ['column' => 'price', 'direction' => 'asc'],
            'price_desc' => ['column' => 'price', 'direction' => 'desc'],
            'name_asc' => ['column' => 'name', 'direction' => 'asc'],
        ];

        $sort = $request->get('sort', 'latest');
        $sortOption = $sortOptions[$sort] ?? $sortOptions['latest'];
        $query->orderBy($sortOption['column'], $sortOption['direction']);

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::where('is_active', true)
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('name')
            ->get();

        $brands = Product::active()->distinct()->orderBy('brand')->pluck('brand')->filter();

        $activeCategory = $request->filled('category')
            ? Category::where('slug', $request->category)->first()
            : null;

        return view('catalog.index', compact(
            'products',
            'categories',
            'brands',
            'activeCategory',
            'sort',
        ));
    }

    public function show(Product $product): View
    {
        abort_if(! $product->is_active, 404);

        $product->load('category', 'images');

        $relatedProducts = Product::with('category')
            ->active()
            ->inStock()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('catalog.show', compact('product', 'relatedProducts'));
    }
}
