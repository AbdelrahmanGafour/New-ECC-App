<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductsController extends Controller
{

    public function index()
    {
        $products = Product::with('user')->paginate(5);

        return view('front.products', compact('products'));
    }

}