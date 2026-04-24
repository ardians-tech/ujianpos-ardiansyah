<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Sales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f0f2f5; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .header-gradient {
            background: linear-gradient(45deg, #1cc88a, #13855c); /* Warna Hijau biar beda dari Edit */
            color: white;
            border-radius: 20px 20px 0 0;
            padding: 25px;
        }
        .form-label { font-weight: 600; color: #444; }
        .btn-save { background: #1cc88a; color: white; border-radius: 12px; padding: 12px; border: none; }
        .btn-save:hover { background: #17a673; color: white; }
        .form-control, .form-select { border-radius: 10px; border: 1px solid #d1d3e2; }
        .form-control:focus, .form-select:focus { border-color: #1cc88a; box-shadow: 0 0 0 0.25 margin-left: rgba(28, 200, 138, 0.25); }
    </style>
</head>
<body>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="header-gradient text-center">
                    <h3 class="m-0">➕ Tambah Transaksi Baru</h3>
                    <p class="m-0 mt-2 opacity-75">Masukkan detail produk dan supplier</p>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('sales.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">ID Produk (PK)</label>
                            <input type="number" name="product_id" class="form-control form-control-lg" placeholder="Masukkan ID Produk unik..." required>
                            <div class="form-text text-muted">Pastikan ID belum digunakan di data lain.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Pilih Supplier</label>
                            <select name="supplier_id" class="form-select form-select-lg" required>
                                <option value="" selected disabled>-- Pilih Supplier --</option>
                                @foreach($suppliers as $sup)
                                    <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Total Stok</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted border-end-0 rounded-start">Qty</span>
                                <input type="number" name="total" class="form-control form-control-lg border-start-0" placeholder="0" required>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-save btn-lg shadow-sm fw-bold">🚀 Simpan Data Sales</button>
                            <a href="{{ route('sales.index') }}" class="btn btn-light btn-lg rounded-pill border-0">Kembali ke Daftar</a>
                        </div>
                    </form>
                </div>
            </div>
            <p class="text-center mt-4 text-muted small">Panel Admin POS &bull; v1.0</p>
        </div>
    </div>
</div>

</body>
</html>
