@extends('layouts.app')

@section('content')
<style>
    .absensi-guru-detail {
        --u: 1px;
        width: calc(100% - 34px);
        min-width: 0;
        margin: 0 0 0 16px;
        color: #111;
    }
    .absensi-guru-detail .header-custom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: calc(15 * var(--u));
        margin-bottom: calc(20 * var(--u));
    }
    .absensi-guru-detail .header-leading {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: calc(14 * var(--u));
    }
    .absensi-guru-detail .btn-back {
        display: inline-flex;
        width: calc(52 * var(--u));
        height: calc(52 * var(--u));
        flex: 0 0 calc(52 * var(--u));
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: calc(14 * var(--u));
        background: #DCFCE7;
        color: #005C4B;
        font-size: calc(24 * var(--u));
        text-decoration: none;
    }
    .absensi-guru-detail .title-area h1 {
        margin: 0;
        color: #111;
        font-size: calc(24 * var(--u));
        font-weight: 700;
        line-height: 1.2;
    }
    .absensi-guru-detail .title-area p {
        margin: calc(3 * var(--u)) 0 0;
        color: #111;
        font-size: calc(13 * var(--u));
        font-weight: 600;
    }
    .absensi-guru-detail .profile-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: calc(20 * var(--u));
        min-height: calc(172 * var(--u));
        margin-bottom: calc(15 * var(--u));
        padding: calc(18 * var(--u)) calc(22 * var(--u));
        border: 1px solid #d5efdc;
        border-radius: calc(18 * var(--u));
        background: #fff;
        box-shadow: 0 2px 4px rgba(0, 92, 75, .2);
    }
    .absensi-guru-detail .guru-info {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: calc(38 * var(--u));
    }
    .absensi-guru-detail .avatar-box {
        display: flex;
        width: calc(74 * var(--u));
        height: calc(74 * var(--u));
        flex: 0 0 calc(74 * var(--u));
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #DCFCE7;
        color: #005C4B;
        font-size: calc(26 * var(--u));
    }
    .absensi-guru-detail .guru-details h2 {
        margin: 0 0 calc(4 * var(--u));
        color: #111;
        font-size: calc(14 * var(--u));
        font-weight: 700;
    }
    .absensi-guru-detail .guru-details p {
        display: flex;
        align-items: center;
        gap: calc(8 * var(--u));
        margin: 0 0 calc(3 * var(--u));
        color: #111;
        font-size: calc(11 * var(--u));
        font-weight: 600;
        line-height: 1.25;
    }
    .absensi-guru-detail .guru-details p:last-child { margin-bottom: 0; }
    .absensi-guru-detail .guru-details p i {
        width: calc(13 * var(--u));
        text-align: center;
    }
    .absensi-guru-detail .card-actions {
        display: flex;
        flex: 0 0 auto;
        flex-direction: column;
        align-items: flex-end;
        align-self: flex-end;
        gap: calc(8 * var(--u));
    }
    .absensi-guru-detail .btn-export {
        display: inline-flex;
        min-width: calc(205 * var(--u));
        height: calc(46 * var(--u));
        align-items: center;
        justify-content: center;
        gap: calc(12 * var(--u));
        border: 1px solid #005C4B;
        border-radius: calc(6 * var(--u));
        background: #fff;
        color: #111;
        font-size: calc(13 * var(--u));
        font-weight: 600;
        text-decoration: none;
    }
    .absensi-guru-detail .btn-export:hover { background: #f0fbf6; color: #111; }
    .absensi-guru-detail .btn-attendance {
        padding: calc(8 * var(--u)) calc(12 * var(--u));
        border: 0;
        border-radius: calc(6 * var(--u));
        background: #005C4B;
        color: #fff;
        font-size: calc(11 * var(--u));
        font-weight: 600;
        text-decoration: none;
    }
    .absensi-guru-detail .attendance-status { position: absolute; }
    .absensi-guru-detail .table-card {
        overflow: hidden;
        border: 1px solid #d5efdc;
        border-radius: calc(9 * var(--u));
        background: #fff;
        box-shadow: 0 2px 4px rgba(0, 92, 75, .2);
    }
    .absensi-guru-detail .table-responsive { overflow-x: auto; }
    .absensi-guru-detail .attendance-table { min-width: 690px; margin: 0; }
    .absensi-guru-detail .attendance-table thead th {
        height: calc(62 * var(--u));
        padding: calc(10 * var(--u));
        border: 0;
        background: #E7EFEB;
        color: #111;
        font-size: calc(13 * var(--u));
        font-weight: 700;
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
    }
    .absensi-guru-detail .attendance-table tbody td {
        height: calc(53 * var(--u));
        padding: calc(8 * var(--u)) calc(10 * var(--u));
        border-top: 1px solid #c8c8c8;
        color: #111;
        font-size: calc(11 * var(--u));
        font-weight: 600;
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
    }
    .absensi-guru-detail .badge-hadir,
    .absensi-guru-detail .badge-tidak,
    .absensi-guru-detail .badge-belum {
        display: inline-flex;
        min-width: calc(100 * var(--u));
        min-height: calc(30 * var(--u));
        align-items: center;
        justify-content: center;
        padding: calc(5 * var(--u)) calc(13 * var(--u));
        border-radius: 999px;
        font-size: calc(11 * var(--u));
        font-weight: 600;
    }
    .absensi-guru-detail .badge-hadir { background: #DCFCE7; color: #005C4B; }
    .absensi-guru-detail .badge-tidak { background: #FECACA; color: #DC2626; }
    .absensi-guru-detail .badge-belum { background: #E5E7EB; color: #374151; }
    .absensi-guru-detail .btn-detail {
        min-width: calc(58 * var(--u));
        padding: calc(6 * var(--u)) calc(10 * var(--u));
        border: 0;
        border-radius: calc(5 * var(--u));
        background: #005C4B;
        color: #fff;
        font-size: calc(11 * var(--u));
        font-weight: 600;
    }
    .absensi-guru-detail .btn-detail:hover { background: #004b3d; }
    .absensi-guru-detail .empty-row { padding: calc(24 * var(--u)) !important; color: #64716d !important; }
    .absensi-guru-detail .pagination-container {
        display: flex;
        justify-content: center;
        padding: calc(10 * var(--u));
    }
    .absensi-guru-detail .pagination-controls {
        display: flex;
        align-items: center;
        gap: calc(4 * var(--u));
    }
    .absensi-guru-detail .pagination-controls a,
    .absensi-guru-detail .pagination-controls span {
        display: inline-flex;
        min-width: calc(28 * var(--u));
        height: calc(28 * var(--u));
        align-items: center;
        justify-content: center;
        padding: 0 calc(5 * var(--u));
        border: 1px solid #c8c8c8;
        border-radius: 2px;
        background: #fff;
        color: #555;
        font-size: calc(12 * var(--u));
        text-align: center;
        text-decoration: none;
    }
    .absensi-guru-detail .pagination-controls [aria-current="page"] {
        background: #DCFCE7;
        color: #005C4B;
        font-weight: 700;
    }
    .absensi-guru-detail .pagination-controls .pagination-ellipsis {
        color: #555;
    }
    .absensi-guru-detail .pagination-controls .disabled { color: #aaa; }
    .absensi-guru-detail .alert { margin-bottom: calc(12 * var(--u)); }
    @media (max-width: 900px) {
        .absensi-guru-detail { width: 100%; margin: 0; }
    }
    @media (max-width: 575.98px) {
        .absensi-guru-detail .header-custom { align-items: flex-start; }
        .absensi-guru-detail .header-leading { gap: 10px; }
        .absensi-guru-detail .btn-back { width: 44px; height: 44px; flex-basis: 44px; }
        .absensi-guru-detail .title-area h1 { font-size: 20px; }
        .absensi-guru-detail .title-area p { font-size: 11px; }
        .absensi-guru-detail .profile-card { align-items: flex-start; flex-direction: column; padding: 15px; }
        .absensi-guru-detail .guru-info { gap: 14px; }
        .absensi-guru-detail .avatar-box { width: 52px; height: 52px; flex-basis: 52px; }
        .absensi-guru-detail .guru-details h2 { font-size: 13px; }
        .absensi-guru-detail .guru-details p { font-size: 10px; }
        .absensi-guru-detail .card-actions { width: 100%; align-items: stretch; }
        .absensi-guru-detail .btn-export { width: 100%; }
    }
</style>

<div class="absensi-guru-detail">
    <div class="header-custom">
        <div class="header-leading">
            <a href="{{ url('/admin/absensi-guru') }}" class="btn-back" aria-label="Kembali ke daftar guru">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
            </a>
            <div class="title-area">
                <h1>Absensi Guru</h1>
                <p>Kelola Absensi Guru TQA Darussalam</p>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <section class="profile-card" aria-label="Informasi guru">
        <div class="guru-info">
            <div class="avatar-box"><i class="fa-solid fa-chalkboard-user" aria-hidden="true"></i></div>
            <div class="guru-details">
                <h2>{{ $guru->name }}</h2>
                <p><i class="fa-regular fa-address-card" aria-hidden="true"></i>{{ $guru->nip_nik ?: '-' }}</p>
                @if ($jadwal)
                    <p><i class="fa-regular fa-calendar" aria-hidden="true"></i>{{ $jadwal->hari }}</p>
                    <p><i class="fa-solid fa-door-open" aria-hidden="true"></i>{{ $jadwal->kelas }}</p>
                    <p><i class="fa-solid fa-book" aria-hidden="true"></i>{{ $jadwal->mata_pelajaran }}</p>
                    <p><i class="fa-regular fa-clock" aria-hidden="true"></i>{{ \Carbon\Carbon::parse($jadwal->waktu_mulai)->format('H.i') }} - {{ \Carbon\Carbon::parse($jadwal->waktu_selesai)->format('H.i') }}</p>
                @else
                    <p class="text-muted"><i class="fa-regular fa-calendar" aria-hidden="true"></i>Belum ada jadwal.</p>
                @endif
            </div>
        </div>
        <div class="card-actions">
            <a href="{{ url('/admin/absensi-guru/'.$guru->id.'/export') }}" class="btn-export">
                <i class="fa-solid fa-download" aria-hidden="true"></i>Export
            </a>
            @if ($jadwalBelumAbsen)
                <form action="{{ url('/admin/absensi-guru/'.$guru->id.'/absen') }}" method="POST" style="display:inline" onsubmit="return confirm('Catat absensi untuk jadwal hari ini?')">
                    @csrf
                    <button type="submit" class="btn-attendance"><i class="fa-solid fa-check" aria-hidden="true"></i> Absen Hari Ini</button>
                </form>
            @elseif ($jadwalHariIni)
                <span class="attendance-status visually-hidden">Sudah Absen Hari Ini</span>
            @else
                <span class="attendance-status visually-hidden">Tidak Ada Jadwal Hari Ini</span>
            @endif
        </div>
    </section>

    <section class="table-card" aria-label="Riwayat Absensi Guru">
        <div class="table-responsive">
            <table class="table attendance-table">
                <thead>
                    <tr>
                        <th>Pertemuan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pertemuans as $pertemuan)
                        <tr>
                            <td>{{ $pertemuan->pertemuan_ke }}</td>
                            <td>{{ \Carbon\Carbon::parse($pertemuan->tanggal)->locale('id')->isoFormat('D MMM YYYY') }}</td>
                            <td>
                                @if ($pertemuan->jadwal)
                                    {{ \Carbon\Carbon::parse($pertemuan->jadwal->waktu_mulai)->format('H.i') }} - {{ \Carbon\Carbon::parse($pertemuan->jadwal->waktu_selesai)->format('H.i') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if ($pertemuan->status_kehadiran === 'Hadir')
                                    <span class="badge-hadir">Hadir</span>
                                @elseif ($pertemuan->status_kehadiran === 'Tidak Hadir')
                                    <span class="badge-tidak">Tidak Hadir</span>
                                @else
                                    <span class="badge-belum">Belum Absen</span>
                                @endif
                            </td>
                            <td>
                                <button
                                    type="button"
                                    class="btn-detail"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalDetail"
                                    data-nama="{{ $guru->name }}"
                                    data-tanggal="{{ \Carbon\Carbon::parse($pertemuan->tanggal)->locale('id')->isoFormat('D MMM YYYY') }}"
                                    data-status="{{ $pertemuan->status_kehadiran }}"
                                >Detail</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-row text-center">
                                <i class="fa-regular fa-folder-open d-block mb-2" aria-hidden="true"></i>
                                Belum ada riwayat absensi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($pertemuans->hasPages())
            @php
                $lastPage = $pertemuans->lastPage();
                $currentPage = $pertemuans->currentPage();

                if ($lastPage <= 4) {
                    $pagesToShow = range(1, $lastPage);
                } elseif ($currentPage <= 2) {
                    $pagesToShow = [1, 2, 'ellipsis', $lastPage];
                } elseif ($currentPage >= $lastPage - 1) {
                    $pagesToShow = [1, 'ellipsis', $lastPage - 1, $lastPage];
                } else {
                    $pagesToShow = [1, 'ellipsis', $currentPage - 1, $currentPage, $currentPage + 1, 'ellipsis', $lastPage];
                }
            @endphp
            <nav class="pagination-container" aria-label="Pagination absensi guru">
                <div class="pagination-controls">
                    @if ($pertemuans->onFirstPage())
                        <span class="disabled" aria-disabled="true">‹</span>
                    @else
                        <a href="{{ $pertemuans->previousPageUrl() }}" aria-label="Halaman sebelumnya">‹</a>
                    @endif

                    @foreach ($pagesToShow as $page)
                        @if ($page === 'ellipsis')
                            <span class="pagination-ellipsis" aria-hidden="true">…</span>
                        @elseif ($page === $currentPage)
                            <span aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $pertemuans->url($page) }}">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if ($pertemuans->hasMorePages())
                        <a href="{{ $pertemuans->nextPageUrl() }}" aria-label="Halaman berikutnya">›</a>
                    @else
                        <span class="disabled" aria-disabled="true">›</span>
                    @endif
                </div>
            </nav>
        @endif
    </section>
</div>

<div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="modalDetailTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5 fw-bold" id="modalDetailTitle">Detail Absensi</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p><strong>Nama Guru:</strong> <span id="detail-nama"></span></p>
                <p><strong>Tanggal:</strong> <span id="detail-tanggal"></span></p>
                <p><strong>Status:</strong> <span id="detail-status"></span></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const page = document.querySelector('.absensi-guru-detail');
        const updateUnit = () => {
            const unit = Math.min(1.5, Math.max(.9, page.clientWidth / 802));
            page.style.setProperty('--u', `${unit}px`);
        };
        const resizeObserver = new ResizeObserver(updateUnit);
        resizeObserver.observe(page);
        updateUnit();

        document.querySelectorAll('.btn-detail').forEach((button) => {
            button.addEventListener('click', function () {
                document.getElementById('detail-nama').textContent = this.dataset.nama;
                document.getElementById('detail-tanggal').textContent = this.dataset.tanggal;
                document.getElementById('detail-status').textContent = this.dataset.status;
            });
        });
    });
</script>
@endpush
@endsection
