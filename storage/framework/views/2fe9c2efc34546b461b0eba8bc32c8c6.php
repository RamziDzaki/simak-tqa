<?php $__env->startSection('content'); ?>
<style>
    .absensi-guru-page { color: #111; }
    .absensi-guru-page .page-header {
        display: flex;
        align-items: center;
        gap: 16px;
        margin: 0 0 26px;
    }
    .absensi-guru-page .page-header .icon-box {
        display: flex;
        width: 64px;
        height: 64px;
        flex: 0 0 64px;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #DCFCE7;
        color: #005C4B;
        font-size: 26px;
    }
    .absensi-guru-page .page-header h2 {
        margin: 0;
        color: #111;
        font-size: 30px;
        font-weight: 800;
        line-height: 1.2;
    }
    .absensi-guru-page .page-header p {
        margin: 2px 0 0;
        color: #333;
        font-size: 15px;
        font-weight: 600;
    }
    .absensi-guru-page .section-title {
        margin: 0 0 14px;
        color: #111;
        font-size: 19px;
        font-weight: 800;
    }
    .absensi-guru-page .search-box {
        position: relative;
        margin: 0 0 20px;
    }
    .absensi-guru-page .search-box i {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #6b7280;
        font-size: 16px;
    }
    .absensi-guru-page .search-box input {
        width: 100%;
        height: 50px;
        padding: 12px 16px 12px 44px;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        outline: none;
        background: #fff;
        color: #111;
        font-size: 14px;
    }
    .absensi-guru-page .search-box input:focus {
        border-color: #005C4B;
        box-shadow: 0 0 0 3px rgba(0, 92, 75, 0.12);
    }
    .absensi-guru-page .jadwal-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 14px;
        padding: 18px 22px;
        border: 2px solid #BBE7CB;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        color: inherit;
        text-decoration: none;
        transition: 0.2s;
    }
    .absensi-guru-page .jadwal-card:hover {
        border-color: #005C4B;
        box-shadow: 0 6px 16px rgba(0, 92, 75, 0.12);
    }
    .absensi-guru-page .jadwal-info {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: 18px;
    }
    .absensi-guru-page .jadwal-icon {
        display: flex;
        width: 64px;
        height: 64px;
        flex: 0 0 64px;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
        background: #DCFCE7;
        color: #005C4B;
        font-size: 24px;
    }
    .absensi-guru-page .jadwal-info h5 {
        margin: 0 0 6px;
        color: #111;
        font-size: 19px;
        font-weight: 800;
        text-transform: uppercase;
    }
    .absensi-guru-page .jadwal-meta {
        display: flex;
        flex-direction: column;
        gap: 3px;
    }
    .absensi-guru-page .jadwal-meta span {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #333;
        font-size: 13.5px;
        font-weight: 600;
    }
    .absensi-guru-page .jadwal-meta i {
        width: 14px;
        color: #374151;
        font-size: 12.5px;
        text-align: center;
    }
    .absensi-guru-page .jadwal-side {
        display: flex;
        flex: 0 0 auto;
        align-items: center;
        gap: 18px;
    }
    .absensi-guru-page .jadwal-time {
        margin: 0 0 6px;
        color: #111;
        font-size: 16px;
        font-weight: 800;
        text-align: right;
    }
    .absensi-guru-page .badge-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }
    .absensi-guru-page .badge-status::before {
        content: '';
        width: 7px;
        height: 7px;
        border-radius: 50%;
    }
    .absensi-guru-page .status-running { background: #DCFCE7; color: #15803D; }
    .absensi-guru-page .status-running::before { background: #22C55E; }
    .absensi-guru-page .status-finished { background: #E5E7EB; color: #4B5563; }
    .absensi-guru-page .status-finished::before { background: #9CA3AF; }
    .absensi-guru-page .status-pending { background: #FEE2E2; color: #B91C1C; }
    .absensi-guru-page .status-pending::before { background: #EF4444; }
    .absensi-guru-page .jadwal-arrow {
        color: #005C4B;
        font-size: 20px;
    }
    @media (max-width: 640px) {
        .absensi-guru-page .jadwal-card { padding: 16px; gap: 12px; }
        .absensi-guru-page .jadwal-icon { width: 52px; height: 52px; flex-basis: 52px; font-size: 20px; }
        .absensi-guru-page .jadwal-info h5 { font-size: 16px; }
        .absensi-guru-page .jadwal-side { gap: 10px; }
        .absensi-guru-page .jadwal-time { font-size: 14px; }
        .absensi-guru-page .badge-status { padding: 5px 10px; font-size: 11px; }
        .absensi-guru-page .jadwal-arrow { display: none; }
    }
</style>

<div class="absensi-guru-page">
    <div class="page-header">
        <div class="icon-box"><i class="fa-solid fa-user-check" aria-hidden="true"></i></div>
        <div>
            <h2>Absensi Guru</h2>
            <p>Isi Absensi anda disini...</p>
        </div>
    </div>

    <h5 class="section-title">Kelas yang diampu</h5>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <div class="search-box">
        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
        <input type="search" id="absensiKelasSearch" placeholder="Cari Kelas..." aria-label="Cari kelas">
    </div>

    <?php $__empty_1 = true; $__currentLoopData = $jadwals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php
            $statusClass = match ($j->status) {
                'Sedang Berlangsung' => 'status-running',
                'Belum Dimulai' => 'status-pending',
                default => 'status-finished',
            };
        ?>
        <a href="<?php echo e(url('/guru/absensi/'.$j->id.'/detail')); ?>" class="jadwal-card" data-kelas-card>
            <div class="jadwal-info">
                <div class="jadwal-icon"><i class="fa-solid fa-door-open" aria-hidden="true"></i></div>
                <div>
                    <h5><?php echo e($j->kelas); ?></h5>
                    <div class="jadwal-meta">
                        <span><i class="fa-regular fa-calendar" aria-hidden="true"></i><?php echo e($j->hari); ?>, <?php echo e($j->tanggal_jadwal->locale('id')->isoFormat('D MMM Y')); ?></span>
                        <span><i class="fa-solid fa-book" aria-hidden="true"></i><?php echo e($j->mata_pelajaran); ?></span>
                        <span><i class="fa-solid fa-door-open" aria-hidden="true"></i><?php echo e($j->ruangan ?? 'R1 (Dalam Masjid)'); ?></span>
                    </div>
                </div>
            </div>
            <div class="jadwal-side">
                <div>
                    <p class="jadwal-time"><?php echo e(\Carbon\Carbon::parse($j->waktu_mulai)->format('H.i')); ?> - <?php echo e(\Carbon\Carbon::parse($j->waktu_selesai)->format('H.i')); ?></p>
                    <span class="badge-status <?php echo e($statusClass); ?>"><?php echo e($j->status); ?></span>
                </div>
                <i class="fa-solid fa-chevron-right jadwal-arrow" aria-hidden="true"></i>
            </div>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="alert alert-info">Belum ada jadwal mengajar.</div>
    <?php endif; ?>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    (() => {
        const search = document.getElementById('absensiKelasSearch');
        if (!search) return;

        const cards = Array.from(document.querySelectorAll('[data-kelas-card]'));

        search.addEventListener('input', () => {
            const query = search.value.trim().toLocaleLowerCase('id');
            cards.forEach((card) => {
                card.hidden = query !== '' && !card.textContent.toLocaleLowerCase('id').includes(query);
            });
        });
    })();
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guru', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simak-tqa-mainff\resources\views/guru/absensi_index.blade.php ENDPATH**/ ?>