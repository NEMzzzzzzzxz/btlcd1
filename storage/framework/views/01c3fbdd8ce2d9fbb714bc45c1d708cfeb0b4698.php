<?php
    $promo = $promotion ?? null;
    $selectedMotoIds = old('motorcycle_ids', $promo ? $promo->motorcycles->pluck('id')->all() : []);
?>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tên chương trình khuyến mãi *</label>
                    <input type="text" name="name" value="<?php echo e(old('name', $promo->name ?? '')); ?>" class="form-control" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Mã khuyến mãi *</label>
                        <input type="text" name="code" value="<?php echo e(old('code', $promo->code ?? '')); ?>" class="form-control" required placeholder="SALE2026">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Mức giảm (%) *</label>
                        <input type="number" name="discount_percent" value="<?php echo e(old('discount_percent', $promo->discount_percent ?? 5)); ?>" class="form-control" required min="1" max="80">
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Ngày bắt đầu *</label>
                        <input type="date" name="start_date" value="<?php echo e(old('start_date', $promo ? $promo->start_date->format('Y-m-d') : date('Y-m-d'))); ?>" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Ngày kết thúc *</label>
                        <input type="date" name="end_date" value="<?php echo e(old('end_date', $promo ? $promo->end_date->format('Y-m-d') : date('Y-m-d', strtotime('+30 days')))); ?>" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Mô tả</label>
                    <textarea name="description" rows="3" class="form-control"><?php echo e(old('description', $promo->description ?? '')); ?></textarea>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                        <?php echo e(old('is_active', $promo ? $promo->is_active : true) ? 'checked' : ''); ?>>
                    <label class="form-check-label fw-semibold" for="is_active">Kích hoạt chương trình</label>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 fw-bold">
                <i class="bi bi-link-45deg text-danger me-1"></i>Chọn các mẫu xe áp dụng (Quan hệ n–n)
            </div>
            <div class="card-body">
                <div class="mb-3" style="max-height: 290px; overflow-y: auto;">
                    <?php $__currentLoopData = $motorcycles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $moto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="motorcycle_ids[]"
                                   value="<?php echo e($moto->id); ?>" id="moto_<?php echo e($moto->id); ?>"
                                   <?php echo e(in_array($moto->id, $selectedMotoIds) ? 'checked' : ''); ?>>
                            <label class="form-check-label small" for="moto_<?php echo e($moto->id); ?>">
                                <strong><?php echo e($moto->name); ?></strong>
                                <span class="text-muted">(<?php echo e($moto->brand->name); ?> &bull; <?php echo e(number_format($moto->price, 0, ',', '.')); ?> đ)</span>
                            </label>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Ghi chú bảng trung gian (Pivot note)</label>
                    <input type="text" name="pivot_note" value="<?php echo e(old('pivot_note', $promo && $promo->motorcycles->first() ? $promo->motorcycles->first()->pivot->note : '')); ?>"
                           class="form-control" placeholder="VD: Tặng gói bảo dưỡng miễn phí">
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-danger px-4"><?php echo e($submitLabel); ?></button>
                    <a href="<?php echo e(route('admin.promotions.index')); ?>" class="btn btn-outline-secondary">Quay lại</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\btlcd1\resources\views\admin\promotions\_form.blade.php ENDPATH**/ ?>