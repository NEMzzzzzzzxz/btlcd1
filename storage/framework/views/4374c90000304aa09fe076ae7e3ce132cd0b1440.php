<?php $__env->startSection('title', 'Sửa xe máy - MotoZone'); ?>
<?php $__env->startSection('page-title', 'Cập nhật xe: ' . $motorcycle->name); ?>

<?php $__env->startSection('content'); ?>
<form method="POST" action="<?php echo e(route('admin.motorcycles.update', $motorcycle)); ?>" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>
    <?php echo $__env->make('admin.motorcycles._form', ['submitLabel' => 'Cập nhật thông tin xe'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\btlcd1\resources\views/admin/motorcycles/edit.blade.php ENDPATH**/ ?>