<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Homepage</title>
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

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-panel">
                <div class="table-panel-header">
                    <div>
                        <h1 class="page-heading">Product</h1>
                        <p class="page-sub">Kelola daftar produk, kategori, harga, dan stok</p>
                    </div>
                    <div class="action-buttons">
                        <a href="{{ route('product.create') }}" class="btn-create">+ Tambah Produk</a>
                    </div>
                </div>

                <div class="table-toolbar">
                    <div class="table-search-box">
                        <input type="text" id="searchProduct" placeholder="Cari kode, nama, atau kategori..." aria-label="Cari produk">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="data-table" id="tabelProduct">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stock</th>
                                <th class="col-action">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                                <tr>
                                    <td class="col-id">{{ $product->kode_produk }}</td>
                                    <td class="col-name">{{ $product->nama_produk }}</td>
                                    <td>{{ $product->kategori->nama_kategori ?? 'Tanpa Kategori' }}</td>
                                    <td>Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                                    <td>{{ $product->stok }}</td>
                                    <td class="col-action">
                                        <div class="action-group">
                                            <a href="{{ route('product.edit', $product->id) }}" class="btn-action btn-edit">Edit</a>

                                            <form action="{{ route('product.destroy', $product->id) }}" method="POST" class="inline-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action btn-delete" onclick="return confirm('Yakin hapus produk ini?')">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr class="empty-row">
                                    <td colspan="6">Belum ada data produk.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="table-footer">
                    <div class="pagination-info" id="paginationInfo">
                        @if ($products instanceof \Illuminate\Pagination\LengthAwarePaginator)
                            Showing {{ $products->firstItem() ?? 0 }} to {{ $products->lastItem() ?? 0 }} of {{ $products->total() }} results
                        @else
                            Showing 1 to {{ min(5, $products->count()) }} of {{ $products->count() }} results
                        @endif
                    </div>

                    <div class="pagination-controls" id="paginationControls">
                        @if ($products instanceof \Illuminate\Pagination\LengthAwarePaginator)
                            @if ($products->onFirstPage())
                                <span class="page-btn disabled">Previous</span>
                            @else
                                <a href="{{ $products->previousPageUrl() }}" class="page-btn">Previous</a>
                            @endif

                            @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                                @if ($page == $products->currentPage())
                                    <span class="page-btn active">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                                @endif
                            @endforeach

                            @if ($products->hasMorePages())
                                <a href="{{ $products->nextPageUrl() }}" class="page-btn page-next">Next</a>
                            @else
                                <span class="page-btn disabled">Next</span>
                            @endif
                        @else
                            <button type="button" class="page-btn" id="prevPageBtn">Previous</button>
                            <span id="pageNumbers" class="page-numbers"></span>
                            <button type="button" class="page-btn page-next" id="nextPageBtn">Next</button>
                        @endif
                    </div>
                </div>
            </div>
        </main>
    </div>

    @php include public_path('access/footer.html'); @endphp

    <script>
        (function () {
            const searchInput = document.getElementById('searchProduct');
            const tbody = document.querySelector('#tabelProduct tbody');
            const allRows = Array.from(tbody.querySelectorAll('tr:not(.empty-row)'));
            const infoEl = document.getElementById('paginationInfo');
            const prevBtn = document.getElementById('prevPageBtn');
            const nextBtn = document.getElementById('nextPageBtn');
            const pageNumbersEl = document.getElementById('pageNumbers');

            if (!prevBtn || !nextBtn || !pageNumbersEl) return;

            const perPage = 5;
            let currentPage = 1;

            function getFilteredRows() {
                const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
                if (!q) return allRows;
                return allRows.filter(row => row.textContent.toLowerCase().includes(q));
            }

            function renderPageNumbers(totalPages) {
                pageNumbersEl.innerHTML = '';
                for (let i = 1; i <= totalPages; i++) {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.textContent = i;
                    btn.className = 'page-btn' + (i === currentPage ? ' active' : '');
                    btn.addEventListener('click', () => {
                        currentPage = i;
                        render();
                    });
                    pageNumbersEl.appendChild(btn);
                }
            }

            function render() {
                const filtered = getFilteredRows();
                const total = filtered.length;
                const totalPages = Math.max(1, Math.ceil(total / perPage));

                if (currentPage > totalPages) currentPage = totalPages;

                const startIdx = (currentPage - 1) * perPage;
                const endIdx = Math.min(startIdx + perPage, total);

                allRows.forEach(row => { row.style.display = 'none'; });
                for (let i = startIdx; i < endIdx; i++) {
                    filtered[i].style.display = '';
                }

                if (infoEl) {
                    if (total === 0) {
                        infoEl.textContent = 'Showing 0 to 0 of 0 results';
                    } else {
                        infoEl.textContent = `Showing ${startIdx + 1} to ${endIdx} of ${total} results`;
                    }
                }

                renderPageNumbers(totalPages);

                prevBtn.disabled = currentPage <= 1;
                nextBtn.disabled = currentPage >= totalPages;
                prevBtn.classList.toggle('disabled', currentPage <= 1);
                nextBtn.classList.toggle('disabled', currentPage >= totalPages);
            }

            prevBtn.addEventListener('click', () => {
                if (currentPage > 1) {
                    currentPage--;
                    render();
                }
            });

            nextBtn.addEventListener('click', () => {
                const totalPages = Math.max(1, Math.ceil(getFilteredRows().length / perPage));
                if (currentPage < totalPages) {
                    currentPage++;
                    render();
                }
            });

            if (searchInput) {
                searchInput.addEventListener('input', () => {
                    currentPage = 1;
                    render();
                });
            }

            render();
        })();
    </script>
</body>
</html>