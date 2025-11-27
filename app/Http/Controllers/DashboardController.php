<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\Produk;

class DashboardController extends Controller
{
    public function index()
    {
        $dailySales = Penjualan::whereDate('tanggal', now())->sum('total_harga');
        $weeklySales = Penjualan::whereBetween('tanggal', [now()->startOfWeek(), now()->endOfWeek()])->sum('total_harga');
        $totalPelanggan = Pelanggan::count();
        $topProduk = Produk::withCount([
            'detailPenjualans as terjual' => function ($q) {
                $q->select(\DB::raw('SUM(qty)'));
            }
        ])->orderByDesc('terjual')->first();
        $projects = Penjualan::with('pelanggan')
            ->latest()
            ->take(6)
            ->get();

        $chartDataRaw = Penjualan::selectRaw('HOUR(tanggal) as jam, SUM(total_harga) as total')
            ->where('tanggal', '>=', now()->subDay())
            ->groupBy('jam')
            ->orderBy('jam')
            ->get();

        $chartLabels = [];
        $chartData = [];

        for ($i = 0; $i < 24; $i++) {
            $chartLabels[] = "$i:00";
            $found = $chartDataRaw->firstWhere('jam', $i);
            $chartData[] = $found->total ?? 0;
        }

        return view('home.dashboard', compact(
            'dailySales',
            'weeklySales',
            'totalPelanggan',
            'topProduk',
            'projects',
            'chartLabels',
            'chartData'
        ));
    }
}
