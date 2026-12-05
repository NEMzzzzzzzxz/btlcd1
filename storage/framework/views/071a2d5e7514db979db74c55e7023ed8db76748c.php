<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Quản Trị - MotoZone'); ?></title>
    <link rel="icon" type="image/svg+xml" href="<?php echo e(asset('images/motorcycles/sportbike.svg')); ?>">
    <link href="<?php echo e(asset('vendor/bootstrap/css/bootstrap.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('vendor/bootstrap-icons/bootstrap-icons.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('css/motozone.css')); ?>" rel="stylesheet">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <aside class="col-lg-2 col-md-3 px-3 py-4 mz-sidebar no-print">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="d-flex align-items-center gap-2 text-white text-decoration-none mb-4 px-2">
                <i class="bi bi-speedometer text-danger fs-3"></i>
                <div>
                    <div class="fw-bold fs-5 lh-1">MOTO<span class="text-danger">ZONE</span></div>
                    <small class="text-secondary">Quản trị bán xe máy</small>
                </div>
            </a>

            <nav class="nav flex-column">
                <a class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('admin.dashboard')); ?>">
                    <i class="bi bi-grid-1x2 me-2"></i> Tổng quan
                </a>
                <a class="nav-link <?php echo e(request()->routeIs('admin.motorcycles.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.motorcycles.index')); ?>">
                    <i class="bi bi-bicycle me-2"></i> Xe máy & Thông số
                </a>
                <a class="nav-link <?php echo e(request()->routeIs('admin.brands.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.brands.index')); ?>">
                    <i class="bi bi-award me-2"></i> Hãng xe
                </a>
                <a class="nav-link <?php echo e(request()->routeIs('admin.categories.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.categories.index')); ?>">
                    <i class="bi bi-tags me-2"></i> Loại xe
                </a>
                <a class="nav-link <?php echo e(request()->routeIs('admin.promotions.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.promotions.index')); ?>">
                    <i class="bi bi-percent me-2"></i> Khuyến mãi (n–n)
                </a>
                <a class="nav-link <?php echo e(request()->routeIs('admin.customers.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.customers.index')); ?>">
                    <i class="bi bi-people me-2"></i> Khách hàng
                </a>
                <a class="nav-link <?php echo e(request()->routeIs('admin.orders.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.orders.index')); ?>">
                    <i class="bi bi-receipt me-2"></i> Đơn hàng bán xe
                </a>
                <a class="nav-link <?php echo e(request()->routeIs('admin.warranties.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.warranties.index')); ?>">
                    <i class="bi bi-shield-check me-2"></i> Bảo hành (1–1)
                </a>
                <hr class="border-secondary my-3">
                <a class="nav-link <?php echo e(request()->routeIs('admin.erd') ? 'active' : ''); ?>" href="<?php echo e(route('admin.erd')); ?>">
                    <i class="bi bi-diagram-3 me-2"></i> Sơ đồ CSDL (ERD)
                </a>
                <a class="nav-link" href="<?php echo e(route('store.home')); ?>" target="_blank">
                    <i class="bi bi-box-arrow-up-right me-2"></i> Xem cửa hàng
                </a>
            </nav>

            <div class="mt-4 pt-3 border-top border-secondary px-2">
                <div class="small text-white fw-semibold"><?php echo e(auth()->user()->name); ?></div>
                <div class="small text-secondary mb-2"><?php echo e(strtoupper(auth()->user()->role ?? 'staff')); ?></div>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                        <i class="bi bi-box-arrow-left me-1"></i> Đăng xuất
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main content -->
        <main class="col-lg-10 col-md-9 p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center pb-3 mb-4 border-bottom no-print">
                <h1 class="h4 fw-bold mb-0"><?php echo $__env->yieldContent('page-title', 'Bảng điều khiển'); ?></h1>
                <div class="d-flex align-items-center gap-2">
                    <?php echo $__env->yieldContent('page-actions'); ?>
                </div>
            </div>

            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm no-print" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i><?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm no-print" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo e(session('error')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger shadow-sm no-print">
                    <div class="fw-bold mb-1"><i class="bi bi-x-circle me-1"></i> Vui lòng kiểm tra lại dữ liệu:</div>
                    <ul class="mb-0 ps-3">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
</div>

<script src="<?php echo e(asset('vendor/jquery/jquery-3.7.1.min.js')); ?>"></script>
<script src="<?php echo e(asset('vendor/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/motozone.js')); ?>"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\btlcd1\resources\views\layouts\admin.blade.php ENDPATH**/ ?>