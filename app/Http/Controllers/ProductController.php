<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = \App\Models\Product::withCount('views')->get();
        return view('dashboard', compact('products'));
    }
}
