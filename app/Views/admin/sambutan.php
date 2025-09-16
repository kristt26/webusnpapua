<?= $this->extend('layout/layout') ?>
<?= $this->section('content') ?>
<div class="row" ng-controller="sambutanController">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5>Sambutan Rektor</h5>
            </div>
            <div class="card-body">
                <form ng-submit="save()">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label>Text Singkat</label>
                                <textarea class="form-control form-control-sm" ng-model="model.short_text" ui-tinymce="tinymceOptionss"></textarea>
                                <!-- <input type="text" class="form-control" id="judul" aria-describedby="emailHelp" placeholder="Judul Berita" ng-model="model.short_text"> -->
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Gambar untuk Icon</label>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="customFile" accept="image/*" ng-model="model.berkas" base-sixty-four-input>
                                    <label class="custom-file-label" for="customFile">{{model.berkas ? model.berkas.filename : model.gambar ? model.gambar :  'Pilih Gambar'}}</label>
                                </div>
                                <img ng-show="model.id && !model.berkas" class="img-fluid" style="border: 5px solid #555" ng-src="<?= base_url() ?>/assets/berkas/pengajar/{{model.gambar}}" width="30%">
                                <img ng-show="model.berkas" class="img-fluid" style="border: 5px solid #555" data-ng-src="data:{{model.berkas.filetype}};base64,{{model.berkas.base64}}" width="30%">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Isi Sambutan</label>
                        <textarea class="form-control form-control-sm" ui-tinymce="tinymceOptions" ng-model="model.isi" rows="4"></textarea>
                        <!-- <input type="text" class="form-control" id="judul" aria-describedby="emailHelp" placeholder="Judul Gambar" ng-model="model.judul"> -->
                    </div>
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>