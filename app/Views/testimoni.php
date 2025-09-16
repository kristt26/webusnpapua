<?= $this->extend('layout/home') ?>
<?= $this->section('content') ?>
<div class="card mt-4">
    <?php if (isset($errors)) :
        foreach ($errors as $error) : ?>
            <div class="alert alert-danger" role="alert">
                <li><?= $error ?></li>
            </div>
    <?php endforeach;
    endif; ?>
    <form action="<?= base_url('simpan_testimoni') ?>" method="post" enctype="multipart/form-data">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 mb-4">
                    <div class="form-group">
                        <label for="">NPM</label>
                        <input type="text" class="form-control" name="npm" required>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="form-group">
                        <label for="">Nama Mahasiswa</label>
                        <input type="text" class="form-control" name="nama" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="">Bidang Pekerjaan</label>
                        <input type="text" class="form-control" name="pekerjaan" required>
                    </div>
                </div>
                <div class="col-md-5 mb-4">
                    <div class="form-group">
                        <label for="">Jurusan</label>
                        <select name="jurusan" class="form-control" required>
                            <option value="">---Pilih Jurusan---</option>
                            <option value="Teknik Informatika">Teknik Informatika</option>
                            <option value="Sistem Informasi">Sistem Informasi</option>
                            <option value="Hukum">Hukum</option>
                            <option value="Manajemen">Manajemen</option>
                            <option value="Tenologi Pangan dan Hasil Pertanian">TPHP</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-12 mb-4">
                    <div class="form-group">
                        <label for="">Testimoni</label>
                        <textarea name="testimoni" class="form-control" rows="3" required></textarea>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="">Foto</label>
                        <input type="file" class="form-control" name="gambar">
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>