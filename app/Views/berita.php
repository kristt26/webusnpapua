<?= $this->extend('layout/home') ?>
<?= $this->section('content') ?>
<div class="row mt-4">
    <?php foreach ($berita as $key => $value) : ?>
        <div class="col-lg-4 col-md-6 d-flex align-items-stretch mb-3">
            <div class="card">
                <div class="card-body">
                    <div class="member d-flex align-items-start flex-column">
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
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?= $this->endSection() ?>