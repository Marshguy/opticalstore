<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomepageController extends Controller
{
     public function index()
    {
        // Get active categories with products count
        $categories = Category::active()
            ->withCount('products')
            ->having('products_count', '>', 0)
            ->orderBy('products_count', 'desc')
            ->take(4)
            ->get();

        // Get featured products (optional)
        $featuredProducts = Product::where('is_featured', true)
            ->with(['category', 'subcategory'])
            ->take(8)
            ->get();

        return view('home', compact('categories', 'featuredProducts'));
    }   
}
