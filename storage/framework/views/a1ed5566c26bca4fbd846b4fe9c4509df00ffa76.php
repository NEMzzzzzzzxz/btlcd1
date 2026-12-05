<?php $__env->startSection('title', 'Quản lý xe máy - MotoZone'); ?>
<?php $__env->startSection('page-title', 'Quản lý xe máy & Thông số kỹ thuật'); ?>

<?php $__env->startSection('page-actions'); ?>
    <a href="<?php echo e(route('admin.motorcycles.create')); ?>" class="btn btn-danger btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Thêm mẫu xe mới
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body py-3">
        <form method="GET" action="<?php echo e(route('admin.motorcycles.index')); ?>" class="row g-2 align-items-center">
            <div class="col-md-4">
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" class="form-control form-control-sm" placeholder="Tìm theo tên xe hoặc mã xe...">
            </div>
            <div class="col-md-3">
                <select name="brand_id" class="form-select form-select-sm">
                    <option value="">Tất cả hãng</option>
                    <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($brand->id); ?>" <?php echo e(request('brand_id') == $brand->id ? 'selected' : ''); ?>><?php echo e($brand->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-3">
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">Tất cả loại xe</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($category->id); ?>" <?php echo e(request('category_id') == $category->id ? 'selected' : ''); ?>><?php echo e($category->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-dark flex-grow-1">Lọc</button>
                <a href="<?php echo e(route('admin.motorcycles.index')); ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
            <tr>
                <th>Xe máy</th>
                <th>Hãng / Loại (n–1)</th>
                <th>Thông số (1–1)</th>
                <th class="text-end">Giá bán</th>
                <th class="text-center">Tồn kho</th>
                <th>Khuyến mãi (n–n)</th>
                <th class="text-end">Thao tác</th>
            </tr>
            </thead>
            <tbody class="small">
            <?php $__empty_1 = true; $__currentLoopData = $motorcycles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $moto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img src="<?php echo e(asset(ltrim($moto->image_url ?: 'images/motorcycles/scooter.svg', '/'))); ?>"
                                 alt="<?php echo e($moto->name); ?>" class="rounded" style="width: 56px; height: 40px; object-fit: cover;">
                            <div>
                                <a href="<?php echo e(route('admin.motorcycles.show', $moto)); ?>" class="fw-bold text-dark text-decoration-none">
                                    <?php echo e($moto->name); ?>

                                </a>
                                <div class="text-muted"><?php echo e($moto->model_code); ?> &bull; <?php echo e($moto->color); ?></div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-dark"><?php echo e($moto->brand->name); ?></span>
                        <div class="text-muted mt-1"><?php echo e($moto->category->name); ?></div>
                    </td>
                    <td>
                        <?php if($moto->spec): ?>
                            <div><?php echo e($moto->engine_cc); ?>cc &bull; <?php echo e($moto->spec->horsepower); ?></div>
                            <div class="text-muted"><?php echo e($moto->spec->transmission); ?></div>
                        <?php else: ?>
                            <span class="text-muted">Chưa có</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end fw-bold text-danger">
                        <?php echo e(number_format($moto->price, 0, ',', '.')); ?> đ
                    </td>
                    <td class="text-center">
                        <span class="badge <?php echo e($moto->stock > 3 ? 'bg-success' : ($moto->stock > 0 ? 'bg-warning text-dark' : 'bg-danger')); ?>">
                            <?php echo e($moto->stock); ?>

                        </span>
                    </td>
                    <td>
                        <?php $__empty_2 = true; $__currentLoopData = $moto->promotions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $promo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                            <span class="badge bg-danger-subtle text-danger"><?php echo e($promo->code); ?> (-<?php echo e($promo->discount_percent); ?>%)</span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                            <span class="text-muted">Không</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="<?php echo e(route('admin.motorcycles.show', $moto)); ?>" class="btn btn-sm btn-outline-secondary" title="Xem chi tiết"><i class="bi bi-eye"></i></a>
                        <a href="<?php echo e(route('admin.motorcycles.edit', $moto)); ?>" class="btn btn-sm btn-outline-primary" title="Chỉnh sửa"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="<?php echo e(route('admin.motorcycles.destroy', $moto)); ?>" class="d-inline js-confirm-delete" data-confirm="Xóa xe <?php echo e($moto->name); ?>?">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Không có mẫu xe nào.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white"><?php echo e($motorcycles->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\btlcd1\resources\views\admin\motorcycles\index.blade.php ENDPATH**/ ?>