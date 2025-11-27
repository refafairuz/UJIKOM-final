@extends('layouts.master')

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">

                <div class="card form-card shadow-sm border-0 rounded-4">
                    <div class="card-body">

                        <h4 class="fw-bold text-gradient mb-4">Tambah Produk Coffee</h4>

                        <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nama Produk</label>
                                <input type="text" name="nama" class="form-control form-modern"
                                    placeholder="Masukkan nama produk" value="{{ old('nama') }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Harga</label>
                                <input type="number" step="0.01" name="harga" class="form-control form-modern"
                                    placeholder="Masukkan harga" value="{{ old('harga') }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Foto Produk</label>
                                <input type="file" name="foto" class="form-control form-modern">
                            </div>

                            <button type="submit" class="btn btn-save">
                                Simpan
                            </button>
                            <a href="{{ route('produk.index') }}" class="btn btn-cancel">
                                Kembali
                            </a>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('styles')
    <style>
        .form-card {
            padding: 8px;
            backdrop-filter: blur(12px);
            background: rgba(255, 255, 255, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.35);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }

        .form-modern {
            background: rgba(255, 255, 255, 0.8);
            border-radius: 14px;
            border: 1px solid rgba(180, 180, 255, 0.45);
            padding: 10px 14px;
            transition: 0.25s ease;
        }

        .form-modern:focus {
            border-color: #6a5af9;
            box-shadow: 0 0 0 3px rgba(130, 120, 255, 0.25);
        }

        .btn-save {
            background: linear-gradient(135deg, #6a5af9, #4bcffa);
            color: #fff;
            font-weight: 600;
            padding: 10px 22px;
            border: none;
            border-radius: 14px;
            transition: .25s ease;
        }

        .btn-save:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(90, 110, 255, 0.45);
        }

        .btn-cancel {
            background: #d5d5d5;
            color: #333;
            padding: 10px 22px;
            border: none;
            border-radius: 14px;
            font-weight: 600;
            margin-left: 10px;
            transition: .25s ease;
        }

        .btn-cancel:hover {
            background: #c1c1c1;
        }

        .text-gradient {
            background: linear-gradient(135deg, #5a78ff, #856cff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
@endsection
