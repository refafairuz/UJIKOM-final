<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Produk;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualan = Penjualan::with('pelanggan')->latest()->get();
        return view('home.penjualan.index', compact('penjualan'));
    }

    public function create()
    {
        return view('home.penjualan.create', [
            'pelanggans' => Pelanggan::all(),
            'produks' => Produk::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required',
            'tanggal' => 'required',
            'discount' => 'nullable|numeric|max:99',
            'bayar' => 'nullable|numeric'
        ]);

        $total = 0;
        foreach ($request->produk_id as $i => $pid) {
            $total += $request->qty[$i] * $request->harga[$i];
        }

        $totalAfter = $total - ($total * ($request->discount / 100));
        $bayar = $request->bayar ?? 0;
        $kembalian = max(0, $bayar - $totalAfter);
        $status = $bayar >= $totalAfter ? 'lunas' : 'pending';

        $penjualan = Penjualan::create([
            'pelanggan_id' => $request->pelanggan_id,
            'tanggal' => $request->tanggal,
            'total_harga' => $totalAfter,
            'discount' => $request->discount,
            'bayar' => $bayar,
            'kembalian' => $kembalian,
            'status' => $status
        ]);

        foreach ($request->produk_id as $i => $pid) {
            DetailPenjualan::create([
                'penjualan_id' => $penjualan->id,
                'produk_id' => $pid,
                'qty' => $request->qty[$i],
                'harga' => $request->harga[$i],
                'subtotal' => $request->qty[$i] * $request->harga[$i]
            ]);
        }

        return redirect()->route('penjualan.index')->with('success', 'Penjualan ditambahkan');
    }

    public function bayar(Request $request, $id)
    {
        $penjualan = Penjualan::findOrFail($id);
        $total = $penjualan->total_harga;
        $bayar = $request->bayar;

        if ($bayar < $total) {
            return response()->json(['error' => 'Uang yang dibayarkan kurang dari total!'], 400);
        }

        $kembalian = $bayar - $total;
        $penjualan->update([
            'bayar' => $bayar,
            'kembalian' => $kembalian,
            'status' => 'lunas'
        ]);

        return redirect()->back()->with('success', 'Pembayaran berhasil!');
    }


    public function destroy($id)
    {
        $penjualan = Penjualan::findOrFail($id);

        $penjualan->detail()->delete();

        $penjualan->delete();

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil dihapus.');
    }

}
