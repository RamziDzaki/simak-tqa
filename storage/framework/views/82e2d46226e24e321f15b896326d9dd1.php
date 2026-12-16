<?php $__env->startSection('content'); ?>
<style>
    .jadwal-admin-page { padding-bottom: 30px; font-family: var(--font-family-base); }

    .jadwal-admin-page .page-header {
        display: flex;
        align-items: center;
        gap: 14px;
        margin: 27px 0 30px 32px;
    }
    .jadwal-admin-page .page-header .icon-box {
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
    .jadwal-admin-page .page-header h2 {
        margin: 0;
        color: #111;
        font-size: 30px;
        font-weight: 700;
        line-height: 1.2;
    }
    .jadwal-admin-page .page-header p {
        margin: 2px 0 0;
        color: #111;
        font-size: 16px;
        font-weight: 600;
    }

    .jadwal-admin-page .section-heading {
        margin: 22px 18px 18px 50px;
    }
    .jadwal-admin-page .section-heading h3 {
        margin: 0;
        color: #000;
        font-family: 'Poppins', var(--font-family-base);
        font-size: 25px;
        font-weight: 600;
        line-height: 1;
    }

    /* Baris filter: semua dalam satu baris, search & select boleh menyusut */
    .jadwal-admin-page .filter-row {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0 18px 24px 50px;
        flex-wrap: nowrap;
        width: calc(100% - 68px);
    }
    .jadwal-admin-page .search-wrap {
        position: relative;
        display: inline-flex;
        align-items: center;
        flex: 1 1 200px;
        min-width: 0;
        max-width: 383px;
        height: 57px;
        border-radius: 10px;
        background: #FFFFFF;
        border: 1px solid #B2B2B2;
        box-sizing: border-box;
    }
    .jadwal-admin-page .search-submit {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        width: 41px;
        height: 41px;
        padding: 0;
        border: none;
        border-radius: 6px;
        background: transparent;
        color: #777171;
        font-size: 20px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .jadwal-admin-page .search-submit:hover {
        color: #005c4b;
        background-color: #f1f5f3;
    }
    .jadwal-admin-page .search-input {
        width: 100%;
        height: 100%;
        padding: 0 14px 0 63px;
        border: none;
        border-radius: 10px;
        background: transparent;
        color: #111;
        font-family: 'Poppins', var(--font-family-base);
        font-size: 16px;
        font-weight: 500;
        line-height: 1;
        box-shadow: none;
    }
    .jadwal-admin-page .search-input::placeholder {
        color: #777171;
        opacity: 1;
        font-weight: 500;
        font-size: 16px;
        line-height: 1;
    }
    .jadwal-admin-page .search-input:focus {
        outline: none;
        box-shadow: none;
    }

    .jadwal-admin-page .filter-select {
        flex: 0 1 170px;
        min-width: 0;
        max-width: 196px;
        height: 57px;
        padding: 0 36px 0 12px;
        border-radius: 10px;
        border: 1px solid #B2B2B2;
        background-color: #FFFFFF;
        color: #111;
        font-size: 16px;
        font-weight: 500;
        font-family: var(--font-family-base);
        appearance: none;
        -webkit-appearance: none;
        background-image: url("<?php echo e(asset('icons/figma/chevron-topbar.svg')); ?>");
        background-repeat: no-repeat;
        background-position: right 12px center;
        background-size: 24px 12px;
        box-shadow: none;
    }
    .jadwal-admin-page .filter-select:focus {
        outline: none;
        box-shadow: none;
    }

    .jadwal-admin-page .btn-cari {
        flex: 0 0 auto;
        height: 57px;
        padding: 0 16px;
        border-radius: 7px;
        border: none;
        background-color: #005c4b;
        color: #fff;
        font-weight: 600;
        font-size: 16px;
        white-space: nowrap;
        cursor: pointer;
    }

    .jadwal-admin-page .btn-tambah {
        flex: 0 0 auto;
        margin-left: auto;
        height: 57px;
        padding: 0 16px;
        border-radius: 7px;
        border: none;
        background-color: #005c4b;
        color: #fff;
        font-weight: 600;
        font-size: 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        white-space: nowrap;
        cursor: pointer;
    }
    .jadwal-admin-page .btn-tambah:hover {
        background-color: #004a3d;
    }

    .jadwal-admin-page .class-list { margin: 0 18px 0 45px; }

    .jadwal-admin-page .class-card {
        min-height: 146px;
        margin-bottom: 16px;
        padding: 22px 18px;
        display: flex;
        align-items: center;
        gap: 18px;
        border: 1px solid #d5efdc;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 3px 5px rgba(0, 100, 60, .32);
    }
    .jadwal-admin-page .class-card .left {
        display: flex;
        align-items: center;
        gap: 16px;
        flex: 1 1 auto;
        min-width: 0;
    }
    .jadwal-admin-page .class-icon {
        width: 58px;
        height: 58px;
        flex: 0 0 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #DCFCE7;
        color: #005C4B;
        font-size: 1.8rem;
    }
    .jadwal-admin-page .class-info { min-width: 0; }
    .jadwal-admin-page .class-info h5 {
        margin: 0 0 5px;
        color: #111;
        font-size: 16px;
        font-weight: 700;
    }
    .jadwal-admin-page .class-details {
        display: grid;
        gap: 2px;
        color: #111;
        font-size: 11px;
        font-weight: 600;
        line-height: 1.3;
    }
    .jadwal-admin-page .class-detail {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .jadwal-admin-page .class-detail i {
        width: 14px;
        flex: 0 0 14px;
        text-align: center;
        font-size: 11px;
    }
    .jadwal-admin-page .class-details-top {
        display: flex;
        flex-wrap: wrap;
        column-gap: 18px;
        row-gap: 3px;
    }
    .jadwal-admin-page .room-detail { font-style: italic; }

    .jadwal-admin-page .class-actions { flex: 0 0 244px; }
    .jadwal-admin-page .badge-pertemuan {
        width: fit-content;
        display: flex;
        align-items: center;
        gap: 6px;
        margin: 0 0 7px auto;
        padding: 5px 12px;
        border-radius: 20px;
        background: #DCFCE7;
        color: #005C4B;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }
    .jadwal-admin-page .action-row {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 6px;
    }
    .jadwal-admin-page .btn-icon {
        width: 44px;
        height: 35px;
        flex: 0 0 44px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 4px;
        text-decoration: none;
        font-size: 18px;
        cursor: pointer;
    }
    .jadwal-admin-page .btn-edit { background: #FEEDCF; color: #E98800; }
    .jadwal-admin-page .btn-delete { background: #FEE2E2; color: #B91C1C; }
    .jadwal-admin-page .btn-atur {
        min-height: 35px;
        padding: 7px 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: 1px solid #005C4B;
        border-radius: 6px;
        background: #fff;
        color: #111;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        transition: background-color .2s, color .2s;
    }
    .jadwal-admin-page .btn-atur:hover { background: #005C4B; color: #fff; }

    @media (max-width: 767.98px) {
        .jadwal-admin-page .page-header { margin: 8px 0 22px; }
        .jadwal-admin-page .page-header .icon-box { width: 50px; height: 50px; flex-basis: 50px; font-size: 1.35rem; }
        .jadwal-admin-page .page-header h2 { font-size: 1.4rem; }
        .jadwal-admin-page .page-header p { font-size: .85rem; }
        .jadwal-admin-page .section-heading { margin: 0 0 10px; }
        .jadwal-admin-page .section-heading h3 { font-size: 20px; }
        .jadwal-admin-page .filter-row { flex-wrap: wrap; margin: 0 0 20px; width: 100%; }
        .jadwal-admin-page .search-wrap,
        .jadwal-admin-page .filter-select,
        .jadwal-admin-page .btn-tambah { flex: 1 1 100%; width: 100%; max-width: none; margin-left: 0; }
        .jadwal-admin-page .class-list { margin: 0; }
        .jadwal-admin-page .class-card { align-items: flex-start; flex-direction: column; padding: 16px; }
        .jadwal-admin-page .class-card .left { width: 100%; align-items: flex-start; }
        .jadwal-admin-page .class-icon { width: 48px; height: 48px; flex-basis: 48px; font-size: 1.4rem; }
        .jadwal-admin-page .class-details-top { flex-direction: column; gap: 3px; }
        .jadwal-admin-page .class-actions { width: 100%; flex-basis: auto; }
        .jadwal-admin-page .badge-pertemuan { margin-left: 0; }
        .jadwal-admin-page .action-row { justify-content: flex-start; flex-wrap: wrap; }
    }
</style>

<div class="jadwal-admin-page">
    <?php if(session('error')): ?>
        <div class="alert alert-danger" role="alert"><?php echo e(session('error')); ?></div>
    <?php endif; ?>
    <?php if(session('success')): ?>
        <div class="alert alert-success" role="alert"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <div class="page-header">
        <div class="icon-box"><i class="fa-regular fa-calendar-check"></i></div>
        <div>
            <h2>Kelola Jadwal</h2>
            <p>Kelola data Jadwal TQA Darussalam</p>
        </div>
    </div>

    <div class="section-heading">
        <h3>Daftar Kelas</h3>
    </div>

    <form method="GET" action="<?php echo e(url('/admin/jadwal')); ?>" class="filter-row">
        <div class="search-wrap">
            <button type="submit" class="search-submit" aria-label="Cari">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
            <input type="text" name="q" value="<?php echo e(request('q')); ?>" class="search-input" placeholder="Cari Kelas...">
        </div>

        <select name="mapel" class="filter-select" onchange="this.form.submit()">
            <option value="">Semua Mapel</option>
            <?php $__currentLoopData = $mapelList ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($m); ?>" <?php echo e(request('mapel') == $m ? 'selected' : ''); ?>><?php echo e($m); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>

        <button type="submit" class="btn-cari">Cari</button>

        <button type="button" class="btn-tambah" data-bs-toggle="modal" data-bs-target="#tambahJadwalModal">
            <i class="fa-solid fa-plus"></i> Tambah Jadwal baru
        </button>
    </form>

    <div class="class-list">
        <?php $__empty_1 = true; $__currentLoopData = $kelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="class-card">
                <div class="left">
                    <div class="class-icon"><i class="fa-solid fa-door-open" aria-hidden="true"></i></div>
                    <div class="class-info">
                        <h5><?php echo e(strtoupper($item->nama_kelas)); ?></h5>
                        <div class="class-details">
                            <div class="class-details-top">
                                <span class="class-detail"><i class="fa-solid fa-users"></i> Kapasitas: <?php echo e($item->kapasitas); ?></span>
                                <span class="class-detail"><i class="fa-solid fa-user-group"></i> Jumlah Santri: <?php echo e($item->jumlah_santri ?? 0); ?></span>
                            </div>
                            <div class="class-detail">
                                <i class="fa-solid fa-location-dot"></i>
                                <em class="room-detail">
                                    <?php if($item->ruangan): ?>
                                        <?php echo e($item->ruangan); ?> (Dalam Masjid)
                                    <?php else: ?>
                                        Belum diatur
                                    <?php endif; ?>
                                </em>
                            </div>
                            <div class="class-detail"><i class="fa-solid fa-book"></i> Mapel: <?php echo e($item->mata_pelajaran ?? '-'); ?></div>
                            <div class="class-detail"><i class="fa-solid fa-user"></i> Guru: <?php echo e($item->guru ?? '-'); ?></div>
                        </div>
                    </div>
                </div>

                <div class="class-actions">
                    <div class="badge-pertemuan">
                        <i class="fa-solid fa-calendar-day" aria-hidden="true"></i>
                        <?php echo e($item->jumlah_pertemuan ?? 0); ?> Pertemuan
                    </div>
                    <div class="action-row">
                        <a href="<?php echo e(url('/admin/kelas/'.$item->id.'/edit')); ?>" class="btn-icon btn-edit" title="Edit kelas" aria-label="Edit kelas">
                            <i class="fa-solid fa-pencil"></i>
                        </a>
                        <form action="<?php echo e(url('/admin/kelas/'.$item->id)); ?>" method="POST" onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn-icon btn-delete" title="Hapus kelas" aria-label="Hapus kelas">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                        <a href="<?php echo e(url('/admin/jadwal/'.$item->id.'/atur')); ?>" class="btn-atur">
                            Atur Jadwal <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="alert alert-info">Belum ada data kelas. Silakan tambah kelas terlebih dahulu di menu Kelola Kelas.</div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Tambah Jadwal Baru -->
<div class="modal fade" id="tambahJadwalModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Jadwal Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?php echo e(url('/admin/jadwal')); ?>" method="POST">
          <?php echo csrf_field(); ?>
          <div class="modal-body">
              <div class="mb-3">
                  <label class="form-label">Kelas</label>
                  <select name="kelas_id" class="form-select" required>
                      <?php $__currentLoopData = $kelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <option value="<?php echo e($item->id); ?>"><?php echo e($item->nama_kelas); ?></option>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </select>
              </div>
              <div class="mb-3">
                  <label class="form-label">Mata Pelajaran</label>
                  <select name="mata_pelajaran" class="form-select" required>
                      <?php $__currentLoopData = $mapelList ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <option value="<?php echo e($m); ?>"><?php echo e($m); ?></option>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </select>
              </div>
              <div class="mb-3">
                  <label class="form-label">Guru</label>
                  <input type="text" name="guru" class="form-control" required>
              </div>
              <div class="mb-3">
                  <label class="form-label">Hari</label>
                  <select name="hari" class="form-select" required>
                      <option value="Senin">Senin</option>
                      <option value="Selasa">Selasa</option>
                      <option value="Rabu">Rabu</option>
                      <option value="Kamis">Kamis</option>
                      <option value="Jumat">Jumat</option>
                      <option value="Sabtu">Sabtu</option>
                  </select>
              </div>
              <div class="mb-3">
                  <label class="form-label">Waktu Mulai</label>
                  <input type="time" name="waktu_mulai" class="form-control" required>
              </div>
              <div class="mb-3">
                  <label class="form-label">Waktu Selesai</label>
                  <input type="time" name="waktu_selesai" class="form-control" required>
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

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simak-tqa-mainff\resources\views/admin/jadwal.blade.php ENDPATH**/ ?>