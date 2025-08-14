<?php

namespace App\Http\Controllers;

use App\Models\Product;


class ShowProduct extends Controller
{

    public function index($id)
    {

        $product = Product::findOrFail($id);

        $SomeProducts = Product::take(3)->get();
        return view('front.product', ['oneProduct' => $product, 'RelatedProducts' => $SomeProducts]);


    }
}