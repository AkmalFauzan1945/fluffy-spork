<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MAIN MENU</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('access/style.css') }}">
    <style>
        .simple-hero {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 16px;
        }
        .simple-hero h1 {
            margin: 0 0 6px;
            font-size: 1.4rem;
        }
        .simple-hero p {
            margin: 0 0 14px;
            color: #6b7280;
            font-size: 0.92rem;
        }
        .simple-links {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .simple-links a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            background: #f9fafb;
            color: #111827;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
        }
        .simple-links a.primary {
            background: #2563eb;
            border-color: #2563eb;
            color: #fff;
        }
        .simple-links a:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
    @php include public_path('access/navbar.html'); @endphp

    <div class="container">
        <aside class="sidebar">
            @php include public_path('access/sidebar.html'); @endphp
        </aside>

        <main class="content">
            <div class="simple-hero">
                <h1>SELAMAT DATANG{{ Auth::check() ? ', ' . Auth::user()->name : '' }}</h1>
                <p>Pilih menu di bawah atau lewat sidebar untuk mengelola data toko.</p>

                <div class="simple-links">
                    <a href="{{ route('pembelian.index') }}" class="primary">
                        <i class="bi bi-cart-check"></i> Pembelian
                    </a>
                    <a href="{{ route('product.index') }}">
                        <i class="bi bi-box-seam"></i> Product
                    </a>
                    <a href="{{ route('kategori.index') }}">
                        <i class="bi bi-grid"></i> Kategori
                    </a>
                    <a href="{{ route('suplier.index') }}">
                        <i class="bi bi-truck"></i> Suplier
                    </a>
                    <a href="{{ route('pelanggan.index') }}">
                        <i class="bi bi-people"></i> Pelanggan
                    </a>
                </div>
            </div>
        </main>
    </div>

    @php include public_path('access/footer.html'); @endphp
</body>
</html>
