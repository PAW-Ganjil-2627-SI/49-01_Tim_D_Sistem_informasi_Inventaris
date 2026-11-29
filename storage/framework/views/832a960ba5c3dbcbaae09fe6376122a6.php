<?php $__env->startSection('content'); ?>
<div class="kepala">
    <div>
        <h1>Daftar supplier</h1>
        <p class="sub">Data vendor yang bekerja sama dengan perusahaan.</p>
    </div>
    <a href="<?php echo e(route('vendors.create')); ?>" class="btn">Tambah vendor</a>
</div>

<div class="kartu">
    <div class="tabel-bungkus">
        <table class="tabel-vendor">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama vendor</th>
                    <th>Kota</th>
                    <th>PIC</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $vendors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vendor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td class="kode"><?php echo e($vendor->kode); ?></td>
                    <td><?php echo e($vendor->nama); ?></td>
                    <td><?php echo e($vendor->kota); ?></td>
                    <td><?php echo e($vendor->pic); ?></td>
                    <td>
                        <span class="status <?php echo e($vendor->status == 'Aktif' ? 'status-aktif' : 'status-nonaktif'); ?>"><?php echo e($vendor->status); ?></span>
                    </td>
                    <td class="aksi">
                        <a href="<?php echo e(route('vendors.show', $vendor)); ?>">Detail</a>
                        <a href="<?php echo e(route('vendors.edit', $vendor)); ?>">Edit</a>
                        <form action="<?php echo e(route('vendors.destroy', $vendor)); ?>" method="POST" style="display:inline">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="hapus">Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\Vendoorz\resources\views/vendors/index.blade.php ENDPATH**/ ?>