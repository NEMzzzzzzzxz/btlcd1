<?php $__env->startSection('title', 'MotoZone - Cửa Hàng Xe Máy Chính Hãng'); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero Banner -->
<section class="mz-hero p-4 p-md-5 mb-4 shadow">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <span class="badge bg-danger mb-2">HỆ THỐNG PHÂN PHỐI CHÍNH HÃNG 2026</span>
            <h1 class="display-6 fw-bold mb-3">Chọn Chiếc Xe Máy Hoàn Hảo Cho Hành Trình Của Bạn</h1>
            <p class="lead text-light opacity-75 mb-4">
                Đầy đủ các dòng xe số, xe tay ga, côn tay, mô tô phân khối lớn và xe máy điện. Hỗ trợ trả góp 0%, bảo hành điện tử chính hãng lên đến 36 tháng.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="#danh-sach-xe" class="btn btn-danger px-4 py-2 fw-semibold">
                    <i class="bi bi-grid me-1"></i> Khám phá mẫu xe
                </a>
                <a href="#khuyen-mai" class="btn btn-outline-light px-4 py-2">
                    <i class="bi bi-gift me-1"></i> Ưu đãi đang mở (<?php echo e($activePromotions->count()); ?>)
                </a>
            </div>
        </div>
        <div class="col-lg-4 d-none d-lg-block text-end">
            <img src="<?php echo e(asset('images/motorcycles/yamaha-r3.jpg')); ?>" alt="MotoZone Showcase" class="img-fluid rounded-3 shadow-lg border border-secondary">
        </div>
    </div>
</section>

<!-- Filter Form -->
<section class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3 p-md-4">
        <form method="GET" action="<?php echo e(route('store.home')); ?>" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Tìm kiếm xe</label>
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" class="form-control" placeholder="Tên xe, mã xe, màu sắc...">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Hãng xe</label>
                <select name="brand_id" class="form-select">
                    <option value="">Tất cả hãng</option>
                    <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($brand->id); ?>" <?php echo e(request('brand_id') == $brand->id ? 'selected' : ''); ?>>
                            <?php echo e($brand->name); ?> (<?php echo e($brand->motorcycles_count); ?>)
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Loại xe</label>
                <select name="category_id" class="form-select">
                    <option value="">Tất cả loại</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($category->id); ?>" <?php echo e(request('category_id') == $category->id ? 'selected' : ''); ?>>
                            <?php echo e($category->name); ?> (<?php echo e($category->motorcycles_count); ?>)
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Mức giá</label>
                <select name="price_range" class="form-select">
                    <option value="">Mọi mức giá</option>
                    <option value="under_40" <?php echo e(request('price_range') == 'under_40' ? 'selected' : ''); ?>>Dưới 40 triệu</option>
                    <option value="40_to_80" <?php echo e(request('price_range') == '40_to_80' ? 'selected' : ''); ?>>40 - 80 triệu</option>
                    <option value="over_80" <?php echo e(request('price_range') == 'over_80' ? 'selected' : ''); ?>>Trên 80 triệu</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Sắp xếp</label>
                <select name="sort" class="form-select">
                    <option value="featured" <?php echo e(request('sort') == 'featured' ? 'selected' : ''); ?>>Nổi bật</option>
                    <option value="price_asc" <?php echo e(request('sort') == 'price_asc' ? 'selected' : ''); ?>>Giá thấp đến cao</option>
                    <option value="price_desc" <?php echo e(request('sort') == 'price_desc' ? 'selected' : ''); ?>>Giá cao đến thấp</option>
                    <option value="newest" <?php echo e(request('sort') == 'newest' ? 'selected' : ''); ?>>Đời mới nhất</option>
                </select>
            </div>
            <div class="col-md-1 d-grid">
                <button type="submit" class="btn btn-danger"><i class="bi bi-search"></i></button>
            </div>
        </form>
    </div>
</section>

<!-- Motorcycles Grid -->
<section id="danh-sach-xe" class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 fw-bold mb-0">Danh mục xe máy (<?php echo e($motorcycles->total()); ?> mẫu)</h2>
        <?php if(request()->hasAny(['search', 'brand_id', 'category_id', 'price_range'])): ?>
            <a href="<?php echo e(route('store.home')); ?>" class="btn btn-sm btn-outline-secondary">Xóa bộ lọc</a>
        <?php endif; ?>
    </div>

    <?php if($motorcycles->isEmpty()): ?>
        <div class="alert alert-warning">Không tìm thấy mẫu xe phù hợp với tiêu chí lọc.</div>
    <?php else: ?>
        <div class="row g-4">
            <?php $__currentLoopData = $motorcycles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $moto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $discount = $moto->best_discount_percent;
                    $finalPrice = $moto->discounted_price;
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card mz-card h-100 bg-white">
                        <div class="position-relative">
                            <img src="<?php echo e(asset(ltrim($moto->image_url ?: 'images/motorcycles/scooter.svg', '/'))); ?>"
                                 alt="<?php echo e($moto->name); ?>" class="mz-moto-img">
                            <?php if($discount > 0): ?>
                                <span class="mz-badge-discount">-<?php echo e($discount); ?>%</span>
                            <?php endif; ?>
                            <span class="badge bg-dark bg-opacity-75 position-absolute bottom-0 start-0 m-2">
                                <?php echo e($moto->brand->name); ?> &bull; <?php echo e($moto->engine_cc); ?>cc
                            </span>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <div class="small text-muted mb-1"><?php echo e($moto->category->name); ?> &bull; Đời <?php echo e($moto->year); ?></div>
                            <h3 class="h5 fw-bold mb-2">
                                <a href="<?php echo e(route('store.motorcycles.show', $moto->slug)); ?>" class="text-decoration-none text-dark">
                                    <?php echo e($moto->name); ?>

                                </a>
                            </h3>
                            <p class="small text-secondary mb-3"><?php echo e(\Illuminate\Support\Str::limit($moto->description, 88)); ?></p>

                            <div class="mt-auto">
                                <div class="d-flex align-items-baseline gap-2 mb-2">
                                    <span class="fs-5 fw-bold text-danger"><?php echo e(number_format($finalPrice, 0, ',', '.')); ?> đ</span>
                                    <?php if($discount > 0): ?>
                                        <span class="small text-muted text-decoration-line-through"><?php echo e(number_format($moto->price, 0, ',', '.')); ?> đ</span>
                                    <?php endif; ?>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge <?php echo e($moto->stock > 0 ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary'); ?>">
                                        <?php echo e($moto->stock > 0 ? "Còn {$moto->stock} xe" : 'Tạm hết hàng'); ?>

                                    </span>
                                    <a href="<?php echo e(route('store.motorcycles.show', $moto->slug)); ?>" class="btn btn-sm btn-outline-danger fw-semibold">
                                        Chi tiết & Đặt mua <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="mt-4">
            <?php echo e($motorcycles->links()); ?>

        </div>
    <?php endif; ?>
</section>

<!-- Active Promotions -->
<section id="khuyen-mai" class="mb-3">
    <h2 class="h4 fw-bold mb-3"><i class="bi bi-stars text-danger me-2"></i>Chương trình khuyến mãi đang áp dụng</h2>
    <div class="row g-3">
        <?php $__empty_1 = true; $__currentLoopData = $activePromotions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $promo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 rounded-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-danger fs-6">Giảm <?php echo e($promo->discount_percent); ?>%</span>
                            <code class="text-primary fw-bold"><?php echo e($promo->code); ?></code>
                        </div>
                        <h3 class="h6 fw-bold"><?php echo e($promo->name); ?></h3>
                        <p class="small text-muted mb-2"><?php echo e($promo->description); ?></p>
                        <div class="small text-secondary">
                            <i class="bi bi-calendar-event me-1"></i>
                            <?php echo e($promo->start_date->format('d/m/Y')); ?> - <?php echo e($promo->end_date->format('d/m/Y')); ?>

                            &bull; Áp dụng <?php echo e($promo->motorcycles->count()); ?> mẫu xe
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12"><div class="alert alert-light">Hiện chưa có khuyến mãi nào.</div></div>
        <?php endif; ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.store', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\btlcd1\resources\views\store\home.blade.php ENDPATH**/ ?>