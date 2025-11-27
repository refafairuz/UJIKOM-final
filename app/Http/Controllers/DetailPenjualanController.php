<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;

class DetailPenjualanController extends Controller
{
    public function detail($id)
    {
        $penjualan = Penjualan::with(['pelanggan', 'detail.produk'])->findOrFail($id);

        $total = $penjualan->detail->sum(function ($d) {
            return $d->qty * $d->harga;
        });

        $discount = $penjualan->discount ?? 0;

        $grand_total = $total - ($total * $discount / 100);

        $bayar = $penjualan->bayar ?? 0;
        $kembalian = max(0, $bayar - $grand_total);

        return view('home.detailpenjualan.detail', compact('penjualan', 'total', 'discount', 'grand_total', 'bayar', 'kembalian'));
    }

    public function cetak($id)
    {
        $penjualan = Penjualan::with(['pelanggan', 'detail.produk'])->findOrFail($id);

        $total = $penjualan->detail->sum(function ($d) {
            return $d->qty * $d->harga;
        });

        $discount = $penjualan->discount ?? 0;
        $grand_total = $total - ($total * $discount / 100);
        $bayar = $penjualan->bayar ?? 0;
        $kembalian = max(0, $bayar - $grand_total);

        return view('home.detailpenjualan.cetak', compact('penjualan', 'total', 'discount', 'grand_total', 'bayar', 'kembalian'));
    }
}
