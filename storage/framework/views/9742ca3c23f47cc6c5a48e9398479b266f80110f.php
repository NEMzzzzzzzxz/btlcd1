<?php $__env->startSection('title', 'Quản lý loại xe - MotoZone'); ?>
<?php $__env->startSection('page-title', 'Quản lý loại xe (Categories)'); ?>

<?php $__env->startSection('page-actions'); ?>
    <a href="<?php echo e(route('admin.categories.create')); ?>" class="btn btn-danger btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Thêm loại xe
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Tên loại xe</th>
                <th>Mô tả</th>
                <th class="text-center">Số mẫu xe (1–n)</th>
                <th class="text-end">Thao tác</th>
            </tr>
            </thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($category->id); ?></td>
                    <td class="fw-bold"><i class="bi <?php echo e($category->icon ?: 'bi-bicycle'); ?> me-2 text-danger"></i><?php echo e($category->name); ?></td>
                    <td class="small text-muted"><?php echo e($category->description); ?></td>
                    <td class="text-center"><span class="badge bg-primary"><?php echo e($category->motorcycles_count); ?></span></td>
                    <td class="text-end">
                        <a href="<?php echo e(route('admin.categories.edit', $category)); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="<?php echo e(route('admin.categories.destroy', $category)); ?>" class="d-inline js-confirm-delete" data-confirm="Xóa loại xe <?php echo e($category->name); ?>?">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">Chưa có loại xe nào.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white"><?php echo e($categories->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\btlcd1\resources\views\admin\categories\index.blade.php ENDPATH**/ ?>