<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Supplier Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f0f2f5; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .header-gradient { background: linear-gradient(45deg, #4e73df, #224abe); color: white; border-radius: 20px 20px 0 0; padding: 25px; }
    </style>
</head>
<body>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="header-gradient text-center">
                    <h3 class="m-0">➕ Tambah Supplier</h3>
                    <p class="m-0 mt-2 opacity-75">Daftarkan mitra baru ke sistem</p>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('suppliers.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Supplier</label>
                            <input type="text" name="name" class="form-control" placeholder="Contoh: PT. Sumber Makmur" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Alamat Lengkap</label>
                            <textarea name="address" class="form-control" rows="3" placeholder="Jl. Raya No. 123..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">No. Telepon / HP</label>
                            <input type="text" name="phone" class="form-control" placeholder="0812xxxx">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Email Bisnis</label>
                            <input type="email" name="email" class="form-control" placeholder="info@supplier.com">
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill shadow">Simpan Mitra</button>
                            <a href="{{ route('suppliers.index') }}" class="btn btn-light rounded-pill border-0">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
