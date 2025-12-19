<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    // перегляд одного товару
    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);

        return view('products.show', compact('product'));
    }
}
