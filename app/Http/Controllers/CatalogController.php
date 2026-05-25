<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()->with('category');

        // Фільтр за категорією
        if ($request->filled('category')) {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        // Фільтр за ціною
        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }
        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        // Фільтр за брендом
        if ($request->filled('brand')) {
            $query->whereIn('brand', (array) $request->brand);
        }

        // Тільки в наявності
        if ($request->boolean('in_stock')) {
            $query->where('in_stock', true);
        }

        // Тільки зі знижкою
        if ($request->boolean('on_sale')) {
            $query->whereNotNull('old_price');
        }

        // Сортування
        switch ($request->sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'rating_desc':
                $query->orderBy('rating', 'desc');
                break;
            default:
                $query->orderBy('featured', 'desc')->orderBy('id', 'asc');
        }

        $products = $query->get();
        $categories = Category::all();
        $brands = Product::distinct()->pluck('brand');

        $currentCategory = $request->filled('category')
            ? Category::where('slug', $request->category)->first()
            : null;

        return view('catalog.index', [
            'products' => $products,
            'categories' => $categories,
            'brands' => $brands,
            'currentCategory' => $currentCategory,
        ]);
    }

    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);
        $similar = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('catalog.show', [
            'product' => $product,
            'similar' => $similar,
        ]);
    }
}
