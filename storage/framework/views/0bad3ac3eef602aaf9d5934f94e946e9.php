<?php $__env->startSection('content'); ?>
<style>
    .edit-card { background: white; border-radius: 12px; padding: 30px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); max-width: 600px; margin: 50px auto; border: 1px solid #e2e8f0; }
    .edit-card h4 { font-weight: 700; margin-bottom: 20px; }
    .edit-card p { margin: 0 0 8px; font-size: 0.9rem; }
    .btn-simpan { background-color: #0b6b4f; color: white; border: none; padding: 10px 25px; border-radius: 8px; font-weight: 600; }
    .btn-batal { background-color: #e2e8f0; color: #333; border: none; padding: 10px 25px; border-radius: 8px; font-weight: 600; text-decoration: none; }
</style>

<div class="edit-card">
    <h4>Sub Materi Pertemuan <?php echo e($pertemuan->pertemuan_ke); ?></h4>

    <p><strong>Kelas:</strong> <?php echo e($jadwal->kelas); ?></p>
    <p><strong>Mata Pelajaran:</strong> <?php echo e($jadwal->mata_pelajaran); ?></p>
    <p><strong>Tanggal:</strong> <?php echo e(\Carbon\Carbon::parse($pertemuan->tanggal)->isoFormat('D MMMM Y')); ?></p>
    <hr>

    <?php echo $__env->make('partials.alerts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <form action="<?php echo e(url('/guru/jadwal/'.$jadwal->id.'/pertemuan/'.$pertemuan->id.'/subbab')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="mb-3">
            <label for="sub_materi" class="form-label fw-bold">Sub Materi</label>
            <textarea
                id="sub_materi"
                name="sub_materi"
                class="form-control"
                rows="5"
                maxlength="65535"
                required
            ><?php echo e(old('sub_materi', $pertemuan->sub_materi)); ?></textarea>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn-simpan">Simpan</button>
            <a href="<?php echo e(url('/guru/jadwal/'.$jadwal->id.'/pertemuan')); ?>" class="btn-batal">Batal</a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guru', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simak-tqa-mainff\resources\views/guru/subbab_edit.blade.php ENDPATH**/ ?>