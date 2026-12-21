<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pembelian</title>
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
                    <ul style="margin:0; padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="table-panel">
                <div class="table-panel-header">
                    <div>
                        <h1 class="page-heading">Edit Pembelian</h1>
                        <p class="page-sub">Perbarui data transaksi pembelian #{{ $pembelian->no_bukti_pembelian }}</p>
                    </div>
                </div>

                <div class="form-card-body">
                    <form action="{{ route('pembelian.update', $pembelian->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="no_bukti_pembelian">No Bukti Pembelian</label>
                            <input
                                type="text"
                                id="no_bukti_pembelian"
                                name="no_bukti_pembelian"
                                class="form-control"
                                maxlength="30"
                                value="{{ old('no_bukti_pembelian', $pembelian->no_bukti_pembelian) }}"
                                required
                            >
                            @error('no_bukti_pembelian')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="tanggal_pembelian">Tanggal Pembelian</label>
                            <input
                                type="date"
                                id="tanggal_pembelian"
                                name="tanggal_pembelian"
                                class="form-control"
                                value="{{ old('tanggal_pembelian', \Illuminate\Support\Carbon::parse($pembelian->tanggal_pembelian)->format('Y-m-d')) }}"
                                required
                            >
                            @error('tanggal_pembelian')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="supplier_id">Supplier</label>
                            <select
                                id="supplier_id"
                                name="supplier_id"
                                class="form-control"
                                required
                            >
                                <option value="">-- Pilih Supplier --</option>
                                @foreach ($suppliers as $supplier)
                                    <option
                                        value="{{ $supplier->id }}"
                                        {{ old('supplier_id', $pembelian->supplier_id) == $supplier->id ? 'selected' : '' }}
                                    >
                                        {{ $supplier->nama }} ({{ $supplier->kode_suplier ?? $supplier->id }})
                                    </option>
                                @endforeach
                            </select>
                            @error('supplier_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="total_bayar">Total Bayar</label>
                            <input
                                type="number"
                                id="total_bayar"
                                name="total_bayar"
                                class="form-control"
                                min="0"
                                step="1"
                                value="{{ old('total_bayar', $pembelian->total_bayar) }}"
                                required
                            >
                            @error('total_bayar')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-create btn-submit">Update</button>
                            <a href="{{ route('pembelian.index') }}" class="btn-cancel">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    @php include public_path('access/footer.html'); @endphp

</body>
</html>
