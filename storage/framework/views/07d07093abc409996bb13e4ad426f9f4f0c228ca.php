<?php $__env->startSection('title', 'Sửa khuyến mãi - MotoZone'); ?>
<?php $__env->startSection('page-title', 'Cập nhật khuyến mãi: ' . $promotion->name); ?>

<?php $__env->startSection('content'); ?>
<form method="POST" action="<?php echo e(route('admin.promotions.update', $promotion)); ?>">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>
    <?php echo $__env->make('admin.promotions._form', ['submitLabel' => 'Cập nhật khuyến mãi'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\btlcd1\resources\views\admin\promotions\edit.blade.php ENDPATH**/ ?>