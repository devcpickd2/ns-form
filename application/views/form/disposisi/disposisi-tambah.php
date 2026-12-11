<div class="container-fluid">
    <h1 class="h3 mb-3 text-gray-800 font-weight-bold">Tambah Disposisi Produk dan Prosedur</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= base_url('disposisi') ?>" class="text-white">
                    <i class="fas fa-arrow-left"></i> Daftar Disposisi Produk dan Prosedur
                </a>
            </li>
            <li class="breadcrumb-item active text-white" aria-current="page">Tambah</li>
        </ol>
    </nav>

    <?php
    $options = ['Produk', 'Prosedur', 'Material'];
    $selected = set_value('disposisi');
    ?>

    <div class="card form-card mb-4">
        <div class="card-body">
            <form method="post" action="<?= base_url('disposisi/tambah'); ?>">

                <!-- Informasi Disposisi -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-calendar-alt"></i> Informasi Disposisi</div>
                    <div class="form-row">
                        <div class="col-md-3 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="date" class="form-control <?= form_error('date') ? 'is-invalid' : '' ?>" value="<?= set_value('date', date('Y-m-d')) ?>">
                            <div class="invalid-feedback <?= form_error('date') ? 'd-block' : '' ?>"><?= form_error('date') ?></div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Nomor</label>
                            <input type="text" name="nomor" class="form-control <?= form_error('nomor') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('nomor')); ?>">
                            <div class="invalid-feedback <?= form_error('nomor') ? 'd-block' : '' ?>"><?= form_error('nomor') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Kepada</label>
                            <input type="text" name="kepada" class="form-control <?= form_error('kepada') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('kepada')); ?>">
                            <div class="invalid-feedback <?= form_error('kepada') ? 'd-block' : '' ?>"><?= form_error('kepada') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Disposisi</label>
                            <div class="radio-pills">
                                <?php foreach ($options as $option): ?>
                                    <label class="radio-pill is-ok">
                                        <input type="radio" name="disposisi" value="<?= $option ?>" <?= $selected === $option ? 'checked' : '' ?>>
                                        <span><?= $option ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                            <div class="invalid-feedback d-block"><?= form_error('disposisi') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>CC</label>
                            <input type="text" name="cc" class="form-control <?= form_error('cc') ? 'is-invalid' : '' ?>" value="<?= html_escape(set_value('cc')); ?>">
                            <div class="invalid-feedback <?= form_error('cc') ? 'd-block' : '' ?>"><?= form_error('cc') ?></div>
                        </div>
                    </div>
                </div>

                <!-- Isi Disposisi -->
                <div class="form-section">
                    <div class="form-section__title"><i class="fas fa-file-alt"></i> Isi Disposisi</div>
                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label>Dasar Disposisi</label>
                            <textarea class="form-control" name="dasar_disposisi" rows="5"><?= set_value('dasar_disposisi') ?></textarea>
                            <div class="invalid-feedback <?= form_error('dasar_disposisi') ? 'd-block' : '' ?>"><?= form_error('dasar_disposisi') ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Uraian Disposisi</label>
                            <textarea class="form-control" name="uraian_disposisi" rows="5"><?= set_value('uraian_disposisi') ?></textarea>
                            <div class="invalid-feedback <?= form_error('uraian_disposisi') ? 'd-block' : '' ?>"><?= form_error('uraian_disposisi') ?></div>
                        </div>
                    </div>
                </div>

                <div class="form-group mb-4">
                    <label>Catatan</label>
                    <textarea class="form-control" name="catatan" rows="3" placeholder="Opsional..."><?= set_value('catatan') ?></textarea>
                    <div class="invalid-feedback <?= form_error('catatan') ? 'd-block' : '' ?>"><?= form_error('catatan') ?></div>
                </div>

                <div class="form-actions text-left">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                    <a href="<?= base_url('disposisi') ?>" class="btn btn-danger px-4">
                        <i class="fa fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>