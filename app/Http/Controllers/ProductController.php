<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        // Mengambil semua produk beserta relasi kategorinya
        $products = Product::with('category')->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        // Mengambil semua data kategori untuk ditampilkan di dropdown <select>
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // Validasi input (wajib ada agar pesan error muncul saat form dikosongkan)
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'description' => 'nullable|string',
        ], [
            'category_id.required' => 'Kategori produk wajib dipilih.',
            'name.required'        => 'Nama produk tidak boleh kosong.',
            'price.required'       => 'Harga produk wajib diisi.',
            'stock.required'       => 'Stok produk wajib diisi.',
        ]);

        Product::create($request->all());

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        // Mengirim data produk yang akan diedit DAN seluruh daftar kategori
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'description' => 'nullable|string',
        ], [
            'category_id.required' => 'Kategori produk wajib dipilih.',
            'name.required'        => 'Nama produk tidak boleh kosong.',
            'price.required'       => 'Harga produk wajib diisi.',
            'stock.required'       => 'Stok produk wajib diisi.',
        ]);

        $product->update($request->all());

        return redirect()->route('products.index')
                         ->with('success', 'Data produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil dihapus!');
    }
}