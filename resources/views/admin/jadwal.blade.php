@extends('layouts.app')

@section('content')
<style>
    .jadwal-admin-page { padding-bottom: 30px; }
    .jadwal-admin-page .page-header {
        display: flex;
        align-items: center;
        gap: 14px;
        margin: 27px 0 30px 32px;
    }
    .jadwal-admin-page .page-header .icon-box {
        width: 66px;
        height: 66px;
        flex: 0 0 66px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #DCFCE7;
        color: #005C4B;
        font-size: 1.8rem;
    }
    .jadwal-admin-page .page-header h2 { margin: 0; color: #111; font-size: 30px; font-weight: 700; line-height: 1.2; }
    .jadwal-admin-page .page-header p { margin: 2px 0 0; color: #111; font-size: 16px; font-weight: 600; }
    .jadwal-admin-page .section-heading { margin: 22px 18px 12px 50px; }
    .jadwal-admin-page .section-heading h3 { margin: 0; color: #111; font-size: 20px; font-weight: 700; }
    .jadwal-admin-page .class-list { margin: 0 18px 0 45px; }
    .jadwal-admin-page .class-card {
        min-height: 146px;
        margin-bottom: 16px;
        padding: 22px 18px;
        display: flex;
        align-items: center;
        gap: 18px;
        border: 1px solid #d5efdc;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 3px 5px rgba(0, 100, 60, .32);
    }
    .jadwal-admin-page .class-card .left { display: flex; align-items: center; gap: 16px; flex: 1 1 auto; min-width: 0; }
    .jadwal-admin-page .class-icon {
        width: 58px;
        height: 58px;
        flex: 0 0 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #DCFCE7;
        color: #005C4B;
        font-size: 1.8rem;
    }
    .jadwal-admin-page .class-info { min-width: 0; }
    .jadwal-admin-page .class-info h5 { margin: 0 0 5px; color: #111; font-size: 16px; font-weight: 700; }
    .jadwal-admin-page .class-details { display: grid; gap: 2px; color: #111; font-size: 11px; font-weight: 600; line-height: 1.3; }
    .jadwal-admin-page .class-detail { display: flex; align-items: center; gap: 6px; }
    .jadwal-admin-page .class-detail i { width: 14px; flex: 0 0 14px; text-align: center; font-size: 11px; }
    .jadwal-admin-page .class-details-top { display: flex; flex-wrap: wrap; column-gap: 18px; row-gap: 3px; }
    .jadwal-admin-page .room-detail { font-style: italic; }
    .jadwal-admin-page .class-actions { flex: 0 0 244px; }
    .jadwal-admin-page .badge-pertemuan {
        width: fit-content;
        display: flex;
        align-items: center;
        gap: 6px;
        margin: 0 0 7px auto;
        padding: 5px 12px;
        border-radius: 20px;
        background: #DCFCE7;
        color: #005C4B;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }
    .jadwal-admin-page .action-row { display: flex; align-items: center; justify-content: flex-end; gap: 6px; }
    .jadwal-admin-page .btn-icon {
        width: 44px;
        height: 35px;
        flex: 0 0 44px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 4px;
        text-decoration: none;
        font-size: 18px;
        cursor: pointer;
    }
    .jadwal-admin-page .btn-edit { background: #FEEDCF; color: #E98800; }
    .jadwal-admin-page .btn-delete { background: #FEE2E2; color: #B91C1C; }
    .jadwal-admin-page .btn-atur {
        min-height: 35px;
        padding: 7px 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: 1px solid #005C4B;
        border-radius: 6px;
        background: #fff;
        color: #111;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        transition: background-color .2s, color .2s;
    }
    .jadwal-admin-page .btn-atur:hover { background: #005C4B; color: #fff; }
    @media (max-width: 767.98px) {
        .jadwal-admin-page .page-header { margin: 8px 0 22px; }
        .jadwal-admin-page .page-header .icon-box { width: 50px; height: 50px; flex-basis: 50px; font-size: 1.35rem; }
        .jadwal-admin-page .page-header h2 { font-size: 1.4rem; }
        .jadwal-admin-page .page-header p { font-size: .85rem; }
        .jadwal-admin-page .section-heading { margin: 0 0 10px; }
        .jadwal-admin-page .class-list { margin: 0; }
        .jadwal-admin-page .class-card { align-items: flex-start; flex-direction: column; padding: 16px; }
        .jadwal-admin-page .class-card .left { width: 100%; align-items: flex-start; }
        .jadwal-admin-page .class-icon { width: 48px; height: 48px; flex-basis: 48px; font-size: 1.4rem; }
        .jadwal-admin-page .class-details-top { flex-direction: column; gap: 3px; }
        .jadwal-admin-page .class-actions { width: 100%; flex-basis: auto; }
        .jadwal-admin-page .badge-pertemuan { margin-left: 0; }
        .jadwal-admin-page .action-row { justify-content: flex-start; flex-wrap: wrap; }
    }
</style>

<div class="jadwal-admin-page">
@if(session('error'))
    <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
@endif
@if(session('success'))
    <div class="alert alert-success" role="alert">{{ session('success') }}</div>
@endif

    <div class="page-header">
    <div class="icon-box"><i class="fa-regular fa-calendar-check"></i></div>
    <div>
        <h2>Kelola Jadwal</h2>
        <p>Kelola data Jadwal TQA Darussalam</p>
    </div>
</div>

<div class="section-heading">
    <h3>Daftar Kelas</h3>
</div>

<div class="class-list">
    @forelse ($kelas as $item)
        <article class="class-card">
            <div class="left">
                <div class="class-icon"><i class="fa-solid fa-door-open" aria-hidden="true"></i></div>
                <div class="class-info">
                    <h5>{{ strtoupper($item->nama_kelas) }}</h5>
                    <div class="class-details">
                        <div class="class-details-top">
                            <span class="class-detail"><i class="fa-solid fa-users"></i> Kapasitas: {{ $item->kapasitas }}</span>
                            <span class="class-detail"><i class="fa-solid fa-user-group"></i> Jumlah Santri: {{ $item->jumlah_santri ?? 0 }}</span>
                        </div>
                        <div class="class-detail">
                            <i class="fa-solid fa-location-dot"></i>
                            <em class="room-detail">
                                @if($item->ruangan)
                                    {{ $item->ruangan }} (Dalam Masjid)
                                @else
                                    Belum diatur
                                @endif
                            </em>
                        </div>
                        <div class="class-detail"><i class="fa-solid fa-book"></i> Mapel: {{ $item->mata_pelajaran ?? '-' }}</div>
                        <div class="class-detail"><i class="fa-solid fa-user"></i> Guru: {{ $item->guru ?? '-' }}</div>
                    </div>
                </div>
            </div>

            <div class="class-actions">
                <div class="badge-pertemuan">
                    <i class="fa-solid fa-calendar-day" aria-hidden="true"></i>
                    {{ $item->jumlah_pertemuan ?? 0 }} Pertemuan
                </div>
                <div class="action-row">
                    <a href="{{ url('/admin/kelas/'.$item->id.'/edit') }}" class="btn-icon btn-edit" title="Edit kelas" aria-label="Edit kelas">
                        <i class="fa-solid fa-pencil"></i>
                    </a>
                    <form action="{{ url('/admin/kelas/'.$item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-icon btn-delete" title="Hapus kelas" aria-label="Hapus kelas">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>
                    <a href="{{ url('/admin/jadwal/'.$item->id.'/atur') }}" class="btn-atur">
                        Atur Jadwal <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </article>
    @empty
        <div class="alert alert-info">Belum ada data kelas. Silakan tambah kelas terlebih dahulu di menu Kelola Kelas.</div>
    @endforelse

</div>
</div>

@endsection