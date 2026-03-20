<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index()
    {
        $products = Product::with('category')->latest()->paginate(10);
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'     => 'required|exists:categories,id',
            'name'            => 'required|string|max:255',
            'sku'             => 'required|string|max:100|unique:products,sku',
            'description'     => 'nullable|string|max:1000',
            'price'           => 'required|numeric|min:0',
            'quantity'        => 'required|integer|min:0',
            'low_stock_alert' => 'required|integer|min:1',
            'status'          => 'required|in:active,inactive',
        ],[
            'category_id.required' => 'Please select a category.',
            'name.required'        => 'Product name is required.',
            'sku.unique'           => 'This SKU already exists.',
            'price.required'       => 'Price is required.',
        ]);
        Product::create($validated);
        return redirect()->route('products.index')->with('success','Product added successfully!');
    }

    public function show(Product $product)
    {
        $product->load('category');
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product','categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id'     => 'required|exists:categories,id',
            'name'            => 'required|string|max:255',
            'sku'             => 'required|string|max:100|unique:products,sku,'.$product->id,
            'description'     => 'nullable|string|max:1000',
            'price'           => 'required|numeric|min:0',
            'quantity'        => 'required|integer|min:0',
            'low_stock_alert' => 'required|integer|min:1',
            'status'          => 'required|in:active,inactive',
        ]);
        $product->update($validated);
        return redirect()->route('products.index')->with('success','Product updated successfully!');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success','Product deleted successfully!');
    }
}
