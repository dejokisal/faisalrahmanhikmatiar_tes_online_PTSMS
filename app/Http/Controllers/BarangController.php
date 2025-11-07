<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        return Barang::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_barang' => 'required|unique:barangs,kode_barang',
            'nama_barang' => 'required|string',
            'stok' => 'required|integer',
            'harga' => 'required|numeric'
        ]);

        $barang = Barang::create($data);
        return response()->json($barang, 201);
    }

    public function show($id)
    {
        return Barang::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $data = $request->validate([
            'kode_barang' => 'sometimes|unique:barangs,kode_barang,' . $id,
            'nama_barang' => 'sometimes|string',
            'stok' => 'sometimes|integer',
            'harga' => 'sometimes|numeric'
        ]);

        $barang->update($data);
        return response()->json($barang);
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();
        return response()->json(['message' => 'Barang dihapus']);
    }
}