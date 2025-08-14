<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('user')->paginate(5);
        return view("front.admin.products.index", ['products' => $products]);
    }




    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

    }
    public function edit($id)
    {
        dd($id);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $admin_product)
    {
        $admin_product->delete();
        return back()->withSuccess('Product deleted successfully');

    }
}
