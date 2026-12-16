@extends('layouts.guru')

@section('content')
<style>
    body {
        background-color: #f3f4f6;
    }
    .header-card {
        background: white;
        border-radius: 16px;
        padding: 24px 32px;
        display: flex;
        align-items: center;
        gap: 24px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        margin-bottom: 24px;
        border: 1px solid #e5e7eb;
    }
    .btn-back {
        background-color: #d1f0e5;
        color: #0b6b4f;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        text-decoration: none;
        flex-shrink: 0;
    }
    .header-info h3 {
        margin: 0;
        font-weight: 700;
        font-size: 1.5rem;
        color: #111;
    }
    .header-info p {
        margin: 4px 0 0;
        font-size: 0.95rem;
        color: #555;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .header-actions {
        margin-left: auto;
    }
    .btn-simpan-semua {
        background-color: #0b6b4f;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 10px 24px;
        font-size: 0.95rem;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .btn-simpan-semua i {
        font-size: 1rem;
    }

    .table-card {
        background: white;
        border-radius: 16px;
        padding: 0;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        border: 1px solid #e5e7eb;
        overflow: hidden;
    }
    .table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 0;
    }
    .table thead {
        background-color: #f3f4f6;
    }
    .table thead th {
        border-bottom: 1px solid #e5e7eb;
        font-weight: 600;
        padding: 16px;
        font-size: 0.9rem;
        color: #374151;
        text-transform: uppercase;
        letter-spacing: 0.025em;
    }
    .table thead th:nth-child(1) { text-align: left; }
    .table thead th:nth-child(2) { text-align: center; }
    .table thead th:nth-child(3) { text-align: right; }
    .table tbody td {
        vertical-align: middle;
        padding: 16px;
        border-bottom: 1px solid #e5e7eb;
    }
    .table tbody tr:last-child td {
        border-bottom: none;
    }
    .table tbody tr:nth-child(even) td {
        background-color: #f9fafb;
    }
    .table tbody td:nth-child(1) { text-align: left; }
    .table tbody td:nth-child(2) { text-align: center; }
    .table tbody td:nth-child(3) { text-align: right; }
    .nilai-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 4px 8px;
        background: #fff;
        width: fit-content;
        margin: 0 auto;
    }
    .nilai-input {
        width: 50px;
        text-align: center;
        border: none;
        outline: none;
        font-size: 1rem;
        font-weight: 600;
        color: #111;
        padding: 4px 0;
        background: transparent;
    }
    .nilai-input:focus {
        outline: none;
        box-shadow: none;
    }
    .btn-nilai-prev,
    .btn-nilai-next {
        background: transparent;
        border: none;
        color: #6b7280;
        font-size: 1rem;
        cursor: pointer;
        padding: 4px 6px;
        line-height: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .btn-nilai-prev:hover,
    .btn-nilai-next:hover {
        color: #0b6b4f;
    }
    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 6px;
        padding: 20px 32px;
        background: #fff;
        border-top: 1px solid #e5e7eb;
    }
    .pagination a,
    .pagination span {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        text-decoration: none;
        color: #374151;
        font-size: 0.9rem;
        font-weight: 500;
        cursor: pointer;
    }
    .pagination a:hover {
        background: #f3f4f6;
        border-color: #9ca3af;
    }
    .pagination .active {
        background: #0b6b4f;
        color: white;
        border-color: #0b6b4f;
    }
    .pagination .dots {
        border: none;
        background: transparent;
        cursor: default;
        color: #6b7280;
    }
    .pagination .dots:hover {
        background: transparent;
        border-color: #d1d5db;
    }
</style>

<!-- Header Info -->
<div class="header-card">
    <a href="{{ url('/guru/nilai') }}" class="btn-back"><i class="fa-solid fa-arrow-left"></i></a>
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
                    <th style="width: 5%;">NO</th>
                    <th style="width: 45%;">Nama Santri</th>
                    <th style="width: 30%;">Nilai</th>
                </tr>
            </thead>
            <tbody>
                @forelse($santris as $index => $s)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $s->nama }}</td>
                        <td>
                            <div class="nilai-wrapper">
                                <button type="button" class="btn-nilai-prev" onclick="adjustNilai(this, -1)"><</button>
                                <input type="number" name="nilai[{{ $s->id }}]" class="nilai-input" min="0" max="100" value="{{ $nilais[$s->id]->nilai ?? '' }}">
                                <button type="button" class="btn-nilai-next" onclick="adjustNilai(this, 1)">></button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted">Belum ada data santri.</td></tr>
                @endforelse
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="pagination">
            <a href="#" class="pagination-item"><</a>
            <a href="#" class="pagination-item active">1</a>
            <a href="#" class="pagination-item">2</a>
            <span class="pagination-item dots">...</span>
            <a href="#" class="pagination-item">7</a>
            <a href="#" class="pagination-item">></a>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function adjustNilai(button, delta) {
        const wrapper = button.closest('.nilai-wrapper');
        const input = wrapper.querySelector('.nilai-input');
        let val = parseInt(input.value) || 0;
        val = Math.max(0, Math.min(100, val + delta));
        input.value = val;
        input.dispatchEvent(new Event('input'));
    }
</script>
@endpush

@endsection