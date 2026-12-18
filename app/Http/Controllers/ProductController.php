<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    // Menampilkan semua data buku
    public function index()
    {
        $products = Product::with('category')->get();
        $categories = Category::orderBy('nama_kategori')->get();

        return view('products.index', compact('products', 'categories'));
    }

    // Menampilkan halaman tambah buku
    public function create()
    {
        $categories = Category::orderBy('nama_kategori')->get();

        return view('products.create', compact('categories'));
    }

    // Menyimpan data buku baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_buku' => 'required|string|max:255',
            'nama_penulis' => 'required|string|max:255',
            'tahun_terbit' => 'required|numeric',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'deskripsi' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        Product::create($request->only([
            'nama_buku',
            'nama_penulis',
            'tahun_terbit',
            'harga',
            'stok',
            'deskripsi',
            'category_id',
        ]));

        return redirect()->route('product.index')
            ->with('success', 'Buku berhasil ditambahkan');
    }

    // Menampilkan detail buku
    public function show(string $id)
    {
        $product = Product::with('category')->findOrFail($id);

        return view('products.show', compact('product'));
    }

    // Menampilkan halaman edit buku
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::orderBy('nama_kategori')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    // Memperbarui data buku
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_buku' => 'required|string|max:255',
            'nama_penulis' => 'required|string|max:255',
            'tahun_terbit' => 'required|numeric',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'deskripsi' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $product = Product::findOrFail($id);

        $product->update($request->only([
            'nama_buku',
            'nama_penulis',
            'tahun_terbit',
            'harga',
            'stok',
            'deskripsi',
            'category_id',
        ]));

        return redirect()->route('product.index')
            ->with('success', 'Data buku berhasil diperbarui');
    }

    // Menghapus data buku
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        $product->delete();

        return redirect()->route('product.index')
            ->with('success', 'Buku berhasil dihapus');
    }
}
