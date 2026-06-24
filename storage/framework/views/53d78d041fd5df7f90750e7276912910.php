
<?php $__env->startSection('title', 'Jadwal Posyandu'); ?>

<?php $__env->startSection('content'); ?>


<section class="py-5 mt-5">
<div class="container">

    <!-- HEADER -->
    <div class="text-center mb-5">

        <h1 class="fw-bold">
            Jadwal Posyandu
        </h1>

        <p class="text-muted">
            Daftar lengkap jadwal posyandu di seluruh wilayah
        </p>

    </div>

    <!-- GRID FILTER (NANTI CMS READY) -->
    <div class="row mb-4">

        <div class="col-md-4">
            <input type="text" class="form-control" placeholder="Cari Posyandu...">
        </div>

        <div class="col-md-4">
            <select class="form-select">
                <option>Semua Wilayah</option>
                <option>Bengkong</option>
                <option>Batu Ampar</option>
            </select>
        </div>

        <div class="col-md-4">
            <select class="form-select">
                <option>Semua Jadwal</option>
                <option>Hari Ini</option>
                <option>Minggu Ini</option>
            </select>
        </div>

    </div>

    <!-- GRID DATA -->
    <div class="row g-4">

        <!-- CARD 1 -->
        <div class="col-md-4">

            <div class="card shadow-sm border-0 p-4 h-100">

                <h5 class="text-success fw-bold">
                    Posyandu Melati
                </h5>

                <hr>

                <p>📍 Bengkong</p>
                <p>📅 5 Juli 2026</p>
                <p>🕘 08.00 WIB</p>

            </div>

        </div>

        <!-- CARD 2 -->
        <div class="col-md-4">

            <div class="card shadow-sm border-0 p-4 h-100">

                <h5 class="text-success fw-bold">
                    Posyandu Mawar
                </h5>

                <hr>

                <p>📍 Batu Ampar</p>
                <p>📅 10 Juli 2026</p>
                <p>🕘 09.00 WIB</p>

            </div>

        </div>

        <!-- CARD 3 -->
        <div class="col-md-4">

            <div class="card shadow-sm border-0 p-4 h-100">

                <h5 class="text-success fw-bold">
                    Posyandu Anggrek
                </h5>

                <hr>

                <p>📍 Nagoya</p>
                <p>📅 15 Juli 2026</p>
                <p>🕘 08.30 WIB</p>

            </div>

        </div>

    </div>

</div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\posyandu\resources\views/jadwal/index.blade.php ENDPATH**/ ?>