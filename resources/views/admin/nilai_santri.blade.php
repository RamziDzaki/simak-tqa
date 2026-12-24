@extends('layouts.app')

@section('content')
<style>
    /* ==================== Desktop - 16 (88:2801) ==================== */
    .nilai-santri-page {
        display: flow-root;
        width: 100%;
        margin: 0;
        padding: 0;
        background: #f9fafc;
        font-family: var(--font-family-base);
        color: #182433;
    }

    /* Header: ikon 99 @393/130 (lingkaran #e5f4f1), judul @524/144, subjudul 20px */
    .nilai-santri-page .page-header {
    display: flex;
    align-items: flex-start;
    gap: calc(10 * var(--u-figma)) !important;
    margin: calc(5 * var(--u-figma)) 0 calc(40 * var(--u-figma)) calc(-22 * var(--u-figma));
}
    .nilai-santri-page .page-header .icon-box {
        display: flex;
        width: calc(99 * var(--u-figma));
        height: calc(99 * var(--u-figma));
        flex: 0 0 calc(99 * var(--u-figma));
        align-items: center;
        justify-content: center;
        padding: 0 !important;
        border-radius: 50%;
        background: #e5f4f1;
        color: #0c6b53;
        text-decoration: none;
        transition: background-color .2s;
    }
    .nilai-santri-page .page-header .icon-box:hover { background: #d9eeea; }
    .nilai-santri-page .page-header .icon-box svg {
        display: block;
        width: calc(44 * var(--u-figma));
        height: calc(44 * var(--u-figma));
    }
    .nilai-santri-page .page-header .page-title {
    min-width: 0;
    padding-top: calc(7 * var(--u-figma));
}
    .nilai-santri-page .page-header h1 {
        margin: 0;
        color: #182433;
        font-size: calc(32 * var(--u-figma));
        font-weight: 700;
        line-height: 1.1;
    }
    .nilai-santri-page .page-header p {
        margin: calc(6 * var(--u-figma)) 0 0;
        color: #182433;
        font-size: calc(20 * var(--u-figma));
        font-weight: 600;
        line-height: 1.25;
    }

    /* Kartu filter 998x140 @418/241 */
    .nilai-santri-page .filter-card {
        display: flex;
        width: calc(998 * var(--u-figma));
        height: calc(140 * var(--u-figma));
        align-items: flex-start;
        gap: calc(34 * var(--u-figma)) !important;
        margin: 0 0 calc(16 * var(--u-figma)) calc(3 * var(--u-figma));
        padding: calc(24 * var(--u-figma)) 0 0 calc(54 * var(--u-figma)) !important;
        border: 1px solid #dce2e7 !important;
        border-radius: calc(10 * var(--u-figma));
        background: #fff;
        box-shadow: 0 calc(4 * var(--u-figma)) calc(4 * var(--u-figma)) rgba(97, 181, 92, .5) !important;
    }
    .nilai-santri-page .filter-field {
        flex: 0 0 auto;
        min-width: 0;
        margin: 0;
    }
    .nilai-santri-page .filter-field-kelas { width: calc(262 * var(--u-figma)); }
    .nilai-santri-page .filter-field-mapel { width: calc(186 * var(--u-figma)); }
    .nilai-santri-page .filter-field-tahun { width: calc(155 * var(--u-figma)); }
    .nilai-santri-page .filter-field-semester { width: calc(180 * var(--u-figma)); }
    .nilai-santri-page .filter-field label {
        display: block;
        margin: 0 0 calc(6 * var(--u-figma)) 0 !important;
        padding-left: calc(4 * var(--u-figma));
        color: #182433;
        font-size: calc(19 * var(--u-figma));
        font-weight: 600;
        line-height: calc(28 * var(--u-figma));
    }
    .nilai-santri-page .filter-field select,
    .nilai-santri-page .filter-field input {
        display: block;
        width: 100%;
        height: calc(51 * var(--u-figma));
        margin: 0;
        padding: 0 calc(42 * var(--u-figma)) 0 calc(15 * var(--u-figma));
        border: 1px solid #dce2e7 !important;
        border-radius: calc(10 * var(--u-figma));
        background-color: #fff;
        color: #182433;
        font-family: var(--font-family-base);
        font-size: calc(20 * var(--u-figma));
        font-weight: 600;
        line-height: calc(28 * var(--u-figma));
        outline: none;
        box-shadow: none;
        -webkit-appearance: none;
        appearance: none;
    }
    .nilai-santri-page .filter-field select:focus,
    .nilai-santri-page .filter-field input:focus { border-color: #0c6b53 !important; }
    .nilai-santri-page .select-wrap,
    .nilai-santri-page .input-wrap { position: relative; }
    .nilai-santri-page .select-chevron {
        position: absolute;
        top: 50%;
        right: calc(14 * var(--u-figma));
        display: block;
        color: #465362;
        font-size: calc(17 * var(--u-figma));
        line-height: 1;
        pointer-events: none;
        transform: translateY(-50%);
    }
    .nilai-santri-page .calendar-icon {
        position: absolute;
        top: 50%;
        right: calc(7 * var(--u-figma));
        display: flex;
        width: calc(30 * var(--u-figma));
        height: calc(30 * var(--u-figma));
        align-items: center;
        justify-content: center;
        color: #465362;
        pointer-events: none;
        transform: translateY(-50%);
    }
    .nilai-santri-page .calendar-icon svg {
        display: block;
        width: calc(23 * var(--u-figma));
        height: calc(25 * var(--u-figma));
    }

    /* Tombol Tampilkan 297x57 @750/397 */
    .nilai-santri-page .filter-actions {
        display: flex;
        justify-content: flex-start;
        margin: 0 0 calc(18 * var(--u-figma)) calc(335 * var(--u-figma));
    }
    .nilai-santri-page .filter-button {
        display: inline-flex;
        width: calc(297 * var(--u-figma));
        height: calc(57 * var(--u-figma));
        align-items: center;
        justify-content: center;
        gap: calc(24 * var(--u-figma)) !important;
        padding: 0 !important;
        border: 0;
        border-radius: calc(7 * var(--u-figma));
        background: #0c6b53;
        color: #fff;
        font-family: var(--font-family-base);
        font-size: calc(17 * var(--u-figma));
        font-weight: 600;
        line-height: 1;
        cursor: pointer;
        transition: background-color .2s;
    }
    .nilai-santri-page .filter-button:hover { background: #0a5a46; }
    .nilai-santri-page .filter-button svg {
        display: block;
        width: calc(30 * var(--u-figma));
        height: calc(34 * var(--u-figma));
        flex: 0 0 auto;
    }

    /* Frame tabel 1045 @380/472 (sesuai checklist pengguna; rect putih Figma 998 @417) */
    .nilai-santri-page .table-frame {
        width: calc(1045 * var(--u-figma));
        margin-left: calc(-35 * var(--u-figma));
    }
    .nilai-santri-page .table-card {
        display: flex;
        width: calc(1045 * var(--u-figma));
        height: calc(535 * var(--u-figma));
        flex-direction: column;
        margin-left: 0;
        overflow: hidden;
        border: 1px solid #dce2e7 !important;
        border-radius: calc(10 * var(--u-figma));
        background: #fff;
        box-shadow: 0 calc(4 * var(--u-figma)) calc(4 * var(--u-figma)) rgba(97, 181, 92, .5) !important;
    }
    .nilai-santri-page .table-toolbar {
        display: flex;
        height: calc(76 * var(--u-figma));
        flex: 0 0 calc(76 * var(--u-figma));
        align-items: center;
        justify-content: space-between;
        margin: 0;
        padding: 0 calc(33 * var(--u-figma)) 0 calc(45 * var(--u-figma)) !important;
        border: 0 !important;
        background: #fff;
    }
    .nilai-santri-page .table-title {
        margin: 0;
        color: #182433;
        font-size: calc(20 * var(--u-figma));
        font-weight: 700;
        line-height: 1.2;
    }
    .nilai-santri-page .export-button {
        display: inline-flex;
        width: calc(245 * var(--u-figma));
        height: calc(54 * var(--u-figma));
        align-items: center;
        justify-content: center;
        gap: calc(24 * var(--u-figma)) !important;
        padding: 0 !important;
        border-width: max(2px, calc(2 * var(--u-figma))) !important;
        border-style: solid !important;
        border-color: #0c6b53 !important;
        border-radius: calc(7 * var(--u-figma));
        background: #fff;
        color: #0c6b53;
        font-family: var(--font-family-base);
        font-size: calc(20 * var(--u-figma));
        font-weight: 600;
        line-height: 1;
        cursor: pointer;
        transition: background-color .2s;
    }
    .nilai-santri-page .export-button:hover { background: #e5f4f1; }
    .nilai-santri-page .export-button svg {
        display: block;
        width: calc(29 * var(--u-figma));
        height: calc(29 * var(--u-figma));
        flex: 0 0 auto;
    }
    .nilai-santri-page .table-scroll {
        flex: 0 0 auto;
        overflow: visible;
    }
    .nilai-santri-page .nilai-table {
        width: 100%;
        margin: 0;
        border-collapse: collapse;
        table-layout: fixed;
    }
    .nilai-santri-page .nilai-table thead tr { height: calc(77 * var(--u-figma)); }
    .nilai-santri-page .nilai-table thead th {
        height: calc(77 * var(--u-figma));
        padding: 0;
        border: 0;
        background: #f1f7f5;
        color: #0c6b53;
        font-family: var(--font-family-base);
        font-size: calc(18 * var(--u-figma));
        font-weight: 700;
        line-height: 1.2;
        text-align: center;
        text-transform: none;
        vertical-align: middle;
        white-space: nowrap;
    }
    .nilai-santri-page .nilai-table thead th:nth-child(1) { width: calc(100 * var(--u-figma)); }
    .nilai-santri-page .nilai-table thead th:nth-child(1),
    .nilai-santri-page .nilai-table tbody td:nth-child(1) { padding-left: calc(36 * var(--u-figma)); }
    .nilai-santri-page .nilai-table thead th:nth-child(2) { width: calc(233 * var(--u-figma)); padding-left: calc(6 * var(--u-figma)); text-align: left; }
    .nilai-santri-page .nilai-table thead th:nth-child(3) { width: calc(120 * var(--u-figma)); }
    .nilai-santri-page .nilai-table thead th:nth-child(4) { width: calc(166 * var(--u-figma)); }
    .nilai-santri-page .nilai-table thead th:nth-child(5) { width: calc(140 * var(--u-figma)); }
    .nilai-santri-page .nilai-table thead th:nth-child(6) { width: calc(150 * var(--u-figma)); }
    .nilai-santri-page .nilai-table thead th:nth-child(7) { width: calc(134 * var(--u-figma)); }
    .nilai-santri-page .nilai-table tbody tr { height: calc(66 * var(--u-figma)); }
    .nilai-santri-page .nilai-table tbody td {
        height: calc(66 * var(--u-figma));
        padding: 0;
        border-bottom-width: max(2px, calc(2 * var(--u-figma)));
        border-bottom-style: solid;
        border-bottom-color: #e9edf0;
        background: #fff;
        color: #182433;
        font-family: var(--font-family-base);
        font-size: calc(16 * var(--u-figma));
        font-weight: 600;
        line-height: 1.2;
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
    }
    .nilai-santri-page .nilai-table tbody td.cell-name {
        padding-left: calc(6 * var(--u-figma));
        text-align: left;
    }
    .nilai-santri-page .status-badge {
        display: inline-flex;
        width: calc(115 * var(--u-figma));
        height: calc(42 * var(--u-figma));
        align-items: center;
        justify-content: center;
        padding: 0;
        border-radius: calc(7 * var(--u-figma));
        font-family: var(--font-family-base);
        font-size: calc(15 * var(--u-figma));
        font-weight: 600;
        line-height: 1;
        white-space: nowrap;
    }
    .nilai-santri-page .status-lulus { background: #e6f8ec; color: #096147; }
    .nilai-santri-page .status-tidak-lulus { background: #ffe5e5; color: #c81e1e; }
    .nilai-santri-page .status-belum-lengkap { background: #fdebc8; color: #92400e; }
    .nilai-santri-page .detail-button {
        display: inline-flex;
        width: calc(74 * var(--u-figma));
        height: calc(34 * var(--u-figma));
        align-items: center;
        justify-content: center;
        padding: 0;
        border: 0;
        border-radius: calc(7 * var(--u-figma));
        background: #d9f2e6;
        color: #0c6b53;
        font-family: var(--font-family-base);
        font-size: calc(15 * var(--u-figma));
        font-weight: 600;
        line-height: 1;
        cursor: pointer;
        transition: background-color .2s;
    }
    .nilai-santri-page .detail-button:hover { background: #c7ead9; }

    /* Pagination 35x33, border #000, radius 2 */
    .nilai-santri-page .pagination-bar {
        display: flex;
        flex: 1 1 auto;
        align-items: flex-start;
        justify-content: center;
        padding-top: calc(8 * var(--u-figma));
        background: #fff;
    }
    .nilai-santri-page .pagination-list {
        display: flex;
        align-items: center;
        gap: calc(4 * var(--u-figma));
        margin: 0;
        padding: 0;
        list-style: none;
    }
    .nilai-santri-page .page-link {
        display: flex;
        width: calc(35 * var(--u-figma));
        height: calc(33 * var(--u-figma));
        align-items: center;
        justify-content: center;
        padding: 0;
        border: 1px solid #000;
        border-radius: calc(2 * var(--u-figma));
        background: #fff;
        color: #182433;
        font-family: var(--font-family-base);
        font-size: calc(18 * var(--u-figma));
        font-weight: 500;
        line-height: 1;
        text-decoration: none;
        transition: background-color .15s;
    }
    .nilai-santri-page .page-link:hover { background: #f1f7f5; color: #182433; }
    .nilai-santri-page .page-link:focus { background: #fff; color: #182433; box-shadow: none; outline: none; }
    .nilai-santri-page .page-link-prev::before,
    .nilai-santri-page .page-link-next::before {
        content: '';
        display: block;
        width: calc(11 * var(--u-figma));
        height: calc(20 * var(--u-figma));
        background-color: #465362;
        -webkit-mask-position: center;
        -webkit-mask-repeat: no-repeat;
        -webkit-mask-size: contain;
        mask-position: center;
        mask-repeat: no-repeat;
        mask-size: contain;
    }
    .nilai-santri-page .page-link-prev::before {
        -webkit-mask-image: url("{{ asset('icons/figma/chevron-left.svg') }}");
        mask-image: url("{{ asset('icons/figma/chevron-left.svg') }}");
    }
    .nilai-santri-page .page-link-next::before {
        -webkit-mask-image: url("{{ asset('icons/figma/chevron-right.svg') }}");
        mask-image: url("{{ asset('icons/figma/chevron-right.svg') }}");
    }

    /* Hilangkan scrollbar konten pada kanvas desktop 1440x1024 agar tidak mengurangi lebar efektif */
   
</style>

<div class="nilai-santri-page">
    <!-- Header Section -->
    <div class="page-header">
    <a href="{{ route('admin.nilai') }}" class="icon-box" aria-label="Kembali">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
    </a>
    <div class="page-title">
        <h1>Nilai Santri</h1>
        <p>Kelola Nilai Santri TQA Darussalam</p>
    </div>
</div>

    <!-- Filter Bar Section -->
    <div class="filter-card bg-white rounded-xl shadow-sm border border-gray-300 p-5 mb-6 flex flex-col md:flex-row items-end gap-4 w-full">
        <div class="filter-field filter-field-kelas w-full md:flex-1">
            <label class="block text-sm font-bold text-gray-800 mb-2">Kelas</label>
            <div class="select-wrap">
                <select class="bg-white border border-gray-300 text-gray-800 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5 font-bold outline-none">
                    <option>Mutawassit A</option>
                </select>
                <i class="fa-solid fa-chevron-down select-chevron" aria-hidden="true"></i>
            </div>
        </div>
        <div class="filter-field filter-field-mapel w-full md:flex-1">
            <label class="block text-sm font-bold text-gray-800 mb-2">Mata Pelajaran</label>
            <div class="select-wrap">
                <select class="bg-white border border-gray-300 text-gray-800 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5 font-bold outline-none">
                    <option>Tahsin</option>
                </select>
                <i class="fa-solid fa-chevron-down select-chevron" aria-hidden="true"></i>
            </div>
        </div>
        <div class="filter-field filter-field-tahun w-full md:flex-1">
            <label class="block text-sm font-bold text-gray-800 mb-2">Tahun</label>
            <div class="input-wrap">
                <input type="text" class="bg-white border border-gray-300 text-gray-800 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5 font-bold outline-none" value="2026">
                <span class="calendar-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </span>
            </div>
        </div>
        <div class="filter-field filter-field-semester w-full md:flex-1">
            <label class="block text-sm font-bold text-gray-800 mb-2">Semester</label>
            <div class="select-wrap">
                <select class="bg-white border border-gray-300 text-gray-800 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5 font-bold outline-none">
                    <option>Ganjil</option>
                </select>
                <i class="fa-solid fa-chevron-down select-chevron" aria-hidden="true"></i>
            </div>
        </div>
    </div>

    <!-- Tombol Tampilkan -->
    <div class="filter-actions flex justify-center mb-6">
        <button class="filter-button bg-teal-800 hover:bg-teal-900 text-white font-bold rounded-lg text-sm px-12 py-3 flex items-center justify-center gap-2 transition">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3 4.5A1.5 1.5 0 0 1 4.5 3h15A1.5 1.5 0 0 1 20.7 5.4l-6.2 7.233V19.5a1.5 1.5 0 0 1-.85 1.35l-3 1.5A1.5 1.5 0 0 1 8.5 21v-8.367L2.3 5.4A1.5 1.5 0 0 1 3 4.5z"></path></svg>
            Tampilkan
        </button>
    </div>

    <!-- Tabel Nilai Section -->
    <div class="table-frame">
        <div class="table-card bg-white rounded-xl shadow-sm border border-gray-300 overflow-hidden">
            <!-- Header Tabel -->
            <div class="table-toolbar flex items-center justify-between p-5 border-b border-gray-200">
                <h2 class="table-title text-xl font-bold text-gray-800">Daftar Nilai Santri</h2>
                <button class="export-button border border-teal-800 text-teal-900 hover:bg-green-50 font-bold rounded-lg text-sm px-4 py-2 flex items-center gap-2 transition">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Export
                </button>
            </div>

            <!-- Isi Tabel -->
            <div class="table-scroll overflow-x-auto">
                <table class="nilai-table w-full text-sm text-left text-gray-700">
                    <thead class="text-sm text-gray-800 bg-gray-100 font-bold">
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Nama Santri</th>
                            <th scope="col">Tahsin</th>
                            <th scope="col">Tahfiz</th>
                            <th scope="col">Tafsir</th>
                            <th scope="col">Status</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Baris 1 -->
                        <tr class="data-row">
                            <td>1</td>
                            <td class="cell-name">Welly Zahra</td>
                            <td>100</td>
                            <td>100</td>
                            <td>100</td>
                            <td><span class="status-badge status-lulus">Lulus</span></td>
                            <td><button class="detail-button">Detail</button></td>
                        </tr>
                        <!-- Baris 2 -->
                        <tr class="data-row">
                            <td>2</td>
                            <td class="cell-name">Welly Cantik</td>
                            <td>0</td>
                            <td>30</td>
                            <td>50</td>
                            <td><span class="status-badge status-tidak-lulus">Tidak Lulus</span></td>
                            <td><button class="detail-button">Detail</button></td>
                        </tr>
                        <!-- Baris 3 -->
                        <tr class="data-row">
                            <td>3</td>
                            <td class="cell-name">Welly Imoet</td>
                            <td>100</td>
                            <td>85</td>
                            <td>90</td>
                            <td><span class="status-badge status-lulus">Lulus</span></td>
                            <td><button class="detail-button">Detail</button></td>
                        </tr>
                        <!-- Baris 4 -->
                        <tr class="data-row">
                            <td>4</td>
                            <td class="cell-name">Welly Zahra</td>
                            <td>100</td>
                            <td>90</td>
                            <td>80</td>
                            <td><span class="status-badge status-lulus">Lulus</span></td>
                            <td><button class="detail-button">Detail</button></td>
                        </tr>
                        <!-- Baris 5 -->
                        <tr class="data-row">
                            <td>5</td>
                            <td class="cell-name">Welly Zahra</td>
                            <td>85</td>
                            <td>90</td>
                            <td>80</td>
                            <td><span class="status-badge status-lulus">Lulus</span></td>
                            <td><button class="detail-button">Detail</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="pagination-bar">
                <nav aria-label="Page navigation">
                    <ul class="pagination-list">
                        <li><a href="#" class="page-link page-link-prev" aria-label="Halaman sebelumnya"></a></li>
                        <li><a href="#" class="page-link">1</a></li>
                        <li><a href="#" class="page-link">2</a></li>
                        <li><a href="#" class="page-link">3</a></li>
                        <li><a href="#" class="page-link">...</a></li>
                        <li><a href="#" class="page-link">10</a></li>
                        <li><a href="#" class="page-link page-link-next" aria-label="Halaman berikutnya"></a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>
@endsection
