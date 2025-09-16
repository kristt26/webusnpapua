<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>USN Papua</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="assets/img/favicon.ico" rel="icon">
    <link href="home/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="home/assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="home/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="home/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="home/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="home/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="home/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
    <link href="home/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
    <link href="home/assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.8.2/css/lightbox.min.css">
</head>

<body>
    <header id="header" class="fixed-top ">
        <div class="container d-flex align-items-center justify-content-lg-between">
            <a href="/" class="logo"><img src="assets/img/usn.png" alt="" class="img-fluid" width="200%"></a>
            <nav id="navbar" class="navbar order-last order-lg-0">
                <ul>
                    <li><a class="nav-link scrollto active" href="">Beranda</a></li>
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
                    <li><a class="nav-link scrollto" href="contact">Contact</a></li>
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
    <section id="hero" class="d-flex align-items-center justify-content-center">
        <div class="container" data-aos="fade-up">

            <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="50">
                <div class="col-xl-10">
                    <h1>Universitas Sepuluh Nopember Papua</h1>
                </div>
            </div>

            <div class="row gy-4 mt-5 justify-content-center" data-aos="zoom-in" data-aos-delay="100">
                <?php foreach ($prodi as $key => $value) : ?>
                    <div class="col-xl-2 col-md-4">
                        <div class="icon-box">
                            <i class="ri-calendar-todo-line"></i>
                            <h3><a href="<?= base_url('hal') . "?act=" . $value->link ?>"><?= $value->prodi ?></a></h3>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        </div>
    </section>
    <main id="main">
        <section id="features" class="features">
            <div class="container" data-aos="fade-up">
                <div class="row">
                    <div class="image col-lg-4" data-aos="fade-right">
                        <div class="section-title" style="padding-bottom: 21px;">
                            <p><i class="far fa-comment-alt"></i> Sambutan</p>
                            <div class="garis"></div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12" data-aos="fade-left" data-aos-delay="100">
                                <img src="home/assets/img/img1.jpg" class="img-fluid" alt="">
                            </div>
                            <div class="col-lg-12 pt-4 pt-lg-0 order-2 order-lg-1 content" data-aos="fade-right" data-aos-delay="100">
                                <h4>Sambutan Rektor Universitas Sepuluh Nopember Papua</h4>
                                <?= $sambutan->short_text ?>

                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8" data-aos="fade-left" data-aos-delay="100">
                        <div class="section-title">
                            <p><i class="fas fa-rss-square"></i> Info PMB</p>
                            <div class="garis"></div>

                            <div class="row">
                                <div class="col-lg-12" data-aos="fade-left" data-aos-delay="100">
                                    <img src="assets/berkas/pmb/<?= $pmb->gambar ?>" class="img-fluid" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>
        <section id="about" class="team">
            <div class="container" data-aos="fade-up">
                <div class="section-title">
                    <p><i class="fas fa-newspaper"></i> Hot News</p>
                    <div class="garis"></div>
                </div>
                <div class="row">
                    <?php foreach ($berita as $key => $value) : ?>
                        <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
                            <div class="member d-flex align-items-start flex-column" data-aos="fade-up" data-aos-delay="100">
                                <div class="member-img p-2" style="padding: 0rem !important;">
                                    <img src="<?= 'assets/berkas/berita/' . $value->gambar ?>" class="img-fluid" alt="">
                                </div>
                                <div class="member-info p-2">
                                    <div class="d-flex justify-content-start ">
                                        <i class="fas fa-calendar" style="color: #ff5a5a; margin-right: 12px;"></i>
                                        <h6 style="color: #ff5a5a;"><?= $value->tanggal ?></h6>
                                    </div>
                                    <h4><?= $value->judul ?></h4>
                                    <!-- <span><?= $value->isi ?></span> -->
                                </div>
                                <div class="mt-auto p-2">
                                    <a href="<?= 'detail_berita/' . $value->id ?>" style="color: #ff5a5a;">Selengkapnya <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="d-flex justify-content-end ">
                    <a href="berita" style="color: #000000; margin-left:12px;"> Berita Selengkapnya <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </section>
        <section id="features" class="features">
            <div class="container" data-aos="fade-up">
                <div class="row">
                    <div class="image col-lg-8" data-aos="fade-right">
                        <div class="section-title" style="padding-bottom: 21px;">
                            <p><i class="fas fa-bullhorn"></i> Pengumuman</p>
                            <div class="garis"></div>
                        </div>
                        <?php foreach ($pengumuman as $key => $value) : ?>
                            <div class="icon-box mt-4 mt-lg-0" data-aos="zoom-in" data-aos-delay="150">
                                <h6 style="margin-left: 0 !important; color: #ff5a5a; "><i class="fa fa-calendar" aria-hidden="true" style="font-size: 18px; color: #ff5a5a; margin-right:12px"></i> <?= $value->tanggal ?></h6>
                                <a href="<?= 'detail_pengumuman/' . $value->id ?>">
                                    <h4 style="margin-left: 0px" class="text-dark"><?= $value->judul ?></h4>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="col-lg-4" data-aos="fade-left" data-aos-delay="100">
                        <div class="section-title">
                            <p><i class="fas fa-video"></i> Galery Video</p>
                            <div class="garis"></div>
                        </div>
                        <?php foreach ($video as $key => $value) : ?>
                            <div class="icon-box mt-5 mt-lg-0" data-aos="zoom-in" data-aos-delay="150">
                                <?= $value->link ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>
        <section id="services" class="services">
            <div class="container" data-aos="fade-up">
                <div class="section-title">
                    <p><i class="fas fa-images"></i> Galery Photo</p>
                    <div class="garis"></div>
                </div>

                <div class="row">
                    <?php foreach ($galeri as $key => $value) : ?>
                        <div class="col-lg-2 col-md-6 d-flex align-items-stretch mb-3" data-aos="zoom-in" data-aos-delay="100">
                            <a href="<?= 'assets/berkas/galeri/' . $value->gambar ?>" data-lightbox="photos" data-title="<?= $value->judul ?>"><img src="<?= 'assets/berkas/galeri/' . $value->gambar ?>" style="width: 100%; height: 200px; object-fit: cover;" class="img-fluid" alt=""></a>
                        </div>
                    <?php endforeach; ?>
                </div>

            </div>
        </section>
        <section id="team" class="team">
            <div class="container" data-aos="fade-up">

                <div class="section-title">
                    <p><i class="fas fa-users"></i> Pengajar</p>
                    <div class="garis"></div>
                </div>

                <div class="row">
                    <div class="clients-slider swiper">
                        <div class="swiper-wrapper align-items-center">
                            <?php foreach ($pengajar as $key => $value) : ?>
                                <div class="col-lg-4 col-md-8 d-flex align-items-stretch swiper-slide" style="width: 190px;">
                                    <div class="member" data-aos="fade-up" data-aos-delay="100">
                                        <div class="member-img center-cropped">
                                            <img src="assets/berkas/pengajar/<?= $value->gambar ?>" class="img-fluid" alt="">

                                        </div>
                                        <div class="member-info">
                                            <h6><?= $value->nama ?></h6>
                                            <span><?= $value->prodi ?></span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="swiper-pagination" style="padding: 100px 0 0 0; bottom: -6px !important"></div>
                    </div>
                </div>
            </div>
        </section>
        <section id="testimonials" class="testimonials">
            <div class="container" data-aos="zoom-in">
                <div class="testimonials-slider swiper" data-aos="fade-up" data-aos-delay="100">
                    <div class="swiper-wrapper">
                        <?php foreach ($testimoni as $key => $item): ?>
                            <div class="swiper-slide">
                                <div class="testimonial-item">
                                    <img src="/assets/berkas/mahasiswa/<?= $item->gambar ?>" class="testimonial-img" alt="">
                                    <h3><?= $item->nama ?></h3>
                                    <h4><?= $item->pekerjaan ?></h4>
                                    <h4><?= $item->jurusan ?></h4>
                                    <p>
                                        <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                                        <?= $item->testimoni ?>
                                        <i class="bx bxs-quote-alt-right quote-icon-right"></i>
                                    </p>
                                </div>
                            </div>
                        <?php endforeach; ?>



                    </div>
                    <div class="swiper-pagination"></div>
                </div>

            </div>
        </section>
        <section id="clients" class="clients" style="padding: 50px 0 50px 0;">
            <div class="container" data-aos="zoom-in">

                <div class="clients-slider swiper">
                    <div class="swiper-wrapper align-items-center">
                        <?php foreach ($kerjasama as $key => $value) : ?>
                            <div class="swiper-slide"><img src="assets/berkas/kerjasama/<?= $value->gambar ?>" class="img-fluid" alt=""></div>
                        <?php endforeach; ?>
                    </div>
                    <div class="swiper-pagination"></div>
                </div>

            </div>
        </section>
    </main>
    <footer id="footer" style="background-color: maroon;">
        <div class="container">
            <div class="copyright" style="font-size: large;">
                Universitas Sepuluh Nopember Papua
            </div>
            <div class="credits">
                Jayapura
            </div>
        </div>
    </footer>
    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
    <script src="assets/vendor/jquery/jquery.min.js"></script>
    <script src="home/assets/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="home/assets/vendor/aos/aos.js"></script>
    <script src="home/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="home/assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="home/assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
    <script src="home/assets/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="home/assets/vendor/php-email-form/validate.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.8.2/js/lightbox.min.js"></script>
    <script src="home/assets/js/main.js"></script>
</body>

</html>