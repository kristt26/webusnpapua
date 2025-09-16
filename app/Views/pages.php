<?= $this->extend('layout/home') ?>
<?= $this->section('content') ?>
<!-- <img src="home/assets/img/img1.jpg" class="img-fluid" alt="" width="40%"> -->
<div class="mt-4">
    <h3>Visi</h3>
    <div class="mb-5">
        <?= $itemProdi->visi ?>
    </div>
    <h3>Misi</h3>
    <div class="mb-5">
        <?= $itemProdi->misi ?>
    </div>
    <h3>Kurikulum</h3>
    <div>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th rowspan="2" class="text-center align-middle">No</th>
                        <th rowspan="2" class="text-center align-middle">Kode Matakuliah</th>
                        <th rowspan="2" class="text-center align-middle">Nama Matakuliah</th>
                        <th rowspan="2" class="text-center align-middle">Semester</th>
                        <th colspan="3" class="text-center align-middle">Bobot Matakuliah (SKS)</th>
                    </tr>
                    <tr>
                        <th class="text-center align-middle">Tatap Muka</th>
                        <th class="text-center align-middle">Praktikum</th>
                        <th class="text-center align-middle">Matakuliah</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($kurikulum->data as $key => $value): ?>
                        <tr>
                            <td><?= $key + 1 ?></td>
                            <td class="text-center"><?= $value->kode_mata_kuliah ?></td>
                            <td><?= $value->nama_mata_kuliah ?></td>
                            <td class="text-center"><?= $value->semester ?></td>
                            <td class="text-center"><?= $value->sks_tatap_muka ?></td>
                            <td class="text-center"><?= $value->sks_praktek ?></td>
                            <td class="text-center"><?= $value->sks_mata_kuliah ?></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th class="text-center" colspan="6">Total SKS</th>
                        <th class="text-center">
                            <?=
                            array_reduce($kurikulum->data, function ($carry, $item) {
                                return $carry + $item->sks_mata_kuliah;
                            }, 0);
                            ?>
                        </th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>