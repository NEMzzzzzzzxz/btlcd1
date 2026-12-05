<?php $__env->startSection('title', 'Hóa đơn ' . $order->order_code . ' - MotoZone'); ?>
<?php $__env->startSection('page-title', 'Chi tiết đơn hàng: ' . $order->order_code); ?>

<?php $__env->startSection('page-actions'); ?>
    <button type="button" onclick="window.print()" class="btn btn-dark btn-sm no-print">
        <i class="bi bi-printer me-1"></i> In hóa đơn
    </button>
    <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn btn-outline-secondary btn-sm no-print">Quay lại</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-4">
            <div>
                <h2 class="h4 fw-bold text-danger mb-1">MOTOZONE SHOWROOM</h2>
                <div class="small text-muted">Hóa đơn bán lẻ xe máy chính hãng</div>
            </div>
            <div class="text-end small">
                <div><strong>Mã đơn:</strong> <?php echo e($order->order_code); ?></div>
                <div><strong>Ngày lập:</strong> <?php echo e($order->order_date->format('d/m/Y H:i')); ?></div>
                <div><strong>Nhân viên:</strong> <?php echo e($order->user->name ?? 'Đặt trực tuyến'); ?></div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="p-3 bg-light rounded-3 h-100 small">
                    <div class="fw-bold mb-1">Khách hàng (n–1)</div>
                    <div>Họ tên: <strong><?php echo e($order->customer->full_name); ?></strong></div>
                    <div>SĐT: <?php echo e($order->customer->phone); ?></div>
                    <div>CCCD: <?php echo e($order->customer->id_card ?: '-'); ?></div>
                    <div>Địa chỉ: <?php echo e($order->customer->address); ?></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 bg-success-subtle rounded-3 h-100 small">
                    <div class="fw-bold text-success mb-1"><i class="bi bi-shield-check me-1"></i> Phiếu bảo hành điện tử (Quan hệ 1–1)</div>
                    <?php if($order->warranty): ?>
                        <div>Mã bảo hành: <strong><?php echo e($order->warranty->warranty_code); ?></strong></div>
                        <div>Thời hạn: <?php echo e($order->warranty->duration_months); ?> tháng (<?php echo e($order->warranty->start_date->format('d/m/Y')); ?> - <?php echo e($order->warranty->end_date->format('d/m/Y')); ?>)</div>
                        <div>Trạng thái: <span class="badge bg-success"><?php echo e(strtoupper($order->warranty->status)); ?></span></div>
                        <div class="text-muted mt-1"><?php echo e($order->warranty->policy_notes); ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <table class="table table-bordered align-middle small mb-4">
            <thead class="table-light">
            <tr>
                <th>Mẫu xe</th>
                <th>Số khung / Số máy</th>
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
                        <div class="fw-bold"><?php echo e($item->motorcycle->name); ?></div>
                        <div class="text-muted"><?php echo e($item->motorcycle->brand->name); ?> &bull; <?php echo e($item->motorcycle->color); ?></div>
                    </td>
                    <td>
                        <div>SK: <code><?php echo e($item->frame_number ?: 'Chờ cập nhật'); ?></code></div>
                        <div>SM: <code><?php echo e($item->engine_number ?: 'Chờ cập nhật'); ?></code></div>
                    </td>
                    <td class="text-center"><?php echo e($item->quantity); ?></td>
                    <td class="text-end"><?php echo e(number_format($item->unit_price, 0, ',', '.')); ?> đ</td>
                    <td class="text-center"><?php echo e($item->discount_percent); ?>%</td>
                    <td class="text-end fw-bold"><?php echo e(number_format($item->subtotal, 0, ',', '.')); ?> đ</td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
            <tfoot>
            <tr>
                <td colspan="5" class="text-end">Tổng tiền hàng:</td>
                <td class="text-end"><?php echo e(number_format($order->total_amount, 0, ',', '.')); ?> đ</td>
            </tr>
            <tr>
                <td colspan="5" class="text-end text-success">Giảm giá khuyến mãi:</td>
                <td class="text-end text-success">-<?php echo e(number_format($order->discount_amount, 0, ',', '.')); ?> đ</td>
            </tr>
            <tr>
                <th colspan="5" class="text-end fs-6">Tổng thanh toán (<?php echo e(\App\Models\Order::paymentMethodLabels()[$order->payment_method] ?? $order->payment_method); ?>):</th>
                <th class="text-end text-danger fs-5"><?php echo e(number_format($order->final_amount, 0, ',', '.')); ?> đ</th>
            </tr>
            </tfoot>
        </table>

        <?php if($order->notes): ?>
            <div class="small text-muted"><strong>Ghi chú:</strong> <?php echo e($order->notes); ?></div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\btlcd1\resources\views\admin\orders\show.blade.php ENDPATH**/ ?>