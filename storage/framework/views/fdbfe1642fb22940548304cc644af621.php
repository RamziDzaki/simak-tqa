<?php $__env->startSection('content'); ?>
<style>
    .nilai-page { color: #111; }
    .nilai-page .page-header {
        display: flex;
        align-items: center;
        gap: 16px;
        margin: 0 0 26px;
    }
    .nilai-page .page-header .icon-box {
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
    .nilai-page .page-header h2 {
        margin: 0;
        color: #111;
        font-size: 30px;
        font-weight: 800;
        line-height: 1.2;
    }
    .nilai-page .page-header p {
        margin: 2px 0 0;
        color: #333;
        font-size: 15px;
        font-weight: 600;
    }
    .nilai-page .section-title {
        margin: 0 0 14px;
        color: #111;
        font-size: 19px;
        font-weight: 800;
    }
    .nilai-page .search-box {
        position: relative;
        margin: 0 0 20px;
    }
    .nilai-page .search-box i {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #6b7280;
        font-size: 16px;
    }
    .nilai-page .search-box input {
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
    .nilai-page .search-box input:focus {
        border-color: #005C4B;
        box-shadow: 0 0 0 3px rgba(0, 92, 75, 0.12);
    }
    .nilai-page .jadwal-card {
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
    .nilai-page .jadwal-card:hover {
        border-color: #005C4B;
        box-shadow: 0 6px 16px rgba(0, 92, 75, 0.12);
    }
    .nilai-page .jadwal-info {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: 18px;
    }
    .nilai-page .jadwal-icon {
        display: flex;
        width: 58px;
        height: 58px;
        flex: 0 0 58px;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: #DCFCE7;
        color: #005C4B;
        font-size: 24px;
    }
    .nilai-page .jadwal-info h5 {
        margin: 0 0 5px;
        color: #111;
        font-size: 19px;
        font-weight: 800;
        text-transform: uppercase;
    }
    .nilai-page .jadwal-meta {
        display: flex;
        flex-direction: column;
        gap: 1px;
    }
    .nilai-page .jadwal-meta span {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #222;
        font-size: 13.5px;
        font-weight: 600;
    }
    .nilai-page .jadwal-meta i {
        width: 14px;
        color: #111;
        font-size: 12.5px;
        text-align: center;
    }
    .nilai-page .jadwal-arrow {
        flex: 0 0 auto;
        color: #111;
        font-size: 27px;
    }
    @media (max-width: 640px) {
        .nilai-page .jadwal-card { padding: 16px; gap: 12px; }
        .nilai-page .jadwal-icon { width: 48px; height: 48px; flex-basis: 48px; font-size: 20px; }
        .nilai-page .jadwal-info h5 { font-size: 16px; }
        .nilai-page .jadwal-meta span { font-size: 12px; }
        .nilai-page .jadwal-arrow { font-size: 21px; }
    }
</style>

<div class="nilai-page">
    <div class="page-header">
        <div class="icon-box"><i class="fa-solid fa-chalkboard-user" aria-hidden="true"></i></div>
        <div>
            <h2>Kelola Nilai</h2>
            <p>Input Nilai Santri disini...</p>
        </div>
    </div>

    <h5 class="section-title">Kelas yang diampu</h5>

    <div class="search-box">
        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
        <input type="search" id="nilaiKelasSearch" placeholder="Cari Kelas..." aria-label="Cari kelas">
    </div>

    <?php $__empty_1 = true; $__currentLoopData = $jadwals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <a href="<?php echo e(url('/guru/nilai/'.$j->id.'/input')); ?>" class="jadwal-card" data-nilai-card>
            <div class="jadwal-info">
                <div class="jadwal-icon"><i class="fa-solid fa-door-closed" aria-hidden="true"></i></div>
                <div>
                    <h5><?php echo e($j->kelas); ?></h5>
                    <div class="jadwal-meta">
                        <span><i class="fa-regular fa-calendar" aria-hidden="true"></i><?php echo e(\Carbon\Carbon::parse($j->waktu_mulai)->format('H.i')); ?> - <?php echo e(\Carbon\Carbon::parse($j->waktu_selesai)->format('H.i')); ?></span>
                        <span><i class="fa-solid fa-book" aria-hidden="true"></i><?php echo e($j->mata_pelajaran); ?></span>
                        <span><i class="fa-solid fa-door-open" aria-hidden="true"></i><?php echo e($j->ruangan ?? 'R1 (Dalam Masjid)'); ?></span>
                    </div>
                </div>
            </div>
            <i class="fa-solid fa-chevron-right jadwal-arrow" aria-hidden="true"></i>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="alert alert-info">Belum ada jadwal mengajar.</div>
    <?php endif; ?>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    (() => {
        const search = document.getElementById('nilaiKelasSearch');
        if (!search) return;

        const cards = Array.from(document.querySelectorAll('[data-nilai-card]'));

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

<?php echo $__env->make('layouts.guru', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simak-tqa-mainff\resources\views/guru/nilai_index.blade.php ENDPATH**/ ?>