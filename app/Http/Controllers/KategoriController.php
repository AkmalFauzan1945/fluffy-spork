<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use Illuminate\Support\Facades\DB;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::all();
    
        return view('kategori.index', compact('kategori'));

        $kategori = Kategori::orderBy('id', 'asc')->paginate(5);
        return view('kategori.index', compact('kategori'));
    }

    public function create(){

        return view('kategori.create');
    }


    public function store(Request $request)
    {
        $nama_kategori = $request->nama_kategori;
    
       try { 
        DB::table('kategori')->insert([
            'nama_kategori' => $nama_kategori
        ]);
    
        return redirect()
            ->route('kategori.index')
            ->with('success', 'Berhasil disimpan');
    } catch (Exception $e) {
        return redirect()
        ->route('kategori.index')
        ->with('galat', 'Gagal disimpan');
    }
    }
    
    public function destroy($id)
    {
        $kategori = \App\Models\Kategori::findOrFail($id);
        
        if ($kategori->produk()->count() > 0) {
            return redirect()->route('kategori.index')
                ->with('error', 'Kategori tidak bisa dihapus karena masih digunakan oleh produk!');
        }
    
        $kategori->delete();
    
        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }

    public function edit($id)
    {
        $kategori = \App\Models\Kategori::findOrFail($id);
    
        return view('kategori.edit', compact('kategori'));
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:50',
        ]);
    
        $kategori = \App\Models\Kategori::findOrFail($id);
        
        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
        ]);
    
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diubah!');
    }
}
