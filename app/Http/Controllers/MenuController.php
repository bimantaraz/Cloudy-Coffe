<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        // Ambil semua produk yang tersedia, urutkan berdasarkan featured dan nama
        $products = Product::where('is_available', true)
            ->orderBy('is_featured', 'desc')
            ->orderBy('name', 'asc')
            ->get();

        // Group products by category
        $productsByCategory = $products->groupBy('category');

        return view('menu', compact('products', 'productsByCategory'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('menu.show', compact('product'));
    }
}
