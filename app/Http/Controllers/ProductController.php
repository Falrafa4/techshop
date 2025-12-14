<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // query join table
        $products = Product::with('category')->get();
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|min:3|max:255',
            'description' => 'required|string',
            'price' => 'required|decimal:0,2',
            'stock' => 'required|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        try {
            if ($request->hasFile('image')) {
                $validated['image'] = $request->file('image')->store('product_images', 'public');
            }

            Product::create($validated);

            return redirect()->route('products.index')->with('success', 'Sukses menambahkan data produk.');
        } catch (\Exception $e) {
            Log::error('Gagal menambahkan data produk: ' . $e->getMessage());
            return redirect()->route('products.index')->with('error', 'Gagal menambahkan data produk. Harap coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|min:3|max:255',
            'description' => 'required|string',
            'price' => 'required|decimal:0,2',
            'stock' => 'required|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $product = Product::findOrFail($id);

        try {
            if ($request->hasFile('image')) {
                // hapus gambar sebelumnya jika ada
                if ($product->image) {
                    Storage::disk('public')->delete($product->image);
                }
                $validated['image'] = $request->file('image')->store('product_images', 'public');
            }

            $product->update($validated);

            return redirect()->route('products.index')->with('success', 'Sukses mengubah data produk.');
        } catch (\Exception $e) {
            Log::error('Gagal mengubah data produk: ' . $e->getMessage());
            return redirect()->route('products.index')->with('error', 'Gagal mengubah data produk. Harap coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        try {
            // Hapus gambar kalau ada
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $product->delete();

            return redirect()->route('products.index')->with('success', 'Sukses menghapus data produk.');
        } catch (\Exception $e) {
            Log::error('Gagal menghapus data produk: ' . $e->getMessage());
            return redirect()->route('products.index')->with('error', 'Gagal menghapus data produk. Harap coba lagi.');
        }
    }

    public function home(Request $request) {
        try {
            $search = $request->input('search');
            $products = Product::when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%");
            })->get();

            return view('index', compact('products', 'search'));
        } catch (\Exception $e) {
            Log::error('Failed to load welcome page: ' . $e->getMessage());
            return redirect()->route('products.index')->with('error', 'Failed to load products. Please try again.');
        }
    }

    public function showPublic(string $id)
    {
        $product = Product::findOrFail($id);
        return view('products.showPublic', compact('product'));
    }
}
