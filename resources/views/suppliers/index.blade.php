<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Data Supplier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
        .table thead { background-color: #4e73df; color: white; }
        .btn-add { background: linear-gradient(45deg, #4e73df, #224abe); color: white; border: none; }
        .btn-add:hover { color: white; opacity: 0.9; }
        .sticky-action-bar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background-color: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 15px 0;
            border-bottom: 1px solid #dee2e6;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="container mt-4">
    <div class="sticky-action-bar">
        <div class="row align-items-center px-3">
            <div class="col">
                <h3 class="fw-bold m-0 text-dark">🏢 Master Supplier</h3>
            </div>
            <div class="col-auto">
                <a href="/" class="btn btn-outline-secondary px-4 rounded-pill me-2">🏠 Dashboard</a>
                <a href="{{ route('suppliers.create') }}" class="btn btn-primary px-4 rounded-pill shadow-sm">+ Tambah Supplier</a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 15px;">
            <div class="d-flex align-items-center">
                <span class="fs-4 me-3">✅</span>
                <div>
                    <strong class="d-block">Berhasil!</strong>
                    {{ session('success') }}
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th class="py-3 px-4">Nama Perusahaan</th>
                        <th class="py-3">Alamat</th>
                        <th class="py-3">Kontak / HP</th>
                        <th class="py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($suppliers as $s)
                    <tr>
                        <td class="px-4 fw-bold">{{ $s->name }}</td>
                        <td><small class="text-muted">{{ $s->address }}</small></td>
                        <td><span class="badge bg-secondary">{{ $s->phone }}</span></td>
                        <td class="text-center">
                            <div class="btn-group">
                                <a href="{{ route('suppliers.edit', $s->id) }}" class="btn btn-sm btn-outline-warning mx-1 rounded">Edit</a>
                                <a href="{{ route('suppliers.delete', $s->id) }}" class="btn btn-sm btn-outline-danger mx-1 rounded" onclick="return confirm('Hapus supplier ini?')">Hapus</a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
