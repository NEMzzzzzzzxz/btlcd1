<?php $__env->startSection('title', 'Quản lý hãng xe - MotoZone'); ?>
<?php $__env->startSection('page-title', 'Quản lý hãng xe (Brands)'); ?>

<?php $__env->startSection('page-actions'); ?>
    <a href="<?php echo e(route('admin.brands.create')); ?>" class="btn btn-danger btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Thêm hãng xe
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Danh sách hãng sản xuất</span>
        <input type="text" id="js-table-filter" class="form-control form-control-sm w-auto" placeholder="Lọc nhanh...">
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 js-filterable-table">
            <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Tên hãng</th>
                <th>Quốc gia</th>
                <th>Website</th>
                <th class="text-center">Số mẫu xe (1–n)</th>
                <th class="text-end">Thao tác</th>
            </tr>
            </thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($brand->id); ?></td>
                    <td class="fw-bold"><?php echo e($brand->name); ?></td>
                    <td><?php echo e($brand->country); ?></td>
                    <td>
                        <?php if($brand->website): ?>
                            <a href="<?php echo e($brand->website); ?>" target="_blank" class="small"><?php echo e($brand->website); ?></a>
                        <?php else: ?>
                            <span class="text-muted small">-</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center"><span class="badge bg-primary"><?php echo e($brand->motorcycles_count); ?></span></td>
                    <td class="text-end">
                        <a href="<?php echo e(route('admin.brands.edit', $brand)); ?>" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="<?php echo e(route('admin.brands.destroy', $brand)); ?>" class="d-inline js-confirm-delete" data-confirm="Xóa hãng xe <?php echo e($brand->name); ?>?">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">Chưa có hãng xe nào.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white"><?php echo e($brands->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\btlcd1\resources\views/admin/brands/index.blade.php ENDPATH**/ ?>