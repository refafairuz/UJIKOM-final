@extends('layouts.master')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">

                <div class="card">
                    <div class="card-body">

                        <h4 class="mb-4">Detail Penjualan</h4>

                        <table class="table table-bordered mb-4">
                            <tr>
                                <th width="200px">Pelanggan</th>
                                <td>{{ $penjualan->pelanggan->nama }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal</th>
                                <td>{{ $penjualan->tanggal }}</td>
                            </tr>
                            <tr>
                                <th>Discount</th>
                                <td>{{ $discount }}%</td>
                            </tr>
                            <tr>
                                <th>Total Harga</th>
                                <td>Rp {{ number_format($total, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th>Total</th>
                                <td>Rp {{ number_format($grand_total, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th>Bayar</th>
                                <td>Rp {{ number_format($bayar, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th>Kembalian</th>
                                <td>Rp {{ number_format($kembalian, 0, ',', '.') }}</td>
                            </tr>
                        </table>

                        <h5 class="mb-3">Detail Produk</h5>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Produk</th>
                                    <th>Qty</th>
                                    <th>Harga</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($penjualan->detail as $d)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $d->produk->nama }}</td>
                                        <td>{{ $d->qty }}</td>
                                        <td>Rp {{ number_format($d->harga, 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format($d->qty * $d->harga, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Kembali</a>
                        <a href="{{ route('penjualan.cetak', $penjualan->id) }}" class="btn btn-primary"
                            target="_blank">Cetak Struk</a>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
