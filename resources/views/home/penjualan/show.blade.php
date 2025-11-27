@extends('layouts.master')

@section('content')
    <div class="container">

        <h3>Detail Penjualan</h3>

        <p>Pelanggan : <b>{{ $penjualan->pelanggan->nama }}</b></p>
        <p>Tanggal : {{ $penjualan->tanggal }}</p>
        <p>Discount : {{ $penjualan->discount }}%</p>
        <p>Total : Rp {{ number_format($penjualan->total_harga) }}</p>
        <p>Bayar : Rp {{ number_format($penjualan->bayar) }}</p>
        <p>Kembalian : Rp {{ number_format($penjualan->kembalian) }}</p>

        <hr>

        <h4>Produk Dibeli</h4>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Barang</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($penjualan->detail as $d)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $d->barang->nama_barang }}</td>
                        <td>{{ $d->qty }}</td>
                        <td>Rp {{ number_format($d->harga) }}</td>
                        <td>Rp {{ number_format($d->subtotal) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>
@endsection
