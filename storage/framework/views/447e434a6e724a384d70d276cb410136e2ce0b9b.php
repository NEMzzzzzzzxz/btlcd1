<?php $__env->startSection('title', 'Tổng quan - MotoZone Admin'); ?>
<?php $__env->startSection('page-title', 'Bảng điều khiển hệ thống'); ?>

<?php $__env->startSection('page-actions'); ?>
    <a href="<?php echo e(route('admin.orders.create')); ?>" class="btn btn-danger btn-sm">
        <i class="bi bi-plus-circle me-1"></i> Tạo đơn hàng mới
    </a>
    <a href="<?php echo e(route('admin.motorcycles.create')); ?>" class="btn btn-outline-dark btn-sm">
        <i class="bi bi-bicycle me-1"></i> Nhập mẫu xe mới
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card mz-stat-card bg-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small fw-semibold">Tổng doanh thu</span>
                    <i class="bi bi-cash-stack text-danger fs-4"></i>
                </div>
                <div class="h4 fw-bold text-danger mb-1"><?php echo e(number_format($stats['total_revenue'], 0, ',', '.')); ?> đ</div>
                <div class="small text-muted"><?php echo e($stats['orders_count']); ?> đơn (<?php echo e($stats['pending_orders']); ?> chờ duyệt)</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card mz-stat-card bg-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small fw-semibold">Mẫu xe & Tồn kho</span>
                    <i class="bi bi-bicycle text-primary fs-4"></i>
                </div>
                <div class="h4 fw-bold mb-1"><?php echo e($stats['motorcycle_models']); ?> mẫu</div>
                <div class="small text-muted">Tổng tồn kho: <strong><?php echo e($stats['total_stock']); ?></strong> chiếc</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card mz-stat-card bg-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small fw-semibold">Khách hàng & Bảo hành</span>
                    <i class="bi bi-people text-success fs-4"></i>
                </div>
                <div class="h4 fw-bold mb-1"><?php echo e($stats['customers_count']); ?> khách</div>
                <div class="small text-muted"><?php echo e($stats['active_warranties']); ?> phiếu bảo hành hiệu lực</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card mz-stat-card bg-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small fw-semibold">Khuyến mãi & Phân loại</span>
                    <i class="bi bi-tags text-warning fs-4"></i>
                </div>
                <div class="h4 fw-bold mb-1"><?php echo e($stats['active_promotions']); ?> ưu đãi</div>
                <div class="small text-muted"><?php echo e($stats['brands_count']); ?> hãng &bull; <?php echo e($stats['categories_count']); ?> loại xe</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-receipt me-2 text-danger"></i>Đơn hàng gần đây</h2>
                <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn btn-sm btn-outline-secondary">Xem tất cả</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small">
                    <tr>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>Xe đặt mua</th>
                        <th class="text-end">Thành tiền</th>
                        <th>Trạng thái</th>
                    </tr>
                    </thead>
                    <tbody class="small">
                    <?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <a href="<?php echo e(route('admin.orders.show', $order)); ?>" class="fw-bold text-decoration-none">
                                    <?php echo e($order->order_code); ?>

                                </a>
                            </td>
                            <td>
                                <div><?php echo e($order->customer->full_name); ?></div>
                                <div class="text-muted"><?php echo e($order->customer->phone); ?></div>
                            </td>
                            <td>
                                <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div><?php echo e($item->motorcycle->name); ?> (x<?php echo e($item->quantity); ?>)</div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </td>
                            <td class="text-end fw-bold text-danger"><?php echo e(number_format($order->final_amount, 0, ',', '.')); ?> đ</td>
                            <td>
                                <?php
                                    $badgeMap = [
                                        'pending' => 'bg-warning text-dark',
                                        'confirmed' => 'bg-info text-dark',
                                        'completed' => 'bg-success',
                                        'cancelled' => 'bg-secondary',
                                    ];
                                ?>
                                <span class="badge <?php echo e($badgeMap[$order->status] ?? 'bg-secondary'); ?>">
                                    <?php echo e(\App\Models\Order::statusLabels()[$order->status] ?? $order->status); ?>

                                </span>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5" class="text-center text-muted py-3">Chưa có đơn hàng nào.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-exclamation-circle text-warning me-2"></i>Xe sắp hết hàng (tồn &le; 5)</h2>
            </div>
            <ul class="list-group list-group-flush small">
                <?php $__empty_1 = true; $__currentLoopData = $lowStockMotorcycles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $moto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <a href="<?php echo e(route('admin.motorcycles.edit', $moto)); ?>" class="fw-semibold text-decoration-none text-dark">
                                <?php echo e($moto->name); ?>

                            </a>
                            <div class="text-muted"><?php echo e($moto->brand->name); ?></div>
                        </div>
                        <span class="badge <?php echo e($moto->stock == 0 ? 'bg-danger' : 'bg-warning text-dark'); ?>"><?php echo e($moto->stock); ?> xe</span>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <li class="list-group-item text-muted">Tất cả mẫu xe đều còn đủ tồn kho.</li>
                <?php endif; ?>
            </ul>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-bar-chart me-2 text-primary"></i>Phân bổ theo hãng xe (1–n)</h2>
            </div>
            <div class="card-body">
                <?php $__currentLoopData = $brandsBreakdown; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="fw-semibold"><?php echo e($brand->name); ?></span>
                        <span><?php echo e($brand->motorcycles_count); ?> mẫu</span>
                    </div>
                    <div class="progress mb-2" style="height: 8px;">
                        <div class="progress-bar bg-danger" style="width: <?php echo e(min(100, $brand->motorcycles_count * 20)); ?>%"></div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\btlcd1\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>