<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\PembelianDetail;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembelianController extends Controller
{
    public function index()
    {
        return Pembelian::with('details.barang')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'user_id' => 'required|integer',
            'details' => 'required|array|min:1',
            'details.*.barang_id' => 'required|integer',
            'details.*.qty' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $p = Pembelian::create([
                'tanggal' => $request->tanggal,
                'user_id' => $request->user_id,
                'total_harga' => 0
            ]);

            $total = 0;
            foreach ($request->details as $d) {
                $barang = Barang::findOrFail($d['barang_id']);
                $harga = $barang->harga;
                $subtotal = $harga * $d['qty'];

                PembelianDetail::create([
                    'pembelian_id' => $p->id,
                    'barang_id' => $barang->id,
                    'qty' => $d['qty'],
                    'harga' => $harga,
                    'subtotal' => $subtotal
                ]);

                $total += $subtotal;
            }

            $p->update(['total_harga' => $total]);

            DB::commit();

            return response()->json($p->load('details.barang'), 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function show($id)
    {
        return Pembelian::with('details.barang')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $p = Pembelian::findOrFail($id);
        $data = $request->validate([
            'tanggal' => 'sometimes|date'
        ]);
        $p->update($data);
        return response()->json($p->load('details.barang'));
    }

    public function destroy($id)
    {
        $p = Pembelian::findOrFail($id);
        $p->delete();
        return response()->json(['message' => 'Pembelian dihapus']);
    }

    public function laporan(Request $request)
    {
        $request->validate([
            'tanggal_awal' => 'required|date',
            'tanggal_akhir' => 'required|date',
            'kode_barang' => 'sometimes|string'
        ]);

        $q = DB::table('pembelians as p')
            ->join('pembelian_details as d', 'p.id', '=', 'd.pembelian_id')
            ->join('barangs as b', 'b.id', '=', 'd.barang_id')
            ->select('p.id as pembelian_id', 'p.tanggal', 'b.kode_barang', 'b.nama_barang', 'd.qty', 'd.harga', 'd.subtotal')
            ->whereBetween('p.tanggal', [$request->tanggal_awal, $request->tanggal_akhir]);

        if ($request->filled('kode_barang')) {
            $q->where('b.kode_barang', $request->kode_barang);
        }

        $data = $q->get();

        return response()->json($data);
    }
}