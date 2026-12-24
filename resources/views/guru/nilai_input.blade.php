@extends('layouts.guru')

@section('content')
<style>
    body {
        background-color: #f5f7f6;
    }

    .kelola-nilai {
        --hijau: #315f50;
        --hijau-muda: #dcfce7;
        --border: #d5e4d9;
        --bayangan: 0 2px 4px rgba(34, 80, 55, 0.15);
        color: #111;
        font-family: inherit;
    }
    .kelola-nilai * { box-sizing: border-box; }

    /* CARD INFO ATAS */
    .kelola-nilai .header-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 17px;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        box-shadow: var(--bayangan);
        margin-bottom: 16px;
        flex-wrap: wrap;
    }
    .kelola-nilai .btn-back {
        width: 45px;
        height: 45px;
        flex: 0 0 45px;
        border-radius: 50%;
        background: var(--hijau-muda);
        color: var(--hijau);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        text-decoration: none;
    }
    .kelola-nilai .header-info {
        min-width: 0;
    }
    .kelola-nilai .header-info h3 {
        margin: 0 0 6px;
        font-weight: 700;
        font-size: 1.25rem;
        color: #111;
    }
    .kelola-nilai .header-info p {
        margin: 2px 0 0;
        font-size: 0.85rem;
        font-weight: 500;
        color: #111;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .kelola-nilai .header-info p i {
        width: 16px;
        text-align: center;
        font-size: 0.85rem;
        color: #111;
    }
    .kelola-nilai .header-actions {
        margin-left: auto;
    }
    .kelola-nilai .btn-simpan-semua {
        background: var(--hijau);
        color: #fff;
        border: none;
        border-radius: 6px;
        padding: 8px 16px;
        font-size: 0.8rem;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
        transition: 0.2s;
    }
    .kelola-nilai .btn-simpan-semua:hover {
        background: #234b3e;
    }
    .kelola-nilai .btn-simpan-semua i {
        font-size: 0.9rem;
    }

   /* CARD TABEL */
.kelola-nilai .table-card {
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 10px;
    box-shadow: var(--bayangan);
    overflow: hidden;
}
.kelola-nilai .table {
    width: 100%;
    margin: 0;
    border-collapse: collapse;
}
.kelola-nilai .table thead {
    background: #E7EFEB;
}
.kelola-nilai .table thead th {
    border: none;
    font-weight: 700;
    padding: 14px 16px;
    font-size: 0.8rem;
    color: #111;
    text-transform: uppercase;
    letter-spacing: 0.025em;
    white-space: nowrap;
}
.kelola-nilai .table thead th:nth-child(1) { text-align: left; width: 70px; }
.kelola-nilai .table thead th:nth-child(2) { text-align: left; }
.kelola-nilai .table thead th:nth-child(3) { text-align: center; width: 220px; }

.kelola-nilai .table tbody td {
    vertical-align: middle;
    padding: 12px 16px;
    border-bottom: 1px solid #d6e4da;
    font-size: 0.8rem;
    font-weight: 500;
    background: #fff;
}
.kelola-nilai .table tbody tr:last-child td {
    border-bottom: none;
}
.kelola-nilai .table tbody td:nth-child(1) {
    text-align: left;
    font-weight: 700;
}
.kelola-nilai .table tbody td:nth-child(2) {
    text-align: left;
    font-weight: 700;
}
.kelola-nilai .table tbody td:nth-child(3) {
    text-align: center;
}

/* INPUT NILAI + STEPPER DI KANAN */
.kelola-nilai .nilai-wrapper {
    display: inline-flex;
    align-items: center;
    justify-content: space-between;
    gap: 4px;
    border: 1px solid #d5d5d5;
    border-radius: 8px;
    padding: 3px 8px;
    background: #fff;
    width: 150px;
    max-width: 100%;
    margin: 0 auto;
}
.kelola-nilai .nilai-input {
    width: 100%;
    text-align: left;
    border: none;
    outline: none;
    font-size: 0.8rem;
    font-weight: 600;
    color: #111;
    padding: 4px 0 4px 6px;
    background: transparent;
    -moz-appearance: textfield;
}
.kelola-nilai .nilai-input::-webkit-outer-spin-button,
.kelola-nilai .nilai-input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}
.kelola-nilai .nilai-input:focus {
    outline: none;
    box-shadow: none;
}
.kelola-nilai .nilai-stepper {
    display: inline-flex;
    align-items: center;
    gap: 2px;
    flex-shrink: 0;
}
.kelola-nilai .btn-nilai-prev,
.kelola-nilai .btn-nilai-next {
    background: transparent;
    border: none;
    color: #444;
    font-size: 0.85rem;
    cursor: pointer;
    padding: 2px 4px;
    line-height: 1;
    display: flex;
    align-items: center;
    justify-content: center;
}
.kelola-nilai .btn-nilai-prev:hover,
.kelola-nilai .btn-nilai-next:hover {
    color: var(--hijau);
}
    /* INPUT NILAI + STEPPER */
    .kelola-nilai .nilai-wrapper {
        display: inline-flex;
        align-items: center;
        gap: calc(40 * var(--u-figma));
        min-height: calc(210 * var(--u-figma));
        margin-bottom: calc(26 * var(--u-figma));
        padding: calc(28 * var(--u-figma)) calc(42 * var(--u-figma)) calc(28 * var(--u-figma)) calc(36 * var(--u-figma));
        border: 1px solid #d5efdc;
        border-radius: calc(24 * var(--u-figma));
        background: #ffffff;
        box-shadow: 0 calc(4 * var(--u-figma)) calc(6 * var(--u-figma)) rgba(0, 92, 75, 0.25);
    }

    .btn-back {
        display: flex;
        width: calc(66 * var(--u-figma));
        height: calc(66 * var(--u-figma));
        flex: 0 0 calc(66 * var(--u-figma));
        align-items: center;
        justify-content: center;
        gap: 4px;
        border: 1px solid #d5d5d5;
        border-radius: 6px;
        padding: 2px 4px;
        background: #fff;
        width: 140px;
        max-width: 100%;
        margin: 0 auto;
    }
    .kelola-nilai .nilai-input {
        width: 100%;
        text-align: center;
        border: none;
        outline: none;
        font-size: 0.8rem;
        font-weight: 600;
        color: #111;
        padding: 4px 0;
        background: transparent;
        -moz-appearance: textfield;
    }
    .kelola-nilai .nilai-input::-webkit-outer-spin-button,
    .kelola-nilai .nilai-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    .kelola-nilai .nilai-input:focus {
        outline: none;
        box-shadow: none;
    }
    .kelola-nilai .btn-nilai-prev,
    .kelola-nilai .btn-nilai-next {
        background: transparent;
        border: none;
        color: #444;
        font-size: 0.8rem;
        cursor: pointer;
        padding: 2px 4px;
        line-height: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        border: 0;
        border-radius: calc(4 * var(--u-figma));
        background: transparent;
        color: #182433;
        cursor: pointer;
        transition: color .15s ease, background-color .15s ease;
    }
    .kelola-nilai .btn-nilai-prev:hover,
    .kelola-nilai .btn-nilai-next:hover {
        color: var(--hijau);
    }

    /* PAGINATION */
    .kelola-nilai .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 6px;
        padding: 14px 12px 16px;
        background: #fff;
    }
    .kelola-nilai .pagination a,
    .kelola-nilai .pagination span {
        display: flex;
        align-items: center;
        gap: calc(8 * var(--u-figma));
    }

    .pagination-controls button,
    .pagination-controls .pagination-ellipsis {
        display: inline-flex;
        min-width: calc(34 * var(--u-figma));
        height: calc(34 * var(--u-figma));
        align-items: center;
        justify-content: center;
        min-width: 30px;
        height: 30px;
        padding: 0 6px;
        border: 1px solid #d5d5d5;
        border-radius: 4px;
        text-decoration: none;
        color: #444;
        font-size: 0.75rem;
        font-weight: 600;
        cursor: pointer;
        background: #fff;
    }
    .kelola-nilai .pagination a:hover {
        background: #f2f7f4;
    }
    .kelola-nilai .pagination .active {
        background: var(--hijau);
        color: #fff;
        border-color: var(--hijau);
    }
    .kelola-nilai .pagination .dots {
        border: none;
        background: transparent;
        cursor: default;
    }
    .kelola-nilai .pagination .dots:hover {
        background: transparent;
        border-color: transparent;
    }

    /* NOTIFIKASI */
    .kelola-nilai .alert-success {
        background: #dcfce7;
        border: 1px solid #86efac;
        color: #166534;
        border-radius: 8px;
        padding: 10px 14px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 14px;
    }

    @media (max-width: 576px) {
        .kelola-nilai .header-card {
            flex-direction: column;
            align-items: flex-start;
        }
        .kelola-nilai .header-actions {
            margin-left: 0;
            width: 100%;
        }
        .kelola-nilai .btn-simpan-semua {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="kelola-nilai">

    <!-- Header Info -->
    <div class="header-card">
        <a href="{{ url('/guru/nilai') }}" class="btn-back">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div class="header-info">
            <h3>{{ $jadwal->kelas }}</h3>
            <p><i class="fa-solid fa-book"></i> {{ $jadwal->mata_pelajaran }}</p>
            <p><i class="fa-regular fa-clock"></i> {{ $jadwal->waktu_mulai }} - {{ $jadwal->waktu_selesai }}</p>
            <p><i class="fa-solid fa-user"></i> {{ $jadwal->guru }}</p>
        </div>
        <div class="header-actions">
            <button type="button" class="btn-simpan-semua" onclick="document.getElementById('formNilai').submit()">
                <i class="fa-solid fa-floppy-disk"></i> Simpan Semua Nilai
            </button>
        </div>
    </div>

    <!-- Notifikasi -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Tabel Input Nilai -->
    <div class="table-card">
        <form id="formNilai" action="{{ url('/guru/nilai/'.$jadwal->id.'/input') }}" method="POST">
            @csrf
            <table class="table">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>Nama Santri</th>
                        <th>Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($santris as $index => $s)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $s->nama }}</td>
                            <td>
                                <div class="nilai-wrapper">
                                    <button type="button" class="btn-nilai-prev" onclick="adjustNilai(this, -1)">&lsaquo;</button>
                                    <input type="number" name="nilai[{{ $s->id }}]" class="nilai-input" min="0" max="100" value="{{ $nilais[$s->id]->nilai ?? '' }}">
                                    <button type="button" class="btn-nilai-next" onclick="adjustNilai(this, 1)">&rsaquo;</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="empty-row">
                            <td colspan="3">Belum ada data santri.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="pagination">
                <a href="#" class="pagination-item">&lsaquo;</a>
                <a href="#" class="pagination-item active">1</a>
                <a href="#" class="pagination-item">2</a>
                <span class="pagination-item dots">...</span>
                <a href="#" class="pagination-item">7</a>
                <a href="#" class="pagination-item">&rsaquo;</a>
            </div>
        </form>
    </div>

</div>

@push('scripts')
<script>
    function adjustNilai(button, delta) {
        const wrapper = button.closest('.nilai-wrapper');
        const input = wrapper.querySelector('.nilai-input');
        let val = parseInt(input.value, 10) || 0;
        val = Math.max(0, Math.min(100, val + delta));
        input.value = val;
        input.dispatchEvent(new Event('input'));
    }

    (() => {
        const table = document.getElementById('nilaiInputTable');
        const pagination = document.getElementById('nilaiInputPagination');
        if (!table || !pagination) return;

        const rows = Array.from(table.querySelectorAll('[data-nilai-row]'));
        const pageSize = 6;
        let currentPage = 1;

        const addPageButton = (label, page, options = {}) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = label;
            button.disabled = Boolean(options.disabled);
            if (options.current) button.setAttribute('aria-current', 'page');
            button.addEventListener('click', () => {
                currentPage = page;
                renderPagination();
            });
            pagination.appendChild(button);
        };

        const renderPagination = () => {
            const pageCount = Math.max(1, Math.ceil(rows.length / pageSize));
            currentPage = Math.min(currentPage, pageCount);
            const firstRow = (currentPage - 1) * pageSize;
            rows.forEach((row, index) => {
                row.hidden = index < firstRow || index >= firstRow + pageSize;
            });
            pagination.replaceChildren();
            addPageButton('‹', currentPage - 1, { disabled: currentPage === 1 });
            const pages = pageCount <= 5
                ? Array.from({ length: pageCount }, (_, index) => index + 1)
                : [...new Set([1, currentPage, currentPage + 1, currentPage + 2, pageCount])].filter((page) => page <= pageCount).sort((a, b) => a - b);
            let previousPage = 0;
            pages.forEach((page) => {
                if (previousPage && page - previousPage > 1) {
                    const ellipsis = document.createElement('span');
                    ellipsis.textContent = '...';
                    ellipsis.className = 'pagination-ellipsis';
                    pagination.appendChild(ellipsis);
                }
                addPageButton(String(page), page, { current: page === currentPage });
                previousPage = page;
            });
            addPageButton('›', currentPage + 1, { disabled: currentPage === pageCount });
        };

        renderPagination();
    })();
</script>
@endpush
@endsection