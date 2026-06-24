<nav id="mainNavbar"
     class="navbar navbar-expand-lg navbar-dark bg-success fixed-top shadow-sm">
    <div class="container">

        <a class="navbar-brand fw-bold" href="<?php echo e(route('landing')); ?>">
            Posyandu Sehat
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('landing')); ?>">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('landing')); ?>#posyandu-section">Data</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('landing')); ?>#layanan">Layanan</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('jadwal.index')); ?>">Jadwal</a>
                </li>

                <li class="nav-item">
                    <a class="btn btn-light text-success ms-2" href="<?php echo e(route('login')); ?>">
                        Login
                    </a>
                </li>

            </ul>

        </div>
    </div>
</nav>
<?php /**PATH C:\laragon\www\posyandu\resources\views/components/navbar.blade.php ENDPATH**/ ?>