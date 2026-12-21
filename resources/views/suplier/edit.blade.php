<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Suplier</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('access/style.css') }}">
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
                        <h1 class="page-heading">Edit Suplier</h1>
                        <p class="page-sub">Perbarui kode, nama, alamat, dan kontak pemasok</p>
                    </div>
                    <div class="action-buttons">
                        <a href="{{ route('suplier.index') }}" class="btn-cancel">Kembali</a>
                    </div>
                </div>

                <div class="form-card-body">
                    <form action="{{ route('suplier.update', $suplier->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="kode_suplier">Kode Suplier</label>
                            <input type="text" id="kode_suplier" name="kode_suplier" class="form-control" value="{{ old('kode_suplier', $suplier->kode_suplier ?? $suplier->kode) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="nama">Nama Suplier</label>
                            <input type="text" id="nama" name="nama" class="form-control" value="{{ old('nama', $suplier->nama) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="alamat">Alamat</label>
                            <input type="text" id="alamat" name="alamat" class="form-control" value="{{ old('alamat', $suplier->alamat) }}">
                        </div>

                        <div class="form-group">
                            <label for="no_telp">No Telepon</label>
                            <input type="text" id="no_telp" name="no_telp" class="form-control" value="{{ old('no_telp', $suplier->no_telp ?? $suplier->no_telepon) }}">
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-create">Update</button>
                            <a href="{{ route('suplier.index') }}" class="btn-cancel">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    @php include public_path('access/footer.html'); @endphp

</body>
</html>