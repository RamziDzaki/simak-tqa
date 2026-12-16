<?php $__env->startSection('content'); ?>
<style>
    .guru-shell-page .content-area { padding: 15px 54px 30px 38px; }
    .absensi-detail-page { color: #111; }
    .pertemuan-header-card {
        display: grid;
        min-height: 214px;
        grid-template-columns: 62px minmax(0, 1fr) 240px;
        align-items: center;
        gap: 20px;
        margin-bottom: 14px;
        padding: 16px 20px 16px 27px;
        border: 1px solid #d5efdc;
        border-radius: 22px;
        background: #fff;
        box-shadow: 0 2px 3px rgba(0, 92, 75, .25);
    }
    .pertemuan-back {
        display: flex;
        width: 62px;
        height: 62px;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #DCFCE7;
        color: #005C4B;
        font-size: 30px;
        text-decoration: none;
    }
    .pertemuan-info { min-width: 0; }
    .pertemuan-info h1 {
        margin: 0 0 6px;
        color: #111;
        font-size: 24px;
        font-weight: 700;
        line-height: 1.2;
    }
    .pertemuan-info-list { display: grid; gap: 2px; }
    .pertemuan-info-list p {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0;
        color: #111;
        font-size: 15px;
        font-weight: 600;
        line-height: 1.5;
    }
    .pertemuan-info-list i {
        width: 16px;
        flex: 0 0 16px;
        color: #111;
        font-size: 14px;
        text-align: center;
    }
    .pertemuan-header-actions {
        display: flex;
        height: 100%;
        flex-direction: column;
        align-items: flex-end;
        justify-content: space-between;
        padding: 0 0 18px;
    }
    .header-action-block { width: 100%; text-align: right; }
    .meeting-status {
        display: inline-flex;
        min-height: 24px;
        align-items: center;
        justify-content: center;
        padding: 4px 14px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
    }
    .meeting-status::before {
        width: 6px;
        height: 6px;
        margin-right: 9px;
        border-radius: 50%;
        background: currentColor;
        content: "";
    }
    .status-running { background: #DCFCE7; color: #005C4B; }
    .status-finished { background: #FEE2E2; color: #dc2626; }
    .status-pending { background: #d1d5d4; color: #777; }
    .btn-absensi {
        display: inline-flex;
        min-width: 210px;
        min-height: 47px;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 8px 14px;
        border: 2px solid #005C4B;
        border-radius: 10px;
        background: #DCFCE7;
        box-shadow: 0 2px 3px rgba(0, 92, 75, .3);
        color: #005C4B;
        font-size: 15px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
    }
    .btn-absensi:hover { background: #c9f3d7; color: #004b3d; }
    .btn-absensi.disabled {
        border-color: #cbd5e1;
        background: #e2e8f0;
        box-shadow: none;
        color: #64748b;
        cursor: not-allowed;
    }
    .keterangan-absensi { margin-top: 5px; color: #64748b; font-size: 11px; text-align: right; }
    .pertemuan-table-card {
        overflow: hidden;
        border: 1px solid #d5efdc;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 2px 3px rgba(0, 92, 75, .2);
    }
    .pertemuan-table-wrap { overflow-x: auto; }
    .pertemuan-table { min-width: 640px; margin: 0; }
    .pertemuan-table thead th {
        padding: 17px 12px;
        border: 0;
        background: #E7EFEB;
        color: #111;
        font-size: 14px;
        font-weight: 700;
        text-align: center;
        white-space: nowrap;
    }
    .pertemuan-table tbody td {
        padding: 8px 12px;
        border-top: 1px solid #c9c9c9;
        color: #111;
        font-size: 12px;
        font-weight: 600;
        text-align: center;
        vertical-align: middle;
    }
    .pertemuan-table .meeting-status { width: 132px; min-height: 24px; padding: 4px 8px; }
    .pertemuan-row-actions { display: flex; align-items: center; justify-content: center; gap: 10px; }
    .pertemuan-action {
        display: inline-flex;
        width: 34px;
        height: 34px;
        align-items: center;
        justify-content: center;
        border-radius: 5px;
        text-decoration: none;
        font-size: 17px;
    }
    .pertemuan-action-view { border-radius: 50%; background: #050505; color: #fff; }
    .pertemuan-action-view:hover { background: #333; color: #fff; }
    .pertemuan-action-edit { background: #FEEDCF; color: #f08a00; }
    .pertemuan-action-edit:hover { background: #fce2b2; color: #d97706; }
    .pertemuan-action-start { border: 0; border-radius: 50%; background: #005C4B; color: #fff; }
    .pertemuan-action-start:hover { background: #004b3d; color: #fff; }
    .today-meeting-row td { background: #F0FDF4; }
    .today-meeting-row .today-meeting-label { color: #005C4B; font-weight: 700; }
    .empty-meetings { padding: 22px !important; color: #666 !important; }
    .pagination-row { display: flex; justify-content: center; padding: 8px 12px 12px; }
    .pagination-controls { display: flex; align-items: center; gap: 4px; }
    .pagination-controls button {
        min-width: 28px;
        height: 28px;
        padding: 0 6px;
        border: 1px solid #c9c9c9;
        border-radius: 2px;
        background: #fff;
        color: #555;
        font-size: 13px;
    }
    .pagination-controls button[aria-current="page"] { color: #111; }
    .pagination-controls button:disabled { color: #aaa; cursor: default; }
    .pertemuan-table tbody tr[hidden] { display: none; }

    @media (max-width: 900px) {
        .guru-shell-page .content-area { padding: 18px 24px; }
        .pertemuan-header-card { grid-template-columns: 54px minmax(0, 1fr) 200px; gap: 14px; padding: 16px; }
        .pertemuan-back { width: 54px; height: 54px; font-size: 26px; }
        .btn-absensi { min-width: 180px; font-size: 13px; }
    }
    @media (max-width: 650px) {
        .guru-shell-page .content-area { padding: 16px; }
        .pertemuan-header-card { grid-template-columns: 48px minmax(0, 1fr); gap: 12px; }
        .pertemuan-back { width: 48px; height: 48px; font-size: 24px; }
        .pertemuan-info h1 { font-size: 17px; }
        .pertemuan-info-list p { font-size: 12px; }
        .pertemuan-header-actions { grid-column: 1 / -1; align-items: flex-start; gap: 12px; padding: 4px 0 0; }
        .header-action-block { text-align: left; }
        .btn-absensi { min-width: 0; min-height: 42px; }
        .keterangan-absensi { text-align: left; }
        .pertemuan-table thead th { padding: 13px 10px; }
        .pertemuan-table tbody td { padding: 8px 10px; }
    }
</style>

<div class="absensi-detail-page">
    <?php
        $roomParts = explode(' - ', (string) ($jadwal->ruangan ?? ''), 2);
        $jumlahPertemuan = $pertemuans->count();
        $pertemuanHariIni = $pertemuans->first(
            fn ($pertemuan) => \Carbon\Carbon::parse($pertemuan->tanggal)->isToday()
        );

        $nomorPertemuan = $pertemuanHariIni?->pertemuan_ke;

        if (! $nomorPertemuan && $bisaMulaiHariIni) {
            $nomorPertemuan = ($pertemuans->last()?->pertemuan_ke ?? 0) + 1;
        }

        $nomorPertemuan ??= $pertemuans->last()?->pertemuan_ke ?? 0;
        $totalPertemuan = $jumlahPertemuan + ($bisaMulaiHariIni ? 1 : 0);
        $pertemuanLain = $pertemuanHariIni
            ? $pertemuans->reject(fn ($pertemuan) => $pertemuan->id === $pertemuanHariIni->id)->values()
            : $pertemuans;

        $statusClass = match ($jadwal->status) {
            'Sedang Berlangsung' => 'status-running',
            'Selesai' => 'status-finished',
            default => 'status-pending',
        };
    ?>

    <div class="pertemuan-header-card">
        <a href="<?php echo e(url('/guru/absensi')); ?>" class="pertemuan-back" aria-label="Kembali ke daftar kelas">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div class="pertemuan-info">
            <h1><?php echo e($jadwal->kelas); ?></h1>
            <div class="pertemuan-info-list">
                <p><i class="fa-solid fa-list"></i><?php echo e($jadwal->mata_pelajaran); ?></p>
                <p><i class="fa-regular fa-calendar"></i><?php echo e(\Carbon\Carbon::parse($jadwal->waktu_mulai)->format('H.i')); ?> - <?php echo e(\Carbon\Carbon::parse($jadwal->waktu_selesai)->format('H.i')); ?></p>
                <p><i class="fa-solid fa-user"></i><?php echo e($jadwal->guru); ?></p>
                <p><i class="fa-solid fa-people-group"></i>Pertemuan <?php echo e($nomorPertemuan); ?>/<?php echo e($totalPertemuan); ?></p>
                <p>
                    <i class="fa-solid fa-door-open"></i>
                    <?php echo e($roomParts[0] ?: 'R1 (Dalam Masjid)'); ?><?php if(isset($roomParts[1]) && $roomParts[1] !== ''): ?> (<?php echo e($roomParts[1]); ?>)<?php endif; ?>
                </p>
            </div>
        </div>
        <div class="pertemuan-header-actions">
            <span class="meeting-status <?php echo e($statusClass); ?>"><?php echo e($jadwal->status); ?></span>
            <div class="header-action-block">
                <?php if($sudah_absen): ?>
                    <button class="btn-absensi disabled" disabled data-absensi-guru="sudah">
                        <i class="fa-solid fa-circle-check"></i> Sudah Absen
                    </button>
                <?php elseif($jadwal->status === 'Sedang Berlangsung'): ?>
                    <form action="<?php echo e(url('/guru/absensi/'.$jadwal->id.'/absen')); ?>" method="POST" onsubmit="return confirm('Yakin ingin absen untuk jadwal ini?')">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn-absensi" data-absensi-guru="aktif">
                            <i class="fa-solid fa-clipboard-check"></i> Absen Guru
                        </button>
                    </form>
                <?php else: ?>
                    <button class="btn-absensi disabled" disabled data-absensi-guru="kosong">
                        <i class="fa-solid fa-clock"></i> Belum Waktunya
                    </button>
                <?php endif; ?>
                <?php if($bisaMulaiHariIni): ?>
                    <div class="keterangan-absensi">Belum ada pertemuan untuk hari ini.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="pertemuan-table-card">
        <div class="pertemuan-table-wrap">
            <table class="table pertemuan-table" id="absensiDetailTable">
                <thead>
                    <tr>
                        <th>Pertemuan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($pertemuanHariIni): ?>
                        <?php
                            $statusHariIniClass = match ($pertemuanHariIni->status) {
                                'Hadir', 'Sedang Berlangsung' => 'status-running',
                                'Tidak Hadir', 'Selesai' => 'status-finished',
                                default => 'status-pending',
                            };
                        ?>
                        <tr class="today-meeting-row">
                            <td class="today-meeting-label"><?php echo e($pertemuanHariIni->pertemuan_ke); ?></td>
                            <td class="today-meeting-label"><?php echo e(\Carbon\Carbon::parse($pertemuanHariIni->tanggal)->locale('id')->isoFormat('D MMM YYYY')); ?></td>
                            <td class="today-meeting-label"><?php echo e(\Carbon\Carbon::parse($jadwal->waktu_mulai)->format('H.i')); ?> - <?php echo e(\Carbon\Carbon::parse($jadwal->waktu_selesai)->format('H.i')); ?></td>
                            <td><span class="meeting-status <?php echo e($statusHariIniClass); ?>"><?php echo e($pertemuanHariIni->status); ?></span></td>
                            <td>
                                <div class="pertemuan-row-actions">
                                    <a href="<?php echo e(url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuanHariIni->id)); ?>" class="pertemuan-action pertemuan-action-view" aria-label="Lihat absensi pertemuan <?php echo e($pertemuanHariIni->pertemuan_ke); ?>">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="<?php echo e(url('/guru/jadwal/'.$jadwal->id.'/pertemuan/'.$pertemuanHariIni->id.'/subbab/edit')); ?>" class="pertemuan-action pertemuan-action-edit" aria-label="Edit sub materi pertemuan <?php echo e($pertemuanHariIni->pertemuan_ke); ?>">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php elseif($bisaMulaiHariIni): ?>
                        <tr class="today-meeting-row">
                            <td class="today-meeting-label"><?php echo e($nomorPertemuan); ?></td>
                            <td class="today-meeting-label"><?php echo e(\Carbon\Carbon::now()->locale('id')->isoFormat('D MMM YYYY')); ?></td>
                            <td class="today-meeting-label"><?php echo e(\Carbon\Carbon::parse($jadwal->waktu_mulai)->format('H.i')); ?> - <?php echo e(\Carbon\Carbon::parse($jadwal->waktu_selesai)->format('H.i')); ?></td>
                            <td><span class="meeting-status status-running"><?php echo e($jadwal->status); ?></span></td>
                            <td>
                                <form method="POST" action="<?php echo e(route('guru.pertemuan.mulai', $jadwal->id)); ?>" data-mulai-pertemuan="aktif">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="pertemuan-action pertemuan-action-start" aria-label="Mulai pertemuan hari ini" title="Mulai pertemuan hari ini">
                                        <i class="fa-solid fa-play"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php $__currentLoopData = $pertemuanLain; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $statusPertemuanClass = match ($p->status) {
                                'Hadir', 'Sedang Berlangsung' => 'status-running',
                                'Tidak Hadir', 'Selesai' => 'status-finished',
                                default => 'status-pending',
                            };
                        ?>
                        <tr data-absensi-row>
                            <td><?php echo e($p->pertemuan_ke); ?></td>
                            <td><?php echo e(\Carbon\Carbon::parse($p->tanggal)->isoFormat('D MMM YYYY')); ?></td>
                            <td><?php echo e(\Carbon\Carbon::parse($jadwal->waktu_mulai)->format('H.i')); ?> - <?php echo e(\Carbon\Carbon::parse($jadwal->waktu_selesai)->format('H.i')); ?></td>
                            <td>
                                <span class="meeting-status <?php echo e($statusPertemuanClass); ?>"><?php echo e($p->status); ?></span>
                            </td>
                            <td>
                                <div class="pertemuan-row-actions">
                                    <a href="<?php echo e(url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$p->id)); ?>" class="pertemuan-action pertemuan-action-view" aria-label="Lihat absensi pertemuan <?php echo e($p->pertemuan_ke); ?>">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="<?php echo e(url('/guru/jadwal/'.$jadwal->id.'/pertemuan/'.$p->id.'/subbab/edit')); ?>" class="pertemuan-action pertemuan-action-edit" aria-label="Edit sub materi pertemuan <?php echo e($p->pertemuan_ke); ?>">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php if($pertemuans->isEmpty() && ! $bisaMulaiHariIni): ?>
                        <tr><td colspan="5" class="empty-meetings">Belum ada pertemuan. Silakan Generate Jadwal di admin.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($pertemuanLain->isNotEmpty()): ?>
            <nav class="pagination-row" aria-label="Pagination pertemuan">
                <div class="pagination-controls" id="absensiDetailPagination"></div>
            </nav>
        <?php endif; ?>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    (() => {
        const table = document.getElementById('absensiDetailTable');
        const pagination = document.getElementById('absensiDetailPagination');
        if (!pagination) return;

        const rows = Array.from(table.querySelectorAll('[data-absensi-row]'));
        const pageSize = 6;
        let currentPage = 1;

        const addPageButton = (label, page, options = {}) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = label;
            button.disabled = Boolean(options.disabled);
            if (options.current) button.setAttribute('aria-current', 'page');
            button.addEventListener('click', () => {
                currentPage = page;
                renderPagination();
            });
            pagination.appendChild(button);
        };

        const renderPagination = () => {
            const pageCount = Math.max(1, Math.ceil(rows.length / pageSize));
            currentPage = Math.min(currentPage, pageCount);
            const firstRow = (currentPage - 1) * pageSize;
            rows.forEach((row, index) => {
                row.hidden = index < firstRow || index >= firstRow + pageSize;
            });
            pagination.replaceChildren();
            addPageButton('‹', currentPage - 1, { disabled: currentPage === 1 });
            const pages = pageCount <= 5
                ? Array.from({ length: pageCount }, (_, index) => index + 1)
                : [...new Set([1, currentPage, currentPage + 1, currentPage + 2, pageCount])].filter((page) => page <= pageCount).sort((a, b) => a - b);
            let previousPage = 0;
            pages.forEach((page) => {
                if (previousPage && page - previousPage > 1) {
                    const ellipsis = document.createElement('span');
                    ellipsis.textContent = '...';
                    ellipsis.className = 'px-1';
                    pagination.appendChild(ellipsis);
                }
                addPageButton(String(page), page, { current: page === currentPage });
                previousPage = page;
            });
            addPageButton('›', currentPage + 1, { disabled: currentPage === pageCount });
        };

        renderPagination();
    })();
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guru', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simak-tqa-mainff\resources\views/guru/absensi_detail.blade.php ENDPATH**/ ?>