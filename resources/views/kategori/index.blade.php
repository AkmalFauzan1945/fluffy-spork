<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori</title>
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
                        <h1 class="page-heading">Kategori</h1>
                        <p class="page-sub">Kelola daftar kategori produk</p>
                    </div>
                    <div class="action-buttons">
                        <a href="{{ route('kategori.create') }}" class="btn-create">+ Tambah Kategori</a>
                    </div>
                </div>

                <div class="table-toolbar">
                    <div class="table-search-box">
                        <input type="text" id="searchKategori" placeholder="Cari kategori..." aria-label="Cari kategori">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="data-table" id="tabelKategori">
                        <thead>
                            <tr>
                                <th class="col-id">Nomor</th>
                                <th>Nama Kategori</th>
                                <th class="col-action">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kategori as $item)
                                <tr>
                                    <td class="col-id">{{ $item->id }}</td>
                                    <td class="col-name">{{ $item->nama_kategori }}</td>
                                    <td class="col-action">
                                        <div class="action-group">
                                            <a href="{{ route('kategori.edit', $item->id) }}" class="btn-action btn-edit">Edit</a>

                                            <form action="{{ route('kategori.destroy', $item->id) }}" method="POST" class="inline-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action btn-delete" onclick="return confirm('Yakin hapus kategori ini?')">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr class="empty-row">
                                    <td colspan="3">Belum ada data kategori.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Footer Tabel + Tombol Next Page --}}
                <div class="table-footer">
                    <div class="pagination-info" id="paginationInfo">
                        @if ($kategori instanceof \Illuminate\Pagination\LengthAwarePaginator)
                            Showing {{ $kategori->firstItem() ?? 0 }} to {{ $kategori->lastItem() ?? 0 }} of {{ $kategori->total() }} results
                        @else
                            Showing 1 to {{ min(5, $kategori->count()) }} of {{ $kategori->count() }} results
                        @endif
                    </div>

                    <div class="pagination-controls" id="paginationControls">
                        @if ($kategori instanceof \Illuminate\Pagination\LengthAwarePaginator)
                            @if ($kategori->onFirstPage())
                                <span class="page-btn disabled">Previous</span>
                            @else
                                <a href="{{ $kategori->previousPageUrl() }}" class="page-btn">Previous</a>
                            @endif

                            @foreach ($kategori->getUrlRange(1, $kategori->lastPage()) as $page => $url)
                                @if ($page == $kategori->currentPage())
                                    <span class="page-btn active">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                                @endif
                            @endforeach

                            @if ($kategori->hasMorePages())
                                <a href="{{ $kategori->nextPageUrl() }}" class="page-btn page-next">Next</a>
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
            const searchInput = document.getElementById('searchKategori');
            const tbody = document.querySelector('#tabelKategori tbody');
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