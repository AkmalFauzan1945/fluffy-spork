<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Store Pages - Suplier</title>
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
                        <h1 class="page-heading">Suplier</h1>
                        <p class="page-sub">Kelola data pemasok, alamat, dan kontak</p>
                    </div>
                    <div class="action-buttons">
                        <a href="{{ route('suplier.create') }}" class="btn-create">+ Tambah Suplier</a>
                    </div>
                </div>

                <div class="table-toolbar">
                    <div class="table-search-box">
                        <input type="text" id="searchSuplier" placeholder="Cari kode, nama, alamat, atau no telepon..." aria-label="Cari suplier">
                    </div>
                </div>

                @php
                    $isCollection = isset($supliers) && (is_iterable($supliers) || $supliers instanceof \Illuminate\Pagination\LengthAwarePaginator);
                    $isPaginator = isset($supliers) && ($supliers instanceof \Illuminate\Pagination\LengthAwarePaginator);
                    $renderedRows = 0;
                @endphp

                <div class="table-responsive">
                    <table class="data-table" id="tabelSuplier">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Alamat</th>
                                <th>No Telepon</th>
                                <th class="col-action">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($isCollection)
                                @foreach ($supliers as $suplier)
                                    @php
                                        $suplierId = $suplier->id ?? null;
                                        $rowKode = trim((string) ($suplier->kode_suplier ?? $suplier->kode ?? ''));
                                        $rowNama = trim((string) ($suplier->nama ?? ''));
                                        $rowAlamat = trim((string) ($suplier->alamat ?? ''));
                                        $rowTelp = trim((string) ($suplier->no_telp ?? $suplier->no_telepon ?? ''));
                                    @endphp
                                    @if ($rowKode !== '' || $rowNama !== '' || $rowAlamat !== '' || $rowTelp !== '')
                                        @php $renderedRows++; @endphp
                                        <tr>
                                            <td class="col-id">{{ $rowKode }}</td>
                                            <td class="col-name">{{ $rowNama }}</td>
                                            <td>{{ $rowAlamat }}</td>
                                            <td>{{ $rowTelp }}</td>
                                            <td class="col-action">
                                                <div class="action-group">
                                                    @if ($suplierId)
                                                        <a href="{{ route('suplier.edit', $suplierId) }}" class="btn-action btn-edit">Edit</a>
                                                        <form action="{{ route('suplier.destroy', $suplierId) }}" method="POST" class="inline-form" onsubmit="return confirm('Yakin hapus data suplier ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn-action btn-delete">Delete</button>
                                                        </form>
                                                    @else
                                                        <span class="btn-action btn-edit disabled">Edit</span>
                                                        <button type="button" class="btn-action btn-delete disabled" disabled>Delete</button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            @else
                                @php
                                    $singleId = $id ?? ($suplier->id ?? null);
                                    $singleKode = trim((string) ($kode_suplier ?? ($kode ?? '')));
                                    $singleNama = trim((string) ($nama ?? ''));
                                    $singleAlamat = trim((string) ($alamat ?? ''));
                                    $singleTelp = trim((string) ($no_telp ?? ($no_telepon ?? '')));
                                @endphp
                                @if ($singleKode !== '' || $singleNama !== '' || $singleAlamat !== '' || $singleTelp !== '')
                                    @php $renderedRows++; @endphp
                                    <tr>
                                        <td class="col-id">{{ $singleKode }}</td>
                                        <td class="col-name">{{ $singleNama }}</td>
                                        <td>{{ $singleAlamat }}</td>
                                        <td>{{ $singleTelp }}</td>
                                        <td class="col-action">
                                            <div class="action-group">
                                                @if ($singleId)
                                                    <a href="{{ route('suplier.edit', $singleId) }}" class="btn-action btn-edit">Edit</a>
                                                    <form action="{{ route('suplier.destroy', $singleId) }}" method="POST" class="inline-form" onsubmit="return confirm('Yakin hapus data suplier ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn-action btn-delete">Delete</button>
                                                    </form>
                                                @else
                                                    <span class="btn-action btn-edit disabled">Edit</span>
                                                    <button type="button" class="btn-action btn-delete disabled" disabled>Delete</button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endif
                            @endif

                            @if ($renderedRows === 0)
                                <tr class="empty-row">
                                    <td colspan="5">Belum ada data suplier.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                @php
                    $totalCount = $isCollection
                        ? ($isPaginator ? $supliers->total() : $renderedRows)
                        : $renderedRows;
                @endphp

                <div class="table-footer">
                    <div class="pagination-info" id="paginationInfo">
                        @if ($isPaginator)
                            Showing {{ $supliers->firstItem() ?? 0 }} to {{ $supliers->lastItem() ?? 0 }} of {{ $supliers->total() }} results
                        @else
                            Showing {{ $totalCount > 0 ? 1 : 0 }} to {{ min(5, $totalCount) }} of {{ $totalCount }} results
                        @endif
                    </div>

                    <div class="pagination-controls" id="paginationControls">
                        @if ($isPaginator)
                            @if ($supliers->onFirstPage())
                                <span class="page-btn disabled">Previous</span>
                            @else
                                <a href="{{ $supliers->previousPageUrl() }}" class="page-btn">Previous</a>
                            @endif

                            @foreach ($supliers->getUrlRange(1, $supliers->lastPage()) as $page => $url)
                                @if ($page == $supliers->currentPage())
                                    <span class="page-btn active">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                                @endif
                            @endforeach

                            @if ($supliers->hasMorePages())
                                <a href="{{ $supliers->nextPageUrl() }}" class="page-btn page-next">Next</a>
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
            const searchInput = document.getElementById('searchSuplier');
            const tbody = document.querySelector('#tabelSuplier tbody');
            if (!tbody) return;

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