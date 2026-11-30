
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Santri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h4 class="fw-bold text-center mb-2">Absensi Santri</h4>
                    <p class="text-muted text-center mb-4">
                        Silakan pilih nama Anda untuk melakukan absensi.
                    </p>

                    <div class="bg-light rounded-3 p-3 mb-4">
                        <div><strong>Kelas:</strong> {{ $pertemuan->jadwal->kelas }}</div>
                        <div><strong>Mata Pelajaran:</strong> {{ $pertemuan->jadwal->mata_pelajaran }}</div>
                        <div><strong>Pertemuan:</strong> {{ $pertemuan->pertemuan_ke }}</div>
                        <div><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($pertemuan->tanggal)->format('d-m-Y') }}</div>
                    </div>

                    @if ($santris->isEmpty())
                        <div class="alert alert-warning">
                            Belum ada santri aktif di kelas ini.
                        </div>
                    @else
                        <form action="{{ route('absensi.simpan', $qr_code) }}" method="POST">
                            @csrf

                            <label for="santri_id" class="form-label fw-semibold">
                                Pilih Nama Anda
                            </label>

                            <select name="santri_id" id="santri_id"
                                class="form-select mb-3" required>
                                <option value="">-- Pilih Nama Santri --</option>
                                @foreach ($santris as $santri)
                                    <option value="{{ $santri->id }}">
                                        {{ $santri->nama }}
                                    </option>
                                @endforeach
                            </select>

                            @error('santri_id')
                                <div class="text-danger small mb-3">{{ $message }}</div>
                            @enderror

                            <button type="submit" class="btn btn-success w-100">
                                Konfirmasi Kehadiran
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
