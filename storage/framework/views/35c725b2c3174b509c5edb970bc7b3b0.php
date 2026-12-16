<?php $__env->startSection('content'); ?>
<style>
    .guru-dashboard-page { min-height: 100vh; background: #f5f7f6; }
    .guru-dashboard-page .sidebar {
        width: 268px;
        background: #005C4B;
        transition: transform .25s ease;
    }
    .guru-dashboard-page .sidebar-toggle {
        position: fixed;
        z-index: 1101;
        top: 16px;
        left: 16px;
        display: flex;
        width: 38px;
        height: 38px;
        align-items: center;
        justify-content: center;
        padding: 0;
        border: 0;
        background: transparent;
        color: #fff;
        font-size: 25px;
    }
    .guru-dashboard-page .sidebar .brand {
        gap: 14px;
        margin-top: 86px;
        padding: 0 21px;
        border: 0;
        font-size: 16px;
        white-space: nowrap;
    }
    .guru-dashboard-page .brand-icon {
        display: flex;
        width: 45px;
        height: 45px;
        flex: 0 0 45px;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #fff;
        color: #005C4B;
        font-size: 24px;
    }
    .guru-dashboard-page .sidebar-profile {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 24px 20px 0;
        padding: 0;
        color: #fff;
    }
    .guru-dashboard-page .sidebar-avatar {
        display: flex;
        width: 46px;
        height: 46px;
        flex: 0 0 46px;
        align-items: center;
        justify-content: center;
        border: 2px solid #fff;
        border-radius: 50%;
        font-size: 23px;
    }
    .guru-dashboard-page .sidebar-user { min-width: 0; }
    .guru-dashboard-page .sidebar-name,
    .guru-dashboard-page .sidebar-email { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .guru-dashboard-page .sidebar-name { font-size: 16px; font-weight: 700; }
    .guru-dashboard-page .sidebar-email { font-size: 12px; font-weight: 600; }
    .guru-dashboard-page .sidebar .menu { margin: 45px 0 0; padding: 0 15px 20px 0; }
    .guru-dashboard-page .sidebar .menu li a,
    .guru-dashboard-page .sidebar .menu li button {
        min-height: 55px;
        gap: 25px;
        padding: 0 20px 0 29px;
        border: 0;
        border-radius: 0 5px 5px 0;
        font-size: 16px;
    }
    .guru-dashboard-page .sidebar .menu li a i,
    .guru-dashboard-page .sidebar .menu li button i {
        width: 23px;
        text-align: center;
        font-size: 22px;
    }
    .guru-dashboard-page .sidebar .menu li a.active { border-left: 0; background: #22b99a; }
    .guru-dashboard-page .main-content { margin-left: 268px; }
    .guru-dashboard-page .topbar {
        height: 88px;
        min-height: 88px;
        align-items: center;
        padding: 0 24px 0 26px;
        background: #fff;
        border-bottom-color: #e5e7eb;
    }
    .guru-dashboard-page .topbar .date { color: #111; font-size: 16px; font-weight: 700; }
    .guru-dashboard-page .topbar-actions { display: flex; align-items: center; gap: 16px; }
    .guru-dashboard-page .topbar-bell { color: #111; font-size: 21px; }
    .guru-dashboard-page .topbar-profile-btn {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 0;
        border: 0;
        background: transparent;
        color: #111;
        text-align: left;
    }
    .guru-dashboard-page .topbar-avatar {
        display: flex;
        width: 40px;
        height: 40px;
        align-items: center;
        justify-content: center;
        border: 2px solid #005C4B;
        border-radius: 50%;
        color: #005C4B;
        font-size: 21px;
    }
    .guru-dashboard-page .topbar-user { display: flex; flex-direction: column; line-height: 1.2; }
    .guru-dashboard-page .topbar-name { font-size: 16px; font-weight: 700; }
    .guru-dashboard-page .topbar-email { margin-top: 3px; font-size: 11px; font-weight: 600; }
    .guru-dashboard-page .topbar-chevron { margin-left: 3px; font-size: 17px; }
    .guru-dashboard-page .content-area { padding: 12px 30px 30px; background: #f5f7f6; }
    .guru-dashboard-page .page-header {
        display: flex;
        align-items: center;
        gap: 14px;
        margin: 0 0 20px;
    }
    .guru-dashboard-page .page-header .icon-box {
        display: flex;
        width: 62px;
        height: 62px;
        flex: 0 0 62px;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #DCFCE7;
        color: #000;
        font-size: 27px;
    }
    .guru-dashboard-page .page-header h2 {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        font-size: 26px;
        font-weight: 700;
        line-height: 1.1;
        color: #000;
    }
    .guru-dashboard-page .page-header p {
        margin: 2px 0 0;
        color: #000;
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        font-weight: 600;
        line-height: 1.1;
    }
    .guru-dashboard-page .stat-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
        margin: 0 14px 45px 2px;
    }
    .guru-dashboard-page .stat-card {
        display: grid;
        min-height: 115px;
        grid-template-columns: 62px minmax(0, 1fr);
        align-items: center;
        gap: 10px;
        padding: 10px 8px;
        border: 1px solid #d5efdc;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 3px 6px rgba(0, 100, 60, .15);
    }
    .guru-dashboard-page .stat-icon {
        position: relative;
        display: flex;
        width: 62px;
        height: 62px;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #DCFCE7;
        color: #000;
        font-size: 26px;
    }
    .guru-dashboard-page .stat-icon svg { display: block; }
    .guru-dashboard-page .stat-info { min-width: 0; text-align: center; }
    .guru-dashboard-page .stat-label {
        margin: 0 0 4px;
        color: #111;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.3;
    }
    .guru-dashboard-page .stat-value {
        margin: 0;
        color: #111;
        font-size: 26px;
        font-weight: 700;
        line-height: 1.2;
    }
    .guru-dashboard-page .table-card {
        overflow: hidden;
        margin: 0 -5px;
        border: 1px solid #d5efdc;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 3px 6px rgba(0, 100, 60, .12);
    }
    .guru-dashboard-page .table-heading {
        display: flex;
        min-height: 59px;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 22px;
    }
    .guru-dashboard-page .table-heading h5 { margin: 0; color: #111; font-size: 18px; font-weight: 700; }
    .guru-dashboard-page .table-date { color: #111; font-size: 14px; font-weight: 700; }
    .guru-dashboard-page .table-responsive { overflow-x: auto; padding-bottom: 20px; }
    .guru-dashboard-page .dashboard-table { min-width: 740px; margin: 0; }
    .guru-dashboard-page .dashboard-table thead th {
        padding: 20px 12px;
        border: 0;
        background: #E7EFEB;
        color: #111;
        font-size: 14px;
        font-weight: 700;
        text-align: center;
        white-space: nowrap;
    }
    .guru-dashboard-page .dashboard-table tbody td {
        padding: 19px 12px;
        border-top: 1px solid #c9c9c9;
        color: #111;
        font-size: 13px;
        font-weight: 600;
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
    }
    .guru-dashboard-page .room-cell span,
    .guru-dashboard-page .room-cell small { display: block; }
    .guru-dashboard-page .room-cell small { font-size: 10px; font-style: italic; }
    .guru-dashboard-page .badge-status {
        display: inline-flex;
        width: 100%;
        max-width: 180px;
        min-height: 44px;
        align-items: center;
        justify-content: center;
        padding: 10px 12px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 700;
    }
    .guru-dashboard-page .status-running { background: #DCFCE7; color: #005C4B; }
    .guru-dashboard-page .status-pending { background: #FEE2E2; color: #dc2626; }
    .guru-dashboard-page .status-finished { background: #d1d5d4; color: #777; }
    .guru-dashboard-page .empty-schedule { padding: 24px; color: #666; text-align: center !important; }

    .guru-dashboard-page.sidebar-collapsed .sidebar { transform: translateX(-100%); }
    .guru-dashboard-page.sidebar-collapsed .main-content { margin-left: 0; }
    .guru-dashboard-page.sidebar-collapsed .sidebar-toggle { border-radius: 7px; background: #005C4B; }
    @media (max-width: 1000px) {
        .guru-dashboard-page .stat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .guru-dashboard-page .stat-card:last-child { grid-column: 1 / -1; }
    }
    @media (max-width: 767.98px) {
        .guru-dashboard-page .sidebar { transform: translateX(-100%); }
        .guru-dashboard-page.sidebar-collapsed .sidebar { transform: translateX(0); }
        .guru-dashboard-page .main-content { margin-left: 0; }
        .guru-dashboard-page .sidebar-toggle {
            top: 12px;
            left: 12px;
            width: 40px;
            height: 40px;
            border-radius: 7px;
            background: #005C4B;
        }
        .guru-dashboard-page .topbar { height: 68px; min-height: 68px; padding: 0 14px 0 64px; }
        .guru-dashboard-page .topbar .date { font-size: 13px; }
        .guru-dashboard-page .topbar-actions { gap: 8px; }
        .guru-dashboard-page .topbar-avatar { width: 34px; height: 34px; font-size: 17px; }
        .guru-dashboard-page .topbar-name { font-size: 13px; }
        .guru-dashboard-page .topbar-email,
        .guru-dashboard-page .topbar-chevron { display: none; }
        .guru-dashboard-page .content-area { padding: 18px 16px; }
        .guru-dashboard-page .page-header { gap: 12px; }
        .guru-dashboard-page .page-header .icon-box { width: 50px; height: 50px; flex-basis: 50px; font-size: 22px; }
        .guru-dashboard-page .page-header h2 { font-size: 21px; }
        .guru-dashboard-page .page-header p { font-size: 12px; }
        .guru-dashboard-page .stat-grid { grid-template-columns: 1fr; gap: 12px; margin: 0 0 24px; }
        .guru-dashboard-page .stat-card:last-child { grid-column: auto; }
        .guru-dashboard-page .table-card { margin: 0; }
        .guru-dashboard-page .table-heading { align-items: flex-start; flex-direction: column; padding: 14px; }
        .guru-dashboard-page .table-heading h5 { font-size: 16px; }
        .guru-dashboard-page .table-date { font-size: 12px; }
    }
</style>

<!-- Header -->
<div class="page-header">
    <div class="icon-box">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="#000" aria-hidden="true">
            <rect x="3" y="3" width="8" height="8" rx="1"/>
            <rect x="13" y="3" width="8" height="8" rx="1"/>
            <rect x="3" y="13" width="8" height="8" rx="1"/>
            <rect x="13" y="13" width="8" height="8" rx="1"/>
        </svg>
    </div>
    <div>
        <h2>Dashboard Guru</h2>
        <p>Selamat datang, Guru...</p>
    </div>
</div>

<!-- Statistik -->
<div class="stat-grid">
    <!-- Jadwal Hari Ini: kalender + jam -->
    <div class="stat-card">
        <div class="stat-icon">
            <svg width="38" height="40" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <g transform="translate(0 0) scale(0.88)">
                    <path d="M33.0712 32.9437V34.9838C33.0712 35.5575 33.0713 35.8338 33.1988 36.0463C33.3263 36.3013 33.56 36.4712 34.0275 36.7687L35.43 37.7037M39 22.1913V21.32C38.9788 13.33 38.9575 9.335 36.4712 6.84875C33.985 4.3625 29.99 4.3625 22 4.3625H17.75C9.76 4.3625 5.74375 4.3625 3.2575 6.84875C0.77125 9.335 0.75 13.3725 0.75 21.3625V25.5488C0.75 33.56 0.75 37.5763 3.23625 40.0625C5.7225 42.5487 9.73875 42.5488 17.75 42.5488H19.195M10.695 0.75V7.975M29.14 0.75V7.975M38.065 15.4975H2.51375"
                          stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                </g>
                <circle cx="37" cy="37" r="10.5" fill="#DCFCE7"/>
                <g transform="translate(26.5 26.5) scale(1.05)">
                    <path d="M17.665 9.2075C17.665 13.8784 13.8784 17.665 9.2075 17.665C4.53655 17.665 0.75 13.8784 0.75 9.2075C0.75 4.53655 4.53655 0.75 9.2075 0.75C13.8784 0.75 17.665 4.53655 17.665 9.2075Z"
                          stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </g>
            </svg>
        </div>
        <div class="stat-info">
            <p class="stat-label">Jadwal Hari Ini</p>
            <p class="stat-value"><?php echo e($jadwalHariIni->count()); ?></p>
        </div>
    </div>

    <!-- Total Mata Pelajaran: pakai SVG 55x55 yang baru -->
    <div class="stat-card">
        <div class="stat-icon">
            <svg width="38" height="38" viewBox="0 0 55 55" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M47 11H7V19H47V11ZM15 17H11V13H15V17ZM44.2 32.6C43.8183 32.1131 43.3332 31.717 42.7798 31.4403C42.2265 31.1636 41.6186 31.0133 41 31H26.996C26.467 31.0011 25.9599 31.2117 25.5858 31.5858C25.2117 31.9599 25.0011 32.467 25 32.996V45.004C25.0011 45.5331 25.2117 46.0401 25.5858 46.4142C25.9599 46.7883 26.467 46.9989 26.996 47H41C41.626 47.0314 42.2495 46.9006 42.8101 46.6203C43.3708 46.34 43.8495 45.9196 44.2 45.4L49 39L44.2 32.6ZM26.996 27H41C42.1387 27.019 43.2609 27.2762 44.2942 27.755C45.3276 28.2338 46.2493 28.9236 47 29.78V23H7V31H21.368C21.7774 29.8332 22.5385 28.822 23.5464 28.1057C24.5543 27.3893 25.7595 27.003 26.996 27ZM11 29V25H15V29H11ZM21 35H7V43H21V35ZM11 41V37H15V41H11Z" fill="currentColor"/>
            </svg>
        </div>
        <div class="stat-info">
            <p class="stat-label">Total Mata Pelajaran</p>
            <p class="stat-value"><?php echo e($totalMapel); ?></p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="5" width="18" height="16" rx="2"/>
                <path d="M3 10h18M8 3v4M16 3v4"/>
                <path d="M9 15l2 2 4-4"/>
            </svg>
        </div>
        <div class="stat-info">
            <p class="stat-label">Jadwal yang sudah selesai</p>
            <p class="stat-value"><?php echo e($jadwalSelesai); ?></p>
        </div>
    </div>
</div>

<!-- Tabel Jadwal Hari Ini -->
<div class="table-card">
    <div class="table-heading">
        <h5>Jadwal Hari ini</h5>
        <span class="table-date"><?php echo e($hariIni); ?>, <?php echo e(\Carbon\Carbon::now()->isoFormat('D MMMM Y')); ?></span>
    </div>
    <div class="table-responsive">
        <table class="table dashboard-table align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Waktu</th>
                    <th>Kelas</th>
                    <th>Ruangan</th>
                    <th>Mata Pelajaran</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $jadwalHariIni; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $roomParts = explode(' - ', (string) ($j->ruangan ?? 'R1 - Dalam Masjid'), 2);
                    ?>
                    <tr>
                        <td><?php echo e($index + 1); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($j->waktu_mulai)->format('H.i')); ?> - <?php echo e(\Carbon\Carbon::parse($j->waktu_selesai)->format('H.i')); ?></td>
                        <td><?php echo e(mb_strtoupper($j->kelas)); ?></td>
                        <td class="room-cell">
                            <span><?php echo e($roomParts[0]); ?></span>
                            <?php if(isset($roomParts[1])): ?>
                                <small>(<?php echo e($roomParts[1]); ?>)</small>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($j->mata_pelajaran); ?></td>
                        <td>
                            <span class="badge-status <?php echo e($j->status === 'Berlangsung' ? 'status-running' : ($j->status === 'Belum' ? 'status-pending' : 'status-finished')); ?>"><?php echo e($j->status); ?></span>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" class="empty-schedule">Tidak ada jadwal mengajar hari ini.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.guru', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simak-tqa-mainff\resources\views/guru/dashboard.blade.php ENDPATH**/ ?>