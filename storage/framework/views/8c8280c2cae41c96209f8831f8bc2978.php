<?php $__env->startSection('content'); ?>
<div class="kepala">
    <div>
        <h1>Edit vendor</h1>
        <p class="sub">Ubah data supplier <?php echo e($vendor->kode); ?>.</p>
    </div>
</div>

<div class="kartu">
    <form class="kartu-isi form-vendor" action="<?php echo e(route('vendors.update', $vendor)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="field">
            <label for="kode">Kode vendor</label>
            <input type="text" id="kode" name="kode" maxlength="10" value="<?php echo e(old('kode', $vendor->kode)); ?>">
            <?php $__errorArgs = ['kode'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p style="color:#B3261E; font-size:13px"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="Aktif" <?php echo e(old('status', $vendor->status) == 'Aktif' ? 'selected' : ''); ?>>Aktif</option>
                <option value="Tidak Aktif" <?php echo e(old('status', $vendor->status) == 'Tidak Aktif' ? 'selected' : ''); ?>>Tidak aktif</option>
            </select>
        </div>

        <div class="field penuh">
            <label for="nama">Nama vendor</label>
            <input type="text" id="nama" name="nama" maxlength="100" value="<?php echo e(old('nama', $vendor->nama)); ?>">
            <?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p style="color:#B3261E; font-size:13px"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="field">
            <label for="kota">Kota</label>
            <input type="text" id="kota" name="kota" maxlength="50" value="<?php echo e(old('kota', $vendor->kota)); ?>">
            <?php $__errorArgs = ['kota'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p style="color:#B3261E; font-size:13px"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="field">
            <label for="pic">Penanggung jawab (PIC)</label>
            <input type="text" id="pic" name="pic" maxlength="50" value="<?php echo e(old('pic', $vendor->pic)); ?>">
            <?php $__errorArgs = ['pic'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p style="color:#B3261E; font-size:13px"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="aksi-form">
            <a href="<?php echo e(route('vendors.index')); ?>" class="btn btn-garis">Batal</a>
            <button type="submit" class="btn">Update vendor</button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\Vendoorz\resources\views/vendors/edit.blade.php ENDPATH**/ ?>