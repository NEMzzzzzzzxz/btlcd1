<?php $__env->startSection('title', $customer->full_name . ' - MotoZone'); ?>
<?php $__env->startSection('page-title', 'Hồ sơ khách hàng: ' . $customer->full_name); ?>

<?php $__env->startSection('content'); ?>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <h2 class="h6 fw-bold mb-3">Thông tin liên hệ</h2>
                <div class="small mb-2"><strong>Họ tên:</strong> <?php echo e($customer->full_name); ?></div>
                <div class="small mb-2"><strong>SĐT:</strong> <?php echo e($customer->phone); ?></div>
                <div class="small mb-2"><strong>CCCD:</strong> <?php echo e($customer->id_card ?: '-'); ?></div>
                <div class="small mb-2"><strong>Email:</strong> <?php echo e($customer->email ?: '-'); ?></div>
                <div class="small mb-2"><strong>Địa chỉ:</strong> <?php echo e($customer->address); ?></div>
                <div class="small"><strong>Ghi chú:</strong> <?php echo e($customer->notes ?: '-'); ?></div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white fw-bold">Lịch sử đơn hàng (Quan hệ 1–n)</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                    <tr>
                        <th>Mã đơn</th>
                        <th>Ngày đặt</th>
                        <th>Xe đã mua</th>
                        <th>Bảo hành (1–1)</th>
                        <th class="text-end">Thành tiền</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $customer->orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><a href="<?php echo e(route('admin.orders.show', $order)); ?>" class="fw-bold"><?php echo e($order->order_code); ?></a></td>
                            <td><?php echo e($order->order_date->format('d/m/Y')); ?></td>
                            <td>
                                <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div><?php echo e($item->motorcycle->name); ?> (x<?php echo e($item->quantity); ?>)</div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </td>
                            <td><code><?php echo e($order->warranty->warranty_code ?? '-'); ?></code></td>
                            <td class="text-end fw-bold text-danger"><?php echo e(number_format($order->final_amount, 0, ',', '.')); ?> đ</td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">Khách hàng chưa có đơn hàng nào.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\btlcd1\resources\views\admin\customers\show.blade.php ENDPATH**/ ?>