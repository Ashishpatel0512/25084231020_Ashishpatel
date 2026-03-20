<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index()
    {
        $categories = Category::withCount('products')->latest()->paginate(10);
        return view('categories.index', compact('categories'));
    }

    public function create() { return view('categories.create'); }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string|max:500',
        ],[
            'name.required' => 'Category name is required.',
            'name.unique'   => 'This category already exists.',
        ]);
        Category::create($validated);
        return redirect()->route('categories.index')->with('success','Category added successfully!');
    }

    public function edit(Category $category) { return view('categories.edit', compact('category')); }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255|unique:categories,name,'.$category->id,
            'description' => 'nullable|string|max:500',
        ]);
        $category->update($validated);
        return redirect()->route('categories.index')->with('success','Category updated successfully!');
    }

    public function destroy(Category $category)
    {
        if($category->products()->count() > 0){
            return redirect()->route('categories.index')->with('error','Cannot delete! This category has products.');
        }
        $category->delete();
        return redirect()->route('categories.index')->with('success','Category deleted successfully!');
    }
}
