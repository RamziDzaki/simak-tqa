<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Cetak Laporan')</title>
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
            max-width: @yield('sheet-width', '820px');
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
            max-width: @yield('sheet-width', '820px');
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

        .meta-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 6px 28px;
            margin: 20px 0 22px;
            font-size: 0.9rem;
        }

        .meta-item {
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
            font-size: 0.86rem;
        }

        table.rekap th {
            background: #E7EFEA;
            text-align: left;
            padding: 9px 8px;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            border: 1px solid #3B8173;
            white-space: nowrap;
        }

        table.rekap td {
            padding: 8px;
            border: 1px solid #cfd8d4;
            vertical-align: middle;
        }

        table.rekap tbody tr:nth-child(even) { background: #f7faf8; }
        table.rekap tfoot td { background: #eef4f1; font-weight: 700; }

        .col-no { width: 42px; text-align: center; }
        .col-status { width: 92px; text-align: center; }
        .col-count { width: 62px; text-align: center; }
        .col-grade { width: 92px; text-align: center; }
        .col-mapel { min-width: 88px; text-align: center; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .nowrap { white-space: nowrap; }
        .text-muted { color: #6b6b6b; }

        .badge {
            display: inline-block;
            min-width: 66px;
            text-align: center;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 0.74rem;
            font-weight: 700;
        }

        .badge-hadir { background: #DCFCE7; color: #15803d; }
        .badge-izin { background: #FEEDCF; color: #8a5a00; }
        .badge-sakit { background: #FBDDEA; color: #a3195b; }
        .badge-alfa { background: #FFDADA; color: #b42318; }
        .badge-belum { background: #ececec; color: #4a4a4a; }
        .badge-aktif { background: #E7EFEA; color: #0b6b4f; }
        .badge-nonaktif { background: #FFDADA; color: #b42318; }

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

        @page { size: @yield('page-size', 'A4 portrait'); margin: 12mm; }

        @media (max-width: 640px) {
            body { padding: 16px 10px 32px; }
            .sheet { padding: 22px 16px 26px; }
            .sheet-head { flex-direction: column; align-items: flex-start; }
            .doc-title, .doc-date { text-align: left; }
        }

        @media print {
            body { background: #fff; padding: 0; }
            .no-print { display: none !important; }
            .sheet {
                max-width: none;
                box-shadow: none;
                border-radius: 0;
                padding: 0;
            }
            table.rekap thead { display: table-header-group; }
            table.rekap tr { page-break-inside: avoid; }
        }
    </style>
</head>
<body>
    <div class="toolbar no-print">
        <a href="@yield('kembali', url('/'))">&larr; Kembali</a>
        <button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="sheet">
        @yield('content')

        <div class="sheet-foot">
            Dicetak {{ \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->isoFormat('D MMMM YYYY, HH:mm') }} WIB
        </div>
    </div>

    @include('partials.bfcache-reload')
</body>
</html>
