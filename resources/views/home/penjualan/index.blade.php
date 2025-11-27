@extends('layouts.master')

@section('content')
    <style>
        body {
            background: #f3f7ff;
        }

        .card-custom {
            background: white;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.07);
        }

        .table thead {
            background: #5a78ff;
            color: white;
        }

        .table tbody tr:hover {
            background: #eef2ff;
        }

        .btn-primary {
            background: #5a78ff;
            border: none;
            color: white;
        }

        .btn-primary:hover {
            background: #7c5eff;
        }

        .btn-warning {
            background: #7c5eff;
            border: none;
            color: white;
        }

        .btn-warning:hover {
            background: #9c7aff;
        }

        .btn-danger {
            background: #8b7aff;
            /* ungu pastel */
            border: none;
            color: white;
        }

        .btn-danger:hover {
            background: #a890ff;
        }

        .btn-success {
            background: #6c5eff;
            border: none;
            color: white;
        }

        .btn-success:hover {
            background: #856cff;
        }

        .badge-success {
            background: #6c5eff;
        }

        .badge-danger {
            background: #8b7aff;
        }

        .modal-content {
            border-radius: 16px !important;
            border: none;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
        }

        .modal-header {
            background: #5a78ff;
            color: white;
            border-radius: 16px 16px 0 0 !important;
        }
    </style>

    <div class="container py-4">

        <div class="card-custom mb-5">
            <div class="d-flex justify-content-between mb-3">
                <h4 class="fw-bold">Data Penjualan</h4>
                <a href="{{ route('penjualan.create') }}" class="btn btn-success">
                    <i class="mdi mdi-plus"></i> Tambah Penjualan
                </a>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead>
                        <tr>
                            <th>Pelanggan</th>
                            <th>Produk</th>
                            <th>Tanggal</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($penjualan as $p)
                            <tr>
                                <td>{{ $p->pelanggan->nama }}</td>
                                <td>
                                    @foreach ($p->detail as $d)
                                        {{ $d->produk->nama }} ({{ $d->qty }})<br>
                                    @endforeach
                                </td>
                                <td>{{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y ') }}</td>
                                <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge {{ $p->status == 'lunas' ? 'badge-success' : 'badge-danger' }}">
                                        {{ ucfirst($p->status) }}
                                    </span>
                                </td>
                                <td class="d-flex justify-content-center gap-1">

                                    @if ($p->status != 'lunas')
                                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#bayarModal{{ $p->id }}">
                                            <i class="mdi mdi-cash-multiple"></i> Bayar
                                        </button>

                                        <div class="modal fade" id="bayarModal{{ $p->id }}">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form action="{{ route('penjualan.bayar', $p->id) }}" method="POST"
                                                        class="bayar-form">
                                                        @csrf
                                                        <div class="modal-header">
                                                            <h5 class="modal-title"><i class="mdi mdi-cash"></i> Bayar
                                                                Penjualan</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <label>Total Harga:</label>
                                                            <input type="text" class="form-control mb-3"
                                                                value="Rp {{ number_format($p->total_harga, 0, ',', '.') }}"
                                                                readonly>

                                                            <label>Bayar:</label>
                                                            <input type="number" name="bayar" class="form-control"
                                                                min="1" required placeholder="Masukkan jumlah bayar"
                                                                data-total="{{ $p->total_harga }}">
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-danger">
                                                                <i class="mdi mdi-close"></i> Batal
                                                            </button>
                                                            <button type="submit" class="btn btn-primary">
                                                                <i class="mdi mdi-cash-multiple"></i> Bayar
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <a href="{{ route('penjualan.cetak', $p->id) }}" target="_blank"
                                        class="btn btn-warning btn-sm">
                                        <i class="mdi mdi-printer"></i> Cetak
                                    </a>

                                    <form action="{{ route('penjualan.destroy', $p->id) }}" method="POST"
                                        onsubmit="return confirm('yakin mau dihapus?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm">
                                            <i class="mdi mdi-delete"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-custom">
            <h4 class="fw-bold mb-3">Detail</h4>

            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead>
                        <tr>
                            <th>Pelanggan</th>
                            <th>Total Harga</th>
                            <th>Bayar</th>
                            <th>Kembalian</th>
                            <th>Tanggal Bayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($penjualan->where('status', 'lunas') as $p)
                            <tr>
                                <td>{{ $p->pelanggan->nama }}</td>
                                <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($p->bayar, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($p->bayar - $p->total_harga, 0, ',', '.') }}</td>
                                <td>{{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y ') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection

@section('scripts')
    <script>
        document.querySelectorAll('.bayar-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const i = form.querySelector('input[name="bayar"]');
                if (parseFloat(i.value) < parseFloat(i.dataset.total)) {
                    e.preventDefault();
                    alert("Uang kurang dari total!");
                    i.focus();
                }
            });
        });
    </script>
@endsection
