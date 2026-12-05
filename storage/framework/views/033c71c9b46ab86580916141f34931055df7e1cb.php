<?php $__env->startSection('title', 'Đặt hàng thành công - MotoZone'); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center py-3">
    <div class="col-lg-8">
        <div class="card border-0 shadow rounded-4">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="display-4 text-success"><i class="bi bi-check-circle-fill"></i></div>
                    <h1 class="h3 fw-bold mt-2">Đặt mua xe thành công!</h1>
                    <p class="text-muted mb-0">Mã đơn hàng: <strong class="text-dark"><?php echo e($order->order_code); ?></strong></p>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 h-100">
                            <h2 class="h6 fw-bold mb-2">Thông tin khách hàng</h2>
                            <div class="small">Họ tên: <strong><?php echo e($order->customer->full_name); ?></strong></div>
                            <div class="small">SĐT: <?php echo e($order->customer->phone); ?></div>
                            <div class="small">Địa chỉ: <?php echo e($order->customer->address); ?></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-success-subtle rounded-3 h-100">
                            <h2 class="h6 fw-bold mb-2 text-success"><i class="bi bi-shield-check me-1"></i> Phiếu bảo hành điện tử (1–1)</h2>
                            <?php if($order->warranty): ?>
                                <div class="small">Mã phiếu: <strong><?php echo e($order->warranty->warranty_code); ?></strong></div>
                                <div class="small">Thời hạn: <?php echo e($order->warranty->duration_months); ?> tháng</div>
                                <div class="small">Hiệu lực: <?php echo e($order->warranty->start_date->format('d/m/Y')); ?> - <?php echo e($order->warranty->end_date->format('d/m/Y')); ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <table class="table table-bordered align-middle mb-4">
                    <thead class="table-light">
                    <tr>
                        <th>Mẫu xe</th>
                        <th class="text-center">SL</th>
                        <th class="text-end">Đơn giá</th>
                        <th class="text-center">Giảm</th>
                        <th class="text-end">Thành tiền</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?php echo e($item->motorcycle->name); ?></div>
                                <div class="small text-muted"><?php echo e($item->motorcycle->brand->name); ?></div>
                            </td>
                            <td class="text-center"><?php echo e($item->quantity); ?></td>
                            <td class="text-end"><?php echo e(number_format($item->unit_price, 0, ',', '.')); ?> đ</td>
                            <td class="text-center"><?php echo e($item->discount_percent); ?>%</td>
                            <td class="text-end fw-bold text-danger"><?php echo e(number_format($item->subtotal, 0, ',', '.')); ?> đ</td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                    <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">Tổng thanh toán:</th>
                        <th class="text-end text-danger fs-5"><?php echo e(number_format($order->final_amount, 0, ',', '.')); ?> đ</th>
                    </tr>
                    </tfoot>
                </table>

                <div class="text-center">
                    <a href="<?php echo e(route('store.home')); ?>" class="btn btn-danger px-4">
                        <i class="bi bi-arrow-left me-1"></i> Tiếp tục xem xe máy
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.store', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\btlcd1\resources\views\store\order_success.blade.php ENDPATH**/ ?>