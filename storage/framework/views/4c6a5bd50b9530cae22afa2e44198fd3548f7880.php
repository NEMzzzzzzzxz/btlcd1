<?php $__env->startSection('title', 'Sửa hãng xe - MotoZone'); ?>
<?php $__env->startSection('page-title', 'Cập nhật hãng xe: ' . $brand->name); ?>

<?php $__env->startSection('content'); ?>
<div class="card border-0 shadow-sm rounded-4 col-lg-7">
    <div class="card-body p-4">
        <form method="POST" action="<?php echo e(route('admin.brands.update', $brand)); ?>">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="mb-3">
                <label class="form-label fw-semibold">Tên hãng xe *</label>
                <input type="text" name="name" value="<?php echo e(old('name', $brand->name)); ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Quốc gia *</label>
                <input type="text" name="country" value="<?php echo e(old('country', $brand->country)); ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Website</label>
                <input type="url" name="website" value="<?php echo e(old('website', $brand->website)); ?>" class="form-control">
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Mô tả</label>
                <textarea name="description" rows="3" class="form-control"><?php echo e(old('description', $brand->description)); ?></textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-danger px-4">Cập nhật</button>
                <a href="<?php echo e(route('admin.brands.index')); ?>" class="btn btn-outline-secondary">Quay lại</a>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\btlcd1\resources\views\admin\brands\edit.blade.php ENDPATH**/ ?>