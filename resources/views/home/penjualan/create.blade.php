@extends('layouts.master')
@section('content')
    <div class="container-fluid py-4">

        <div class="card shadow-sm rounded-4 border-0">
            <div class="card-body">

                <h4 class="fw-bold mb-4">Tambah Penjualan</h4>

                <form action="{{ route('penjualan.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pelanggan</label>
                        <select name="pelanggan_id" class="form-control" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            @foreach ($pelanggans as $p)
                                <option value="{{ $p->id }}">{{ $p->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <hr class="my-4">

                    <h5 class="fw-bold mb-3">Produk Dibeli</h5>

                    <table class="table table-borderless align-middle" id="produkTable">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th width="120">Qty</th>
                                <th width="150">Harga</th>
                                <th width="150">Subtotal</th>
                                <th width="50"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <select name="produk_id[]" class="form-control produkSelect">
                                        <option value="">-- Pilih Produk --</option>
                                        @foreach ($produks as $p)
                                            <option value="{{ $p->id }}" data-harga="{{ $p->harga }}">
                                                {{ $p->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="number" name="qty[]" class="form-control qty" min="1"
                                        value="1">
                                </td>
                                <td>
                                    <input type="number" name="harga[]" class="form-control harga" readonly>
                                <td>
                                    <input type="number" name="subtotal[]" class="form-control subtotal" readonly>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-danger btn-sm removeRow">X</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <button type="button" id="addRow" class="btn btn-primary btn-sm mb-3">
                        <i class="mdi mdi-plus"></i> Tambah Produk
                    </button>

                    <hr class="my-4">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Total Harga</label>
                        <input type="number" id="total" name="total" class="form-control" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Discount </label>
                        <input type="number" id="discount" name="discount" class="form-control" max="99"
                            min="0" value="0">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Total</label>
                        <input type="number" id="grand_total" name="grand_total" class="form-control" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Bayar </label>
                        <input type="number" id="bayar" name="bayar" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kembalian</label>
                        <input type="number" id="kembalian" name="kembalian" class="form-control" readonly>
                    </div>

                    <button class="btn btn-success mt-2">
                        <i class="mdi mdi-content-save"></i> Simpan
                    </button>

                </form>

            </div>
        </div>
    </div>

    <style>
        .btn-primary {
            background: #5a78ff;
            border: none;
            color: white;
        }

        .btn-primary:hover {
            background: #7c5eff;
        }

        .btn-success {
            background: #6c5eff;
            border: none;
            color: white;
        }

        .btn-success:hover {
            background: #856cff;
        }

        .btn-danger {
            background: #8b7aff;
            border: none;
            color: white;
        }

        .btn-danger:hover {
            background: #a890ff;
        }

        .form-control:focus {
            border-color: #7c5eff;
            box-shadow: 0 0 0 0.2rem rgba(124, 94, 255, 0.25);
        }
    </style>

    <script>
        function updateRow(tr) {
            let select = tr.querySelector(".produkSelect");
            let qty = tr.querySelector(".qty");
            let harga = tr.querySelector(".harga");
            let subtotal = tr.querySelector(".subtotal");

            harga.value = select.options[select.selectedIndex]?.dataset.harga || 0;
            subtotal.value = qty.value * harga.value;
        }

        function hitungTotal() {
            let total = 0;
            document.querySelectorAll("#produkTable tbody tr").forEach(tr => {
                updateRow(tr);
                total += Number(tr.querySelector(".subtotal").value || 0);
            });

            document.getElementById("total").value = total;

            let discount = Number(document.getElementById("discount").value) || 0;
            let grand_total = total - (total * discount / 100);
            document.getElementById("grand_total").value = grand_total;

            let bayar = Number(document.getElementById("bayar").value) || 0;
            document.getElementById("kembalian").value = Math.max(0, bayar - grand_total);
        }

        hitungTotal();

        document.getElementById("addRow").onclick = () => {
            let row = document.querySelector("#produkTable tbody tr").cloneNode(true);
            document.querySelector("#produkTable tbody").appendChild(row);
            hitungTotal();
        };


        document.addEventListener("click", e => {
            if (e.target.classList.contains("removeRow")) {
                e.target.closest("tr").remove();
                hitungTotal();
            }
        });


        document.addEventListener("input", e => {
            if (e.target.classList.contains("produkSelect") || e.target.classList.contains("qty") || e.target.id ===
                'discount' || e.target.id === 'bayar') {
                hitungTotal();
            }
        });
    </script>
@endsection
