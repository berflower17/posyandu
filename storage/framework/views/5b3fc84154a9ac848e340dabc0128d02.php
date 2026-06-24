<?php $__env->startSection('title', 'Posyandu Sehat'); ?>

<?php $__env->startSection('content'); ?>
<section class="hero-section">
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>

        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="<?php echo e(asset('assets/images/hero/slide1.jpg')); ?>" class="d-block w-100 hero-image" alt="Kegiatan pelayanan posyandu">
                <div class="carousel-caption">
                    <h1 class="fw-bold">Sistem Informasi Posyandu</h1>
                    <p>Monitoring kesehatan ibu dan anak berbasis digital</p>
                </div>
            </div>

            <div class="carousel-item">
                <img src="<?php echo e(asset('assets/images/hero/slide2.jpg')); ?>" class="d-block w-100 hero-image" alt="Pelayanan kesehatan masyarakat">
                <div class="carousel-caption">
                    <h1 class="fw-bold">Pelayanan Kesehatan Modern</h1>
                    <p>Mendukung kegiatan posyandu yang lebih efektif</p>
                </div>
            </div>

            <div class="carousel-item">
                <img src="<?php echo e(asset('assets/images/hero/slide3.jpg')); ?>" class="d-block w-100 hero-image" alt="Kesehatan ibu dan anak">
                <div class="carousel-caption">
                    <h1 class="fw-bold">Kesehatan Ibu dan Anak</h1>
                    <p>Bersama membangun keluarga sehat</p>
                </div>
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Sebelumnya</span>
        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Berikutnya</span>
        </button>
    </div>
</section>

<section id="posyandu-section" class="py-5 bg-white">
    <div class="container">
        <h2 class="section-title text-center">Data Posyandu</h2>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center p-4 h-100">
                    <h5 class="text-success">Jumlah Anak</h5>
                    <h3 class="fw-bold mt-3">120</h3>
                    <p class="text-muted mb-0">Data anak terdaftar</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center p-4 h-100">
                    <h5 class="text-success">Ibu Hamil</h5>
                    <h3 class="fw-bold mt-3">45</h3>
                    <p class="text-muted mb-0">Data ibu hamil</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center p-4 h-100">
                    <h5 class="text-success">Lansia</h5>
                    <h3 class="fw-bold mt-3">60</h3>
                    <p class="text-muted mb-0">Data lansia</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="jadwal-posyandu">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Jadwal Posyandu</h2>
            <p class="text-muted mb-0">Informasi jadwal pelayanan posyandu terbaru</p>
        </div>

        <div class="swiper jadwalSwiper">
            <div class="swiper-wrapper">
                <?php $__currentLoopData = [
                    ['nama' => 'Posyandu Melati', 'lokasi' => 'Bengkong', 'tanggal' => '5 Juli 2026', 'waktu' => '08.00 WIB'],
                    ['nama' => 'Posyandu Mawar', 'lokasi' => 'Batu Ampar', 'tanggal' => '10 Juli 2026', 'waktu' => '09.00 WIB'],
                    ['nama' => 'Posyandu Anggrek', 'lokasi' => 'Nagoya', 'tanggal' => '15 Juli 2026', 'waktu' => '08.30 WIB'],
                    ['nama' => 'Posyandu Kenanga', 'lokasi' => 'Batam Center', 'tanggal' => '20 Juli 2026', 'waktu' => '07.30 WIB'],
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jadwal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="swiper-slide">
                        <div class="card border-0 shadow-sm p-4 h-100">
                            <h5 class="fw-bold text-success"><?php echo e($jadwal['nama']); ?></h5>
                            <hr>
                            <p class="mb-2">Lokasi: <?php echo e($jadwal['lokasi']); ?></p>
                            <p class="mb-2">Tanggal: <?php echo e($jadwal['tanggal']); ?></p>
                            <p class="mb-0">Waktu: <?php echo e($jadwal['waktu']); ?></p>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="<?php echo e(route('jadwal.index')); ?>" class="btn btn-success px-4">Lihat Semua Jadwal</a>
        </div>
    </div>
</section>

<section id="layanan" class="py-5 bg-white">
    <div class="container">
        <h2 class="section-title text-center">Layanan Kami</h2>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 text-center h-100">
                    <h4>Imunisasi</h4>
                    <p class="text-muted mb-0">Layanan imunisasi balita.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 text-center h-100">
                    <h4>Pemeriksaan Ibu</h4>
                    <p class="text-muted mb-0">Pemeriksaan kesehatan ibu hamil.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 text-center h-100">
                    <h4>Konsultasi</h4>
                    <p class="text-muted mb-0">Konsultasi kesehatan keluarga.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 text-center text-white bg-success">
    <div class="container">
        <h2 class="fw-bold">Ayo Ikut Posyandu!</h2>
        <p>Jaga kesehatan ibu dan anak bersama kami</p>
        <a href="<?php echo e(route('login')); ?>" class="btn btn-light text-success">Masuk ke Sistem</a>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <h2 class="section-title text-center">Berita Kesehatan</h2>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5>Tips Gizi Anak</h5>
                        <p class="text-muted mb-0">Pentingnya nutrisi seimbang untuk balita.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5>Imunisasi Lengkap</h5>
                        <p class="text-muted mb-0">Jadwal imunisasi yang harus dipenuhi.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5>Kesehatan Ibu Hamil</h5>
                        <p class="text-muted mb-0">Pentingnya kontrol rutin ke posyandu.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\posyandu\resources\views/landing/index.blade.php ENDPATH**/ ?>