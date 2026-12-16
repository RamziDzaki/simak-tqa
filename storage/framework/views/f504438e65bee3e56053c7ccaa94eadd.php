<?php $__env->startSection('content'); ?>
<style>
    .nilai-picker-page { padding-bottom: 30px; color: #111; }
    .nilai-picker-page *,
    .nilai-picker-page *::before,
    .nilai-picker-page *::after { box-sizing: border-box; }
    .nilai-picker-page .page-header {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 2px 0 22px 4px;
    }
    .nilai-picker-page .back-btn {
        display: inline-flex;
        width: 62px;
        height: 62px;
        flex: 0 0 62px;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #DCFCE7;
        color: #005C4B;
        text-decoration: none;
        transition: background-color .2s;
    }
    .nilai-picker-page .back-btn:hover { background: #c9f3d7; }
    .nilai-picker-page .back-btn svg,
    .nilai-picker-page .filter-icon,
    .nilai-picker-page .class-icon,
    .nilai-picker-page .calendar-icon,
    .nilai-picker-page .clock-icon,
    .nilai-picker-page .class-arrow {
        display: block;
        width: 22px;
        height: 22px;
        flex: 0 0 auto;
    }
    .nilai-picker-page .page-header h1 {
        margin: 0;
        color: #111;
        font-size: 28px;
        font-weight: 700;
        line-height: 1.25;
    }
    .nilai-picker-page .page-header p {
        margin: 3px 0 0;
        color: #333;
        font-size: 15px;
        font-weight: 600;
    }
    .nilai-picker-page .filter-card {
        display: grid;
        grid-template-columns: minmax(130px, 1.25fr) minmax(85px, .75fr) minmax(85px, .7fr) minmax(180px, 1.75fr) auto;
        align-items: end;
        gap: 8px;
        margin: 0 0 18px 6px;
        padding: 16px;
        border: 1px solid #d5efdc;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 2px 5px rgba(0, 92, 75, .16);
    }
    .nilai-picker-page .filter-field { min-width: 0; }
    .nilai-picker-page .filter-field label {
        display: block;
        margin: 0 0 7px;
        color: #222;
        font-size: 14px;
        font-weight: 700;
    }
    .nilai-picker-page .filter-field select,
    .nilai-picker-page .filter-field input {
        display: block;
        width: 100%;
        height: 42px;
        padding: 0 12px;
        border: 1px solid #c9c9c9;
        border-radius: 7px;
        background: #fff;
        color: #222;
        font: inherit;
        font-size: 14px;
    }

    /* ==== Search field: ikon di dalam input ==== */
    .nilai-picker-page .search-field { min-width: 0; }
    .nilai-picker-page .search-input-wrap {
        position: relative;
        display: block;
    }
    .nilai-picker-page .search-input-wrap input {
        width: 100%;
        height: 42px;
        padding: 0 12px 0 40px;
        border: 1px solid #c9c9c9;
        border-radius: 7px;
        background: #fff;
        color: #222;
        font: inherit;
        font-size: 14px;
    }
    .nilai-picker-page .search-input-wrap .search-icon {
        position: absolute;
        top: 50%;
        left: 12px;
        width: 18px;
        height: 18px;
        transform: translateY(-50%);
        color: #777;
        pointer-events: none;
        z-index: 1;
    }

    .nilai-picker-page .filter-field select:focus,
    .nilai-picker-page .filter-field input:focus {
        border-color: #24B896;
        box-shadow: 0 0 0 3px rgba(36, 184, 150, .15);
        outline: none;
    }
    .nilai-picker-page .filter-submit-row {
        display: flex;
        justify-content: center;
    }
    .nilai-picker-page .filter-submit {
        display: inline-flex;
        min-width: 120px;
        height: 42px;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 0 14px;
        border: 0;
        border-radius: 7px;
        background: #005C4B;
        color: #fff;
        cursor: pointer;
        font: inherit;
        font-size: 14px;
        font-weight: 700;
        transition: background-color .2s;
    }
    .nilai-picker-page .filter-submit:hover { background: #004b3d; }
    .nilai-picker-page .filter-icon { width: 19px; height: 19px; }

    .nilai-picker-page .class-list { display: grid; gap: 14px; margin-left: 8px; }
    .nilai-picker-page .class-card {
        display: flex;
        min-height: 98px;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 16px 27px;
        border: 1px solid #d5efdc;
        border-radius: 22px;
        background: #fff;
        box-shadow: 0 2px 5px rgba(0, 92, 75, .16);
        color: inherit;
        text-decoration: none;
        transition: background-color .2s, box-shadow .2s;
    }
    .nilai-picker-page .class-card:hover {
        background: #fbfefc;
        box-shadow: 0 4px 9px rgba(0, 92, 75, .2);
    }
    .nilai-picker-page .class-card-main {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: 18px;
    }
    .nilai-picker-page .class-icon-wrap {
        display: flex;
        width: 58px;
        height: 58px;
        flex: 0 0 58px;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #DCFCE7;
        color: #005C4B;
    }
    .nilai-picker-page .class-icon { font-size: 27px; line-height: 1; }
    .nilai-picker-page .class-card h2 {
        margin: 0 0 8px;
        color: #111;
        font-size: 18px;
        font-weight: 700;
        text-transform: uppercase;
    }
    .nilai-picker-page .class-meta {
        display: grid;
        gap: 3px;
        color: #444;
        font-size: 13px;
        font-weight: 600;
    }
    .nilai-picker-page .class-meta span { display: inline-flex; align-items: center; gap: 6px; }
    .nilai-picker-page .calendar-icon,
    .nilai-picker-page .clock-icon { width: 16px; height: 16px; }
    .nilai-picker-page .class-arrow { width: 32px; height: 32px; color: #111; }
    .nilai-picker-page .empty-state {
        padding: 26px 18px;
        border: 1px solid #d5efdc;
        border-radius: 10px;
        background: #fff;
        color: #555;
        text-align: center;
    }

    @media (max-width: 900px) {
        .nilai-picker-page .filter-card { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .nilai-picker-page .filter-submit-row { grid-column: 1 / -1; }
    }
    @media (max-width: 575.98px) {
        .nilai-picker-page .page-header { gap: 12px; margin: 0 0 22px; }
        .nilai-picker-page .back-btn { width: 48px; height: 48px; flex-basis: 48px; }
        .nilai-picker-page .page-header h1 { font-size: 21px; }
        .nilai-picker-page .page-header p { font-size: 12px; }
        .nilai-picker-page .filter-card { grid-template-columns: 1fr; gap: 13px; padding: 16px; }
        .nilai-picker-page .filter-submit { width: 100%; }
        .nilai-picker-page .class-card { min-height: 86px; gap: 12px; padding: 14px; }
        .nilai-picker-page .class-card-main { gap: 12px; }
        .nilai-picker-page .class-icon-wrap { width: 48px; height: 48px; flex-basis: 48px; }
        .nilai-picker-page .class-card h2 { font-size: 15px; }
        .nilai-picker-page .class-meta { font-size: 12px; }
    }
</style>

<div class="nilai-picker-page">
    <div class="page-header">
        <a href="<?php echo e(route('admin.laporan')); ?>" class="back-btn" aria-label="Kembali ke laporan">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 18l-6-6 6-6"></path>
            </svg>
        </a>
        <div>
            <h1>Nilai Santri</h1>
            <p>Kelola dan Lihat Data Nilai Santri</p>
        </div>
    </div>

    <form method="GET" action="<?php echo e(route('admin.nilai')); ?>" class="filter-card">
        <div class="filter-field">
            <label for="nilaiKelas">Kelas</label>
            <select id="nilaiKelas" name="kelas">
                <option value="Semua" <?php if($selectedKelas === 'Semua'): echo 'selected'; endif; ?>>Semua Kelas</option>
                <?php $__currentLoopData = $kelasOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kelasOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($kelasOption); ?>" <?php if($selectedKelas === $kelasOption): echo 'selected'; endif; ?>><?php echo e($kelasOption); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="filter-field">
            <label for="nilaiTahun">Tahun</label>
            <select id="nilaiTahun" name="tahun">
                <option value="Semua" <?php if($tahun === 'Semua'): echo 'selected'; endif; ?>>Semua</option>
                <?php $__currentLoopData = $yearOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $yearOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($yearOption); ?>" <?php if($tahun === (string) $yearOption): echo 'selected'; endif; ?>><?php echo e($yearOption); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="filter-field">
            <label for="nilaiSemester">Semester</label>
            <select id="nilaiSemester" name="semester">
                <?php $__currentLoopData = ['Semua', 'Ganjil', 'Genap']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $semesterOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($semesterOption); ?>" <?php if($semester === $semesterOption): echo 'selected'; endif; ?>><?php echo e($semesterOption); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="filter-field search-field">
            <label for="nilaiCariKelas">Pencarian Kelas</label>
            <div class="search-input-wrap">
                <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" stroke-width="2"></circle>
                    <path stroke-linecap="round" stroke-width="2" d="m20 20-4-4"></path>
                </svg>
                <input id="nilaiCariKelas" type="search" name="cari" value="<?php echo e($cari); ?>" placeholder="Cari Kelas...">
            </div>
        </div>
        <div class="filter-submit-row">
            <button type="submit" class="filter-submit">
                <svg class="filter-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                </svg>
                Tampilkan
            </button>
        </div>
    </form>

    <div class="class-list">
        <?php $__empty_1 = true; $__currentLoopData = $kelasList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kelasItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <a href="<?php echo e(route('admin.nilai.detail', ['kelas' => $kelasItem->id, 'tahun' => $tahun, 'semester' => $semester])); ?>" class="class-card">
                <div class="class-card-main">
                    <div class="class-icon-wrap">
                        <i class="class-icon fa-solid fa-chalkboard-user" aria-hidden="true"></i>
                    </div>
                    <div>
                        <h2><?php echo e(mb_strtoupper($kelasItem->nama_kelas)); ?></h2>
                        <div class="class-meta">
                            <span>
                                <svg class="calendar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <?php echo e($tahun); ?>

                            </span>
                            <span>
                                <svg class="clock-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <?php echo e($semester); ?>

                            </span>
                        </div>
                    </div>
                </div>
                <svg class="class-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="empty-state">Tidak ada kelas dengan nilai untuk filter yang dipilih.</div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simak-tqa-mainff\resources\views/admin/nilai_pilih_kelas.blade.php ENDPATH**/ ?>