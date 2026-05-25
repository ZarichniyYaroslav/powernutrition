<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $featured = Product::where('featured', true)->where('in_stock', true)->take(4)->get();

        return view('home', [
            'categories' => $categories,
            'featured' => $featured,
        ]);
    }
}
