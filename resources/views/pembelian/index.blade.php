<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pembelian</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('access/style.css') }}">
    <style>
        .pb-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }
        .pb-stat-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 14px 16px;
        }
        .pb-stat-label {
            font-size: 0.8rem;
            color: #6b7280;
            margin-bottom: 4px;
        }
        .pb-stat-value {
            font-size: 1.25rem;
            font-weight: 700;
            color: #1f2937;
        }
        .pb-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
            background: #eff6ff;
            color: #1d4ed8;
        }
        .pb-empty-wrap {
            padding: 20px 10px;
            text-align: center;
            color: #6b7280;
        }
        .pb-empty-wrap a {
            display: inline-block;
            margin-top: 8px;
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
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @php
                $collection = method_exists($pembelians, 'getCollection') ? $pembelians->getCollection() : collect($pembelians);
                $totalHalamanIni = $collection->sum(fn ($row) => (int) ($row->total_bayar ?? 0));
                $jumlahTransaksi = method_exists($pembelians, 'total') ? $pembelians->total() : $collection->count();
            @endphp

            <div class="table-panel">
                <div class="table-panel-header">
                    <div>
                        <h1 class="page-heading">Pembelian</h1>
                        <p class="page-sub">Daftar hasil transaksi bukti pembelian, tanggal, supplier, dan total bayar</p>
                    </div>
                    <div class="action-buttons">
                        <a href="{{ route('datapembelian') }}" class="btn-create">
                            <i class="bi bi-plus-lg"></i> Input Data Pembelian
                        </a>
                    </div>
                </div>

                <div class="pb-stats">
                    <div class="pb-stat-card">
                        <div class="pb-stat-label">Total Transaksi</div>
                        <div class="pb-stat-value">{{ number_format($jumlahTransaksi, 0, ',', '.') }}</div>
                    </div>
                    <div class="pb-stat-card">
                        <div class="pb-stat-label">Total Nominal (Halaman Ini)</div>
                        <div class="pb-stat-value">Rp {{ number_format($totalHalamanIni, 0, ',', '.') }}</div>
                    </div>
                </div>

                <div class="table-toolbar">
                    <div class="table-search-box">
                        <input
                            type="text"
                            id="searchPembelian"
                            placeholder="Cari no bukti, tanggal, atau supplier..."
                            aria-label="Cari pembelian"
                        >
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="data-table" id="tabelPembelian">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No Bukti</th>
                                <th>Tanggal Pembelian</th>
                                <th>Supplier</th>
                                <th>Total Bayar</th>
                                <th class="col-action">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pembelians as $item)
                                @php
                                    $nomorUrut = method_exists($pembelians, 'firstItem')
                                        ? ($pembelians->firstItem() + $loop->index)
                                        : $loop->iteration;
                                    $namaSupplier = optional($item->supplier)->nama
                                        ?? optional($item->suplier)->nama
                                        ?? $item->supplier_id;
                                @endphp
                                <tr>
                                    <td>{{ $nomorUrut }}</td>
                                    <td class="col-id">
                                        <span class="pb-badge">{{ $item->no_bukti_pembelian }}</span>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($item->tanggal_pembelian)->format('d/m/Y') }}</td>
                                    <td class="col-name">{{ $namaSupplier }}</td>
                                    <td><strong>Rp {{ number_format((int) ($item->total_bayar ?? 0), 0, ',', '.') }}</strong></td>
                                    <td class="col-action">
                                        <div class="action-group">
                                            <a href="{{ route('pembelian.edit', $item->id) }}" class="btn-action btn-edit">Edit</a>
                                            <form
                                                action="{{ route('pembelian.destroy', $item->id) }}"
                                                method="POST"
                                                class="inline-form"
                                                onsubmit="return confirm('Yakin hapus data pembelian {{ $item->no_bukti_pembelian }}?')"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action btn-delete">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr class="empty-row">
                                    <td colspan="6">
                                        <div class="pb-empty-wrap">
                                            <div>Belum ada data pembelian yang tersimpan.</div>
                                            <a href="{{ route('datapembelian') }}" class="btn-create">Buat Data Pembelian</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if(method_exists($pembelians, 'hasPages'))
                    <div class="table-footer">
                        <div class="pagination-info">
                            Showing {{ $pembelians->firstItem() ?? 0 }} to {{ $pembelians->lastItem() ?? 0 }} of {{ $pembelians->total() }} results
                        </div>

                        <div class="pagination-controls">
                            @if ($pembelians->onFirstPage())
                                <span class="page-btn disabled">Previous</span>
                            @else
                                <a href="{{ $pembelians->previousPageUrl() }}" class="page-btn">Previous</a>
                            @endif

                            @foreach ($pembelians->getUrlRange(1, $pembelians->lastPage()) as $page => $url)
                                @if ($page == $pembelians->currentPage())
                                    <span class="page-btn active">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                                @endif
                            @endforeach

                            @if ($pembelians->hasMorePages())
                                <a href="{{ $pembelians->nextPageUrl() }}" class="page-btn page-next">Next</a>
                            @else
                                <span class="page-btn disabled">Next</span>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </main>
    </div>

    @php include public_path('access/footer.html'); @endphp

    <script>
        (function () {
            const searchInput = document.getElementById('searchPembelian');
            const tbody = document.querySelector('#tabelPembelian tbody');
            if (!tbody || !searchInput) return;

            const rows = Array.from(tbody.querySelectorAll('tr:not(.empty-row)'));
            searchInput.addEventListener('input', function () {
                const q = this.value.trim().toLowerCase();
                rows.forEach(row => {
                    row.style.display = !q || row.textContent.toLowerCase().includes(q) ? '' : 'none';
                });
            });
        })();
    </script>
</body>
</html>
