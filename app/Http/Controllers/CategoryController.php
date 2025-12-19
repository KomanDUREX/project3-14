<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    // список усіх категорій
    public function index()
    {
        $categories = Category::all();

        return view('categories.index', compact('categories'));
    }

    // перегляд однієї категорії та її товарів
    public function show($id)
    {
        $category = Category::with('products')->findOrFail($id);

        return view('categories.show', compact('category'));
    }
}
