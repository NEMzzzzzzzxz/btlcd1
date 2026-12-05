<?php $__env->startSection('title', 'Đăng nhập quản trị - MotoZone'); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center py-4">
    <div class="col-md-5">
        <div class="card shadow border-0 rounded-4">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <i class="bi bi-shield-lock text-danger display-5"></i>
                    <h2 class="h4 fw-bold mt-2">Đăng nhập hệ thống quản trị</h2>
                    <p class="text-muted small mb-0">Quản lý kho xe máy, đơn hàng, khách hàng và bảo hành</p>
                </div>

                <?php if($errors->any()): ?>
                    <div class="alert alert-danger py-2 small">
                        <?php echo e($errors->first()); ?>

                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo e(route('login.submit')); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email" id="email" name="email" value="<?php echo e(old('email', 'admin@motozone.vn')); ?>" class="form-control" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Mật khẩu</label>
                        <input type="password" id="password" name="password" value="123456" class="form-control" required>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small" for="remember">Ghi nhớ đăng nhập</label>
                    </div>

                    <button type="submit" class="btn btn-danger w-100 fw-semibold py-2">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Đăng nhập
                    </button>
                </form>

                <div class="mt-4 p-3 bg-light rounded-3 small">
                    <div class="fw-semibold mb-1"><i class="bi bi-info-circle me-1 text-primary"></i> Tài khoản mẫu (Seeder):</div>
                    <div>Admin: <code>admin@motozone.vn</code> / <code>123456</code></div>
                    <div>Nhân viên: <code>staff@motozone.vn</code> / <code>123456</code></div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.store', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\btlcd1\resources\views/auth/login.blade.php ENDPATH**/ ?>