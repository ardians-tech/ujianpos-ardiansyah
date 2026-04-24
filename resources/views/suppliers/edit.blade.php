<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Supplier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f0f2f5; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .header-edit { background: linear-gradient(45deg, #f6ad55, #ed8936); color: white; border-radius: 20px 20px 0 0; padding: 25px; }
    </style>
</head>
<body>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="header-edit text-center">
                    <h3 class="m-0">📝 Edit Supplier</h3>
                    <p class="m-0 mt-2 opacity-75">ID Mitra: #{{ $supplier->id }}</p>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Supplier</label>
                            <input type="text" name="name" class="form-control" value="{{ $supplier->name }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Alamat Lengkap</label>
                            <textarea name="address" class="form-control" rows="3">{{ $supplier->address }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">No. Telepon / HP</label>
                            <input type="text" name="phone" class="form-control" value="{{ $supplier->phone }}">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Email Bisnis</label>
                            <input type="email" name="email" class="form-control" value="{{ $supplier->email }}">
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning btn-lg rounded-pill text-white shadow">Update Data</button>
                            <a href="{{ route('suppliers.index') }}" class="btn btn-light rounded-pill border-0">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
