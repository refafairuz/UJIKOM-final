@extends('layouts.master')

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">

                <div class="card form-card shadow-sm border-0 rounded-4">
                    <div class="card-body">
                        <h4 class="fw-bold text-gradient mb-4">Tambah Pelanggan</h4>
                        <form action="{{ route('pelanggan.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="nama" class="form-label fw-semibold">Nama Pelanggan</label>
                                <input type="text" name="nama" id="nama"
                                    class="form-control form-modern @error('nama') is-invalid @enderror"
                                    placeholder="Masukkan nama pelanggan" required>
                                @error('nama')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-save">
                                <i class="mdi mdi-content-save-outline"></i> Simpan
                            </button>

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
            padding: 6px;
            backdrop-filter: blur(12px);
            background: rgba(255, 255, 255, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.35);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }

        .form-modern {
            background: rgba(255, 255, 255, 0.7);
            border-radius: 12px;
            border: 1px solid rgba(180, 180, 255, 0.4);
            padding: 10px 14px;
            transition: 0.25s ease;
        }

        .form-modern:focus {
            border-color: #6a5af9;
            box-shadow: 0 0 0 3px rgba(107, 90, 249, 0.25);
        }

        .btn-save {
            background: linear-gradient(135deg, #5a78ff, #856cff);
            border: none;
            padding: 10px 22px;
            border-radius: 14px;
            font-weight: 600;
            color: #fff;
            transition: 0.25s ease;
        }

        .btn-save:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(124, 94, 255, 0.45);
        }

        .text-gradient {
            background: linear-gradient(135deg, #5a78ff, #856cff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
@endsection
