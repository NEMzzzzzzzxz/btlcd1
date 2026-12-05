<?php $__env->startSection('title', 'Quản lý bảo hành - MotoZone'); ?>
<?php $__env->startSection('page-title', 'Quản lý phiếu bảo hành (Quan hệ 1–1 với Đơn hàng)'); ?>

<?php $__env->startSection('content'); ?>
<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body py-3">
        <form method="GET" action="<?php echo e(route('admin.warranties.index')); ?>" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" class="form-control form-control-sm" placeholder="Mã bảo hành hoặc mã đơn hàng...">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-sm btn-dark">Tìm kiếm</button>
                <a href="<?php echo e(route('admin.warranties.index')); ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
            <tr>
                <th>Mã bảo hành</th>
                <th>Đơn hàng (1–1) & Khách hàng</th>
                <th>Thời hạn</th>
                <th>Chính sách</th>
                <th>Cập nhật trạng thái</th>
            </tr>
            </thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $warranties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $warranty): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><code class="fw-bold"><?php echo e($warranty->warranty_code); ?></code></td>
                    <td>
                        <a href="<?php echo e(route('admin.orders.show', $warranty->order)); ?>" class="fw-bold text-decoration-none">
                            <?php echo e($warranty->order->order_code); ?>

                        </a>
                        <div class="text-muted"><?php echo e($warranty->order->customer->full_name); ?> (<?php echo e($warranty->order->customer->phone); ?>)</div>
                    </td>
                    <td>
                        <div><strong><?php echo e($warranty->duration_months); ?> tháng</strong></div>
                        <div class="text-muted"><?php echo e($warranty->start_date->format('d/m/Y')); ?> - <?php echo e($warranty->end_date->format('d/m/Y')); ?></div>
                    </td>
                    <td><?php echo e($warranty->policy_notes); ?></td>
                    <td>
                        <form method="POST" action="<?php echo e(route('admin.warranties.update', $warranty)); ?>" class="d-flex gap-1">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PATCH'); ?>
                            <select name="status" class="form-select form-select-sm w-auto">
                                <option value="active" <?php echo e($warranty->status === 'active' ? 'selected' : ''); ?>>Hiệu lực</option>
                                <option value="expired" <?php echo e($warranty->status === 'expired' ? 'selected' : ''); ?>>Hết hạn</option>
                                <option value="void" <?php echo e($warranty->status === 'void' ? 'selected' : ''); ?>>Đã hủy</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-outline-primary">Lưu</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">Chưa có phiếu bảo hành nào.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white"><?php echo e($warranties->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\btlcd1\resources\views\admin\warranties\index.blade.php ENDPATH**/ ?>