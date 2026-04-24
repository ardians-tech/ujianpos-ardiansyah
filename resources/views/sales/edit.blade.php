<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Sales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f0f2f5; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .header-gradient {
            background: linear-gradient(45deg, #4e73df, #224abe);
            color: white;
            border-radius: 20px 20px 0 0;
            padding: 20px;
        }
        .form-label { font-weight: 600; color: #444; }
        .btn-update { background: #4e73df; color: white; border-radius: 10px; padding: 10px 25px; }
        .btn-update:hover { background: #224abe; color: white; }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="header-gradient text-center">
                    <h3 class="m-0">📝 Edit Transaksi</h3>
                    <small>ID Produk: #{{ $sale->id }}</small>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('sales.update', $sale->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">ID Produk</label>
                            <input type="text" class="form-control bg-light" value="{{ $sale->id }}" readonly>
                            <div class="form-text text-danger">* ID Produk (Primary Key) tidak dapat diubah.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Pilih Supplier</label>
                            <select name="supplier_id" class="form-select form-select-lg" required>
                                @foreach($suppliers as $sup)
                                    <option value="{{ $sup->id }}" {{ $sup->id == $sale->supplier_id ? 'selected' : '' }}>
                                        {{ $sup->name }}
                                    </div>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Total Stok / Produk</label>
                            <input type="number" name="total" class="form-control form-control-lg" value="{{ $sale->total }}" required placeholder="Masukkan jumlah...">
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-update btn-lg shadow-sm">Simpan Perubahan</button>
                            <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary btn-lg border-0">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
            <p class="text-center mt-4 text-muted small">&copy; 2026 - Sistem Ujian POS</p>
        </div>
    </div>
</div>

</body>
</html>
