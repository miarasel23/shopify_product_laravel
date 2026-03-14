<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductView;
use App\Models\ProductPurchase;

class ApiProductController extends Controller
{
    public function index()
    {
        $products = \App\Models\Product::withCount('views')->where('status', 'active')->get();
        return response()->json([
            'status'=>true,
            'message'=>'Products retrieved successfully',
            'data'=>$products
        ]
        );
    }



public function productView(Request $request)
{
    $validated = $request->validate([
        'product_id' => 'required|exists:products,id',
    ]);

    // Find product
    $product = Product::findOrFail($validated['product_id']);

    // Record view


    $productView = new ProductView();
    $productView->product_id = $product->id;
    $productView->save();

    // Get active products with view count
    $products = Product::withCount('views')
                ->where('status', 'active')->where('id', $product->id)
                ->first();

    return response()->json([
        'status' => true,
        'message' => 'Product view recorded successfully',
        'data' => $products
    ], 200);
}

public function productStats($id)
{
    $product = Product::withCount('views_today', 'purchases_today')->where('id', $id)->where('status', 'active')->firstOrFail();

    return response()->json([
        'status' => true,
        'message' => 'Product stats retrieved successfully',
        'data' => $product
    ], 200);
}

}
