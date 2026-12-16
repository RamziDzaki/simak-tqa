<?php $__env->startSection('content'); ?>
<style>
    body {
        background-color: #f5f7f6;
    }

    .kelola-nilai {
        --hijau: #315f50;
        --hijau-muda: #dcfce7;
        --border: #d5e4d9;
        --bayangan: 0 2px 4px rgba(34, 80, 55, 0.15);
        color: #111;
        font-family: inherit;
    }
    .kelola-nilai * { box-sizing: border-box; }

    /* CARD INFO ATAS */
    .kelola-nilai .header-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 17px;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        box-shadow: var(--bayangan);
        margin-bottom: 16px;
        flex-wrap: wrap;
    }
    .kelola-nilai .btn-back {
        width: 45px;
        height: 45px;
        flex: 0 0 45px;
        border-radius: 50%;
        background: var(--hijau-muda);
        color: var(--hijau);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        text-decoration: none;
    }
    .kelola-nilai .header-info {
        min-width: 0;
    }
    .kelola-nilai .header-info h3 {
        margin: 0 0 6px;
        font-weight: 700;
        font-size: 1.25rem;
        color: #111;
    }
    .kelola-nilai .header-info p {
        margin: 2px 0 0;
        font-size: 0.85rem;
        font-weight: 500;
        color: #111;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .kelola-nilai .header-info p i {
        width: 16px;
        text-align: center;
        font-size: 0.85rem;
        color: #111;
    }
    .kelola-nilai .header-actions {
        margin-left: auto;
    }
    .kelola-nilai .btn-simpan-semua {
        background: var(--hijau);
        color: #fff;
        border: none;
        border-radius: 6px;
        padding: 8px 16px;
        font-size: 0.8rem;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
        transition: 0.2s;
    }
    .kelola-nilai .btn-simpan-semua:hover {
        background: #234b3e;
    }
    .kelola-nilai .btn-simpan-semua i {
        font-size: 0.9rem;
    }

   /* CARD TABEL */
.kelola-nilai .table-card {
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 10px;
    box-shadow: var(--bayangan);
    overflow: hidden;
}
.kelola-nilai .table {
    width: 100%;
    margin: 0;
    border-collapse: collapse;
}
.kelola-nilai .table thead {
    background: #E7EFEB;
}
.kelola-nilai .table thead th {
    border: none;
    font-weight: 700;
    padding: 14px 16px;
    font-size: 0.8rem;
    color: #111;
    text-transform: uppercase;
    letter-spacing: 0.025em;
    white-space: nowrap;
}
.kelola-nilai .table thead th:nth-child(1) { text-align: left; width: 70px; }
.kelola-nilai .table thead th:nth-child(2) { text-align: left; }
.kelola-nilai .table thead th:nth-child(3) { text-align: center; width: 220px; }

.kelola-nilai .table tbody td {
    vertical-align: middle;
    padding: 12px 16px;
    border-bottom: 1px solid #d6e4da;
    font-size: 0.8rem;
    font-weight: 500;
    background: #fff;
}
.kelola-nilai .table tbody tr:last-child td {
    border-bottom: none;
}
.kelola-nilai .table tbody td:nth-child(1) {
    text-align: left;
    font-weight: 700;
}
.kelola-nilai .table tbody td:nth-child(2) {
    text-align: left;
    font-weight: 700;
}
.kelola-nilai .table tbody td:nth-child(3) {
    text-align: center;
}

/* INPUT NILAI + STEPPER DI KANAN */
.kelola-nilai .nilai-wrapper {
    display: inline-flex;
    align-items: center;
    justify-content: space-between;
    gap: 4px;
    border: 1px solid #d5d5d5;
    border-radius: 8px;
    padding: 3px 8px;
    background: #fff;
    width: 150px;
    max-width: 100%;
    margin: 0 auto;
}
.kelola-nilai .nilai-input {
    width: 100%;
    text-align: left;
    border: none;
    outline: none;
    font-size: 0.8rem;
    font-weight: 600;
    color: #111;
    padding: 4px 0 4px 6px;
    background: transparent;
    -moz-appearance: textfield;
}
.kelola-nilai .nilai-input::-webkit-outer-spin-button,
.kelola-nilai .nilai-input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}
.kelola-nilai .nilai-input:focus {
    outline: none;
    box-shadow: none;
}
.kelola-nilai .nilai-stepper {
    display: inline-flex;
    align-items: center;
    gap: 2px;
    flex-shrink: 0;
}
.kelola-nilai .btn-nilai-prev,
.kelola-nilai .btn-nilai-next {
    background: transparent;
    border: none;
    color: #444;
    font-size: 0.85rem;
    cursor: pointer;
    padding: 2px 4px;
    line-height: 1;
    display: flex;
    align-items: center;
    justify-content: center;
}
.kelola-nilai .btn-nilai-prev:hover,
.kelola-nilai .btn-nilai-next:hover {
    color: var(--hijau);
}
    /* INPUT NILAI + STEPPER */
    .kelola-nilai .nilai-wrapper {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        border: 1px solid #d5d5d5;
        border-radius: 6px;
        padding: 2px 4px;
        background: #fff;
        width: 140px;
        max-width: 100%;
        margin: 0 auto;
    }
    .kelola-nilai .nilai-input {
        width: 100%;
        text-align: center;
        border: none;
        outline: none;
        font-size: 0.8rem;
        font-weight: 600;
        color: #111;
        padding: 4px 0;
        background: transparent;
        -moz-appearance: textfield;
    }
    .kelola-nilai .nilai-input::-webkit-outer-spin-button,
    .kelola-nilai .nilai-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    .kelola-nilai .nilai-input:focus {
        outline: none;
        box-shadow: none;
    }
    .kelola-nilai .btn-nilai-prev,
    .kelola-nilai .btn-nilai-next {
        background: transparent;
        border: none;
        color: #444;
        font-size: 0.8rem;
        cursor: pointer;
        padding: 2px 4px;
        line-height: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .kelola-nilai .btn-nilai-prev:hover,
    .kelola-nilai .btn-nilai-next:hover {
        color: var(--hijau);
    }

    /* PAGINATION */
    .kelola-nilai .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 6px;
        padding: 14px 12px 16px;
        background: #fff;
    }
    .kelola-nilai .pagination a,
    .kelola-nilai .pagination span {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 30px;
        height: 30px;
        padding: 0 6px;
        border: 1px solid #d5d5d5;
        border-radius: 4px;
        text-decoration: none;
        color: #444;
        font-size: 0.75rem;
        font-weight: 600;
        cursor: pointer;
        background: #fff;
    }
    .kelola-nilai .pagination a:hover {
        background: #f2f7f4;
    }
    .kelola-nilai .pagination .active {
        background: var(--hijau);
        color: #fff;
        border-color: var(--hijau);
    }
    .kelola-nilai .pagination .dots {
        border: none;
        background: transparent;
        cursor: default;
        color: #6b7280;
    }
    .kelola-nilai .pagination .dots:hover {
        background: transparent;
        border-color: transparent;
    }

    /* NOTIFIKASI */
    .kelola-nilai .alert-success {
        background: #dcfce7;
        border: 1px solid #86efac;
        color: #166534;
        border-radius: 8px;
        padding: 10px 14px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 14px;
    }

    @media (max-width: 576px) {
        .kelola-nilai .header-card {
            flex-direction: column;
            align-items: flex-start;
        }
        .kelola-nilai .header-actions {
            margin-left: 0;
            width: 100%;
        }
        .kelola-nilai .btn-simpan-semua {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="kelola-nilai">

    <!-- Header Info -->
    <div class="header-card">
        <a href="<?php echo e(url('/guru/nilai')); ?>" class="btn-back">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div class="header-info">
            <h3><?php echo e($jadwal->kelas); ?></h3>
            <p><i class="fa-solid fa-book"></i> <?php echo e($jadwal->mata_pelajaran); ?></p>
            <p><i class="fa-regular fa-clock"></i> <?php echo e($jadwal->waktu_mulai); ?> - <?php echo e($jadwal->waktu_selesai); ?></p>
            <p><i class="fa-solid fa-user"></i> <?php echo e($jadwal->guru); ?></p>
        </div>
        <div class="header-actions">
            <button type="button" class="btn-simpan-semua" onclick="document.getElementById('formNilai').submit()">
                <i class="fa-solid fa-floppy-disk"></i> Simpan Semua Nilai
            </button>
        </div>
    </div>

    <!-- Notifikasi -->
    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <!-- Tabel Input Nilai -->
    <div class="table-card">
        <form id="formNilai" action="<?php echo e(url('/guru/nilai/'.$jadwal->id.'/input')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>Nama Santri</th>
                        <th>Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $santris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($index + 1); ?></td>
                            <td><?php echo e($s->nama); ?></td>
                            <td>
                                <div class="nilai-wrapper">
                                    <button type="button" class="btn-nilai-prev" onclick="adjustNilai(this, -1)">&lsaquo;</button>
                                    <input type="number" name="nilai[<?php echo e($s->id); ?>]" class="nilai-input" min="0" max="100" value="<?php echo e($nilais[$s->id]->nilai ?? ''); ?>">
                                    <button type="button" class="btn-nilai-next" onclick="adjustNilai(this, 1)">&rsaquo;</button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr class="empty-row">
                            <td colspan="3">Belum ada data santri.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="pagination">
                <a href="#" class="pagination-item">&lsaquo;</a>
                <a href="#" class="pagination-item active">1</a>
                <a href="#" class="pagination-item">2</a>
                <span class="pagination-item dots">...</span>
                <a href="#" class="pagination-item">7</a>
                <a href="#" class="pagination-item">&rsaquo;</a>
            </div>
        </form>
    </div>

</div>

<?php $__env->startPush('scripts'); ?>
<script>
    function adjustNilai(button, delta) {
        const wrapper = button.closest('.nilai-wrapper');
        const input = wrapper.querySelector('.nilai-input');
        let val = parseInt(input.value) || 0;
        val = Math.max(0, Math.min(100, val + delta));
        input.value = val;
        input.dispatchEvent(new Event('input'));
    }
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.guru', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simak-tqa-mainff\resources\views/guru/nilai_input.blade.php ENDPATH**/ ?>