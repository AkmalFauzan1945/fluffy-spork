<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = \App\Models\Product::with('kategori')->get();
        return view('product.index', compact('products'));
    }

    public function create()
    {
        $kategori = \App\Models\Kategori::all();
        return view('product.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        Product::create([
            'kode_produk' => $request->input('kode_produk'),
            'nama_produk' => $request->input('nama_produk'),
            'id_kategori' => $request->input('id_kategori'), 
            'stok'        => $request->input('stok'),
            'harga'       => $request->input('harga'),
        ]);
    
        return redirect()->route('product.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $product = \App\Models\Product::findOrFail($id);
        $kategori = \App\Models\Kategori::all();
    
        return view('product.edit', compact('product', 'kategori'));
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->route('product.index')->with('success', 'Produk berhasil dihapus!');
    }

    public function update(Request $request, $id)

    
{

    $request->validate([
        'kode_produk' => 'required',
        'nama_produk' => 'required',
        'id_kategori' => 'required',
        'harga'       => 'required|numeric',
        'stok'        => 'required|integer',
    ]);

    $product = \App\Models\Product::findOrFail($id);
    $product->update([
        'kode_produk' => $request->kode_produk,
        'nama_produk' => $request->nama_produk,
        'id_kategori' => $request->id_kategori,
        'harga'       => $request->harga,
        'stok'        => $request->stok,
    ]);

    return redirect()->route('product.index')->with('success', 'Produk berhasil diubah!');
}
}