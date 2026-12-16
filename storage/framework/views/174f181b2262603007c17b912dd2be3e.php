<?php $__env->startSection('content'); ?>
<style>
    .kelola-mapel-page {
        font-family: var(--font-family-base);
    }

    .kelola-mapel-page .user-shell {
        width: 100%;
        max-width: 100%;
        margin-inline: auto;
        padding-left: calc(27 * var(--u-figma));
    }

    .kelola-mapel-page .page-header {
        display: flex;
        align-items: center;
        gap: calc(20 * var(--u-figma));
        margin-bottom: calc(28 * var(--u-figma));
    }
    .kelola-mapel-page .page-header .icon-box {
        width: calc(82.5 * var(--u-figma));
        height: calc(82.5 * var(--u-figma));
        flex: 0 0 auto;
        background-color: #dcfce7;
        color: #111;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .kelola-mapel-page .page-header .icon-box img,
    .kelola-mapel-page .page-header .icon-box i {
        width: calc(52 * var(--u-figma));
        height: calc(52 * var(--u-figma));
        font-size: calc(40 * var(--u-figma));
        color: #005c4b;
    }
    .kelola-mapel-page .page-header h2 {
        font-weight: 700;
        margin: 0;
        font-size: calc(32 * var(--u-figma));
        line-height: 1.2;
        color: #000;
        text-decoration: none;
    }
    .kelola-mapel-page .page-header p {
        margin: calc(4 * var(--u-figma)) 0 0;
        color: #000;
        font-weight: 600;
        font-size: calc(20 * var(--u-figma));
    }

    .kelola-mapel-page .top-actions {
        display: flex;
        align-items: center;
        gap: calc(20 * var(--u-figma));
        margin-bottom: calc(26 * var(--u-figma));
        max-width: calc(963 * var(--u-figma));
    }
    .kelola-mapel-page .search-wrap {
        position: relative;
        display: inline-flex;
        align-items: center;
        width: calc(573 * var(--u-figma));
        height: calc(57 * var(--u-figma));
        border-radius: calc(10 * var(--u-figma));
        background-color: #fff;
    }
    .kelola-mapel-page .search-submit {
        position: absolute;
        left: calc(12 * var(--u-figma));
        top: 50%;
        transform: translateY(-50%);
        width: calc(41 * var(--u-figma));
        height: calc(41 * var(--u-figma));
        border: none;
        border-radius: calc(6 * var(--u-figma));
        background: transparent;
        color: #777171;
        font-size: calc(22 * var(--u-figma));
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .kelola-mapel-page .search-submit:hover {
        color: #005c4b;
        background-color: #f1f5f3;
    }
    .kelola-mapel-page .search-input {
        height: calc(57 * var(--u-figma));
        padding: 0 calc(14 * var(--u-figma)) 0 calc(65 * var(--u-figma));
        border: none;
        border-radius: calc(10 * var(--u-figma));
        background-color: #fff;
        color: #111;
        font-size: calc(16 * var(--u-figma));
        font-weight: 500;
        box-shadow: none;
    }
    .kelola-mapel-page .search-input::placeholder {
        color: #777171;
        opacity: 1;
        font-weight: 500;
    }
    .kelola-mapel-page .search-input:focus {
        outline: none;
        box-shadow: none;
    }
    .kelola-mapel-page .btn-tambah {
        flex: 0 0 auto;
        width: calc(343 * var(--u-figma));
        height: calc(57 * var(--u-figma));
        padding: 0 calc(12 * var(--u-figma));
        border-radius: calc(7 * var(--u-figma));
        background-color: #005c4b;
        color: #fff;
        font-weight: 600;
        font-size: calc(19 * var(--u-figma));
        border: none;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: calc(10 * var(--u-figma));
        text-decoration: none;
        transition: background-color .2s;
        cursor: pointer;
        margin-left: auto;
    }
    .kelola-mapel-page .btn-tambah:hover {
        background-color: #004a3d;
        color: #fff;
    }
    .kelola-mapel-page .btn-tambah i {
        font-size: calc(19 * var(--u-figma));
        color: #fff;
    }

    .kelola-mapel-page .table-container {
        width: 100%;
        max-width: calc(963 * var(--u-figma));
        background: #fff;
        border-radius: calc(10 * var(--u-figma));
        overflow: hidden;
        box-shadow: 0 calc(4 * var(--u-figma)) calc(4 * var(--u-figma)) rgba(97, 181, 92, .5);
    }
    .kelola-mapel-page .table-responsive { overflow-x: auto; }
    .kelola-mapel-page .mapel-table { width: 100%; margin: 0; border-collapse: collapse; table-layout: fixed; }
    .kelola-mapel-page .mapel-table thead > tr > th {
        background-color: #e7efea;
        color: #000;
        font-family: var(--font-family-base);
        font-weight: 700;
        font-size: calc(19 * var(--u-figma));
        text-align: left;
        height: calc(77 * var(--u-figma));
        line-height: calc(77 * var(--u-figma));
        padding: 0 calc(12 * var(--u-figma));
        vertical-align: middle;
        white-space: nowrap;
        border-top: none;
        border-bottom: none;
    }
    .kelola-mapel-page .mapel-table tbody > tr > td {
        padding: 0 calc(12 * var(--u-figma));
        font-size: calc(16 * var(--u-figma));
        font-weight: 600;
        color: #000;
        text-align: left;
        vertical-align: middle;
        background-color: #fff;
        height: calc(66 * var(--u-figma));
        line-height: calc(66 * var(--u-figma));
        border-bottom: calc(2 * var(--u-figma)) solid #b2b2b2;
    }
    .kelola-mapel-page .mapel-table .col-no { width: calc(68 * var(--u-figma)); }
    .kelola-mapel-page .mapel-table .col-nama { width: calc(296 * var(--u-figma)); }
    .kelola-mapel-page .mapel-table .col-desc { width: calc(291 * var(--u-figma)); white-space: normal; overflow-wrap: anywhere; line-height: 1.3; }
    .kelola-mapel-page .mapel-table .col-status { width: calc(176 * var(--u-figma)); white-space: nowrap; padding-right: calc(6 * var(--u-figma)); }
    .kelola-mapel-page .mapel-table .col-aksi { width: calc(132 * var(--u-figma)); padding-left: calc(6 * var(--u-figma)); }
    .kelola-mapel-page .mapel-table .col-center { text-align: center; }

    .kelola-mapel-page .badge-aktif,
    .kelola-mapel-page .badge-nonaktif {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: calc(115 * var(--u-figma));
        height: calc(42 * var(--u-figma));
        border-radius: calc(7 * var(--u-figma));
        font-weight: 600;
        font-size: calc(18 * var(--u-figma));
        text-align: center;
        padding: 0;
    }
    .kelola-mapel-page .badge-aktif { background-color: #dcfce7; color: #005c4b; }
    .kelola-mapel-page .badge-nonaktif { background-color: #ffdada; color: #ff0000; }

    .kelola-mapel-page .btn-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        border-radius: 0;
        cursor: pointer;
        text-decoration: none;
        background: transparent;
        font-size: calc(16 * var(--u-figma));
        padding: 0;
        line-height: 1;
    }
    .kelola-mapel-page .btn-icon:hover { filter: brightness(.94); }
    .kelola-mapel-page .btn-edit {
        width: calc(55 * var(--u-figma));
        height: calc(44 * var(--u-figma));
        border-radius: calc(5 * var(--u-figma));
        background-color: #FEEDCF;
        color: #FF8E00;
        font-size: calc(34 * var(--u-figma));
    }
    .kelola-mapel-page .btn-delete {
        width: calc(55 * var(--u-figma));
        height: calc(44 * var(--u-figma));
        border-radius: calc(5 * var(--u-figma));
        background-color: #FFDADA;
        color: #FF0000;
        font-size: calc(33 * var(--u-figma));
    }
    .kelola-mapel-page .action-group {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: calc(10 * var(--u-figma));
    }
    .kelola-mapel-page .action-group form {
        margin: 0;
        display: inline-flex;
    }

    @media (max-width: 767.98px) {
        .kelola-mapel-page .page-header { margin: 0 0 28px; gap: 12px; }
        .kelola-mapel-page .page-header .icon-box { width: 50px; height: 50px; flex-basis: 50px; font-size: 1.35rem; }
        .kelola-mapel-page .page-header h2 { font-size: 1.35rem; }
        .kelola-mapel-page .page-header p { font-size: .85rem; }
        .kelola-mapel-page .top-actions { flex-direction: column; align-items: stretch; gap: 12px; margin: 0 0 22px; }
        .kelola-mapel-page .btn-tambah { width: 100%; margin-left: 0; }
        .kelola-mapel-page .table-container { width: 100%; max-width: 100%; }
        .kelola-mapel-page .mapel-table th { padding: 12px 8px; font-size: .8rem; }
        .kelola-mapel-page .mapel-table td { padding: 8px; font-size: .8rem; }
        .kelola-mapel-page .badge-aktif, .kelola-mapel-page .badge-nonaktif { min-width: 78px; padding: 6px 8px; font-size: .8rem; }
        .kelola-mapel-page .btn-icon { width: 38px; }
    }
</style>

<div class="kelola-mapel-page"><div class="user-shell">
<div class="page-header">
    <div class="icon-box"><img src="<?php echo e(asset('icons/figma/mapel.svg')); ?>" alt="" aria-hidden="true"></div>
    <div>
        <h2>Kelola Mata Pelajaran</h2>
        <p>Kelola data mata pelajaran TQA Darussalam.</p>
    </div>
</div>

<?php echo $__env->make('partials.alerts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="top-actions">
    <form method="GET" action="<?php echo e(url('/admin/mata-pelajaran')); ?>" class="search-form" style="flex: 0 0 auto;">
        <div class="search-wrap">
            <button type="submit" class="search-submit" aria-label="Cari"><i class="fa-solid fa-magnifying-glass"></i></button>
            <input type="text" name="q" value="<?php echo e(request('q')); ?>" class="search-input" placeholder="Cari Mata Pelajaran...">
        </div>
    </form>
    <button class="btn-tambah" data-bs-toggle="modal" data-bs-target="#tambahMapelModal">
        <i class="fa-solid fa-plus"></i> Tambah Mata Pelajaran
    </button>
</div>

<div class="table-container">
    <div class="table-responsive">
        <table class="table mapel-table">
            <colgroup>
                <col class="col-no">
                <col class="col-nama">
                <col class="col-desc">
                <col class="col-status">
                <col class="col-aksi">
            </colgroup>
            <thead>
                <tr>
                    <th class="col-center col-no">NO</th>
                    <th class="col-nama">Nama Mata Pelajaran</th>
                    <th class="col-desc">Deskripsi</th>
                    <th class="col-center col-status">Status</th>
                    <th class="col-center col-aksi">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $mapels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="col-center col-no"><?php echo e($index + 1); ?></td>
                        <td class="col-nama"><?php echo e($item->nama); ?></td>
                        <td class="col-desc"><?php echo e($item->deskripsi ?? '-'); ?></td>
                        <td class="col-center col-status">
                            <span class="<?php echo e($item->status == 'Aktif' ? 'badge-aktif' : 'badge-nonaktif'); ?>"><?php echo e($item->status); ?></span>
                        </td>
                        <td class="col-center col-aksi">
                            <div class="action-group">
                                <a href="<?php echo e(url('/admin/mata-pelajaran/'.$item->id.'/edit')); ?>" class="btn-icon btn-edit" title="Edit" aria-label="Edit">
                                    <img src="<?php echo e(asset('icons/figma/edit.svg')); ?>" alt="" aria-hidden="true" style="width: calc(34 * var(--u-figma)); height: auto; display:block;">
                                </a>

                                <form action="<?php echo e(url('/admin/mata-pelajaran/'.$item->id)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn-icon btn-delete" onclick="return confirm('Yakin hapus data ini?')" title="Hapus" aria-label="Hapus">
                                        <img src="<?php echo e(asset('icons/figma/hapus.svg')); ?>" alt="" aria-hidden="true" style="width: calc(33 * var(--u-figma)); height: auto; display:block;">
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="text-center">Belum ada data mata pelajaran.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</div></div>

<!-- Modal Tambah Mata Pelajaran -->
<div class="modal fade" id="tambahMapelModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Mata Pelajaran</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?php echo e(url('/admin/mata-pelajaran')); ?>" method="POST">
          <?php echo csrf_field(); ?>
          <div class="modal-body">
              <div class="mb-3">
                  <label class="form-label">Nama Mata Pelajaran</label>
                  <input type="text" name="nama" class="form-control" required>
              </div>
              <div class="mb-3">
                  <label class="form-label">Deskripsi</label>
                  <textarea name="deskripsi" class="form-control" rows="3"></textarea>
              </div>
              <div class="mb-3">
                  <label class="form-label">Status</label>
                  <select name="status" class="form-select" required>
                      <option value="Aktif">Aktif</option>
                      <option value="Nonaktif">Nonaktif</option>
                  </select>
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-success" style="background-color: #0b6b4f;">Simpan</button>
          </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simak-tqa-mainff\resources\views/admin/mata_pelajaran.blade.php ENDPATH**/ ?>