<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pelanggan</title>
    <link rel="stylesheet" href="{{ asset('access/style.css') }}">
</head>
<body>

    @php include public_path('access/navbar.html'); @endphp

    <div class="container">
        <aside class="sidebar">
            @php include public_path('access/sidebar.html'); @endphp
        </aside>

        <main class="content">
            @if(session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    <ul style="margin:0; padding-left:18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="table-panel">
                <div class="table-panel-header">
                    <div>
                        <h1 class="page-heading">Edit Pelanggan</h1>
                        <p class="page-sub">Perbarui data pelanggan</p>
                    </div>
                    <div class="action-buttons">
                        <a href="{{ route('pelanggan.index') }}" class="btn-action">Kembali</a>
                    </div>
                </div>

                <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST" style="padding: 16px;">
                    @csrf
                    @method('PUT')

                    <div style="margin-bottom: 14px;">
                        <label for="nama" style="display:block; margin-bottom:6px; font-weight:600;">Nama Pelanggan</label>
                        <input type="text" id="nama" name="nama" value="{{ old('nama', $pelanggan->nama) }}" required placeholder="Masukkan nama pelanggan" style="width:100%; max-width:520px; padding:8px 12px; border:1px solid #cbd5e1; border-radius:6px; box-sizing:border-box;">
                    </div>

                    <div style="margin-bottom: 14px;">
                        <label for="telepon" style="display:block; margin-bottom:6px; font-weight:600;">Telepon</label>
                        <input type="text" id="telepon" name="telepon" value="{{ old('telepon', $pelanggan->telepon) }}" placeholder="Contoh: 081234567890" style="width:100%; max-width:520px; padding:8px 12px; border:1px solid #cbd5e1; border-radius:6px; box-sizing:border-box;">
                    </div>

                    <div style="margin-bottom: 18px;">
                        <label for="alamat" style="display:block; margin-bottom:6px; font-weight:600;">Alamat</label>
                        <textarea id="alamat" name="alamat" rows="3" placeholder="Masukkan alamat pelanggan" style="width:100%; max-width:520px; padding:8px 12px; border:1px solid #cbd5e1; border-radius:6px; box-sizing:border-box;">{{ old('alamat', $pelanggan->alamat) }}</textarea>
                    </div>

                    <div class="action-group">
                        <button type="submit" class="btn-create">Simpan Perubahan</button>
                        <a href="{{ route('pelanggan.index') }}" class="btn-action">Batal</a>
                    </div>
                </form>
            </div>
        </main>
    </div>

    @php include public_path('access/footer.html'); @endphp

</body>
</html>
