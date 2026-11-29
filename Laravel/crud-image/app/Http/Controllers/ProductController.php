<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use PhpParser\Node\Stmt\TryCatch;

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
    /**
 * Show the form for editing the specified resource.
 */
public function edit(string $id)
{
    try {
        $product = Product::findOrFail($id);

        return view('crud.edit', compact('product'));
    } catch (\Exception $e) {
        return redirect()->back()->with('error', $e->getMessage());
    }
}

/**
 * Update the specified resource in storage.
 */
public function update(Request $request, string $id)
{
    $request->validate([
        'name' => 'required|string|min:3',
        'price' => 'required|numeric|min:1',
        'stock' => 'required|integer|min:1',
        'image' => 'nullable|image',
        'description' => 'nullable|string',
    ]);

    try {
        $product = Product::findOrFail($id);

        $name = $request->input('name');
        $price = $request->input('price');
        $stock = $request->input('stock');
        $description = $request->input('description');

        if ($request->hasFile('image')) {

            $oldimage = $product->image;

            if ($oldimage) {
                Storage::disk('public')->delete($oldimage);
            }

            $image_path = $request->file('image')->store('uploads', 'public');

            $product->update([
                'name' => $name,
                'price' => $price,
                'stock' => $stock,
                'image' => $image_path,
                'description' => $description
            ]);

            return redirect()->route('index')->with('success', 'Product Updated Successfully.');

        } else {
            $product->update([
                'name' => $name,
                'price' => $price,
                'stock' => $stock,
                'description' => $description
            ]);

            return redirect()->route('index')->with('success', 'Product Updated Successfully.');
        }

    } catch (\Exception $e) {
        return redirect()->back()->with('error', $e->getMessage());
    }
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Try{
            $product = Product::findOrFail($id);
            if($product->image){
                Storage::disk('public')->delete($product->image);
            }
            $product->delete();
            return redirect()->route('index')->with('success', 'Product Deleted Successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
