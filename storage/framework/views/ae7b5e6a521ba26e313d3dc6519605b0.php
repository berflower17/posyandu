<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title><?php echo $__env->yieldContent('title', 'Admin Posyandu'); ?></title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #198754;
            color: white;
            padding: 20px;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 10px;
            border-radius: 8px;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.2);
        }

        .main-content {
            margin-left: 260px;
            padding: 20px;
        }

        .topbar {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
    </style>

</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">

        <h4 class="mb-4">CMS Posyandu</h4>

        <a href="/admin/dashboard">Dashboard</a>
        <a href="/admin/jadwal">Jadwal Posyandu</a>
        <a href="/admin/balita">Data Balita</a>
        <a href="/admin/ibu-hamil">Ibu Hamil</a>
        <a href="/admin/lansia">Lansia</a>
        <a href="/admin/slider">Slider Landing</a>
        <form method="POST" action="<?php echo e(route('logout')); ?>" class="mt-2">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-link text-white text-decoration-none p-2 w-100 text-start">
                Logout
            </button>
        </form>

    </div>

    <!-- MAIN -->
    <div class="main-content">

        <!-- TOPBAR -->
        <div class="topbar">

            <h5 class="mb-0">
                <?php echo $__env->yieldContent('page-title', 'Dashboard'); ?>
            </h5>

        </div>

        <!-- CONTENT -->
        <?php echo $__env->yieldContent('content'); ?>

    </div>

</body>

</html>
<?php /**PATH C:\laragon\www\posyandu\resources\views/admin/layouts/app.blade.php ENDPATH**/ ?>