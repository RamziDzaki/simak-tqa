<?php $__env->startSection('content'); ?>

<?php if(session('error')): ?>
    <div class="alert alert-danger" role="alert"><?php echo e(session('error')); ?></div>
<?php endif; ?>
<?php if(session('success')): ?>
    <div class="alert alert-success" role="alert"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<style>
    .guru-jadwal-page .jadwal-mengajar-page { color: #111; }
    .guru-jadwal-page .page-header {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0 0 22px;
    }
    .guru-jadwal-page .page-header .icon-box {
        display: flex;
        width: 62px;
        height: 62px;
        flex: 0 0 62px;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #DCFCE7;
        color: #005C4B;
        font-size: 26px;
    }
    .guru-jadwal-page .page-header h2 {
        margin: 0;
        color: #111;
        font-size: 26px;
        font-weight: 700;
        line-height: 1.2;
    }
    .guru-jadwal-page .page-header p {
        margin: 2px 0 0;
        color: #111;
        font-size: 15px;
        font-weight: 600;
    }
    .guru-jadwal-page .section-title {
        margin: 0 14px 12px;
        color: #111;
        font-size: 18px;
        font-weight: 700;
    }
    .guru-jadwal-page .search-box {
        position: relative;
        margin: 0 12px 22px;
    }
    .guru-jadwal-page .search-box input {
        display: block;
        width: 100%;
        height: 42px;
        padding: 0 14px 0 66px;
        border: 0;
        border-radius: 7px;
        background: #fff;
        color: #111;
        font: inherit;
        font-size: 13px;
        outline: none;
    }
    .guru-jadwal-page .search-box input:focus {
        box-shadow: 0 0 0 2px rgba(0, 92, 75, .2);
    }
    .guru-jadwal-page .search-box svg {
        position: absolute;
        top: 50%;
        left: 16px;
        width: 22px;
        height: 22px;
        transform: translateY(-50%);
        color: #888;
        pointer-events: none;
    }
    .guru-jadwal-page .jadwal-list { display: grid; gap: 8px; margin: 0 12px; }
    .guru-jadwal-page .jadwal-card {
        display: flex;
        min-height: 98px;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 12px 20px 12px 24px;
        border: 1px solid #d5efdc;
        border-radius: 22px;
        background: #fff;
        box-shadow: 0 2px 3px rgba(0, 92, 75, .25);
        color: inherit;
        text-decoration: none;
        transition: box-shadow .2s, border-color .2s;
    }
    .guru-jadwal-page .jadwal-card:hover {
        border-color: #9bd7b0;
        box-shadow: 0 4px 8px rgba(0, 92, 75, .22);
    }
    .guru-jadwal-page .jadwal-info {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: 18px;
    }
    .guru-jadwal-page .jadwal-icon {
        display: flex;
        width: 54px;
        height: 54px;
        flex: 0 0 54px;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #DCFCE7;
        color: #005C4B;
        font-size: 25px;
    }
    .guru-jadwal-page .jadwal-info h3 {
        margin: 0 0 3px;
        color: #111;
        font-size: 15px;
        font-weight: 700;
        line-height: 1.2;
        text-transform: uppercase;
    }
    .guru-jadwal-page .jadwal-meta {
        display: grid;
        gap: 1px;
        color: #222;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.35;
    }
    .guru-jadwal-page .jadwal-meta span { display: flex; align-items: center; gap: 7px; }
    .guru-jadwal-page .jadwal-meta i {
        width: 13px;
        color: #333;
        font-size: 11px;
        text-align: center;
    }
    .guru-jadwal-page .room-detail { display: flex; align-items: center; gap: 7px; }
    .guru-jadwal-page .room-detail .room-icon { width: 13px; font-size: 11px; text-align: center; }
    .guru-jadwal-page .jadwal-side {
        display: flex;
        flex: 0 0 210px;
        align-items: center;
        justify-content: flex-end;
        gap: 18px;
    }
    .guru-jadwal-page .jadwal-time-status { min-width: 136px; text-align: center; }
    .guru-jadwal-page .jadwal-time {
        margin: 0 0 5px;
        color: #111;
        font-size: 12px;
        font-weight: 700;
    }
    .guru-jadwal-page .jadwal-status {
        display: inline-flex;
        width: 136px;
        min-height: 24px;
        align-items: center;
        justify-content: center;
        padding: 3px 8px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
    }
    .guru-jadwal-page .jadwal-status::before {
        width: 6px;
        height: 6px;
        margin-right: 10px;
        border-radius: 50%;
        background: currentColor;
        content: "";
    }
    .guru-jadwal-page .status-running { background: #DCFCE7; color: #005C4B; }
    .guru-jadwal-page .status-finished { background: #d1d5d4; color: #777; }
    .guru-jadwal-page .status-pending { background: #FEE2E2; color: #dc2626; }
    .guru-jadwal-page .jadwal-arrow {
        flex: 0 0 auto;
        color: #111;
        font-size: 21px;
    }
    .guru-jadwal-page .empty-schedule {
        padding: 24px;
        border: 1px solid #d5efdc;
        border-radius: 12px;
        background: #fff;
        color: #666;
        text-align: center;
    }
    .guru-jadwal-page .jadwal-card[hidden] { display: none; }

    @media (max-width: 850px) {
        .guru-jadwal-page .jadwal-card { padding: 12px 16px; }
        .guru-jadwal-page .jadwal-info { gap: 12px; }
        .guru-jadwal-page .jadwal-side { flex-basis: 185px; gap: 10px; }
        .guru-jadwal-page .jadwal-time-status { min-width: 120px; }
        .guru-jadwal-page .jadwal-status { width: 120px; }
    }
    @media (max-width: 575.98px) {
        .guru-jadwal-page .page-header { gap: 12px; margin-bottom: 20px; }
        .guru-jadwal-page .page-header .icon-box { width: 50px; height: 50px; flex-basis: 50px; font-size: 21px; }
        .guru-jadwal-page .page-header h2 { font-size: 21px; }
        .guru-jadwal-page .page-header p { font-size: 12px; }
        .guru-jadwal-page .section-title { margin: 0 0 10px; font-size: 16px; }
        .guru-jadwal-page .search-box,
        .guru-jadwal-page .jadwal-list { margin-right: 0; margin-left: 0; }
        .guru-jadwal-page .jadwal-card { align-items: flex-start; flex-direction: column; gap: 12px; border-radius: 16px; }
        .guru-jadwal-page .jadwal-side { width: 100%; flex-basis: auto; justify-content: flex-end; }
        .guru-jadwal-page .jadwal-time-status { flex: 1; text-align: right; }
        .guru-jadwal-page .jadwal-status { width: auto; min-width: 120px; }
        .guru-jadwal-page .jadwal-arrow { align-self: center; }
    }
</style>

<div class="jadwal-mengajar-page">
    <div class="page-header">
        <div class="icon-box"><i class="fa-solid fa-calendar-check"></i></div>
        <div>
            <h2>Jadwal Mengajar</h2>
            <p>Kelola Jadwal mengajar anda di TQA Darussalam....</p>
        </div>
    </div>

    <h3 class="section-title">Kelas dan Jadwal Mengajar</h3>
    <div class="search-box">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
            <circle cx="11" cy="11" r="7" stroke-width="2"></circle>
            <path stroke-linecap="round" stroke-width="2" d="m20 20-4-4"></path>
        </svg>
        <input type="search" id="jadwalSearch" placeholder="Cari Kelas..." aria-label="Cari kelas">
    </div>

    <div class="jadwal-list" id="jadwalList">
        <?php $__empty_1 = true; $__currentLoopData = $jadwals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $roomParts = explode(' - ', (string) ($j->ruangan ?? 'R1 - Dalam Masjid'), 2);
            ?>
            <a href="<?php echo e(url('/guru/jadwal/'.$j->id.'/pertemuan')); ?>" class="jadwal-card" data-jadwal-card>
                <div class="jadwal-info">
                    <div class="jadwal-icon"><i class="fa-solid fa-door-open" aria-hidden="true"></i></div>
                    <div>
                        <h3><?php echo e(mb_strtoupper($j->kelas)); ?></h3>
                        <div class="jadwal-meta">
                            <span><i class="fa-regular fa-calendar" aria-hidden="true"></i><?php echo e($j->tanggal_jadwal->locale('id')->isoFormat('dddd, D MMM Y')); ?></span>
                            <span><i class="fa-solid fa-book-open" aria-hidden="true"></i><?php echo e($j->mata_pelajaran); ?></span>
                            <span class="room-detail">
                                <i class="fa-solid fa-door-open room-icon" aria-hidden="true"></i>
                                <?php echo e($roomParts[0]); ?><?php if(isset($roomParts[1])): ?> (<?php echo e($roomParts[1]); ?>)<?php endif; ?>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="jadwal-side">
                    <div class="jadwal-time-status">
                        <p class="jadwal-time"><?php echo e(\Carbon\Carbon::parse($j->waktu_mulai)->format('H.i')); ?> - <?php echo e(\Carbon\Carbon::parse($j->waktu_selesai)->format('H.i')); ?></p>
                        <span class="jadwal-status <?php echo e($j->status === 'Sedang Berlangsung' ? 'status-running' : ($j->status === 'Selesai' ? 'status-finished' : 'status-pending')); ?>"><?php echo e($j->status); ?></span>
                    </div>
                    <i class="fa-solid fa-chevron-right jadwal-arrow" aria-hidden="true"></i>
                </div>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="empty-schedule">Belum ada jadwal mengajar.</div>
        <?php endif; ?>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    (() => {
        const search = document.getElementById('jadwalSearch');
        const cards = Array.from(document.querySelectorAll('[data-jadwal-card]'));

        search.addEventListener('input', () => {
            const query = search.value.trim().toLocaleLowerCase('id');
            cards.forEach((card) => {
                card.hidden = !card.textContent.toLocaleLowerCase('id').includes(query);
            });
        });
    })();
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guru', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simak-tqa-mainff\resources\views/guru/jadwal.blade.php ENDPATH**/ ?>