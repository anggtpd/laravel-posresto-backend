<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // index
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->when($request->search, fn ($query, $search) =>
                $query->where('name', 'like', "%{$search}%")
            )
            ->paginate(5);

        return view('pages.product.index', compact('products'));
    }

    // create
    public function create()
    {
        $categories = Category::all();
        return view('pages.product.create', compact('categories'));
    }

    // store
    public function store(Request $request)
    {
        $validated = $this->validateData($request);

        // checkbox handling
        $validated['is_available'] = $request->has('is_available');
        $validated['is_favorite'] = $request->has('is_favorite');

        // create product
        $product = Product::create($validated);

        // upload image
        if ($request->hasFile('image')) {
            $filename = $product->id . '.' . $request->file('image')->getClientOriginalExtension();

            $request->file('image')->storeAs('products', $filename, 'public');

            $product->update([
                'image' => 'products/' . $filename
            ]);
        }

        return redirect()
            ->route('product.index')
            ->with('success', 'Product created successfully.');
    }

    // edit
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('pages.product.edit', compact('product', 'categories'));
    }

    // update
    public function update(Request $request, Product $product)
    {
        $validated = $this->validateData($request);

        // checkbox handling
        $validated['is_available'] = $request->has('is_available');
        $validated['is_favorite'] = $request->has('is_favorite');

        // update image (optional)
        if ($request->hasFile('image')) {
            // delete old image
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $filename = $product->id . '.' . $request->file('image')->getClientOriginalExtension();

            $request->file('image')->storeAs('products', $filename, 'public');

            $validated['image'] = 'products/' . $filename;
        }

        $product->update($validated);

        return redirect()
            ->route('product.index')
            ->with('success', 'Product updated successfully.');
    }

    // destroy
    public function destroy(Product $product)
    {
        // delete image
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('product.index')
            ->with('success', 'Product deleted successfully.');
    }

    // validation
    private function validateData(Request $request)
    {
        return $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable|max:500',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:2048', // ✅ fixed
        ]);
    }
}
