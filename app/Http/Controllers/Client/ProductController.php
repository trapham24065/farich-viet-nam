<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{

    public function index()
    {
        $products = Product::where('is_active', true)->orderBy('sort_order', 'asc')->get();
        return view('client.products.index', compact('products'));
    }

    public function detail($slug)
    {
        $product = Product::where('slug', $slug)->where('is_active', true)->firstOrFail();

        $sidebar_products = Product::where('is_active', true)->orderBy('sort_order', 'asc')->get();

        return view('client.products.detail', compact('product', 'sidebar_products'));
    }

}
