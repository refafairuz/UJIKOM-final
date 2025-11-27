@extends('layouts.master')

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">

                <div class="card table-card shadow-sm rounded-4 border-0">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title fw-bold text-gradient">Data Pelanggan</h4>
                            <a href="{{ route('pelanggan.create') }}" class="btn btn-add">
                                <i class="mdi mdi-plus"></i> Tambah Pelanggan
                            </a>
                        </div>

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-hover align-middle text-center table-modern">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Pelanggan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pelanggan as $p)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td><strong>{{ $p->nama }}</strong></td>
                                            <td>
                                                <form action="{{ route('pelanggan.destroy', $p->id) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button onclick="return confirm('Yakin hapus pelanggan ini?')"
                                                        class="btn btn-delete btn-sm">
                                                        <i class="mdi mdi-delete"></i> Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach

                                    @if ($pelanggan->isEmpty())
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-3">
                                                Belum ada pelanggan
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('styles')
    <style>
        .table-card {
            border-radius: 24px;
            padding: 4px;
            background: rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.35);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }

        .table-modern {
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        .table-modern thead tr {
            background: transparent !important;
        }

        .table-modern thead th {
            border: none;
            font-size: 14px;
            color: #3b3b3b;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            padding-bottom: 12px;
        }

        .table-modern tbody tr {
            background: rgba(255, 255, 255, 0.75);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border-radius: 12px;
            transition: 0.25s ease;
        }

        .table-modern tbody tr:hover {
            transform: scale(1.01);
            background: rgba(240, 245, 255, 0.85);
            box-shadow: 0 6px 18px rgba(124, 94, 255, 0.15);
        }

        .table-modern tbody td {
            padding: 14px 18px;
            border: none;
            font-size: 15px;
        }

        .table-modern tbody tr td:first-child {
            border-radius: 12px 0 0 12px;
        }

        .table-modern tbody tr td:last-child {
            border-radius: 0 12px 12px 0;
        }

        .btn-add {
            background: linear-gradient(135deg, #5a78ff, #856cff);
            border: none;
            color: white;
            padding: 9px 18px;
            border-radius: 14px;
            font-weight: 600;
            transition: 0.25s ease;
        }

        .btn-add:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(124, 94, 255, 0.45);
        }

        .btn-delete {
            background: linear-gradient(135deg, #a890ff, #8b7aff);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 7px 15px;
            font-weight: 600;
            transition: 0.25s ease;
        }

        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(124, 94, 255, 0.25);
        }

        .text-gradient {
            background: linear-gradient(135deg, #5a78ff, #856cff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
@endsection
