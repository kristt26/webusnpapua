<?= $this->extend('layout/home') ?>
<?= $this->section('content') ?>
<!-- <img src="home/assets/img/img1.jpg" class="img-fluid" alt="" width="40%"> -->
<?php if ($visi_misi != null) : ?>
    <div class="mt-4">
        <h3>Visi</h3>
        <div class="mb-5">
            <?= $visi_misi->visi ?>
        </div>
        <h3>Misi</h3>
        <div>
            <?= $visi_misi->misi ?>
        </div>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>