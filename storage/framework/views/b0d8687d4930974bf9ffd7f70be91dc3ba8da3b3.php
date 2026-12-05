<?php $__env->startSection('title', 'Thêm khách hàng - MotoZone'); ?>
<?php $__env->startSection('page-title', 'Thêm hồ sơ khách hàng mới'); ?>

<?php $__env->startSection('content'); ?>
<div class="card border-0 shadow-sm rounded-4 col-lg-7">
    <div class="card-body p-4">
        <form method="POST" action="<?php echo e(route('admin.customers.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <label class="form-label fw-semibold">Họ và tên *</label>
                <input type="text" name="full_name" value="<?php echo e(old('full_name')); ?>" class="form-control" required>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Số điện thoại *</label>
                    <input type="text" name="phone" value="<?php echo e(old('phone')); ?>" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">CCCD / CMND</label>
                    <input type="text" name="id_card" value="<?php echo e(old('id_card')); ?>" class="form-control">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" value="<?php echo e(old('email')); ?>" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Địa chỉ *</label>
                <input type="text" name="address" value="<?php echo e(old('address')); ?>" class="form-control" required>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Ghi chú</label>
                <textarea name="notes" rows="2" class="form-control"><?php echo e(old('notes')); ?></textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-danger px-4">Lưu khách hàng</button>
                <a href="<?php echo e(route('admin.customers.index')); ?>" class="btn btn-outline-secondary">Quay lại</a>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\btlcd1\resources\views\admin\customers\create.blade.php ENDPATH**/ ?>