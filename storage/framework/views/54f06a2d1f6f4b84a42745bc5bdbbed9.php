<?php $__env->startSection('content'); ?>
<style>
    .dashboard-admin-page { color: #111; background: #f5f7f6; }

    .dash-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 24px;
    }
    .dash-header .icon-box {
        width: 68px;
        height: 68px;
        flex: 0 0 68px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background-color: #dcfce7;
        color: #111;
        font-size: 1.8rem;
    }
    .dash-header .icon-box img {
        display: block;
        height: 1em;
        width: auto;
    }
    .dash-header h2 {
        margin: 0;
        color: #111;
        font-size: clamp(26px, calc(.7vw + 20px), 34px);
        font-weight: 700;
        line-height: 1.2;
    }
    .dash-header p { margin: 2px 0 0; color: #111; font-size: 16px; font-weight: 600; }

    .dashboard-admin-page .stats-grid {
        --bs-gutter-x: 8px;
        --bs-gutter-y: 0;
        margin-bottom: 0 !important;
    }
    .stat-card {
        min-height: 123px;
        height: 123px;
        padding: 14px 8px;
        display: flex;
        align-items: center;
        gap: 8px;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 3px 4px rgba(0, 100, 60, .35);
    }
    .stat-icon {
        width: 67px;
        height: 67px;
        flex: 0 0 67px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background-color: #dcfce7;
        color: #005c4b;
        font-size: 1.8rem;
    }
    .stat-icon img {
        display: block;
        height: 1em;
        width: auto;
    }
    .stat-content { flex: 1; min-width: 0; text-align: center; }
    .stat-card h5 { margin: 0; color: #111; font-size: 15px; font-weight: 600; line-height: 1.35; }
    .stat-card h3 { margin: 4px 0 0; color: #111; font-size: 28px; font-weight: 700; line-height: 1.1; }

    .table-card {
        margin: 47px -6px 0;
        padding: 0;
        overflow: hidden;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 3px 5px rgba(0, 100, 60, .35);
    }
    .table-card .header-table {
        min-height: 64px;
        margin: 0;
        padding: 0 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .table-card h4 { margin: 0; font-size: 20px; font-weight: 700; }
    .table-card .header-table a { font-size: 14px; font-weight: 600 !important; }
    .table-card .header-table a img {
        display: inline-block;
        width: 1em;
        height: auto;
        vertical-align: middle;
    }
    .dashboard-admin-page .table-responsive { overflow-x: auto; }
    .dashboard-admin-page .schedule-table {
        width: 100%;
        min-width: 700px;
        margin: 0;
        table-layout: fixed;
    }
    .schedule-table th {
        padding: 22px 10px;
        border: 0;
        background-color: #e7efea;
        color: #111;
        font-size: 15px;
        font-weight: 700;
        text-align: center;
        white-space: nowrap;
    }
    .schedule-table th:nth-child(1) { width: 20%; }
    .schedule-table th:nth-child(2) { width: 16%; }
    .schedule-table th:nth-child(3) { width: 22%; }
    .schedule-table th:nth-child(4) { width: 17%; }
    .schedule-table th:nth-child(5) { width: 25%; }
    .schedule-table td {
        height: 63px;
        padding: 10px;
        border-bottom: 1px solid #bcbcbc;
        color: #111;
        font-size: 14px;
        font-weight: 600;
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
    }
    .schedule-table tr:last-child td { border-bottom-color: #bcbcbc; }
    .schedule-status {
        width: 100%;
        min-height: 47px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 10px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
    }
    .badge-berlangsung { background-color: #DCFCE7; color: #005C4B; }
    .badge-akandatang { background-color: #FEEDCF; color: #E98800; }
    .badge-selesai { background-color: #A5ACA78C; color: #777171; }

    @media (min-width: 768px) and (max-width: 991.98px) {
        .dashboard-admin-page .stats-grid > .col-md-3 { flex: 0 0 50%; max-width: 50%; }
        .table-card { margin-right: 0; margin-left: 0; }
    }

    @media (max-width: 767.98px) {
        .dash-header { gap: 12px; margin-bottom: 22px; }
        .dash-header .icon-box { width: 52px; height: 52px; flex-basis: 52px; font-size: 1.4rem; }
        .dash-header h2 { font-size: 1.4rem; }
        .dash-header p { font-size: .85rem; }
        .dashboard-admin-page .stats-grid { --bs-gutter-x: 12px; --bs-gutter-y: 12px; }
        .stat-card { height: 100px; min-height: 100px; padding: 12px; }
        .stat-icon { width: 54px; height: 54px; flex-basis: 54px; font-size: 1.4rem; }
        .stat-card h5 { font-size: .85rem; }
        .stat-card h3 { font-size: 1.5rem; }
        .table-card { margin: 24px 0 0; }
        .table-card .header-table { min-height: 56px; padding: 0 16px; }
        .table-card h4 { font-size: 1rem; }
        .table-card .header-table a { font-size: .8rem; }
        .schedule-table th { padding: 14px 8px; font-size: .8rem; }
        .schedule-table td { height: 56px; padding: 8px; font-size: .8rem; }
        .schedule-status { min-height: 40px; padding: 6px; font-size: .78rem; }
    }

    @media (min-width: 576px) and (max-width: 767.98px) {
        .dashboard-admin-page .stats-grid > .col-md-3 { flex: 0 0 50%; max-width: 50%; }
    }

    /* Desktop - 2 (Figma node 13:110) */
    @media (min-width: 992px) {
        .dash-header {
            height: calc(99 * var(--u-figma));
            align-items: flex-start;
            gap: calc(10 * var(--u-figma));
            margin-bottom: calc(23 * var(--u-figma));
        }
        .dash-header .icon-box {
            position: relative;
            width: calc(99 * var(--u-figma));
            height: calc(99 * var(--u-figma));
            flex: 0 0 calc(99 * var(--u-figma));
            border-radius: 0;
            background-color: transparent;
            color: #000000;
            font-size: calc(57 * var(--u-figma));
        }
        .dash-header .icon-box::before {
            content: '';
            position: absolute;
            inset: calc(8.25 * var(--u-figma));
            border-radius: 50%;
            background-color: #DCFCE7;
        }
        .dash-header .icon-box i,
        .dash-header .icon-box img { position: relative; z-index: 1; }
        .dash-header > div:last-child { padding-top: calc(10 * var(--u-figma)); width: calc(487 * var(--u-figma)); }
        .dash-header h2 {
            color: #000000;
            font-family: 'Poppins', sans-serif;
            font-size: calc(32 * var(--u-figma));
            font-weight: 700;
            line-height: 1;
            text-decoration: none;
        }
        .dash-header p {
            margin: 0;
            color: #000000;
            font-family: 'Poppins', sans-serif;
            font-size: calc(20 * var(--u-figma));
            font-weight: 600;
            line-height: 1;
            text-decoration: none;
        }

        .dashboard-admin-page .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, calc(243 * var(--u-figma)));
            gap: calc(13 * var(--u-figma));
            margin: 0 0 0 calc(10 * var(--u-figma)) !important;
        }
        .dashboard-admin-page .stats-grid > .col-md-3 {
            width: auto;
            max-width: none;
            flex: none;
            padding: 0;
        }
        .stat-card {
            position: relative;
            display: block;
            height: calc(151 * var(--u-figma));
            min-height: calc(151 * var(--u-figma));
            padding: 0;
            overflow: hidden;
            border-radius: calc(10 * var(--u-figma));
            background: #FFFFFF;
            box-shadow: 0 calc(4 * var(--u-figma)) calc(4 * var(--u-figma)) rgba(97, 181, 92, 0.5);
        }
        .stat-icon {
            position: absolute;
            top: calc(26 * var(--u-figma));
            left: 0;
            width: calc(99 * var(--u-figma));
            height: calc(99 * var(--u-figma));
            flex: none;
            border-radius: 0;
            background-color: transparent;
            color: #005C4B;
            font-size: calc(54.87 * var(--u-figma));
        }
        .stat-icon::before {
            content: '';
            position: absolute;
            inset: calc(8.25 * var(--u-figma));
            border-radius: 50%;
            background-color: #DCFCE7;
        }
        .stat-icon i,
        .stat-icon img { position: relative; z-index: 1; }
        .stat-content { position: static; }
        .stat-card h5 {
            position: absolute;
            top: calc(31 * var(--u-figma));
            left: calc(106 * var(--u-figma));
            width: calc(246 * var(--u-figma));
            margin: 0;
            color: #000000;
            font-size: calc(18 * var(--u-figma));
            font-weight: 600;
            line-height: normal;
            text-align: left;
            white-space: nowrap;
        }
        .stat-card h3 {
            position: absolute;
            top: calc(64 * var(--u-figma));
            left: calc(139 * var(--u-figma));
            margin: 0;
            color: #000000;
            font-size: calc(32 * var(--u-figma));
            font-weight: 700;
            line-height: normal;
        }
        .stats-grid > .col-md-3:nth-child(2) .stat-icon {
            left: calc(10 * var(--u-figma));
            font-size: calc(38 * var(--u-figma));
        }
        .stats-grid > .col-md-3:nth-child(2) .stat-card h5 { left: calc(122 * var(--u-figma)); }
        .stats-grid > .col-md-3:nth-child(2) .stat-card h3 { left: calc(148 * var(--u-figma)); top: calc(63 * var(--u-figma)); }
        .stats-grid > .col-md-3:nth-child(3) .stat-icon {
            left: calc(18 * var(--u-figma));
            font-size: calc(42 * var(--u-figma));
        }
        .stats-grid > .col-md-3:nth-child(3) .stat-icon img {
            height: calc(54.87 * var(--u-figma));
        }
        .stats-grid > .col-md-3:nth-child(3) .stat-card h5 { left: calc(123 * var(--u-figma)); top: calc(29 * var(--u-figma)); }
        .stats-grid > .col-md-3:nth-child(3) .stat-card h3 { left: calc(154 * var(--u-figma)); }
        .stats-grid > .col-md-3:nth-child(4) .stat-icon {
            top: calc(29 * var(--u-figma));
            left: calc(18 * var(--u-figma));
            font-size: calc(48 * var(--u-figma));
        }
        .stats-grid > .col-md-3:nth-child(4) .stat-card h5 {
            top: calc(12 * var(--u-figma));
            left: calc(45 * var(--u-figma));
            text-align: center;
            white-space: normal;
        }
        .stats-grid > .col-md-3:nth-child(4) .stat-card h3 {
            left: calc(154 * var(--u-figma));
            top: calc(69 * var(--u-figma));
        }

        .table-card {
            width: calc(1011 * var(--u-figma));
            margin: calc(60 * var(--u-figma)) 0 0 calc(1 * var(--u-figma));
            padding: 0 0 calc(26 * var(--u-figma));
            overflow: hidden;
            border-radius: calc(10 * var(--u-figma));
            background: #FFFFFF;
            box-shadow: 0 calc(4 * var(--u-figma)) calc(4 * var(--u-figma)) rgba(97, 181, 92, 0.5);
        }
        .table-card .header-table {
            position: relative;
            display: block;
            height: calc(79 * var(--u-figma));
            min-height: 0;
            margin: 0;
            padding: 0;
        }
        .table-card h4 {
            position: absolute;
            top: calc(27 * var(--u-figma));
            left: calc(29 * var(--u-figma));
            margin: 0;
            color: #000000;
            font-size: calc(25 * var(--u-figma));
            font-weight: 700;
            line-height: normal;
            white-space: nowrap;
        }
        .table-card .header-table a {
            position: absolute;
            top: calc(31 * var(--u-figma));
            right: calc(28 * var(--u-figma));
            display: inline-flex;
            align-items: center;
            gap: calc(7 * var(--u-figma));
            color: #000000;
            font-size: calc(17 * var(--u-figma));
            font-weight: 600 !important;
            text-decoration: none;
            white-space: nowrap;
        }
        .table-card .header-table a i { font-size: calc(17 * var(--u-figma)); }
        .table-card .header-table a img {
            width: calc(35 * var(--u-figma));
            height: calc(17 * var(--u-figma));
        }
        .dashboard-admin-page .schedule-table {
            width: calc(1011 * var(--u-figma));
            min-width: 0;
            table-layout: fixed;
            border-collapse: separate;
            border-spacing: 0;
        }
        .schedule-table th {
            box-sizing: border-box;
            height: calc(81 * var(--u-figma));
            padding: 0;
            border-top: calc(2 * var(--u-figma)) solid #E7EFEA;
            border-bottom: calc(2 * var(--u-figma)) solid #E7EFEA;
            background-color: #E7EFEA;
            color: #000000;
            font-size: calc(19 * var(--u-figma));
            font-weight: 700;
            text-align: left;
            vertical-align: middle;
            white-space: nowrap;
        }
        .schedule-table th:nth-child(1) { width: calc(238 * var(--u-figma)); padding-left: calc(37 * var(--u-figma)); }
        .schedule-table th:nth-child(2) { width: calc(156 * var(--u-figma)); }
        .schedule-table th:nth-child(3) { width: calc(228 * var(--u-figma)); }
        .schedule-table th:nth-child(4) { width: calc(223 * var(--u-figma)); }
        .schedule-table th:nth-child(5) { width: calc(166 * var(--u-figma)); }
        .schedule-table td {
            box-sizing: border-box;
            height: calc(79 * var(--u-figma));
            padding: 0;
            border: 0;
            border-bottom: calc(2 * var(--u-figma)) solid #B2B2B2;
            color: #000000;
            font-size: calc(18 * var(--u-figma));
            font-weight: 600;
            text-align: left;
            vertical-align: middle;
            white-space: nowrap;
        }
        .schedule-table tr:last-child td {
            height: calc(78 * var(--u-figma));
            border-bottom-color: #B2B2B2;
        }
        .schedule-table .schedule-cell { display: inline-block; overflow: hidden; text-overflow: ellipsis; vertical-align: middle; }
        .schedule-table td:nth-child(1) .schedule-cell { margin-left: calc(29 * var(--u-figma)); max-width: calc(179 * var(--u-figma)); }
        .schedule-table td:nth-child(2) .schedule-cell { margin-left: calc(-30 * var(--u-figma)); max-width: calc(212 * var(--u-figma)); }
        .schedule-table td:nth-child(3) .schedule-cell { margin-left: calc(26 * var(--u-figma)); max-width: calc(180 * var(--u-figma)); }
        .schedule-table td:nth-child(4) .schedule-cell { margin-left: calc(-22 * var(--u-figma)); max-width: calc(174 * var(--u-figma)); }
        .schedule-status {
            width: calc(221 * var(--u-figma));
            height: calc(58 * var(--u-figma));
            min-height: 0;
            margin-left: calc(-71 * var(--u-figma));
            padding: 0;
            border-radius: calc(5 * var(--u-figma));
            font-size: calc(18 * var(--u-figma));
            font-weight: 600;
        }
    }
</style>

<div class="dashboard-admin-page">
    <div class="dash-header">
        <div class="icon-box"><img src="<?php echo e(asset('icons/figma/dashboard-header.svg')); ?>" alt="" aria-hidden="true"></div>
        <div>
            <h2>Dashboard Admin</h2>
            <p>Selamat datang, Admin...</p>
        </div>
    </div>

<div class="row g-4 mb-4 stats-grid">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon"><img src="<?php echo e(asset('icons/figma/santri.svg')); ?>" alt="" aria-hidden="true"></div>
            <div class="stat-content"><h5>Total Santri</h5><h3><?php echo e($totalSantri); ?></h3></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon"><img src="<?php echo e(asset('icons/figma/guru.svg')); ?>" alt="" aria-hidden="true"></div>
            <div class="stat-content"><h5>Total Guru</h5><h3><?php echo e($totalGuru); ?></h3></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon"><img src="<?php echo e(asset('icons/figma/kelas.svg')); ?>" alt="" aria-hidden="true"></div>
            <div class="stat-content"><h5>Total Kelas</h5><h3><?php echo e($totalKelas); ?></h3></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon"><img src="<?php echo e(asset('icons/figma/mapel.svg')); ?>" alt="" aria-hidden="true"></div>
            <div class="stat-content"><h5>Mata<br>pelajaran</h5><h3><?php echo e($totalMapel); ?></h3></div>
        </div>
    </div>
</div>

<div class="table-card">
    <div class="header-table">
        <h4>Jadwal Hari ini</h4>
        <a href="<?php echo e(url('/admin/jadwal')); ?>" class="text-dark text-decoration-none" style="font-weight: 500;">Lihat Semua <img src="<?php echo e(asset('icons/figma/arrow-lihat-semua.svg')); ?>" class="ms-1" alt="" aria-hidden="true"></a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover schedule-table">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Kelas</th>
                    <th>Mata Pelajaran</th>
                    <th>Guru</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $jadwalHariIni; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jadwal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <?php
                            $mulai = \Carbon\Carbon::parse($jadwal->waktu_mulai);
                            $selesai = \Carbon\Carbon::parse($jadwal->waktu_selesai);
                            $sekarang = \Carbon\Carbon::now();
                            $statusJadwal = $sekarang->lt($mulai)
                                ? ['Akan Datang', 'badge-akandatang']
                                : ($sekarang->lte($selesai)
                                    ? ['Berlangsung', 'badge-berlangsung']
                                    : ['Selesai', 'badge-selesai']);
                        ?>
                        <td><span class="schedule-cell"><?php echo e($mulai->format('H.i')); ?> - <?php echo e($selesai->format('H.i')); ?></span></td>
                        <td><span class="schedule-cell"><?php echo e($jadwal->kelas); ?></span></td>
                        <td><span class="schedule-cell"><?php echo e($jadwal->mata_pelajaran); ?></span></td>
                        <td><span class="schedule-cell"><?php echo e($jadwal->guru); ?></span></td>
                        <td><span class="schedule-status <?php echo e($statusJadwal[1]); ?>"><?php echo e($statusJadwal[0]); ?></span></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada jadwal untuk hari ini.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simak-tqa-mainff\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>