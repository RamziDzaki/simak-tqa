<?php $__env->startSection('content'); ?>
<style>
    .laporan-page { padding-bottom: 30px; }
    .laporan-page .page-header {
        display: flex;
        align-items: center;
        gap: 14px;
        margin: 2px 0 38px 4px;
    }
    .laporan-page .page-header .icon-box {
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
    .laporan-page .page-header h2 {
        margin: 0;
        color: #111;
        font-size: 30px;
        font-weight: 700;
        line-height: 1.2;
    }
    .laporan-page .page-header p { margin: 2px 0 0; color: #111; font-size: 16px; font-weight: 600; }
    .laporan-page .report-list { width: min(100%, 730px); margin-left: 4px; }
    .laporan-page .report-card {
        min-height: 105px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 12px;
        padding: 16px 27px;
        border: 1px solid #d5efdc;
        border-radius: 9px;
        background: #fff;
        box-shadow: 0 3px 5px rgba(0, 100, 60, .32);
        color: inherit;
        text-decoration: none;
        transition: background-color .2s, transform .2s;
    }
    .laporan-page .report-card:hover { background: #fbfefc; transform: translateX(3px); }
    .laporan-page .report-card .left { display: flex; align-items: center; gap: 27px; min-width: 0; }
    .laporan-page .report-icon {
        width: 70px;
        height: 64px;
        flex: 0 0 70px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
        background: #DCFCE7;
        color: #005C4B;
        font-size: 2rem;
    }
    .laporan-page .report-info h5 {
        margin: 0;
        color: #111;
        font-size: 18px;
        font-weight: 700;
        text-transform: uppercase;
    }
    .laporan-page .report-info p { margin: 4px 0 0; color: #111; font-size: 12px; font-weight: 600; }
    .laporan-page .arrow-btn {
        width: 58px;
        height: 58px;
        flex: 0 0 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #005C4B;
        color: #fff;
        font-size: 1.35rem;
    }

    @media (max-width: 767.98px) {
        .laporan-page .page-header { margin: 0 0 28px; gap: 12px; }
        .laporan-page .page-header .icon-box { width: 50px; height: 50px; flex-basis: 50px; font-size: 1.35rem; }
        .laporan-page .page-header h2 { font-size: 1.4rem; }
        .laporan-page .page-header p { font-size: .85rem; }
        .laporan-page .report-list { width: 100%; margin-left: 0; }
        .laporan-page .report-card { min-height: 88px; padding: 14px; gap: 12px; }
        .laporan-page .report-card .left { gap: 14px; }
        .laporan-page .report-icon { width: 52px; height: 52px; flex-basis: 52px; border-radius: 12px; font-size: 1.5rem; }
        .laporan-page .report-info h5 { font-size: .95rem; }
        .laporan-page .report-info p { font-size: .72rem; }
        .laporan-page .arrow-btn { width: 44px; height: 44px; flex-basis: 44px; font-size: 1rem; }
    }
</style>

<div class="laporan-page">
    <div class="page-header">
        <div class="icon-box"><i class="fa-solid fa-chart-simple"></i></div>
        <div>
            <h2>Kelola Laporan</h2>
            <p>Kelola Semua laporan TQA Darussalam</p>
        </div>
    </div>

    <div class="report-list">
        <a href="<?php echo e(url('/admin/absensi-santri')); ?>" class="report-card">
            <div class="left">
                <div class="report-icon"><i class="fa-solid fa-users"></i></div>
                <div class="report-info">
                    <h5>Absensi Santri</h5>
                    <p>Kelola dan Lihat Data Kehadiran Santri</p>
                </div>
            </div>
            <div class="arrow-btn"><i class="fa-solid fa-arrow-right"></i></div>
        </a>

        <a href="<?php echo e(url('/admin/absensi-guru')); ?>" class="report-card">
            <div class="left">
                <div class="report-icon"><i class="fa-solid fa-chalkboard-user"></i></div>
                <div class="report-info">
                    <h5>Absensi Guru</h5>
                    <p>Kelola dan Lihat Data Kehadiran Guru</p>
                </div>
            </div>
            <div class="arrow-btn"><i class="fa-solid fa-arrow-right"></i></div>
        </a>

        <a href="<?php echo e(route('admin.nilai')); ?>" class="report-card">
            <div class="left">
                <div class="report-icon"><i class="fa-solid fa-file-lines"></i></div>
                <div class="report-info">
                    <h5>Nilai</h5>
                    <p>Kelola dan Lihat Data Nilai</p>
                </div>
            </div>
            <div class="arrow-btn"><i class="fa-solid fa-arrow-right"></i></div>
        </a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simak-tqa-mainff\resources\views/admin/laporan.blade.php ENDPATH**/ ?>