<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>USN Papua</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="<?= base_url() ?>assets/img/favicon.ico" rel="icon">
    <link href="<?= base_url() ?>/home/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="<?= base_url() ?>/home/assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="<?= base_url() ?>/home/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url() ?>/home/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= base_url() ?>/home/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="<?= base_url() ?>/home/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="<?= base_url() ?>/home/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
    <link href="<?= base_url() ?>/home/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="<?= base_url() ?>/home/assets/css/style.css" rel="stylesheet">
    <style>
        #footer {
            position: fixed;
            height: 100px;
            bottom: 0;
            width: 100%;
        }
    </style>

</head>

<body>
    <header id="header" class="fixed-top header-inner-pages">
        <div class="container d-flex align-items-center justify-content-lg-between">

            <a href="/" class="logo"><img src="<?= base_url() ?>assets/img/usn.png" alt="" class="img-fluid" width="200%"></a>

            <nav id="navbar" class="navbar order-last order-lg-0">
                <ul>
                    <li><a class="nav-link scrollto active" href="<?= base_url(); ?>">Beranda</a></li>
                    <li class="dropdown"><a href="#"><span>Akademi</span> <i class="bi bi-chevron-down"></i></a>
                        <ul>
                            <?php foreach ($prodi as $key => $value) : ?>
                                <li><a href="<?= base_url('hal?act=') . $value->link ?>"><?= $value->prodi ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                    <li class="dropdown"><a href="#"><span>Kemahasiswaan</span> <i class="bi bi-chevron-down"></i></a>
                        <ul>
                            <li><a href="#">Tracer Study</a></li>
                            <li><a href="#">Sistem Evaluasi</a></li>
                        </ul>
                    </li>
                    <li class="dropdown"><a href="#"><span>Tentang USN</span> <i class="bi bi-chevron-down"></i></a>
                        <ul>
                            <li><a href="/sambutan_rektor">Sambutan Rektor</a></li>
                            <li><a href="/sejarah">Sejarah</a></li>
                            <li><a href="/visi_misi">Visi dan Misi</a></li>
                        </ul>
                    </li>
                    <li><a class="nav-link scrollto" href="<?= base_url('contact') ?>">Contact</a></li>
                </ul>
                <i class="bi bi-list mobile-nav-toggle"></i>
            </nav>
            <a href="https://docs.google.com/forms/d/e/1FAIpQLScPLFvQa4Sns2N1Rj2Ou5sFfAYJcPDq85YG_KnpUMlaRadfVA/viewform" target="_blank" class="get-started-btn scrollto" style="margin-bottom: 10px;">Pendaftaran Mahasiswa</a>
            <div class="social-links mt-3" style="margin-bottom: 20px;">
                <a href="https://www.facebook.com/sepnop.official" class="facebook" target="_blank"><i class="bx bxl-facebook"></i></a>
                <a href="https://www.instagram.com/usn.papua/" class="instagram" target="_blank"><i class="bx bxl-instagram"></i></a>
                <a href="https://www.youtube.com/channel/UCYMXh1cAZ4PDIGQOrsOnClw" class="youtube" target="_blank"><i class="bx bxl-youtube"></i></a>
            </div>

        </div>
    </header>

    <main id="main">

        <section class="breadcrumbs">
            <div class="container">

                <div class="d-flex justify-content-between align-items-center">
                    <div class="col-md-10">
                        <h2><?= $data->judul ?></h2>
                    </div>
                    <ol>
                        <li><a href="index.html">Home</a></li>
                        <li><?= $title ?></li>
                    </ol>
                </div>

            </div>
        </section>

        <section class="inner-page" style="padding: 0 0 200px 0;">
            <div class="container">
                <?= $this->renderSection('content'); ?>
            </div>
        </section>

    </main>

    <footer id="footer" style="background-color: maroon;">
        <div class="container">
            <div class="copyright" style="font-size: large;">
                Universitas Sepuluh Nopember Papua
            </div>
            <div class="credits">
                USN Papua
            </div>
        </div>
    </footer>
    <script src="<?= base_url() ?>/home/assets/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="<?= base_url() ?>/home/assets/vendor/aos/aos.js"></script>
    <script src="<?= base_url() ?>/home/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url() ?>/home/assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="<?= base_url() ?>/home/assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
    <script src="<?= base_url() ?>/home/assets/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="<?= base_url() ?>/home/assets/vendor/php-email-form/validate.js"></script>
</body>

</html>