<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::orderBy('id', 'desc')->get();
        return view('crud.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    return view('crud.create');
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|min:3',
        'price' => 'required|numeric|min:1',
        'stock' => 'required|numeric|min:1',
        'image' => 'required',
        'description' => 'nullable',
    ]);

    try {
        $name = $request->input('name');
        $price = $request->input('price');
        $stock = $request->input('stock');
        $description = $request->input('description');

        $image_path = $request->file('image')->store('uploads', 'public');

        $product = Product::create([
            'name' => $name,
            'price' => $price,
            'stock' => $stock,
            'image' => $image_path,
            'description' => $description,
        ]);

        if ($product) {
            return redirect()->route('index')->with('success', 'Product Created Successfully');
        }

    } catch (\Exception $e) {
        return redirect()->back()->with('error', $e->getMessage());
    }
}

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        //
    }
}
