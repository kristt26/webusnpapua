<?= $this->extend('layout/home') ?>
<?= $this->section('content') ?>
<!-- <img src="home/assets/img/img1.jpg" class="img-fluid" alt="" width="40%"> -->
<div class="mt-4">
    <?= $sejarah != null ? $sejarah->sejarah : ""?>
</div>
<?= $this->endSection() ?>