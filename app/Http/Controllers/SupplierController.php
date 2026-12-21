<?php

namespace App\Http\Controllers;

use App\Models\Suplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SupplierController extends Controller
{
    public function index()
    {
        $supliers = Suplier::orderBy('id', 'asc')->paginate(5);

        return view('suplier.index', compact('supliers'));
    }

    public function create()
    {
        $produks = DB::table('produk')
            ->orderBy('kode_produk', 'asc')
            ->get();

        return view('suplier.create', compact('produks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_suplier' => 'required|string|max:50|unique:supliers,kode_suplier',
            'nama'         => 'required|string|max:255',
            'alamat'       => 'nullable|string|max:255',
            'no_telp'      => 'nullable|string|max:30',
        ]);

        Suplier::create([
            'kode_suplier' => $request->kode_suplier,
            'nama'         => $request->nama,
            'alamat'       => $request->alamat,
            'no_telp'      => $request->no_telp,
        ]);

        return redirect()->route('suplier.index')->with('success', 'Suplier berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $suplier = Suplier::findOrFail($id);

        return view('suplier.edit', compact('suplier'));
    }

    public function destroy($id)
    {
        $suplier = Suplier::findOrFail($id);
        $suplier->delete();

        return redirect()->route('suplier.index')->with('success', 'Suplier berhasil dihapus!');
    }

    public function update(Request $request, $id)
    {
        $suplier = Suplier::findOrFail($id);

        $request->validate([
            'kode_suplier' => [
                'required',
                'string',
                'max:50',
                Rule::unique('supliers', 'kode_suplier')->ignore($suplier->id),
            ],
            'nama'    => 'required|string|max:255',
            'alamat'  => 'nullable|string|max:255',
            'no_telp' => 'nullable|string|max:30',
        ]);

        $suplier->update([
            'kode_suplier' => $request->kode_suplier,
            'nama'         => $request->nama,
            'alamat'       => $request->alamat,
            'no_telp'      => $request->no_telp,
        ]);

        return redirect()->route('suplier.index')->with('success', 'Suplier berhasil diubah!');
    }
}
