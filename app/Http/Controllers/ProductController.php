<?php

namespace App\Http\Controllers;

use App\Models\Product;
use GuzzleHttp\Handler\Proxy;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index()
{
    // Mengganti Product::all() dengan array kosong sementara
    $products = Product::all();

    return Inertia::render('Products/Index', compact('products'));
}
    public function create()
    {
        // Logic to show the product creation form
        return Inertia::render('Products/Create');
    }

    public function store(Request $request)
    {
        // Logic to store the new product
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
        ]);

        Product::create($request->all());

        return redirect()->route('products.index')->with('message', 'Product created successfully.');
    }

    public function destroy(Product $product)
    {
        // Logic to delete the product
        $product->delete();

        return redirect()->route('products.index')->with('message', 'Product deleted successfully.');
    } 

    public function edit(Product $product)
    {
        // Logic to show the product edit form
        return Inertia::render('Products/Edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        // Logic to update the product
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
        ]);

        $product->update([
            'name' => $request->input('name'),
            'price' => $request->input('price'),
            'description' => $request->input('description'),
        ]);

        return redirect()->route('products.index')->with('message', 'Product updated successfully.');
    }
}
