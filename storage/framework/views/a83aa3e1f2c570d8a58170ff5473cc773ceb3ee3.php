<?php $__env->startSection('title', 'Quản lý khách hàng - MotoZone'); ?>
<?php $__env->startSection('page-title', 'Quản lý khách hàng (1–n Đơn hàng)'); ?>

<?php $__env->startSection('page-actions'); ?>
    <a href="<?php echo e(route('admin.customers.create')); ?>" class="btn btn-danger btn-sm">
        <i class="bi bi-person-plus me-1"></i> Thêm khách hàng
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body py-3">
        <form method="GET" action="<?php echo e(route('admin.customers.index')); ?>" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" class="form-control form-control-sm" placeholder="Tìm theo họ tên, SĐT, email...">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-sm btn-dark">Tìm kiếm</button>
                <a href="<?php echo e(route('admin.customers.index')); ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
            <tr>
                <th>Họ tên</th>
                <th>Số điện thoại</th>
                <th>CCCD / Email</th>
                <th>Địa chỉ</th>
                <th class="text-center">Số đơn (1–n)</th>
                <th class="text-end">Tổng chi tiêu</th>
                <th class="text-end">Thao tác</th>
            </tr>
            </thead>
            <tbody class="small">
            <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="fw-bold">
                        <a href="<?php echo e(route('admin.customers.show', $customer)); ?>" class="text-decoration-none text-dark">
                            <?php echo e($customer->full_name); ?>

                        </a>
                    </td>
                    <td><?php echo e($customer->phone); ?></td>
                    <td>
                        <div><?php echo e($customer->id_card ?: '-'); ?></div>
                        <div class="text-muted"><?php echo e($customer->email ?: '-'); ?></div>
                    </td>
                    <td><?php echo e($customer->address); ?></td>
                    <td class="text-center"><span class="badge bg-primary"><?php echo e($customer->orders_count); ?></span></td>
                    <td class="text-end fw-bold text-danger"><?php echo e(number_format($customer->orders_sum_final_amount ?? 0, 0, ',', '.')); ?> đ</td>
                    <td class="text-end text-nowrap">
                        <a href="<?php echo e(route('admin.customers.show', $customer)); ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                        <a href="<?php echo e(route('admin.customers.edit', $customer)); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="<?php echo e(route('admin.customers.destroy', $customer)); ?>" class="d-inline js-confirm-delete" data-confirm="Xóa khách hàng <?php echo e($customer->full_name); ?>?">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Chưa có khách hàng nào.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white"><?php echo e($customers->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\btlcd1\resources\views/admin/customers/index.blade.php ENDPATH**/ ?>