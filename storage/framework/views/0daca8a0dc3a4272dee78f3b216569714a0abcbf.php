<?php $__env->startSection('title', 'Quản lý đơn hàng - MotoZone'); ?>
<?php $__env->startSection('page-title', 'Quản lý đơn hàng bán xe'); ?>

<?php $__env->startSection('page-actions'); ?>
    <a href="<?php echo e(route('admin.orders.create')); ?>" class="btn btn-danger btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Lập đơn hàng mới
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body py-3">
        <form method="GET" action="<?php echo e(route('admin.orders.index')); ?>" class="row g-2">
            <div class="col-md-4">
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" class="form-control form-control-sm" placeholder="Mã đơn hàng, tên/SĐT khách...">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Tất cả trạng thái</option>
                    <?php $__currentLoopData = \App\Models\Order::statusLabels(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($key); ?>" <?php echo e(request('status') === $key ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-sm btn-dark">Lọc đơn</button>
                <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
            <tr>
                <th>Mã đơn</th>
                <th>Khách hàng (n–1)</th>
                <th>Chi tiết xe (1–n)</th>
                <th>Bảo hành (1–1)</th>
                <th class="text-end">Tổng tiền</th>
                <th>Trạng thái</th>
                <th class="text-end">Thao tác</th>
            </tr>
            </thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>
                        <a href="<?php echo e(route('admin.orders.show', $order)); ?>" class="fw-bold text-decoration-none"><?php echo e($order->order_code); ?></a>
                        <div class="text-muted"><?php echo e($order->order_date->format('d/m/Y H:i')); ?></div>
                    </td>
                    <td>
                        <div class="fw-semibold"><?php echo e($order->customer->full_name); ?></div>
                        <div class="text-muted"><?php echo e($order->customer->phone); ?></div>
                    </td>
                    <td>
                        <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div><?php echo e($item->motorcycle->name); ?> <strong>(x<?php echo e($item->quantity); ?>)</strong></div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </td>
                    <td>
                        <?php if($order->warranty): ?>
                            <code><?php echo e($order->warranty->warranty_code); ?></code>
                            <div class="text-muted"><?php echo e($order->warranty->duration_months); ?> tháng</div>
                        <?php endif; ?>
                    </td>
                    <td class="text-end fw-bold text-danger"><?php echo e(number_format($order->final_amount, 0, ',', '.')); ?> đ</td>
                    <td>
                        <form method="POST" action="<?php echo e(route('admin.orders.status', $order)); ?>" class="d-flex gap-1">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PATCH'); ?>
                            <select name="status" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                                <?php $__currentLoopData = \App\Models\Order::statusLabels(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($key); ?>" <?php echo e($order->status === $key ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </form>
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="<?php echo e(route('admin.orders.show', $order)); ?>" class="btn btn-sm btn-outline-secondary" title="Hóa đơn & Bảo hành"><i class="bi bi-printer"></i></a>
                        <?php if($order->status === 'cancelled'): ?>
                            <form method="POST" action="<?php echo e(route('admin.orders.destroy', $order)); ?>" class="d-inline js-confirm-delete" data-confirm="Xóa vĩnh viễn đơn hàng đã hủy?">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Chưa có đơn hàng nào.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white"><?php echo e($orders->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\btlcd1\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>