<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\Suplier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PembelianController extends Controller
{
    public function index()
    {
        $pembelians = Pembelian::with('supplier')
            ->orderBy('id', 'desc')
            ->paginate(5);

        return view('pembelian.index', compact('pembelians'));
    }

    public function create()
    {
        $suppliers = Suplier::orderBy('nama', 'asc')->get();

        return view('pembelian.create', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_bukti_pembelian' => ['required', 'string', 'max:30', Rule::unique('pembelian', 'no_bukti_pembelian')],
            'tanggal_pembelian' => ['required', 'date'],
            'supplier_id' => ['required', 'integer', Rule::exists('supliers', 'id')],
            'total_bayar' => ['required', 'integer', 'min:0'],
        ]);

        Pembelian::create($validated);

        return redirect()
            ->route('pembelian.index')
            ->with('success', 'Data pembelian berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $pembelian = Pembelian::findOrFail($id);
        $suppliers = Suplier::orderBy('nama', 'asc')->get();

        return view('pembelian.edit', compact('pembelian', 'suppliers'));
    }

    public function update(Request $request, $id)
    {
        $pembelian = Pembelian::findOrFail($id);

        $validated = $request->validate([
            'no_bukti_pembelian' => [
                'required',
                'string',
                'max:30',
                Rule::unique('pembelian', 'no_bukti_pembelian')->ignore($pembelian->id),
            ],
            'tanggal_pembelian' => ['required', 'date'],
            'supplier_id' => ['required', 'integer', Rule::exists('supliers', 'id')],
            'total_bayar' => ['required', 'integer', 'min:0'],
        ]);

        $pembelian->update($validated);

        return redirect()
            ->route('pembelian.index')
            ->with('success', 'Data pembelian berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pembelian = Pembelian::findOrFail($id);
        $pembelian->delete();

        return redirect()
            ->route('pembelian.index')
            ->with('success', 'Data pembelian berhasil dihapus!');
    }
}
