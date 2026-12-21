<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembelian</title>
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
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-panel">
                <div class="table-panel-header">
                    <div>
                        <h1 class="page-heading">Pembelian</h1>
                        <p class="page-sub">Kelola data bukti pembelian, tanggal, supplier, dan total bayar</p>
                    </div>
                    <div class="action-buttons">
                        <a href="{{ route('pembelian.create') }}" class="btn-create">+ Tambah Pembelian</a>
                    </div>
                </div>

                <div class="table-toolbar">
                    <div class="table-search-box">
                        <input type="text" id="searchPembelian" placeholder="Cari no bukti, tanggal, atau supplier..." aria-label="Cari pembelian">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="data-table" id="tabelPembelian">
                        <thead>
                            <tr>
                                <th>No Bukti</th>
                                <th>Tanggal Pembelian</th>
                                <th>Supplier</th>
                                <th>Total Bayar</th>
                                <th class="col-action">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pembelians as $item)
                                <tr>
                                    <td class="col-id">{{ $item->no_bukti_pembelian }}</td>
                                    <td>{{ $item->tanggal_pembelian }}</td>
                                    <td class="col-name">{{ optional($item->supplier)->nama ?? $item->supplier_id }}</td>
                                    <td>Rp {{ number_format((int) ($item->total_bayar ?? 0), 0, ',', '.') }}</td>
                                    <td class="col-action">
                                        <div class="action-group">
                                            <a href="{{ route('pembelian.edit', $item->id) }}" class="btn-action btn-edit">Edit</a>
                                            <form action="{{ route('pembelian.destroy', $item->id) }}" method="POST" class="inline-form" onsubmit="return confirm('Yakin hapus data pembelian ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action btn-delete">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr class="empty-row">
                                    <td colspan="5">Belum ada data pembelian.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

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
