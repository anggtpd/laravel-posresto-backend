<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    // index
    public function index(Request $request)
    {
        $categories = Category::with('products')
            ->when($request->search, fn ($query, $search) =>
                $query->where('name', 'like', "%{$search}%")
            )
            ->paginate(5);

        return view('pages.category.index', compact('categories'));
    }

    // create
    public function create()
    {
        $categories = Category::all();
        return view('pages.category.create', compact('categories'));
    }

    // store
    public function store(Request $request)
    {
        $validated = $this->validateData($request);

        // create category
        $category = Category::create($validated);

        // upload image
        // if ($request->hasFile('image')) {
        //     $filename = $category->id . '.' . $request->file('image')->getClientOriginalExtension();

        //     $request->file('image')->storeAs('categories', $filename, 'public');

        //     $category->update([
        //         'image' => 'categories/' . $filename
        //     ]);
        // }

        return redirect()
            ->route('category.index')
            ->with('success', 'Category created successfully.');
    }

    // edit
    public function edit(Category $category)
    {
        return view('pages.category.edit', compact('category'));
    }

    // update
    public function update(Request $request, Category $category)
    {
        $validated = $this->validateData($request);

        $category->update($validated);

        return redirect()
            ->route('category.index')
            ->with('success', 'Category updated successfully.');
    }

    // destroy
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()
            ->route('category.index')
            ->with('success', 'Category deleted successfully.');
    }

    // validation
    private function validateData(Request $request)
    {
        return $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable|max:500',
        ]);
    }

}
