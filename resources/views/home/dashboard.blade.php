@extends('layouts.master')

@section('content')

    <div class="container-fluid py-4">
        <div class="row g-4 mb-4">
            <div class="col-md-4 col-12">
                <a href="{{ route('penjualan.index') }}" class="text-decoration-none w-100">
                    <div class="card stats-card stats-equal text-white"
                        style="background: linear-gradient(135deg, #6a5af9, #5ac8fa);">
                        <div class="card-body d-flex align-items-center p-4 h-100">
                            <i class="mdi mdi-cart fs-1 me-4"></i>
                            <div>
                                <h6 class="fw-semibold mb-1">Total Penjualan Hari Ini</h6>
                                <h3 class="fw-bold fs-2">Rp.{{ number_format($dailySales, 0) }}</h3>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4 col-12">
                <a href="{{ route('pelanggan.index') }}" class="text-decoration-none w-100">
                    <div class="card stats-card stats-equal text-white"
                        style="background: linear-gradient(135deg,#4e68f0 ,#5ac8fa );">
                        <div class="card-body d-flex align-items-center p-4 h-100">
                            <i class="mdi mdi-account-multiple fs-1 me-4"></i>
                            <div>
                                <h6 class="fw-semibold mb-1">Total Pelanggan Hari Ini</h6>
                                <h3 class="fw-bold fs-2">{{ $totalPelanggan }}</h3>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4 col-12">
                <a href="{{ route('produk.index') }}" class="text-decoration-none w-100">
                    <div class="card stats-card stats-equal text-white"
                        style="background: linear-gradient(135deg, #7f5af0, #5ac8fa);">
                        <div class="card-body d-flex align-items-center p-4 h-100">
                            <i class="mdi mdi-package-variant fs-1 me-4"></i>
                            <div>
                                <h6 class="fw-semibold mb-1">Produk Terlaris</h6>
                                <h3 class="fw-bold fs-2">{{ $topProduk->nama ?? '-' }}</h3>
                                <small>{{ $topProduk->terjual ?? 0 }} Terjual</small>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

        </div>

        <div class="row mt-3">
            <div class="col-12">
                <div class="card shadow-sm rounded-4 border-0 table-card">
                    <div class="card-body">
                        <h5 class="card-title mb-4 fw-bold text-primary">Penjualan Terbaru</h5>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle text-center table-modern">
                                <thead>
                                    <tr>
                                        <th>Pelanggan</th>
                                        <th>Tanggal</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Produk Terjual</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($projects as $p)
                                        <tr>
                                            <td>{{ $p->pelanggan->nama }}</td>
                                            <td>{{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y ') }}</td>
                                            <td>Rp {{ number_format($p->total_harga, 0) }}</td>
                                            <td>
                                                <span
                                                    class="badge-status {{ $p->status == 'lunas' ? 'bg-success' : 'bg-danger' }}">
                                                    {{ ucfirst($p->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                @foreach ($p->detail as $d)
                                                    <span class="badge product-tag">
                                                        {{ $d->produk->nama }} ({{ $d->qty }})
                                                    </span>
                                                @endforeach
                                            </td>
                                            <td>
                                                <a href="{{ route('penjualan.cetak', $p->id) }}" class="btn btn-print"
                                                    target="_blank">
                                                    <i class="mdi mdi-printer"></i> Cetak
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-3">Belum ada penjualan</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection


@section('scripts')
    <style>
        .stats-equal {
            height: 160px !important;
            display: flex;
        }

        .stats-card {
            border-radius: 22px;
            backdrop-filter: blur(8px);
            transition: 0.35s ease;
            border: 1px solid rgba(255, 255, 255, 0.25);
        }

        .stats-card:hover {
            transform: scale(1.05);
            box-shadow: 0px 10px 25px rgba(80, 80, 255, 0.25);
        }

        .table-modern thead tr {
            background: #e8eaff !important;
        }

        .table-modern thead th {
            color: #1a1a1a !important;
            padding: 14px;
            letter-spacing: .5px;
            font-size: 14px;
            border: none;
            font-weight: 700;
        }

        .table-modern tbody tr:hover {
            background: rgba(100, 100, 255, 0.08);
        }

        .table-modern td {
            padding: 12px 8px;
            color: #000 !important;
        }

        .badge-status {
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            color: #fff;
        }

        .product-tag {
            background: #6a5af9 !important;
            color: #fff;
            margin-right: 6px;
            border-radius: 8px;
            padding: 6px 10px;
            font-size: 0.8rem;
        }

        .btn-print {
            background: #6a5af9 !important;
            border: none !important;
            color: #fff !important;
            padding: 6px 14px;
            border-radius: 10px;
            font-size: 0.8rem;
            transition: 0.3s ease;
        }

        .btn-print:hover {
            background: #5046c7 !important;
            transform: scale(1.05);
        }
    </style>
@endsection
