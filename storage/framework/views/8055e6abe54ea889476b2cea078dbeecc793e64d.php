<?php
    $moto = $motorcycle ?? null;
    $spec = $moto ? $moto->spec : null;
    $selectedPromoIds = old('promotion_ids', $moto ? $moto->promotions->pluck('id')->all() : []);
    $currentImg = old('image_url', $moto ? $moto->image_url : '/images/motorcycles/scooter.svg');
?>

<div class="row g-4">
    <!-- Left: Basic Info -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3 fw-bold">
                <i class="bi bi-bicycle text-danger me-2"></i>Thông tin chung & Phân loại (n–1)
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Hãng xe (n–1) *</label>
                        <select name="brand_id" class="form-select" required>
                            <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($brand->id); ?>" <?php echo e(old('brand_id', $moto->brand_id ?? '') == $brand->id ? 'selected' : ''); ?>>
                                    <?php echo e($brand->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Loại xe (n–1) *</label>
                        <select name="category_id" class="form-select" required>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($category->id); ?>" <?php echo e(old('category_id', $moto->category_id ?? '') == $category->id ? 'selected' : ''); ?>>
                                    <?php echo e($category->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Tên mẫu xe *</label>
                        <input type="text" name="name" value="<?php echo e(old('name', $moto->name ?? '')); ?>" class="form-control" required placeholder="VD: Honda SH 160i ABS">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Mã xe *</label>
                        <input type="text" name="model_code" value="<?php echo e(old('model_code', $moto->model_code ?? '')); ?>" class="form-control" required placeholder="HD-SH160-2026">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Dung tích (cc) *</label>
                        <input type="number" name="engine_cc" value="<?php echo e(old('engine_cc', $moto->engine_cc ?? 150)); ?>" class="form-control" required min="49">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Màu sắc *</label>
                        <input type="text" name="color" value="<?php echo e(old('color', $moto->color ?? '')); ?>" class="form-control" required placeholder="Đen nhám">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Đời xe *</label>
                        <input type="number" name="year" value="<?php echo e(old('year', $moto->year ?? 2026)); ?>" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Giá bán (VNĐ) *</label>
                        <input type="number" name="price" value="<?php echo e(old('price', $moto ? (int)$moto->price : 50000000)); ?>" class="form-control" required min="1000000">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Số lượng tồn *</label>
                        <input type="number" name="stock" value="<?php echo e(old('stock', $moto->stock ?? 10)); ?>" class="form-control" required min="0">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Trạng thái *</label>
                        <select name="status" class="form-select" required>
                            <option value="available" <?php echo e(old('status', $moto->status ?? 'available') === 'available' ? 'selected' : ''); ?>>Đang kinh doanh</option>
                            <option value="out_of_stock" <?php echo e(old('status', $moto->status ?? '') === 'out_of_stock' ? 'selected' : ''); ?>>Hết hàng</option>
                            <option value="discontinued" <?php echo e(old('status', $moto->status ?? '') === 'discontinued' ? 'selected' : ''); ?>>Ngừng kinh doanh</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="is_featured"
                                <?php echo e(old('is_featured', $moto->is_featured ?? false) ? 'checked' : ''); ?>>
                            <label class="form-check-label small fw-semibold" for="is_featured">Hiển thị nổi bật trên trang chủ</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Mô tả chi tiết</label>
                        <textarea name="description" rows="3" class="form-control"><?php echo e(old('description', $moto->description ?? '')); ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- 1-1 Technical Specification -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 fw-bold">
                <i class="bi bi-gear-wide-connected text-primary me-2"></i>Thông số kỹ thuật (Quan hệ 1–1: MotorcycleSpec)
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Kiểu động cơ *</label>
                        <input type="text" name="engine_type" value="<?php echo e(old('engine_type', $spec->engine_type ?? 'Xăng 4 kỳ, 1 xi-lanh, làm mát dung dịch')); ?>" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Công suất tối đa *</label>
                        <input type="text" name="horsepower" value="<?php echo e(old('horsepower', $spec->horsepower ?? '15.4 HP @ 9.000 rpm')); ?>" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Mô-men xoắn cực đại *</label>
                        <input type="text" name="torque" value="<?php echo e(old('torque', $spec->torque ?? '13.5 Nm @ 7.000 rpm')); ?>" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Hộp số / Truyền động *</label>
                        <input type="text" name="transmission" value="<?php echo e(old('transmission', $spec->transmission ?? 'Vô cấp CVT')); ?>" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Bình xăng / Pin *</label>
                        <input type="text" name="fuel_capacity" value="<?php echo e(old('fuel_capacity', $spec->fuel_capacity ?? '5.0 lít')); ?>" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Trọng lượng (kg)</label>
                        <input type="number" name="weight_kg" value="<?php echo e(old('weight_kg', $spec->weight_kg ?? 120)); ?>" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Chiều cao yên (mm)</label>
                        <input type="number" name="seat_height_mm" value="<?php echo e(old('seat_height_mm', $spec->seat_height_mm ?? 780)); ?>" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Hệ thống phanh *</label>
                        <input type="text" name="brake_system" value="<?php echo e(old('brake_system', $spec->brake_system ?? 'Đĩa thủy lực trước/sau, ABS')); ?>" class="form-control" required>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Image & n-n Promotions -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3 fw-bold">
                <i class="bi bi-image text-success me-2"></i>Hình ảnh mẫu xe
            </div>
            <div class="card-body">
                <img id="js-image-preview" src="<?php echo e(asset(ltrim($currentImg, '/'))); ?>" alt="Preview"
                     class="w-100 rounded-3 mb-3 border" style="height: 200px; object-fit: cover;">

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Chọn nhanh mẫu ảnh minh họa</label>
                    <select id="js-preset-image" class="form-select">
                        <option value="">-- Chọn mẫu ảnh có sẵn --</option>
                        <?php $__currentLoopData = $presetImages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $path => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($path); ?>" <?php echo e($currentImg === $path ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Đường dẫn ảnh</label>
                    <input type="text" id="image_url" name="image_url" value="<?php echo e($currentImg); ?>" class="form-control">
                </div>

                <div>
                    <label class="form-label small fw-semibold">Hoặc tải ảnh từ máy tính</label>
                    <input type="file" name="image_file" class="form-control" accept="image/*">
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3 fw-bold">
                <i class="bi bi-percent text-danger me-2"></i>Khuyến mãi áp dụng (Quan hệ n–n)
            </div>
            <div class="card-body">
                <?php $__empty_1 = true; $__currentLoopData = $promotions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $promo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="promotion_ids[]"
                               value="<?php echo e($promo->id); ?>" id="promo_<?php echo e($promo->id); ?>"
                               <?php echo e(in_array($promo->id, $selectedPromoIds) ? 'checked' : ''); ?>>
                        <label class="form-check-label small" for="promo_<?php echo e($promo->id); ?>">
                            <strong><?php echo e($promo->name); ?></strong>
                            <span class="badge bg-danger ms-1">-<?php echo e($promo->discount_percent); ?>%</span>
                            <div class="text-muted">Mã: <?php echo e($promo->code); ?> (<?php echo e($promo->start_date->format('d/m')); ?> - <?php echo e($promo->end_date->format('d/m/Y')); ?>)</div>
                        </label>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-muted small">Chưa có khuyến mãi nào.</div>
                <?php endif; ?>

                <div class="mt-3">
                    <label class="form-label small fw-semibold">Ghi chú kèm khuyến mãi (Pivot)</label>
                    <input type="text" name="promotion_note" value="<?php echo e(old('promotion_note', $moto && $moto->promotions->first() ? $moto->promotions->first()->pivot->note : '')); ?>"
                           class="form-control form-control-sm" placeholder="VD: Tặng mũ bảo hiểm + thay nhớt">
                </div>
            </div>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-danger py-2 fw-bold">
                <i class="bi bi-save me-1"></i> <?php echo e($submitLabel); ?>

            </button>
            <a href="<?php echo e(route('admin.motorcycles.index')); ?>" class="btn btn-outline-secondary">Hủy và quay lại</a>
        </div>
    </div>
</div>
<?php /**PATH C:\btlcd1\resources\views\admin\motorcycles\_form.blade.php ENDPATH**/ ?>