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
        try {
            $products = Product::orderBy("id", "desc")->get();

            if (!$products) {
                return response()->json([
                    "status" => false,
                    "message" => "Product Not Found",
                ], 404);
            }

            return response()->json([
                "status" => true,
                "message" => "Get Product Successfully.",
                'data' => $products
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $product = Product::findOrFail($id);

            if (!$product) {
                return response()->json([
                    "status" => false,
                    "message" => "Product Not Found",
                ], 404);
            }

            return response()->json([
                "status" => true,
                "message" => "Get Product Successfully.",
                'data' => $product
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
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
