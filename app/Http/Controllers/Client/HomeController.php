<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::where('featured', true)
            ->orWhere('bestseller', true)
            ->limit(8)
            ->get();
        
        if ($featuredProducts->isEmpty()) {
            $featuredProducts = Product::limit(8)->get();
        }

        $latestProducts = Product::where('bestseller', true)
            ->limit(8)
            ->get();
        
        if ($latestProducts->isEmpty()) {
            $latestProducts = Product::limit(8)->get();
        }

        $categories = Category::all();
        $productCount = Product::count();
        $categoryCount = Category::count();

        return view('client.home', compact(
            'featuredProducts',
            'latestProducts',
            'categories',
            'productCount',
            'categoryCount'
        ));
    }
}
