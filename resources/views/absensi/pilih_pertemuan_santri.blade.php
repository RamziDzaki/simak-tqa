<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Pertemuan - SIMAK TQA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4 text-center">
                    <h4 class="fw-bold mb-2">Absensi Santri</h4>
                    <p class="text-muted mb-1">{{ $santri->nama }}</p>
                    <span class="badge bg-success-subtle text-success">Kelas {{ $santri->kelas }}</span>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Pilih Pertemuan Hari Ini</h5>

                    @forelse ($pertemuans as $pertemuan)
                        <div class="border rounded-3 p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                                <div>
                                    <div class="fw-semibold">{{ $pertemuan->jadwal->mata_pelajaran ?? '-' }}</div>
                                    <div class="text-muted small">
                                        Guru: {{ $pertemuan->jadwal->guru ?? '-' }} &middot;
                                        {{ $pertemuan->jadwal->waktu_mulai ?? '-' }} - {{ $pertemuan->jadwal->waktu_selesai ?? '-' }}
                                    </div>
                                    <div class="text-muted small">Pertemuan ke-{{ $pertemuan->pertemuan_ke }}</div>
                                </div>

                                <form action="{{ route('absensi.simpan.santri', $qr_code) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="pertemuan_id" value="{{ $pertemuan->id }}">
                                    <button type="submit" class="btn btn-success btn-sm">
                                        Absen di Pertemuan Ini
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="alert alert-warning mb-0">
                            Tidak ada pertemuan hari ini untuk kelas Anda.
                        </div>
                    @endforelse
                </div>
            </div>

            <p class="text-center text-muted small mt-4 mb-0">SIMAK TQA - Sistem Informasi Manajemen</p>
        </div>
    </div>
</div>

</body>
</html>
