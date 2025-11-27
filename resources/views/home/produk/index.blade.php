@extends('layouts.master')

@section('content')
    <div class="container-fluid py-4">

        <h4 class="fw-bold mb-4 text-gradient">Menu Produk Coffee</h4>

        <a href="{{ route('produk.create') }}" class="btn btn-add mb-3">
            <i class="mdi mdi-plus"></i> Tambah Produk Coffee
        </a>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            @foreach ($produk as $item)
                <div class="col-md-4 col-12 mb-4">
                    <div class="card product-card shadow-sm h-100 hover-scale">

                        @if ($item->foto && file_exists(public_path('uploads/produk/' . $item->foto)))
                            <img src="{{ asset('uploads/produk/' . $item->foto) }}"
                                class="card-img-top img-fluid rounded-top product-image">
                        @else
                            <img src="{{ asset('images/no-image.png') }}"
                                class="card-img-top img-fluid rounded-top product-image">
                        @endif

                        <div class="card-body d-flex flex-column">
                            <h5 class="fw-bold mb-2 text-dark">{{ $item->nama }}</h5>

                            <p class="card-text text-muted mb-3">
                                <strong>Harga:</strong> Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </p>



                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
@endsection

@section('styles')
    <style>
        .product-card {
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.35);
            transition: 0.3s ease;
        }

        .hover-scale:hover {
            transform: scale(1.05);
            box-shadow: 0 18px 30px rgba(0, 0, 0, 0.15);
        }

        .product-image {
            height: 230px;
            object-fit: cover;
            border-radius: 20px 20px 0 0;
        }

        .btn-add {
            background: linear-gradient(135deg, #5a78ff, #856cff);
            border: none;
            color: white;
            border-radius: 12px;
            padding: 10px 18px;
            font-weight: 600;
            transition: 0.25s ease;
        }

        .btn-add:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 18px rgba(90, 110, 255, 0.4);
        }

        .btn-delete {
            background: linear-gradient(135deg, #ff6b6b, #e15050);
            border: none;
            color: #fff;
            border-radius: 12px;
            padding: 8px 14px;
            font-weight: 600;
            transition: 0.25s ease;
        }

        .btn-delete:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 12px rgba(255, 90, 90, 0.3);
        }

        .text-gradient {
            background: linear-gradient(135deg, #5a78ff, #856cff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        @media (max-width: 768px) {
            .product-image {
                height: 180px;
            }
        }
    </style>
@endsection
