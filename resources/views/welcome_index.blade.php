<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>ujianpos</title>
    <style>
        body { font-family: sans-serif; text-align: center; padding-top: 50px; }
        .container { display: flex; justify-content: center; gap: 20px; }
        .card {
            padding: 20px; border: 1px solid #ccc; border-radius: 8px;
            text-decoration: none; color: black; width: 150px;
        }
        .card:hover { background-color: #f0f0f0; }
    </style>
</head>
<body>
    <img src="{{asset('images/RGI.png')}}" width="150">
    <h1>Ujian POS</h1>
    <p>web development</p>
    <p>Silakan pilih menu:</p>

    <div class="container">
        <a href="{{ route('suppliers.index') }}" class="card">
            <h3>Suppliers</h3>
            <p>Kelola Data Pemasok</p>
        </a>

        <a href="{{ route('sales.index') }}" class="card">
            <h3>Sales</h3>
            <p>Kelola Data Penjualan</p>
        </a>
    </div>
</body>
</html>
