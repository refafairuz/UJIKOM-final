<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Struk Penjualan</title>
    <style>
        body {
            font-family: Arial;
            max-width: 420px;
            margin: auto;
            padding: 20px;
            background: #f8f8f8;
        }

        .struk-box {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            border: 1px solid #ddd;
        }

        h3 {
            text-align: center;
            margin-bottom: 5px;
        }

        .info {
            margin-bottom: 15px;
            font-size: 14px;
        }

        table {
            width: 100%;
            font-size: 14px;
            border-collapse: collapse;
        }

        table th,
        table td {
            padding: 5px 0;
            text-align: left;
        }

        table th {
            border-bottom: 1px dashed #777;
        }

        .right {
            text-align: right;
        }

        /* .total {
            font-weight: bold;
            border-top: 1px dashed #777;
            margin-top: 10px;
            padding-top: 10px;
        } */

        .center {
            text-align: center;
            margin-top: 15px;
            font-size: 13px;
            color: #444;
        }

        @media print {
            body {
                background: white;
            }

            .btn-print {
                display: none;
            }
        }

        .btn-print {
            display: block;
            width: 100%;
            background: #007bff;
            color: white;
            padding: 10px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 20px;
            text-decoration: none;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <a href="#" onclick="window.print()" class="btn-print">Print Struk</a>

    <div class="struk-box">
        <h3>STRUK</h3>

        <div class="info">
            <p><b>No. Transaksi :</b> {{ $penjualan->id }}</p>
            <p><b>Pelanggan :</b> {{ $penjualan->pelanggan->nama }}</p>
            <p><b>Tanggal :</b> {{ $penjualan->tanggal }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th class="right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($penjualan->detail as $item)
                    <tr>
                        <td>{{ $item->produk->nama }}</td>
                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td>{{ $item->qty }}</td>
                        <td class="right">Rp {{ number_format($item->qty * $item->harga, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="info">
            <p class="total"><b>Subtotal:</b> Rp {{ number_format($total, 0, ',', '.') }}</p>
            <p class="total"><b>Diskon:</b> {{ $discount }}%</p>
            <p class="total"><b>Total:</b> Rp {{ number_format($grand_total, 0, ',', '.') }}</p>
            <p class="total"><b>Bayar:</b> Rp {{ number_format($bayar, 0, ',', '.') }}</p>
            <p class="total"><b>Kembalian:</b> Rp {{ number_format($kembalian, 0, ',', '.') }}</p>
        </div>
        <p class="center"><b>HATUR NUHUN CENG AH</b></p>
    </div>

</body>

</html>
