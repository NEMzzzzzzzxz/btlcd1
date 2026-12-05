<?php $__env->startSection('title', 'Quản lý khuyến mãi - MotoZone'); ?>
<?php $__env->startSection('page-title', 'Quản lý khuyến mãi (Quan hệ n–n)'); ?>

<?php $__env->startSection('page-actions'); ?>
    <a href="<?php echo e(route('admin.promotions.create')); ?>" class="btn btn-danger btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Tạo khuyến mãi
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
            <tr>
                <th>Mã</th>
                <th>Tên chương trình</th>
                <th class="text-center">Giảm (%)</th>
                <th>Thời gian</th>
                <th class="text-center">Số xe áp dụng (n–n)</th>
                <th>Trạng thái</th>
                <th class="text-end">Thao tác</th>
            </tr>
            </thead>
            <tbody class="small">
            <?php $__empty_1 = true; $__currentLoopData = $promotions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $promo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><code class="fw-bold"><?php echo e($promo->code); ?></code></td>
                    <td>
                        <div class="fw-bold"><?php echo e($promo->name); ?></div>
                        <div class="text-muted"><?php echo e($promo->description); ?></div>
                    </td>
                    <td class="text-center"><span class="badge bg-danger">-<?php echo e($promo->discount_percent); ?>%</span></td>
                    <td><?php echo e($promo->start_date->format('d/m/Y')); ?> - <?php echo e($promo->end_date->format('d/m/Y')); ?></td>
                    <td class="text-center"><span class="badge bg-primary"><?php echo e($promo->motorcycles_count); ?></span></td>
                    <td>
                        <span class="badge <?php echo e($promo->is_active ? 'bg-success' : 'bg-secondary'); ?>">
                            <?php echo e($promo->is_active ? 'Đang bật' : 'Tạm tắt'); ?>

                        </span>
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="<?php echo e(route('admin.promotions.edit', $promo)); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="<?php echo e(route('admin.promotions.destroy', $promo)); ?>" class="d-inline js-confirm-delete" data-confirm="Xóa khuyến mãi <?php echo e($promo->name); ?>?">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Chưa có khuyến mãi nào.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white"><?php echo e($promotions->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\btlcd1\resources\views/admin/promotions/index.blade.php ENDPATH**/ ?>