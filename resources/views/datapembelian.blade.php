<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pembelian</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('access/style.css') }}">
    <style>
        .dp-header-row {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-bottom: 16px;
            gap: 12px;
            flex-wrap: wrap;
        }
        .dp-title {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 600;
            color: #1f2937;
        }
        .dp-breadcrumb {
            font-size: 0.85rem;
            color: #6b7280;
        }
        .dp-grid {
            display: grid;
            grid-template-columns: minmax(0, 340px) minmax(0, 1fr);
            gap: 18px;
            align-items: start;
        }
        @media (max-width: 900px) {
            .dp-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }
        .dp-card {
            min-width: 0;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 16px;
        }
        .dp-card-title {
            margin: 0 0 14px;
            font-size: 1rem;
            font-weight: 600;
            color: #1f2937;
        }
        .dp-input-group {
            display: flex;
            align-items: stretch;
            margin-bottom: 12px;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            overflow: hidden;
            background: #fff;
        }
        .dp-input-addon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 11px;
            background: #f9fafb;
            border-right: 1px solid #d1d5db;
            color: #4b5563;
            font-size: 0.9rem;
            flex-shrink: 0;
        }
        .dp-input-group .form-control {
            flex: 1;
            min-width: 0;
            width: 100%;
            border: 0;
            border-radius: 0;
            box-shadow: none;
        }
        .dp-toolbar {
            display: grid;
            grid-template-columns: minmax(0, 1.6fr) minmax(70px, 0.7fr) minmax(90px, 0.9fr) auto;
            gap: 10px;
            margin-bottom: 14px;
            align-items: center;
        }
        .dp-toolbar .form-control {
            width: 100%;
            min-width: 0;
        }
        @media (max-width: 768px) {
            .dp-toolbar {
                grid-template-columns: minmax(0, 1fr);
            }
        }
        .dp-btn-add {
            background: #3b82f6;
            color: #ffffff;
            border: 0;
            border-radius: 4px;
            padding: 0 16px;
            height: 38px;
            font-weight: 500;
            cursor: pointer;
            white-space: nowrap;
        }
        .dp-btn-add:hover {
            background: #2563eb;
        }
        .dp-table-wrap {
            width: 100%;
            overflow-x: auto;
        }
        .dp-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }
        .dp-table th,
        .dp-table td {
            padding: 10px 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            color: #1f2937;
            white-space: nowrap;
        }
        .dp-table th {
            font-weight: 600;
            background: #ffffff;
        }
        .dp-btn-del {
            background: #fee2e2;
            color: #b91c1c;
            border: 0;
            border-radius: 4px;
            padding: 4px 8px;
            font-size: 0.8rem;
            cursor: pointer;
        }
        .dp-btn-del:hover {
            background: #fecaca;
        }
        .dp-footer {
            margin-top: 12px;
            padding-top: 10px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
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
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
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

            <div class="dp-header-row">
                <h1 class="dp-title">Data Pembelian</h1>
                <div class="dp-breadcrumb">Home / Data Pembelian</div>
            </div>

            <form action="{{ route('pembelian.store') }}" method="POST" id="formDataPembelian">
                @csrf

                <div class="dp-grid">
                    {{-- Kiri: Data Pembelian --}}
                    <div class="dp-card">
                        <h2 class="dp-card-title">Data Pembelian</h2>

                        <div class="dp-input-group">
                            <span class="dp-input-addon"><i class="bi bi-receipt"></i></span>
                            <input
                                type="text"
                                name="no_bukti_pembelian"
                                class="form-control"
                                placeholder="No. Bukti Pembelian"
                                value="{{ old('no_bukti_pembelian') }}"
                                required
                            >
                        </div>

                        <div class="dp-input-group">
                            <span class="dp-input-addon"><i class="bi bi-calendar3"></i></span>
                            <input
                                type="date"
                                name="tanggal_pembelian"
                                class="form-control"
                                value="{{ old('tanggal_pembelian', date('Y-m-d')) }}"
                                required
                            >
                        </div>

                        <div class="form-group" style="margin-bottom:12px;">
                            <select name="supplier_id" class="form-control" required>
                                <option value="">Pilih Supplier</option>
                                @foreach ($suppliers ?? [] as $supplier)
                                    <option
                                        value="{{ $supplier->id }}"
                                        {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}
                                    >
                                        {{ $supplier->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group" style="margin-bottom:14px;">
                            <label for="total_bayar">Total Bayar</label>
                            <input
                                type="number"
                                id="total_bayar"
                                name="total_bayar"
                                class="form-control"
                                value="{{ old('total_bayar', 0) }}"
                                min="0"
                                readonly
                            >
                        </div>

                        <div id="dpHiddenItems"></div>

                        <div class="form-actions">
                            <button type="submit" class="btn-create btn-submit">Simpan</button>
                            <a href="{{ route('pembelian.index') }}" class="btn-cancel">Kembali</a>
                        </div>
                    </div>

                    {{-- Kanan: Keranjang Pembelian --}}
                    <div class="dp-card">
                        <h2 class="dp-card-title">Keranjang Pembelian</h2>

                        <div class="dp-toolbar">
                            <select id="dpProdukSelect" class="form-control">
                                <option value="">Pilih Produk</option>
                                @foreach ($produks ?? [] as $produk)
                                    <option
                                        value="{{ $produk->id }}"
                                        data-kode="{{ $produk->kode_produk }}"
                                        data-nama="{{ $produk->nama_produk ?? $produk->nama ?? '' }}"
                                        data-harga="{{ $produk->harga ?? $produk->harga_beli ?? 0 }}"
                                    >
                                        {{ $produk->kode_produk }} - {{ $produk->nama_produk ?? $produk->nama ?? '' }}
                                    </option>
                                @endforeach
                            </select>

                            <input type="number" id="dpQty" class="form-control" min="1" value="1" placeholder="Qty">
                            <input type="number" id="dpHarga" class="form-control" min="0" value="0" placeholder="Harga">
                            <button type="button" id="dpBtnTambah" class="dp-btn-add">Tambah</button>
                        </div>

                        <div class="dp-table-wrap">
                            <table class="dp-table">
                                <thead>
                                    <tr>
                                        <th>Kode Produk</th>
                                        <th>Nama Produk</th>
                                        <th>Qty</th>
                                        <th>Harga</th>
                                        <th>Subtotal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="dpCartBody">
                                    <tr>
                                        <td colspan="6" style="text-align:center; color:#6b7280;">
                                            Belum ada item di keranjang.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="dp-footer">
                            <strong>Total Keranjang</strong>
                            <strong id="dpTotalText">0</strong>
                        </div>
                    </div>
                </div>
            </form>
        </main>
    </div>

    @php include public_path('access/footer.html'); @endphp

    <script>
        const formDataPembelian = document.getElementById('formDataPembelian');
        const dpProdukSelect = document.getElementById('dpProdukSelect');
        const dpQty = document.getElementById('dpQty');
        const dpHarga = document.getElementById('dpHarga');
        const dpBtnTambah = document.getElementById('dpBtnTambah');
        const dpCartBody = document.getElementById('dpCartBody');
        const dpHiddenItems = document.getElementById('dpHiddenItems');
        const totalBayar = document.getElementById('total_bayar');
        const dpTotalText = document.getElementById('dpTotalText');

        let dpItems = [];

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        dpProdukSelect.addEventListener('change', function () {
            const opt = this.options[this.selectedIndex];
            if (opt && opt.dataset.harga !== undefined && opt.dataset.harga !== '') {
                dpHarga.value = Number(opt.dataset.harga) || 0;
            }
        });

        function renderDpCart() {
            dpHiddenItems.innerHTML = '';

            if (dpItems.length === 0) {
                dpCartBody.innerHTML = `
                    <tr>
                        <td colspan="6" style="text-align:center; color:#6b7280;">
                            Belum ada item di keranjang.
                        </td>
                    </tr>
                `;
                totalBayar.value = 0;
                dpTotalText.textContent = '0';
                return;
            }

            let grandTotal = 0;
            dpCartBody.innerHTML = '';

            dpItems.forEach((item, idx) => {
                const subtotal = item.qty * item.harga;
                grandTotal += subtotal;

                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${escapeHtml(item.kode)}</td>
                    <td>${escapeHtml(item.nama)}</td>
                    <td>${item.qty}</td>
                    <td>${item.harga.toLocaleString('id-ID')}</td>
                    <td>${subtotal.toLocaleString('id-ID')}</td>
                    <td>
                        <button type="button" class="dp-btn-del" onclick="hapusDpItem(${idx})">Hapus</button>
                    </td>
                `;
                dpCartBody.appendChild(tr);

                dpHiddenItems.insertAdjacentHTML('beforeend', `
                    <input type="hidden" name="items[${idx}][produk_id]" value="${escapeHtml(item.id)}">
                    <input type="hidden" name="items[${idx}][qty]" value="${item.qty}">
                    <input type="hidden" name="items[${idx}][harga]" value="${item.harga}">
                `);
            });

            totalBayar.value = grandTotal;
            dpTotalText.textContent = grandTotal.toLocaleString('id-ID');
        }

        window.hapusDpItem = function (idx) {
            dpItems.splice(idx, 1);
            renderDpCart();
        };

        dpBtnTambah.addEventListener('click', function () {
            const opt = dpProdukSelect.options[dpProdukSelect.selectedIndex];
            const id = dpProdukSelect.value;
            const qty = parseInt(dpQty.value, 10);
            const harga = parseFloat(dpHarga.value);

            if (!id) {
                alert('Pilih produk terlebih dahulu.');
                return;
            }
            if (isNaN(qty) || qty < 1) {
                alert('Qty minimal 1.');
                return;
            }
            if (isNaN(harga) || harga < 0) {
                alert('Harga tidak valid.');
                return;
            }

            const existing = dpItems.findIndex(x => String(x.id) === String(id));
            if (existing !== -1) {
                dpItems[existing].qty += qty;
                dpItems[existing].harga = harga;
            } else {
                dpItems.push({
                    id: id,
                    kode: opt.dataset.kode || '',
                    nama: opt.dataset.nama || opt.text,
                    qty: qty,
                    harga: harga,
                });
            }

            renderDpCart();
            dpProdukSelect.value = '';
            dpQty.value = 1;
            dpHarga.value = 0;
        });

        formDataPembelian.addEventListener('submit', function (e) {
            if (dpItems.length === 0) {
                e.preventDefault();
                alert('Tambahkan minimal 1 produk ke keranjang sebelum menyimpan.');
            }
        });
    </script>
</body>
</html>
