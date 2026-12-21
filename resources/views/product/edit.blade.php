<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>
    <link rel="stylesheet" href="{{ asset('access/style.css') }}">
    <style>
        .form-card-body {
            padding: 20px 24px 24px;
        }
        .form-group {
            margin-bottom: 16px;
            max-width: 480px;
        }
        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
        }
        .form-control {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
            background: #fff;
        }
        .form-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
        }
        .btn-cancel {
            display: inline-block;
            padding: 9px 16px;
            border-radius: 6px;
            text-decoration: none;
            border: 1px solid #d1d5db;
            color: #374151;
            background: #fff;
            font-size: 14px;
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
            @if (session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="table-panel">
                <div class="table-panel-header">
                    <div>
                        <h1 class="page-heading">Edit Produk: {{ $product->nama_produk }}</h1>
                        <p class="page-sub">Perbarui kode, nama, kategori, harga, dan stok produk</p>
                    </div>
                    <div class="action-buttons">
                        <a href="{{ route('product.index') }}" class="btn-cancel">Kembali</a>
                    </div>
                </div>

                <div class="form-card-body">
                    <form action="{{ route('product.update', $product->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="kode_produk">Kode Produk</label>
                            <input type="text" id="kode_produk" name="kode_produk" class="form-control" value="{{ old('kode_produk', $product->kode_produk) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="nama_produk">Nama Produk</label>
                            <input type="text" id="nama_produk" name="nama_produk" class="form-control" value="{{ old('nama_produk', $product->nama_produk) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="id_kategori">Kategori</label>
                            <select id="id_kategori" name="id_kategori" class="form-control" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategori as $kat)
                                    <option value="{{ $kat->id }}" {{ old('id_kategori', $product->id_kategori) == $kat->id ? 'selected' : '' }}>
                                        {{ $kat->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="harga">Harga</label>
                            <input type="number" id="harga" name="harga" class="form-control" value="{{ old('harga', $product->harga) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="stok">Stok</label>
                            <input type="number" id="stok" name="stok" class="form-control" value="{{ old('stok', $product->stok) }}" required>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-create">Update</button>
                            <a href="{{ route('product.index') }}" class="btn-cancel">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    @php include public_path('access/footer.html'); @endphp

</body>
</html>