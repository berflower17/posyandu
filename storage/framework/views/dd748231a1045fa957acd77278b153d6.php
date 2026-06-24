

<?php $__env->startSection('title', 'Dashboard Admin'); ?>

<?php $__env->startSection('page-title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>

<div class="row g-4">

    <!-- CARD 1 -->
    <div class="col-md-4">

        <div class="card border-0 shadow-sm p-4">

            <h6>Jumlah Balita</h6>

            <h2 class="text-success fw-bold">
                120
            </h2>

        </div>

    </div>

    <!-- CARD 2 -->
    <div class="col-md-4">

        <div class="card border-0 shadow-sm p-4">

            <h6>Ibu Hamil</h6>

            <h2 class="text-success fw-bold">
                45
            </h2>

        </div>

    </div>

    <!-- CARD 3 -->
    <div class="col-md-4">

        <div class="card border-0 shadow-sm p-4">

            <h6>Lansia</h6>

            <h2 class="text-success fw-bold">
                60
            </h2>

        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\posyandu\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>