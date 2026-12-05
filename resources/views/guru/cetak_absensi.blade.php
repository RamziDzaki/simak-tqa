<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rekap Absensi {{ $jadwal->kelas }} - {{ $jadwal->mata_pelajaran }}</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 28px 18px 48px;
            background: #eef1ef;
            color: #111;
            font-family: "Segoe UI", Arial, sans-serif;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .toolbar {
            max-width: 800px;
            margin: 0 auto 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .toolbar a,
        .toolbar button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border-radius: 8px;
            padding: 10px 18px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid #3B8173;
        }

        .toolbar a { background: #fff; color: #005C4B; }
        .toolbar button { background: #005C4B; color: #fff; border-color: #005C4B; }

        .sheet {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            padding: 32px 36px 38px;
        }

        .sheet-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            border-bottom: 2px solid #005C4B;
            padding-bottom: 16px;
        }

        .brand-name {
            font-size: 1.35rem;
            font-weight: 700;
            color: #005C4B;
            margin: 0;
        }

        .brand-sub {
            margin: 3px 0 0;
            font-size: 0.85rem;
            color: #4a4a4a;
        }

        .doc-title {
            text-align: right;
            font-size: 1.05rem;
            font-weight: 700;
            margin: 0;
            color: #111;
        }

        .doc-date {
            margin: 4px 0 0;
            font-size: 0.8rem;
            color: #5a5a5a;
            text-align: right;
        }

        .meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px 28px;
            margin: 20px 0 22px;
            font-size: 0.9rem;
        }

        .meta-row {
            display: flex;
            gap: 8px;
            padding: 5px 0;
            border-bottom: 1px solid #e4e4e4;
        }

        .meta-label {
            width: 118px;
            flex-shrink: 0;
            color: #4a4a4a;
            font-weight: 600;
        }

        .meta-value { font-weight: 700; }

        table.rekap {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }

        table.rekap th {
            background: #E7EFEA;
            text-align: left;
            padding: 11px 10px;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border: 1px solid #3B8173;
        }

        table.rekap td {
            padding: 9px 10px;
            border: 1px solid #cfd8d4;
            vertical-align: top;
        }

        table.rekap tbody tr:nth-child(even) {
            background: #f7faf8;
        }

        .col-no { width: 46px; text-align: center; }
        .col-status { width: 120px; }

        .badge {
            display: inline-block;
            min-width: 74px;
            text-align: center;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 700;
        }

        .badge-hadir { background: #DCFCE7; color: #15803d; }
        .badge-izin { background: #FEEDCF; color: #8a5a00; }
        .badge-sakit { background: #FBDDEA; color: #a3195b; }
        .badge-alfa { background: #FFDADA; color: #b42318; }
        .badge-belum { background: #ececec; color: #4a4a4a; }

        .summary {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 18px;
            font-size: 0.82rem;
        }

        .summary span {
            display: inline-flex;
            gap: 6px;
            align-items: center;
            padding: 6px 12px;
            border-radius: 999px;
            background: #f2f6f4;
            border: 1px solid #dbe6e1;
            font-weight: 600;
        }

        .sheet-foot {
            margin-top: 26px;
            padding-top: 12px;
            border-top: 1px solid #d8d8d8;
            font-size: 0.74rem;
            color: #6b6b6b;
            text-align: right;
        }

        @media (max-width: 640px) {
            body { padding: 16px 10px 32px; }
            .sheet { padding: 22px 16px 26px; }
            .sheet-head { flex-direction: column; align-items: flex-start; }
            .doc-title, .doc-date { text-align: left; }
            .meta { grid-template-columns: 1fr; gap: 2px; }
        }

        @media print {
            @page { size: A4; margin: 14mm; }

            body { background: #fff; padding: 0; }
            .no-print { display: none !important; }
            .sheet {
                max-width: none;
                box-shadow: none;
                border-radius: 0;
                padding: 0;
            }
            table.rekap { page-break-inside: auto; }
            table.rekap tr { page-break-inside: avoid; }
        }
    </style>
</head>
<body>
    <div class="toolbar no-print">
        <a href="/guru/jadwal/{{ $jadwal->id }}/absensi/{{ $pertemuan->id }}/scan">
            &larr; Kembali ke Scan
        </a>
        <button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="sheet">
        <div class="sheet-head">
            <div>
                <h1 class="brand-name">TQA Darussalam</h1>
                <p class="brand-sub">Rekap Absensi Santri</p>
            </div>
            <div>
                <p class="doc-title">Pertemuan ke-{{ $pertemuan->pertemuan_ke }}</p>
                <p class="doc-date">{{ \Carbon\Carbon::parse($pertemuan->tanggal)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</p>
            </div>
        </div>

        <div class="meta">
            <div class="meta-row">
                <span class="meta-label">Kelas</span>
                <span class="meta-value">{{ $jadwal->kelas }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Mata Pelajaran</span>
                <span class="meta-value">{{ $jadwal->mata_pelajaran }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Tanggal</span>
                <span class="meta-value">{{ \Carbon\Carbon::parse($pertemuan->tanggal)->locale('id')->isoFormat('D MMMM YYYY') }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Guru</span>
                <span class="meta-value">{{ $guru->name }}</span>
            </div>
        </div>

        <table class="rekap">
            <thead>
                <tr>
                    <th class="col-no">No</th>
                    <th>Nama Santri</th>
                    <th class="col-status">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekap as $baris)
                    <tr>
                        <td class="col-no">{{ $loop->iteration }}</td>
                        <td>{{ $baris['nama'] }}</td>
                        <td class="col-status">
                            @php
                                $kelasBadge = match ($baris['status']) {
                                    'Hadir' => 'badge-hadir',
                                    'Izin' => 'badge-izin',
                                    'Sakit' => 'badge-sakit',
                                    'Alfa' => 'badge-alfa',
                                    default => 'badge-belum',
                                };
                            @endphp
                            <span class="badge {{ $kelasBadge }}">{{ $baris['status'] }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="text-align: center; padding: 24px;">Belum ada santri aktif di kelas ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="summary">
            <span>Total: {{ $rekap->count() }}</span>
            <span>Hadir: {{ $ringkasan['Hadir'] }}</span>
            <span>Izin: {{ $ringkasan['Izin'] }}</span>
            <span>Sakit: {{ $ringkasan['Sakit'] }}</span>
            <span>Alfa: {{ $ringkasan['Alfa'] }}</span>
            <span>Belum Absen: {{ $ringkasan['Belum Absen'] }}</span>
        </div>

        <div class="sheet-foot">
            Dicetak {{ \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->isoFormat('D MMMM YYYY, HH:mm') }} WIB
        </div>
    </div>
</body>
</html>
