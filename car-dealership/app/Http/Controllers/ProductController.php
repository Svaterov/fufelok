<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }

    public function cars()
    {
        $cars = Product::where('type', 'car')->get();
        return view('products.cars', compact('cars'));
    }

    public function motorcycles()
    {
        $motorcycles = Product::where('type', 'motorcycle')->get();
        return view('products.motorcycles', compact('motorcycles'));
    }
}